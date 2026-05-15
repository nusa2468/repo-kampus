<?php

namespace App\Controllers\Elearning;

use App\Controllers\BaseController;
use App\Models\Academic\ScheduleModel;
use App\Models\Academic\KrsModel;
use App\Models\Student\StudentModel;
use App\Models\Employee\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Classroom extends BaseController
{
    protected $db, $schModel, $krsModel, $stdModel, $empModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->schModel = new ScheduleModel();
        $this->krsModel = new KrsModel();
        $this->stdModel = new StudentModel();
        $this->empModel = new EmployeeModel();
        helper(['text', 'date', 'form']);
    }

    public function index()
    {
        // (Kode index sama persis dengan yang sebelumnya, tidak ada perubahan)
        $userId = session()->get('userId');
        $role = session()->get('role');
        
        $classes = [];
        $identity = null;

        if ($role == 'mahasiswa') {
            $identity = $this->stdModel->where('user_id', $userId)->first();
            if ($identity) {
                $classes = $this->db->table('acad_krs k')
                    ->select('s.id as schedule_id, s.class_name, s.day, s.start_time, 
                              ls.name as subject_name, ls.code as subject_code, ls.credits,
                              emp.name as lecturer_name, emp.name_prefix, emp.name_suffix,
                              ay.name as year_name, ay.semester')
                    ->join('acad_schedules s', 's.id = k.schedule_id')
                    ->join('learning_subjects ls', 'ls.id = s.subject_id')
                    ->join('hr_employees emp', 'emp.id = s.lecturer_id', 'left')
                    ->join('acad_years ay', 'ay.id = s.acad_year_id')
                    ->where('k.student_id', $identity['id'])
                    ->where('ay.is_active', 1)
                    ->orderBy('s.day', 'ASC')
                    ->get()->getResultArray();
            }
        } elseif ($role == 'dosen') {
            $identity = $this->empModel->where('user_id', $userId)->first();
            if ($identity) {
                $classes = $this->db->table('acad_schedules s')
                    ->select('s.id as schedule_id, s.class_name, s.day, s.start_time, 
                              ls.name as subject_name, ls.code as subject_code, ls.credits,
                              ay.name as year_name, ay.semester,
                              (SELECT COUNT(*) FROM acad_krs k WHERE k.schedule_id = s.id) as student_count')
                    ->join('learning_subjects ls', 'ls.id = s.subject_id')
                    ->join('acad_years ay', 'ay.id = s.acad_year_id')
                    ->where('s.lecturer_id', $identity['id'])
                    ->where('ay.is_active', 1)
                    ->orderBy('s.day', 'ASC')
                    ->get()->getResultArray();
            }
        } else {
            $classes = $this->db->table('acad_schedules s')
                ->select('s.id as schedule_id, s.class_name, s.day, s.start_time,
                          ls.name as subject_name, ls.code as subject_code, ls.credits,
                          emp.name as lecturer_name')
                ->join('learning_subjects ls', 'ls.id = s.subject_id')
                ->join('hr_employees emp', 'emp.id = s.lecturer_id', 'left')
                ->join('acad_years ay', 'ay.id = s.acad_year_id')
                ->where('ay.is_active', 1)
                ->orderBy('s.day', 'ASC')
                ->get()->getResultArray();
        }

        $data = [
            'title'    => 'Ruang Kelas Digital (LMS)',
            'classes'  => $classes,
            'role'     => $role,
            'identity' => $identity
        ];

        return view('elearning/index', $data);
    }

    public function view($scheduleId)
    {
        $userId = session()->get('userId');
        $role = session()->get('role');

        // Validasi Akses Kelas
        $hasAccess = false;
        if (in_array($role, ['admin', 'karyawan'])) {
            $hasAccess = true;
        } elseif ($role == 'dosen') {
            $lecturer = $this->empModel->where('user_id', $userId)->first();
            $check = $this->db->table('acad_schedules')->where('id', $scheduleId)->where('lecturer_id', $lecturer['id'] ?? 0)->countAllResults();
            if ($check > 0) $hasAccess = true;
        } elseif ($role == 'mahasiswa') {
            $student = $this->stdModel->where('user_id', $userId)->first();
            $check = $this->db->table('acad_krs')->where('schedule_id', $scheduleId)->where('student_id', $student['id'] ?? 0)->countAllResults();
            if ($check > 0) $hasAccess = true;
        }

        if (!$hasAccess) return redirect()->to('/elearning')->with('error', 'Akses ditolak. Anda tidak terdaftar di kelas ini.');

        // Ambil Profil Kelas
        $class = $this->db->table('acad_schedules s')
            ->select('s.*, ls.name as subject_name, ls.code as subject_code, ls.description, 
                      emp.name as lecturer_name, emp.photo as lecturer_photo, emp.email_campus as lecturer_email,
                      ay.name as year_name, ay.semester')
            ->join('learning_subjects ls', 'ls.id = s.subject_id')
            ->join('hr_employees emp', 'emp.id = s.lecturer_id', 'left')
            ->join('acad_years ay', 'ay.id = s.acad_year_id')
            ->where('s.id', $scheduleId)
            ->get()->getRowArray();

        if (!$class) throw PageNotFoundException::forPageNotFound();

        // Ambil Master RPS & Modul Bahan Ajar
        $rps = $this->db->table('learning_rps')
            ->where('subject_id', $class['subject_id'])
            ->where('status', 'published')
            ->orderBy('id', 'DESC')
            ->get()->getRowArray();
        
        $meetings = [];
        if ($rps) {
            $meetings = $this->db->table('learning_rps_details')
                ->where('rps_id', $rps['id'])
                ->orderBy('week_number', 'ASC')
                ->get()->getResultArray();
        }

        // Ambil Posts (Stream)
        $posts = $this->db->table('lms_posts p')
            ->select('p.*, u.fullname, r.name as role_name')
            ->join('users u', 'u.id = p.user_id')
            ->join('roles r', 'r.id = u.role_id')
            ->where('p.schedule_id', $scheduleId)
            ->orderBy('p.created_at', 'DESC')
            ->get()->getResultArray();

        // Ambil Assignments (RPS & Manual/LSP)
        $assignments = $this->db->table('lms_assignments')
            ->where('schedule_id', $scheduleId)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();
        
        $assignmentsMap = [];
        $manualAssignments = []; // Untuk Tugas Non-RPS (LSP/Pelatihan)
        foreach($assignments as $a) {
            if (!empty($a['rps_detail_id'])) {
                $assignmentsMap[$a['rps_detail_id']][] = $a;
            } else {
                $manualAssignments[] = $a;
            }
        }

        // Ambil Quizzes (RPS & Manual/LSP)
        $quizzes = $this->db->table('lms_quizzes')
            ->where('schedule_id', $scheduleId)
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        $quizzesMap = [];
        $manualQuizzes = []; // Untuk Kuis Non-RPS (LSP/Pelatihan)
        foreach($quizzes as $q) {
            if (!empty($q['rps_detail_id'])) {
                $quizzesMap[$q['rps_detail_id']][] = $q;
            } else {
                $manualQuizzes[] = $q;
            }
        }

        // Ambil Material Manual (LSP/Pengayaan)
        $manualMaterials = $this->db->table('lms_posts')
            ->where('schedule_id', $scheduleId)
            ->where('type', 'material')
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();

        // Ambil Daftar Mahasiswa
        $students = $this->db->table('acad_krs k')
            ->select('s.id, s.nim, s.name, s.photo, s.email')
            ->join('std_students s', 's.id = k.student_id')
            ->where('k.schedule_id', $scheduleId)
            ->orderBy('s.name', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'             => $class['subject_name'] . ' - LMS',
            'class'             => $class,
            'rps'               => $rps,
            'meetings'          => $meetings,
            'posts'             => $posts,
            'assignmentsMap'    => $assignmentsMap,
            'quizzesMap'        => $quizzesMap, 
            'manualAssignments' => $manualAssignments, // Dikirim ke view
            'manualQuizzes'     => $manualQuizzes,     // Dikirim ke view
            'manualMaterials'   => $manualMaterials,   // Dikirim ke view
            'students'          => $students,
            'tab'               => $this->request->getGet('tab') ?? 'stream'
        ];

        return view('elearning/class_view', $data);
    }

    // =========================================================================
    // FITUR INTERAKSI: STREAM
    // =========================================================================
    
    public function postStream($scheduleId) {
        $userId = session()->get('userId');
        $content = $this->request->getPost('content');
        $type    = $this->request->getPost('type') ?? 'announcement';
        $link    = $this->request->getPost('link_url');

        if (empty($content) && empty($link) && empty($_FILES['file_material']['name'])) {
            return redirect()->back()->with('error', 'Konten tidak boleh kosong.');
        }

        // Susun HTML untuk Link
        if (!empty($link)) {
            $content .= '<div class="mt-4 p-3 bg-blue-50 border border-blue-100 rounded-xl"><i class="fas fa-link text-blue-500 mr-2"></i> <a href="' . esc($link) . '" target="_blank" class="text-blue-600 font-bold hover:underline">Lihat Tautan Pendukung</a></div>';
        }

        // Tangani Upload File Manual (Jika ada)
        $file = $this->request->getFile('file_material');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            if (!is_dir('uploads/materials')) mkdir('uploads/materials', 0777, true);
            $file->move('uploads/materials', $newName);
            
            $fileUrl = base_url('uploads/materials/' . $newName);
            $content .= '<div class="mt-4 p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3"><div class="w-8 h-8 rounded bg-emerald-200 text-emerald-700 flex items-center justify-center"><i class="fas fa-file-download"></i></div><a href="' . $fileUrl . '" target="_blank" class="text-emerald-700 font-bold hover:underline">Download Lampiran Materi</a></div>';
            $type = 'material'; // Otomatis ubah tipe jadi material jika ada file
        }

        $this->db->table('lms_posts')->insert([
            'schedule_id' => $scheduleId,
            'user_id'     => $userId,
            'content'     => $content,
            'type'        => $type,
            'created_at'  => date('Y-m-d H:i:s')
        ]);
        
        $tab = ($type == 'material') ? 'classwork' : 'stream';
        return redirect()->to('/elearning/class/' . $scheduleId . '?tab=' . $tab)->with('success', 'Berhasil diposting.');
    }

    public function deletePost($postId) {
        $this->db->table('lms_posts')->delete(['id' => $postId]);
        return redirect()->back()->with('success', 'Posting telah dihapus.');
    }

    // =========================================================================
    // FITUR MANUAL (LSP / PELATIHAN / NON-RPS) - "HYBRID MODE"
    // =========================================================================

    public function createAssignment($scheduleId) {
        $this->db->table('lms_assignments')->insert([
            'schedule_id'   => $scheduleId,
            'rps_detail_id' => null, // DIBIARKAN NULL (Tanda ini tugas manual/LSP)
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'due_date'      => $this->request->getPost('due_date'),
            'max_score'     => $this->request->getPost('max_score') ?? 100,
            'created_at'    => date('Y-m-d H:i:s')
        ]);
        return redirect()->to(base_url("elearning/class/$scheduleId?tab=classwork"))->with('success', 'Tugas Pelatihan/Mandiri berhasil dibuat.');
    }

    public function createQuiz($scheduleId) {
        $this->db->table('lms_quizzes')->insert([
            'schedule_id'        => $scheduleId,
            'rps_detail_id'      => null, // DIBIARKAN NULL (Tanda ini kuis manual/LSP)
            'title'              => $this->request->getPost('title'),
            'description'        => $this->request->getPost('description'),
            'start_time'         => $this->request->getPost('start_time'),
            'end_time'           => $this->request->getPost('end_time'),
            'duration'           => $this->request->getPost('duration'),
            'is_random_question' => $this->request->getPost('is_random_question') ? 1 : 0,
            'is_random_option'   => $this->request->getPost('is_random_option') ? 1 : 0,
            'is_active'          => 1, // Kuis manual langsung aktif (bisa diubah nanti)
            'created_at'         => date('Y-m-d H:i:s')
        ]);
        $quizId = $this->db->insertID();
        
        // Arahkan ke halaman manage quiz agar Dosen bisa import soal dari Bank Soal
        return redirect()->to(base_url("elearning/quiz/manage/$quizId"))->with('success', 'Kuis Pelatihan dibuat. Silakan Impor soal dari Bank Soal.');
    }

    // =========================================================================
    // FITUR SINKRONISASI CERDAS (RPS MODE)
    // =========================================================================
    
    public function syncMasterData($scheduleId)
    {
        $role = session()->get('role');
        if (!in_array($role, ['dosen', 'admin', 'karyawan'])) return redirect()->back()->with('error', 'Akses ditolak.');

        $class = $this->db->table('acad_schedules')->where('id', $scheduleId)->get()->getRowArray();
        if (!$class) return redirect()->back()->with('error', 'Kelas tidak ditemukan.');

        // Ambil Semua Master Bank Soal yang terkait dengan Mata Kuliah Kelas ini
        $banks = $this->db->table('learning_question_banks')
            ->where('subject_id', $class['subject_id'])
            ->where('is_active', 1)
            ->where('rps_detail_id IS NOT NULL') // Hanya sinkron yang berasal dari RPS
            ->get()->getResultArray();

        if (empty($banks)) {
            return redirect()->back()->with('error', 'Belum ada Evaluasi Akademik (RPS) untuk Mata Kuliah ini.');
        }

        $syncedCount = 0;

        foreach ($banks as $bank) {
            $rpsDetailId = $bank['rps_detail_id'];
            
            // SKENARIO A: TUGAS ESAI
            if ($bank['type'] == 'Tugas') {
                $check = $this->db->table('lms_assignments')->where('schedule_id', $scheduleId)->where('rps_detail_id', $rpsDetailId)->countAllResults();
                if ($check == 0) {
                    $question = $this->db->table('learning_questions')->where('bank_id', $bank['id'])->get()->getRowArray();
                    $this->db->table('lms_assignments')->insert([
                        'schedule_id'   => $scheduleId,
                        'rps_detail_id' => $rpsDetailId,
                        'title'         => $bank['title'],
                        'description'   => $question ? $question['question_text'] : $bank['description'],
                        'due_date'      => date('Y-m-d 23:59:00', strtotime('+7 days')),
                        'created_at'    => date('Y-m-d H:i:s')
                    ]);
                    $syncedCount++;
                }
            } 
            // SKENARIO B: KUIS PILIHAN GANDA
            else {
                $check = $this->db->table('lms_quizzes')->where('schedule_id', $scheduleId)->where('rps_detail_id', $rpsDetailId)->countAllResults();
                if ($check == 0) {
                    $this->db->table('lms_quizzes')->insert([
                        'schedule_id'        => $scheduleId,
                        'rps_detail_id'      => $rpsDetailId,
                        'title'              => $bank['title'],
                        'description'        => $bank['description'],
                        'start_time'         => date('Y-m-d 08:00:00'), 
                        'end_time'           => date('Y-m-d 23:59:00'),
                        'duration'           => ($bank['type'] == 'UAS') ? 90 : (($bank['type'] == 'UTS') ? 60 : 15),
                        'is_random_question' => 1,
                        'is_active'          => 0, // Dosen tetap butuh menekan tombol "Publish Kuis" nanti
                        'created_at'         => date('Y-m-d H:i:s')
                    ]);
                    $newQuizId = $this->db->insertID();

                    $questions = $this->db->table('learning_questions')->where('bank_id', $bank['id'])->get()->getResultArray();
                    if (!empty($questions)) {
                        $lmsQuestions = [];
                        foreach ($questions as $q) {
                            $lmsQuestions[] = [
                                'quiz_id'        => $newQuizId,
                                'question_text'  => $q['question_text'],
                                'option_a'       => $q['option_a'],
                                'option_b'       => $q['option_b'],
                                'option_c'       => $q['option_c'],
                                'option_d'       => $q['option_d'],
                                'option_e'       => $q['option_e'],
                                'correct_answer' => $q['correct_answer'],
                                'points'         => 10,
                                'created_at'     => date('Y-m-d H:i:s')
                            ];
                        }
                        $this->db->table('lms_quiz_questions')->insertBatch($lmsQuestions);
                    }
                    $syncedCount++;
                }
            }
        }

        if ($syncedCount > 0) {
            return redirect()->back()->with('success', "Sukses! $syncedCount Tugas & Kuis ditarik dari Master Kurikulum.");
        } else {
            return redirect()->back()->with('success', "Seluruh data kelas sudah Up-to-Date dengan Master RPS.");
        }
    }
}