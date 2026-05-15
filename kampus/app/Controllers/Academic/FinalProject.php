<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\ProjectModel;
use App\Models\Institution\ProgramModel;
use App\Models\Student\StudentModel;

class FinalProject extends BaseController
{
    protected $projectModel;
    protected $prodiModel;
    protected $stdModel;
    protected $db;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->prodiModel   = new ProgramModel();
        $this->stdModel     = new StudentModel();
        $this->db           = \Config\Database::connect();
        helper(['form', 'url', 'text']);
    }

    /**
     * Halaman Utama: Daftar Tugas Akhir / Skripsi
     * Fitur: Search, Filter Prodi, Filter Status, Pagination, Statistik
     */
    public function index()
    {
        $prodi  = $this->request->getGet('prodi');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Gunakan method getProjectsFull dari Model untuk Join Data
        $builder = $this->projectModel->getProjectsFull($prodi, $status);

        if ($search) {
            $builder->groupStart()
                    ->like('s.name', $search)
                    ->orLike('s.nim', $search)
                    ->orLike('acad_final_projects.title', $search)
                    ->groupEnd();
        }

        $projects = $builder->paginate(10, 'projects');
        
        // Statistik KPI Sederhana
        $stats = [
            'total'     => $this->projectModel->countAllResults(),
            'bimbingan' => $this->projectModel->where('status', 'Bimbingan')->countAllResults(),
            'sidang'    => $this->projectModel->where('status', 'Sidang')->countAllResults(),
            'lulus'     => $this->projectModel->where('status', 'Lulus')->countAllResults(),
        ];

        $data = [
            'title'      => 'Tugas Akhir & Skripsi',
            'projects'   => $projects,
            'pager'      => $this->projectModel->pager,
            'prodi_list' => $this->prodiModel->findAll(),
            'stats'      => $stats,
            'f_prodi'    => $prodi,
            'f_status'   => $status,
            'f_search'   => $search
        ];

        return view('academic/final_project/index', $data);
    }

    /**
     * Form Pengajuan Baru (Akses Admin/Kaprodi)
     */
    public function new() {
        $type = $this->request->getGet('type') ?? 'Skripsi';
        $userId = session()->get('userId');
        
        // Cari Mahasiswa dari User Login atau Dummy (jika admin)
        $student = $this->stdModel->where('user_id', $userId)->first();
        if(!$student) $student = $this->stdModel->first(); 

        $data = [
            'title'   => 'Pengajuan ' . $type,
            'type'    => $type,
            'student' => $student,
        ];
        
        return view('academic/final_project/form', $data);
    }

    /**
     * Simpan Pengajuan Baru
     */
    public function create() {
        if (!$this->validate([
            'title' => 'required|min_length[10]',
            'type'  => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Judul wajib diisi minimal 10 karakter.');
        }

        $studentId = $this->request->getPost('student_id');
        // Jika ID mahasiswa tidak dikirim via post, cari dari session
        if (!$studentId) {
             $userId = session()->get('userId');
             $student = $this->stdModel->where('user_id', $userId)->first();
             $studentId = $student ? $student['id'] : null;
        }
        
        if(!$studentId) return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan.');

        $stdData = $this->stdModel->find($studentId);

        $this->projectModel->save([
            'student_id'   => $studentId,
            'prodi_id'     => $stdData['prodi_id'], // Auto-fill Prodi
            'type'         => $this->request->getPost('type'),
            'title'        => $this->request->getPost('title'),
            'company_name' => $this->request->getPost('company_name'),
            'status'       => 'Pengajuan',
            'created_at'   => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/academic/final-project')->with('success', 'Pengajuan berhasil dikirim.');
    }

    /**
     * Halaman Detail Bimbingan & Logbook
     */
    public function guidance($id) {
        $project = $this->projectModel->select('
                acad_final_projects.*,
                s.name as student_name, s.nim, s.photo as student_photo, s.entry_year,
                p.name as prodi_name,
                e1.name as advisor1_name, e1.name_prefix as a1_pre, e1.name_suffix as a1_suf,
                e2.name as advisor2_name, e2.name_prefix as a2_pre, e2.name_suffix as a2_suf
            ')
            ->join('std_students s', 's.id = acad_final_projects.student_id')
            ->join('org_programs p', 'p.id = s.prodi_id')
            ->join('hr_employees e1', 'e1.id = acad_final_projects.advisor_1_id', 'left')
            ->join('hr_employees e2', 'e2.id = acad_final_projects.advisor_2_id', 'left')
            ->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data Tugas Akhir tidak ditemukan.");
        }

        $logs = $this->db->table('acad_project_logs')
                         ->where('project_id', $id)
                         ->orderBy('date', 'DESC')
                         ->get()->getResultArray();

        $data = [
            'title'   => 'Kartu Bimbingan Digital',
            'project' => $project,
            'logs'    => $logs
        ];

        return view('academic/final_project/guidance', $data);
    }

    /**
     * Simpan Log Bimbingan & Upload Draft
     */
    public function add_log($id) {
        if (!$this->validate([
            'date'       => 'required',
            'discussion' => 'required',
            // Validasi file optional
            'file_draft' => 'max_size[file_draft,5120]|ext_in[file_draft,pdf,doc,docx]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan tanggal dan materi diskusi terisi.');
        }

        // Handle File Upload
        $file = $this->request->getFile('file_draft');
        $fileName = null;
        if($file && $file->isValid() && !$file->hasMoved()){
             $fileName = $file->getRandomName();
             $file->move('uploads/academic/drafts', $fileName);
        }

        $this->db->table('acad_project_logs')->insert([
            'project_id' => $id,
            'date'       => $this->request->getPost('date'),
            'discussion' => $this->request->getPost('discussion'),
            'file_path'  => $fileName,
            'status'     => $this->request->getPost('status') ?? 'Pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to("/academic/final-project/guidance/$id")->with('success', 'Catatan bimbingan berhasil ditambahkan.');
    }

    /**
     * Penetapan Pembimbing oleh Kaprodi
     * Ketika dijalankan, Status berubah jadi 'Bimbingan'
     */
    public function assign_advisor($id) {
        $adv1 = $this->request->getPost('advisor_1_id');
        $adv2 = $this->request->getPost('advisor_2_id');
        $sk   = $this->request->getPost('sk_number');

        $this->projectModel->update($id, [
            'advisor_1_id' => $adv1,
            'advisor_2_id' => $adv2 ?: null,
            'sk_number'    => $sk,
            'status'       => 'Bimbingan' // Mengaktifkan Logbook
        ]);

        return redirect()->to('/academic/final-project')->with('success', 'Pembimbing ditetapkan. Logbook mahasiswa telah diaktifkan.');
    }
}