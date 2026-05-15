<?php 

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\GraduationModel;
use App\Models\Student\StudentModel;
use App\Models\Academic\KrsModel;
use App\Models\Academic\YearModel;
use App\Models\Institution\ProgramModel;
use App\Models\Employee\EmployeeModel; // Tambahkan Model Dosen

class Graduation extends BaseController
{
    protected $gradModel, $stdModel, $krsModel, $yearModel, $prodiModel, $empModel, $db;

    public function __construct()
    {
        $this->gradModel  = new GraduationModel();
        $this->stdModel   = new StudentModel();
        $this->krsModel   = new KrsModel();
        $this->yearModel  = new YearModel();
        $this->prodiModel = new ProgramModel();
        $this->empModel   = new EmployeeModel(); // Inisialisasi
        $this->db         = \Config\Database::connect();
        helper(['form', 'url', 'text', 'number']);
    }

    /**
     * Dashboard Kelulusan
     */
    public function index()
    {
        $role = session()->get('role');
        $userId = session()->get('userId');
        
        $previewStudentId = $this->request->getGet('student_id');
        
        // Kondisi Tampilan Detail Mahasiswa (Preview)
        $isStudentView = ($role == 'mahasiswa') || ($previewStudentId && in_array($role, ['admin', 'dosen', 'karyawan']));

        if ($isStudentView) {
            // --- TAMPILAN DETAIL MAHASISWA ---
            if ($role == 'mahasiswa') {
                $student = $this->stdModel->where('user_id', $userId)->first();
            } else {
                $student = $this->stdModel->find($previewStudentId);
            }

            if(!$student) {
                return redirect()->to($role == 'mahasiswa' ? '/dashboard' : '/academic/graduation')->with('error', 'Data mahasiswa tidak ditemukan.');
            }

            $graduation = $this->gradModel->where('student_id', $student['id'])->first();
            $transcript = $this->calculateTranscript($student['id']);

            $data = [
                'title'       => 'Status Kelulusan',
                'student'     => $student,
                'graduation'  => $graduation,
                'transcript'  => $transcript,
                'is_eligible' => ($transcript['total_sks'] >= 144),
                'isAdmin'     => ($role != 'mahasiswa')
            ];
            return view('academic/graduation/student_view', $data);

        } elseif ($role == 'dosen') {
            // --- TAMPILAN KHUSUS DOSEN (BARU) ---
            return $this->lecturerIndex($userId);

        } else {
            // --- TAMPILAN DAFTAR WISUDAWAN (ADMIN) ---
            
            // 1. Ambil Parameter Filter
            $keyword = $this->request->getGet('search');
            $prodiId = $this->request->getGet('prodi');
            $year    = $this->request->getGet('year');

            // 2. Query Builder
            $builder = $this->gradModel->getGraduates($prodiId);

            // 3. Terapkan Pencarian & Filter
            if ($keyword) {
                $builder->groupStart()
                        ->like('s.name', $keyword)
                        ->orLike('s.nim', $keyword)
                        ->orLike('acad_graduations.diploma_number', $keyword)
                        ->groupEnd();
            }

            if ($year) {
                $builder->where('YEAR(acad_graduations.yudisium_date)', $year);
            }

            // 4. Data Pendukung
            $activeYear = $this->yearModel->getActive();
            $prodis = $this->prodiModel->orderBy('name', 'ASC')->findAll();
            
            $yearsList = $this->db->table('acad_graduations')
                ->select('YEAR(yudisium_date) as year')
                ->distinct()
                ->orderBy('year', 'DESC')
                ->get()->getResultArray();

            $data = [
                'title'       => 'Data Wisudawan',
                'graduates'   => $builder->paginate(10, 'graduates'),
                'pager'       => $this->gradModel->pager,
                'activeYear'  => $activeYear,
                'prodis'      => $prodis,
                'yearsList'   => array_column($yearsList, 'year'),
                'f_keyword'   => $keyword,
                'f_prodi'     => $prodiId,
                'f_year'      => $year,
                'currentPage' => $this->gradModel->pager->getCurrentPage('graduates'),
                'perPage'     => $this->gradModel->pager->getPerPage('graduates'),
            ];
            return view('academic/graduation/index', $data);
        }
    }

    /**
     * Logika Dashboard Dosen (Monitoring Wisuda Bimbingan)
     */
    private function lecturerIndex($userId)
    {
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        if (!$lecturer) return redirect()->to('/dashboard')->with('error', 'Data Dosen tidak ditemukan.');

        // Ambil Data Wisudawan yang dibimbing oleh Dosen ini (via acad_advisor_assignments)
        $graduates = $this->gradModel->select('acad_graduations.*, s.name as student_name, s.nim, p.name as prodi_name, s.photo')
            ->join('std_students s', 's.id = acad_graduations.student_id')
            ->join('org_programs p', 'p.id = s.prodi_id')
            ->join('acad_advisor_assignments aaa', 'aaa.student_id = s.id')
            ->where('aaa.lecturer_id', $lecturer['id'])
            ->orderBy('acad_graduations.graduation_date', 'DESC')
            ->findAll();

        $data = [
            'title'     => 'Info Wisuda Bimbingan',
            'lecturer'  => $lecturer,
            'graduates' => $graduates
        ];

        return view('academic/graduation/lecturer_view', $data);
    }

    // ... (Method process, calculateTranscript TETAP SAMA) ...
    public function process($studentId)
    {
        $transcript = $this->calculateTranscript($studentId);
        $gpa = $transcript['gpa'];
        $predicate = 'Memuaskan';
        if ($gpa >= 3.51) $predicate = 'Cum Laude';
        elseif ($gpa >= 3.01) $predicate = 'Sangat Memuaskan';

        $student = $this->stdModel->find($studentId);
        $exists = $this->gradModel->where('student_id', $studentId)->first();
        
        if($exists) return redirect()->back()->with('error', 'Mahasiswa ini sudah terdaftar yudisium.');

        $this->gradModel->save([
            'student_id' => $studentId, 'prodi_id' => $student['prodi_id'], 'yudisium_date' => date('Y-m-d'),
            'total_credits' => $transcript['total_sks'], 'gpa' => $gpa, 'predicate' => $predicate
        ]);

        $this->stdModel->update($studentId, ['status' => 'Lulus']);
        return redirect()->back()->with('success', 'Mahasiswa berhasil di-Yudisium.');
    }

    private function calculateTranscript($studentId)
    {
        $grades = $this->db->table('acad_krs k')
            ->select('ls.credits, k.grade_point')
            ->join('acad_schedules s', 's.id = k.schedule_id')
            ->join('learning_subjects ls', 'ls.id = s.subject_id')
            ->where('k.student_id', $studentId)->where('k.is_published', 1)->where('k.grade_point IS NOT NULL')
            ->get()->getResultArray();

        $totalSks = 0;
        $totalBobot = 0;
        foreach ($grades as $g) {
            $totalSks += $g['credits'];
            $totalBobot += ($g['credits'] * $g['grade_point']);
        }
        $gpa = $totalSks > 0 ? number_format($totalBobot / $totalSks, 2) : 0.00;
        return ['total_sks' => $totalSks, 'gpa' => $gpa];
    }
}