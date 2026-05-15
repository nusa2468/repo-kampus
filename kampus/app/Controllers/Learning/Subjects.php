<?php 

namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\SubjectModel;
use App\Models\Learning\CurriculumModel;
use App\Models\Institution\ProgramModel;
use App\Models\Institution\UniversityModel;

class Subjects extends BaseController
{
    protected $subjectModel;
    protected $currModel;
    protected $programModel;
    protected $db;

    public function __construct() {
        $this->subjectModel = new SubjectModel();
        $this->currModel    = new CurriculumModel();
        $this->programModel = new ProgramModel();
        $this->db           = \Config\Database::connect();
        helper(['form', 'url']);
    }

    /**
     * Dashboard Mata Kuliah & Daftar (TABULASI)
     */
    public function index() {
        $search   = $this->request->getGet('search');
        $prodi    = $this->request->getGet('prodi');
        $category = $this->request->getGet('category');
        $group    = $this->request->getGet('group');
        $level    = $this->request->getGet('level');
        $semester = $this->request->getGet('semester');

        $tab = $this->request->getGet('tab') ?? 'dashboard';
        if ($search || $prodi || $category || $group || $level || $semester || $this->request->getGet('page_subjects')) {
            $tab = 'list';
        }

        $builder = $this->subjectModel->select('learning_subjects.*, org_programs.name as prodi_name, org_programs.level as prodi_level, learning_curriculums.name as curr_name')
                                      ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
                                      ->join('learning_curriculums', 'learning_curriculums.id = learning_subjects.curriculum_id', 'left')
                                      ->where('learning_subjects.deleted_at IS NULL');

        if ($search) {
            $builder->groupStart()
                    ->like('learning_subjects.name', $search)
                    ->orLike('learning_subjects.code', $search)
                    ->groupEnd();
        }
        
        // PERBAIKAN LOGIKA FILTER: Menggunakan IS NULL absolut agar MK Umum tidak hilang
        if ($prodi) {
            $pData = $this->programModel->find($prodi);
            $pLevel = $pData ? $pData['level'] : null;

            $builder->groupStart()
                    ->where('learning_subjects.prodi_id', $prodi);
            if ($pLevel) {
                $builder->orGroupStart()
                        ->where('learning_subjects.prodi_id IS NULL') 
                        ->where('learning_subjects.level', $pLevel)
                        ->groupEnd();
            }
            $builder->groupEnd();
        }

        if ($category) $builder->where('learning_subjects.category', $category);
        if ($group)    $builder->where('learning_subjects.subject_group', $group);
        if ($level)    $builder->where('org_programs.level', $level);
        
        // PERBAIKAN FATAL BUG CI4 ESCAPING: MENGGUNAKAN MOD() BAWAAN SQL
        if ($semester) {
            if ($semester === 'ganjil') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 1);
            } elseif ($semester === 'genap') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 0);
            } else {
                $builder->where('learning_subjects.semester', $semester);
            }
        }

        $subjects = $builder->orderBy('learning_subjects.semester', 'ASC')->paginate(10, 'subjects');

        // 4. KPI Data Statistics
        $statsQuery = $this->db->table('learning_subjects')->select('COUNT(id) as total_mk, SUM(credits) as total_sks')->where('deleted_at IS NULL');
        if ($prodi) {
            $statsQuery->groupStart()
                       ->where('prodi_id', $prodi);
            if (isset($pLevel)) {
                $statsQuery->orGroupStart()
                           ->where('prodi_id IS NULL') 
                           ->where('level', $pLevel)
                           ->groupEnd();
            }
            $statsQuery->groupEnd();
        }
        $stats = $statsQuery->get()->getRowArray();

        // 5. Chart Data: Distribusi Kategori
        $chartCategory = $this->db->table('learning_subjects')->select('category, COUNT(id) as total')
                                  ->where('deleted_at IS NULL')->groupBy('category')->get()->getResultArray();

        // 6. Chart Data: Beban SKS per Semester
        $chartSemesterQuery = $this->db->table('learning_subjects')->select('semester, SUM(credits) as total_sks')->where('deleted_at IS NULL');
        if ($prodi) {
            $chartSemesterQuery->groupStart()
                       ->where('prodi_id', $prodi);
            if (isset($pLevel)) {
                $chartSemesterQuery->orGroupStart()
                           ->where('prodi_id IS NULL') 
                           ->where('level', $pLevel)
                           ->groupEnd();
            }
            $chartSemesterQuery->groupEnd();
        }
        $chartSemester = $chartSemesterQuery->groupBy('semester')->orderBy('semester', 'ASC')->get()->getResultArray();

        $data = [
            'title'         => 'Manajemen Mata Kuliah',
            'activeTab'     => $tab,
            'subjects'      => $subjects,
            'pager'         => $this->subjectModel->pager,
            'prodis'        => $this->programModel->getProgramsFull(),
            'stats'         => $stats,
            'chartCategory' => $chartCategory,
            'chartSemester' => $chartSemester,
            'f_search'      => $search,
            'f_prodi'       => $prodi,
            'f_category'    => $category,
            'f_group'       => $group,
            'f_level'       => $level,
            'f_semester'    => $semester,
            'categories'    => ['MK Wajib Nasional', 'MK Institusi', 'Wajib Prodi', 'Pilihan', 'MBKM', 'Tugas Akhir'],
            'groups'        => ['Wajib Umum', 'Institusi', 'Vokasi/Inti', 'Pilihan', 'MBKM', 'Tugas Akhir']
        ];
        
        return view('learning/subjects/index', $data);
    }

    /**
     * FITUR CETAK DAFTAR MATAKULIAH
     */
    public function printList() {
        $search   = $this->request->getGet('search');
        $prodi    = $this->request->getGet('prodi');
        $category = $this->request->getGet('category');

        $builder = $this->subjectModel->select('learning_subjects.*, org_programs.name as prodi_name')
                                      ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
                                      ->where('learning_subjects.deleted_at IS NULL');

        if ($search) $builder->groupStart()->like('learning_subjects.name', $search)->orLike('learning_subjects.code', $search)->groupEnd();
        if ($category) $builder->where('learning_subjects.category', $category);

        $prodiName = 'Semua Prodi';
        if ($prodi) {
            $pData = $this->programModel->find($prodi);
            $pLevel = $pData ? $pData['level'] : null;
            if ($pData) $prodiName = $pData['level'] . ' - ' . $pData['name'];

            $builder->groupStart()
                    ->where('learning_subjects.prodi_id', $prodi);
            if ($pLevel) {
                $builder->orGroupStart()
                        ->where('learning_subjects.prodi_id IS NULL') 
                        ->where('learning_subjects.level', $pLevel)
                        ->groupEnd();
            }
            $builder->groupEnd();
        }

        $univModel = new UniversityModel();
        $university = $univModel->first();

        $data = [
            'title'      => 'Daftar Mata Kuliah',
            'subjects'   => $builder->orderBy('learning_subjects.semester', 'ASC')->findAll(),
            'university' => $university,
            'filters'    => ['prodi' => $prodiName, 'category' => $category, 'search' => $search]
        ];
        
        return view('learning/subjects/print_list', $data);
    }

    /**
     * FITUR CETAK REKAPITULASI
     */
    public function printRecap() {
        $prodi = $this->request->getGet('prodi');

        $builder = $this->db->table('learning_subjects')
            ->select('semester, category, COUNT(id) as jml_mk, SUM(credits) as jml_sks')
            ->where('deleted_at IS NULL');
            
        $prodiName = 'Semua Prodi';
        if ($prodi) {
            $pData = $this->programModel->find($prodi);
            $pLevel = $pData ? $pData['level'] : null;
            if ($pData) $prodiName = $pData['level'] . ' - ' . $pData['name'];

            $builder->groupStart()
                    ->where('prodi_id', $prodi);
            if ($pLevel) {
                $builder->orGroupStart()
                        ->where('prodi_id IS NULL') 
                        ->where('level', $pLevel)
                        ->groupEnd();
            }
            $builder->groupEnd();
        }

        $univModel = new UniversityModel();
        $university = $univModel->first();

        $data = [
            'title'      => 'Rekapitulasi Kurikulum',
            'recap'      => $builder->groupBy('semester, category')->orderBy('semester', 'ASC')->get()->getResultArray(),
            'university' => $university,
            'filters'    => ['prodi' => $prodiName]
        ];
        
        return view('learning/subjects/print_recap', $data);
    }

    public function new() {
        $data = [
            'title'       => 'Tambah Mata Kuliah',
            'curriculums' => $this->currModel->where('is_active', 1)->findAll(),
            'prodis'      => $this->programModel->getProgramsFull(),
            'categories'  => ['MK Wajib Nasional', 'MK Institusi', 'Wajib Prodi', 'Pilihan', 'MBKM', 'Tugas Akhir'],
            'groups'      => ['Wajib Umum', 'Institusi', 'Vokasi/Inti', 'Pilihan', 'MBKM', 'Tugas Akhir'],
            'subject'     => [] 
        ];
        return view('learning/subjects/form', $data);
    }

    public function create() {
        if (!$this->validate([
            'code'              => 'required|min_length[3]',
            'name'              => 'required',
            'credits_theory'    => 'required|numeric',
            'credits_practicum' => 'required|numeric',
            'credits_field'     => 'required|numeric',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan form SKS terisi (minimal 0).');
        }

        $t = (int) $this->request->getPost('credits_theory');
        $p = (int) $this->request->getPost('credits_practicum');
        $f = (int) $this->request->getPost('credits_field');
        $totalSks = $t + $p + $f;

        if ($totalSks <= 0) return redirect()->back()->withInput()->with('error', 'Total SKS tidak boleh 0.');

        $this->subjectModel->save([
            'curriculum_id'     => $this->request->getPost('curriculum_id'),
            'prodi_id'          => $this->request->getPost('prodi_id') ?: null,
            'code'              => $this->request->getPost('code'),
            'name'              => $this->request->getPost('name'),
            'credits_theory'    => $t,
            'credits_practicum' => $p,
            'credits_field'     => $f,
            'credits'           => $totalSks,
            'semester'          => $this->request->getPost('semester'),
            'category'          => $this->request->getPost('category'),
            'subject_group'     => $this->request->getPost('subject_group'), 
            'education_type'    => $this->request->getPost('education_type'), 
            'level'             => $this->request->getPost('level'),          
            'cpl_reference'     => $this->request->getPost('cpl_reference'),  
            'description'       => $this->request->getPost('description'),
        ]);

        return redirect()->to('/learning/subjects')->with('success', 'Mata Kuliah berhasil ditambahkan.');
    }

    public function edit($id) {
        $subject = $this->subjectModel->find($id);
        if (!$subject) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title'       => 'Edit Mata Kuliah',
            'curriculums' => $this->currModel->findAll(), 
            'prodis'      => $this->programModel->getProgramsFull(),
            'categories'  => ['MK Wajib Nasional', 'MK Institusi', 'Wajib Prodi', 'Pilihan', 'MBKM', 'Tugas Akhir'],
            'groups'      => ['Wajib Umum', 'Institusi', 'Vokasi/Inti', 'Pilihan', 'MBKM', 'Tugas Akhir'],
            'subject'     => $subject 
        ];
        return view('learning/subjects/form', $data);
    }

    public function update($id) {
        if (!$this->subjectModel->find($id)) return redirect()->to('/learning/subjects')->with('error', 'Data tidak ditemukan.');

        if (!$this->validate([
            'code' => 'required', 
            'name' => 'required',
            'credits_theory'    => 'required|numeric',
            'credits_practicum' => 'required|numeric',
            'credits_field'     => 'required|numeric',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal.');
        }

        $t = (int) $this->request->getPost('credits_theory');
        $p = (int) $this->request->getPost('credits_practicum');
        $f = (int) $this->request->getPost('credits_field');
        $totalSks = $t + $p + $f;

        $this->subjectModel->update($id, [
            'curriculum_id'     => $this->request->getPost('curriculum_id'),
            'prodi_id'          => $this->request->getPost('prodi_id') ?: null,
            'code'              => $this->request->getPost('code'),
            'name'              => $this->request->getPost('name'),
            'credits_theory'    => $t,
            'credits_practicum' => $p,
            'credits_field'     => $f,
            'credits'           => $totalSks,
            'semester'          => $this->request->getPost('semester'),
            'category'          => $this->request->getPost('category'),
            'subject_group'     => $this->request->getPost('subject_group'),
            'education_type'    => $this->request->getPost('education_type'),
            'level'             => $this->request->getPost('level'),
            'cpl_reference'     => $this->request->getPost('cpl_reference'),
            'description'       => $this->request->getPost('description'),
        ]);

        return redirect()->to('/learning/subjects')->with('success', 'Mata Kuliah berhasil diperbarui.');
    }

    public function delete($id) {
        $this->subjectModel->delete($id);
        return redirect()->to('/learning/subjects')->with('success', 'Mata Kuliah berhasil dihapus.');
    }
}