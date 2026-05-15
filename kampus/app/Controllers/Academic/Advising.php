<?php

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Student\StudentModel;
use App\Models\Employee\EmployeeModel;
use App\Models\Institution\ProgramModel;
use App\Models\Academic\YearModel;
use App\Models\Academic\KrsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Advising extends BaseController
{
    protected $db, $stdModel, $empModel, $progModel, $yearModel, $krsModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->stdModel  = new StudentModel();
        $this->empModel  = new EmployeeModel();
        $this->progModel = new ProgramModel();
        $this->yearModel = new YearModel();
        $this->krsModel  = new KrsModel();
        helper(['form', 'url', 'text']);
    }

    /**
     * Halaman Utama: Routing Otomatis berdasarkan Role
     */
    public function index()
    {
        $role = session()->get('role');
        $userId = session()->get('userId');

        // ADMIN/KARYAWAN -> Dashboard Manajemen Plotting
        if (in_array($role, ['admin', 'karyawan'])) {
            return $this->adminIndex();
        }
        
        // DOSEN -> Dashboard Bimbingan (PA)
        if ($role == 'dosen') {
            return $this->lecturerIndex($userId);
        }

        return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
    }

    // =========================================================================
    // AREA ADMIN: MANAJEMEN PLOTTING DOSEN WALI
    // =========================================================================
    
    private function adminIndex()
    {
        $search   = $this->request->getGet('search');
        $prodi    = $this->request->getGet('prodi');
        $status   = $this->request->getGet('status'); 
        $angkatan = $this->request->getGet('angkatan');

        // Query Builder untuk mengambil Data Mahasiswa + Dosen Wali
        $builder = $this->db->table('std_students s')
            ->select('
                s.id as student_id, s.nim, s.name as student_name, s.entry_year, s.status as student_status,
                p.name as prodi_name, p.code as prodi_code,
                e.id as advisor_id, e.name as advisor_name, e.name_prefix, e.name_suffix, e.nidn,
                aaa.assigned_at
            ')
            // PERBAIKAN: Dikembalikan ke s.prodi_id
            ->join('org_programs p', 'p.id = s.prodi_id', 'left') 
            ->join('acad_advisor_assignments aaa', 'aaa.student_id = s.id', 'left')
            ->join('hr_employees e', 'e.id = aaa.lecturer_id', 'left')
            ->where('s.deleted_at', null)
            ->where('s.status', 'Aktif');

        if ($search) {
            $builder->groupStart()
                    ->like('s.name', $search)
                    ->orLike('s.nim', $search)
                    ->groupEnd();
        }
        // PERBAIKAN: Dikembalikan ke s.prodi_id
        if ($prodi) $builder->where('s.prodi_id', $prodi); 
        if ($angkatan) $builder->where('s.entry_year', $angkatan);
        
        if ($status === 'mapped') {
            $builder->where('aaa.lecturer_id IS NOT NULL');
        } elseif ($status === 'unmapped') {
            $builder->where('aaa.lecturer_id IS NULL');
        }

        $query = $builder->orderBy('s.entry_year', 'DESC')->orderBy('s.nim', 'ASC');
        
        // Paginasi Manual untuk Query Builder kompleks
        $pager = \Config\Services::pager();
        $page = (int) ($this->request->getGet('page_advising') ?? 1);
        $perPage = 20;
        $total = $query->countAllResults(false);
        $assignments = $query->get($perPage, ($page - 1) * $perPage)->getResultArray();
        $pager_links = $pager->makeLinks($page, $perPage, $total, 'default_full', 0, 'advising');

        // Stats Admin
        $stats = [
            'total_mhs'    => $total,
            'sudah_ada_pa' => $this->db->table('acad_advisor_assignments')->countAllResults(),
            'belum_ada_pa' => $this->stdModel->where('status', 'Aktif')->countAllResults() - $this->db->table('acad_advisor_assignments')->countAllResults()
        ];

        $data = [
            'title'       => 'Manajemen Dosen Wali',
            'assignments' => $assignments,
            'pager_links' => $pager_links,
            'dosen_list'  => $this->empModel->where('type', 'Dosen')->orderBy('name', 'ASC')->findAll(),
            'prodi_list'  => $this->progModel->getProgramsFull(), 
            'stats'       => $stats,
            'f_search'    => $search,
            'f_prodi'     => $prodi,
            'f_status'    => $status,
            'f_angkatan'  => $angkatan
        ];

        return view('academic/advising/admin_index', $data);
    }

    public function assign()
    {
        $studentId = $this->request->getPost('student_id');
        $lecturerId = $this->request->getPost('lecturer_id');

        if (!$studentId || !$lecturerId) {
            return redirect()->back()->with('error', 'Mahasiswa dan Dosen Wali wajib dipilih.');
        }

        $table = $this->db->table('acad_advisor_assignments');
        $existing = $table->where('student_id', $studentId)->get()->getRow();

        if ($existing) {
            $table->where('student_id', $studentId)->update([
                'lecturer_id' => $lecturerId,
                'updated_at'  => date('Y-m-d H:i:s')
            ]);
            $msg = 'Dosen Wali berhasil diperbarui.';
        } else {
            $table->insert([
                'student_id'  => $studentId,
                'lecturer_id' => $lecturerId,
                'assigned_at' => date('Y-m-d H:i:s'),
                'created_at'  => date('Y-m-d H:i:s')
            ]);
            $msg = 'Dosen Wali berhasil ditetapkan.';
        }

        return redirect()->to('/academic/advising')->with('success', $msg);
    }

    // =========================================================================
    // AREA DOSEN: DASHBOARD & REVIEW KRS
    // =========================================================================

    private function lecturerIndex($userId)
    {
        $activeYear = $this->yearModel->where('is_active', 1)->first(); 
        $yearId = $activeYear ? $activeYear['id'] : 0; 
        
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        
        if (!$lecturer) return redirect()->to('/dashboard')->with('error', 'Data Dosen tidak ditemukan.');

        $students = $this->db->table('acad_advisor_assignments adj')
            ->select("s.*, p.name as prodi_name, 
                (SELECT COUNT(*) FROM acad_krs k WHERE k.student_id = s.id AND k.acad_year_id = {$yearId}) as krs_count,
                (SELECT approval_status FROM acad_krs k WHERE k.student_id = s.id AND k.acad_year_id = {$yearId} LIMIT 1) as krs_status
            ")
            ->join('std_students s', 's.id = adj.student_id')
            // PERBAIKAN: Dikembalikan ke s.prodi_id
            ->join('org_programs p', 'p.id = s.prodi_id', 'left') 
            ->where('adj.lecturer_id', $lecturer['id'])
            ->orderBy('s.entry_year', 'DESC')
            ->orderBy('s.nim', 'ASC')
            ->get()->getResultArray();

        // STATS DOSEN
        $stats = [
            'total_mhs'     => count($students),
            'need_approval' => 0,
            'active_mhs'    => 0
        ];

        foreach($students as $s) {
            if ($s['krs_status'] == 'Diajukan') $stats['need_approval']++;
            if ($s['status'] == 'Aktif') $stats['active_mhs']++;
        }

        $data = [
            'title'      => 'Dashboard Perwalian (PA)',
            'lecturer'   => $lecturer,
            'students'   => $students,
            'activeYear' => $activeYear,
            'stats'      => $stats
        ];

        return view('academic/advising/lecturer_index', $data);
    }

    public function krs_review($studentId)
    {
        $activeYear = $this->yearModel->where('is_active', 1)->first(); 
        if (!$activeYear) return redirect()->back()->with('error', 'Tahun akademik belum diset aktif oleh Admin.');

        $student = $this->stdModel->find($studentId);
        if (!$student) throw PageNotFoundException::forPageNotFound();
        
        $krsData = $this->db->table('acad_krs')
            ->select('acad_krs.*, s.class_name, ls.name as mk_name, ls.code as mk_code, ls.credits as sks, ls.category,
                      s.day, s.start_time, s.end_time, emp.name as lecturer_name')
            ->join('acad_schedules s', 's.id = acad_krs.schedule_id')
            ->join('learning_subjects ls', 'ls.id = s.subject_id')
            ->join('hr_employees emp', 'emp.id = s.lecturer_id', 'left')
            ->where('acad_krs.student_id', $studentId)
            ->where('acad_krs.acad_year_id', $activeYear['id'])
            ->get()->getResultArray();

        $totalSks = 0;
        $status = 'Draft';
        foreach($krsData as $k) {
            $totalSks += $k['sks'];
            $status = $k['approval_status'];
        }

        $data = [
            'title'    => 'Review KRS Mahasiswa',
            'student'  => $student,
            'krs'      => $krsData,
            'year'     => $activeYear,
            'totalSks' => $totalSks,
            'status'   => $status
        ];
        return view('academic/advising/review', $data);
    }

    public function approve_krs()
    {
        $krsIds = $this->request->getPost('krs_ids');
        $studentId = $this->request->getPost('student_id');
        $yearId = $this->request->getPost('year_id');
        $action = $this->request->getPost('action'); 

        // Jika tombol "Setujui Semua" di halaman review ditekan
        if (!$krsIds && $studentId && $yearId) {
            $status = ($action === 'reject') ? 'Draft' : 'Disetujui';
            $this->db->table('acad_krs')
                     ->where('student_id', $studentId)
                     ->where('acad_year_id', $yearId)
                     ->update(['approval_status' => $status]);
            
            $msg = ($action === 'reject') ? 'KRS dikembalikan ke Mahasiswa (Draft).' : 'Seluruh KRS semester ini disetujui.';
            return redirect()->to('/academic/advising/krs_review/'.$studentId)->with('success', $msg);
        }
        
        return redirect()->back();
    }
}