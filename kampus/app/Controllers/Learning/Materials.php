<?php namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\MaterialModel;
use App\Models\Learning\SubjectModel;

class Materials extends BaseController
{
    protected $matModel;
    protected $subModel;

    public function __construct() {
        $this->matModel = new MaterialModel();
        $this->subModel = new SubjectModel();
        helper(['form']);
    }

    public function index() {
        // Ambil input filter
        $keyword = $this->request->getGet('keyword');
        $subject = $this->request->getGet('subject');
        $type    = $this->request->getGet('type');
        $sort    = $this->request->getGet('sort');

        // Ambil SEMUA data filtered
        $allMaterials = $this->matModel->getMaterialsFiltered($keyword, $subject, $type, $sort);

        // --- PAGINATION MANUAL ---
        $pager = \Config\Services::pager();
        $page = (int) ($this->request->getVar('page_materials') ?? 1);
        $perPage = 10;
        $total = count($allMaterials);
        
        // Slice array untuk halaman saat ini
        $pagedMaterials = array_slice($allMaterials, ($page - 1) * $perPage, $perPage);
        
        // Buat link pagination
        $pager_links = $pager->makeLinks($page, $perPage, $total, 'default_full', 0, 'materials');
        // -------------------------

        $data = [
            'title'     => 'Bank Bahan Ajar & RPS',
            'materials' => $pagedMaterials, // Data yang sudah dipotong
            'pager_links' => $pager_links,  // HTML Link Paginasi
            'start_no'  => ($page - 1) * $perPage + 1, // Untuk nomor urut tabel
            
            // Data dropdown
            'subjects'  => $this->subModel->orderBy('name', 'ASC')->findAll(),
            'types'     => ['rps', 'silabus', 'material', 'tugas', 'referensi'],
            
            // State filter
            'f_keyword' => $keyword,
            'f_subject' => $subject,
            'f_type'    => $type,
            'f_sort'    => $sort
        ];
        return view('learning/materials/index', $data);
    }

    public function new() {
        $data = [
            'title' => 'Upload Bahan Ajar',
            // Gunakan findAll() untuk mendapatkan array data, bukan builder
            'subjects' => $this->subModel->getSubjectsWithCurriculum()->findAll(),
            'types' => [
                'rps'       => 'Rencana Pembelajaran Semester (RPS)',
                'material'  => 'Materi Ajar (Slide/Modul)',
                'tugas'     => 'Penugasan / Latihan',
                'referensi' => 'Referensi Tambahan'
            ]
        ];
        return view('learning/materials/form', $data);
    }

    public function create() {
        $file = $this->request->getFile('file_material');
        $fileName = null;
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/materials', $fileName);
        }

        $this->matModel->save([
            'subject_id'       => $this->request->getPost('subject_id'),
            'type'             => $this->request->getPost('type'),
            'title'            => $this->request->getPost('title'),
            'meeting_sequence' => $this->request->getPost('meeting_sequence') ?: null,
            'learning_method'  => $this->request->getPost('learning_method'),
            'link_url'         => $this->request->getPost('link_url'),
            'file_path'        => $fileName,
            'uploaded_by'      => session()->get('userId'),
            'validation_status'=> 'draft'
        ]);
        
        return redirect()->to('/learning/materials')->with('success', 'Dokumen berhasil diunggah.');
    }
    
    public function delete($id) {
        $this->matModel->delete($id);
        return redirect()->to('/learning/materials')->with('success', 'Dokumen dihapus.');
    }
}