<?php 

namespace App\Controllers\Learning;

use App\Controllers\BaseController;
use App\Models\Learning\QuestionBankModel;
use App\Models\Learning\QuestionModel;
use App\Models\Learning\SubjectModel;
use App\Models\Academic\YearModel;
use App\Models\Institution\ProgramModel;
use App\Models\Institution\UniversityModel;

class BankSoal extends BaseController
{
    protected $bankModel, $qModel, $subModel, $yearModel, $progModel, $univModel;
    protected $db;

    public function __construct()
    {
        $this->bankModel = new QuestionBankModel();
        $this->qModel    = new QuestionModel();
        $this->subModel  = new SubjectModel();
        $this->yearModel = new YearModel();
        $this->progModel = new ProgramModel();
        $this->univModel = new UniversityModel();
        $this->db        = \Config\Database::connect();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        // 1. Ambil Parameter Filter URL
        $keyword  = $this->request->getGet('search');
        $semester = $this->request->getGet('semester');
        $prodi    = $this->request->getGet('prodi');

        // Logic Tabulasi
        $tab = $this->request->getGet('tab') ?? 'dashboard';
        if ($keyword || $semester || $prodi || $this->request->getGet('page_bank_soal')) {
            $tab = 'list';
        }

        // 2. Query Utama: Ambil SELURUH Mata Kuliah (SINKRON SEPERTI RPS)
        $builder = $this->subModel->select('learning_subjects.id, learning_subjects.code, learning_subjects.name, learning_subjects.semester, learning_subjects.credits, org_programs.name as prodi_name, org_programs.level as prodi_level')
                                  ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
                                  ->where('learning_subjects.deleted_at', null);

        $this->applyFilters($builder, $keyword, $semester, $prodi);

        // Eksekusi Pagination (10 baris per halaman)
        $subjects = $builder->orderBy('learning_subjects.semester', 'ASC')
                            ->orderBy('learning_subjects.code', 'ASC')
                            ->paginate(10, 'bank_soal');

        // 3. Mapping Bank Soal ke masing-masing Mata Kuliah yang Tampil
        $subjectIds = array_column($subjects, 'id');
        $banksMap = [];
        
        if (!empty($subjectIds)) {
            $banks = $this->db->table('learning_question_banks')
                              ->select('learning_question_banks.*, users.fullname as creator_name')
                              ->join('users', 'users.id = learning_question_banks.created_by', 'left')
                              ->whereIn('subject_id', $subjectIds)
                              ->where('learning_question_banks.deleted_at', null)
                              ->get()->getResultArray();
                              
            foreach ($banks as $b) {
                $banksMap[$b['subject_id']][] = $b; 
            }
        }

        // 4. Hitung Statistik Total (KPI)
        $stats = [
            'total_banks'     => $this->db->table('learning_question_banks')->where('deleted_at', null)->countAllResults(),
            'total_questions' => $this->db->table('learning_questions')->where('deleted_at', null)->countAllResults(),
            'active_banks'    => $this->db->table('learning_question_banks')->where('deleted_at', null)->where('is_active', 1)->countAllResults(),
            'total_mk'        => $this->db->table('learning_subjects')->where('deleted_at', null)->countAllResults()
        ];

        // 5. Data Chart (Grafik)
        $chartType = $this->db->table('learning_question_banks')
            ->select('type, COUNT(id) as total')
            ->where('deleted_at', null)
            ->groupBy('type')->get()->getResultArray();

        $chartSemesterQuery = $this->db->table('learning_question_banks b')
            ->select('s.semester, COUNT(b.id) as total_banks')
            ->join('learning_subjects s', 's.id = b.subject_id')
            ->where('b.deleted_at', null)
            ->where('s.deleted_at', null);
        if ($prodi) $chartSemesterQuery->where('s.prodi_id', $prodi);
        $chartSemester = $chartSemesterQuery->groupBy('s.semester')->orderBy('s.semester', 'ASC')->get()->getResultArray();

        // 6. Data Dropdown
        $allSubjects = $this->db->table('learning_subjects')->select('id, code, name')->where('deleted_at', null)->orderBy('name', 'ASC')->get()->getResultArray();
        $activeYear  = $this->yearModel->getActive();

        $data = [
            'title'         => 'Bank Soal (Master)',
            'activeTab'     => $tab,
            'subjects_list' => $subjects,
            'banks_map'     => $banksMap, 
            'pager'         => $this->subModel->pager,
            'stats'         => $stats,
            'chartType'     => $chartType,
            'chartSemester' => $chartSemester,
            'all_subjects'  => $allSubjects,
            'prodis'        => $this->progModel->orderBy('level', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'activeYear'    => $activeYear,
            'f_keyword'     => $keyword,
            'f_semester'    => $semester,
            'f_prodi'       => $prodi
        ];

        return view('learning/bank_soal/index', $data);
    }

    /**
     * Helper untuk Filter Query Builder
     */
    private function applyFilters($builder, $keyword, $semester, $prodi) {
        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('learning_subjects.name', $keyword)
                    ->orLike('learning_subjects.code', $keyword)
                    ->groupEnd();
        }
        if (!empty($semester)) {
            if ($semester === 'ganjil') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 1);
            } elseif ($semester === 'genap') {
                $builder->where('MOD(learning_subjects.semester, 2) =', 0);
            } else {
                $builder->where('learning_subjects.semester', $semester);
            }
        }
        if (!empty($prodi)) {
            $builder->where('learning_subjects.prodi_id', $prodi);
        }
    }

    /**
     * CETAK DAFTAR BANK SOAL
     */
    public function printList() {
        $keyword  = $this->request->getGet('search');
        $semester = $this->request->getGet('semester');
        $prodi    = $this->request->getGet('prodi');

        $builder = $this->subModel->select('learning_subjects.id, learning_subjects.code, learning_subjects.name, learning_subjects.semester, learning_subjects.credits, org_programs.name as prodi_name, org_programs.level as prodi_level')
                                  ->join('org_programs', 'org_programs.id = learning_subjects.prodi_id', 'left')
                                  ->where('learning_subjects.deleted_at', null);

        $this->applyFilters($builder, $keyword, $semester, $prodi);
        $subjects = $builder->orderBy('learning_subjects.semester', 'ASC')->orderBy('learning_subjects.code', 'ASC')->findAll();

        $subjectIds = array_column($subjects, 'id');
        $banksMap = [];
        if (!empty($subjectIds)) {
            $banks = $this->db->table('learning_question_banks')
                              ->select('learning_question_banks.*, users.fullname as creator_name')
                              ->join('users', 'users.id = learning_question_banks.created_by', 'left')
                              ->whereIn('subject_id', $subjectIds)
                              ->where('learning_question_banks.deleted_at', null)
                              ->get()->getResultArray();
            foreach ($banks as $b) {
                $banksMap[$b['subject_id']][] = $b; 
            }
        }

        $prodiName = 'Semua Program Studi';
        if ($prodi) {
            $pData = $this->progModel->find($prodi);
            if ($pData) $prodiName = $pData['level'] . ' - ' . $pData['name'];
        }

        $data = [
            'title'      => 'Daftar Ketersediaan Bank Soal',
            'subjects'   => $subjects,
            'banks_map'  => $banksMap,
            'university' => $this->univModel->first(),
            'filters'    => ['prodi' => $prodiName, 'semester' => $semester ?: 'Semua', 'search' => $keyword]
        ];
        
        return view('learning/bank_soal/print_list', $data);
    }

    /**
     * CETAK REKAPITULASI BANK SOAL
     */
    public function printRecap() {
        $prodi = $this->request->getGet('prodi');

        $builder = $this->db->table('learning_subjects ls')
            ->select('ls.semester, 
                      COUNT(DISTINCT ls.id) as total_mk, 
                      COUNT(b.id) as total_banks,
                      SUM(CASE WHEN b.type="UTS" OR b.type="UAS" THEN 1 ELSE 0 END) as total_ujian,
                      SUM(CASE WHEN b.type="Kuis" OR b.type="Latihan" OR b.type="Tugas" THEN 1 ELSE 0 END) as total_tugas')
            ->join('learning_question_banks b', 'b.subject_id = ls.id AND b.deleted_at IS NULL', 'left')
            ->where('ls.deleted_at', null);

        $prodiName = 'Semua Program Studi';
        if ($prodi) {
            $pData = $this->progModel->find($prodi);
            if ($pData) {
                $prodiName = $pData['level'] . ' - ' . $pData['name'];
                $builder->where('ls.prodi_id', $prodi);
            }
        }

        $data = [
            'title'      => 'Rekapitulasi Bank Soal Kurikulum',
            'recap'      => $builder->groupBy('ls.semester')->orderBy('ls.semester', 'ASC')->get()->getResultArray(),
            'university' => $this->univModel->first(),
            'filters'    => ['prodi' => $prodiName]
        ];
        
        return view('learning/bank_soal/print_recap', $data);
    }

    // ... (Semua method create, manage, saveQuestion, deleteQuestion, delete, distribute biarkan TEPAT SAMA seperti aslinya)
    public function create()
    {
        try {
            $subjectId = $this->request->getPost('subject_id');
            
            if(empty($subjectId)) {
                return redirect()->back()->with('error', 'Gagal! Anda belum memilih Mata Kuliah.');
            }

            $data = [
                'subject_id'  => $subjectId,
                'title'       => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'type'        => $this->request->getPost('type'),
                'created_by'  => session()->get('userId') ?? 1,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->table('learning_question_banks')->insert($data);
            $newId = $this->db->insertID();

            if (!$newId) return redirect()->back()->with('error', 'Gagal menyimpan ke database.');

            return redirect()->to('/learning/bank_soal/manage/' . $newId)->with('success', 'Bank Soal berhasil dibuat. Silakan tambah butir soal.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi Kesalahan Sistem: ' . $e->getMessage());
        }
    }

    public function manage($id)
    {
        $bank = $this->db->table('learning_question_banks')
                         ->select('learning_question_banks.*, ls.name as subject_name, ls.code as subject_code')
                         ->join('learning_subjects ls', 'ls.id = learning_question_banks.subject_id', 'left')
                         ->where('learning_question_banks.id', $id)
                         ->get()->getRowArray();

        if (!$bank) return redirect()->to('/learning/bank_soal')->with('error', 'Bank Soal tidak ditemukan.');

        $questions = $this->db->table('learning_questions')
                              ->where('bank_id', $id)
                              ->orderBy('created_at', 'ASC')
                              ->get()->getResultArray();

        $data = [
            'title'     => 'Kelola Soal: ' . $bank['title'],
            'bank'      => $bank,
            'questions' => $questions
        ];

        return view('learning/bank_soal/manage', $data);
    }

    public function saveQuestion($bankId)
    {
        try {
            $qType = $this->request->getPost('question_type') ?? 'PG';
            
            $data = [
                'bank_id'        => $bankId,
                'question_type'  => $qType,
                'question_text'  => $this->request->getPost('question_text'),
                'option_a'       => $qType == 'PG' ? $this->request->getPost('option_a') : null,
                'option_b'       => $qType == 'PG' ? $this->request->getPost('option_b') : null,
                'option_c'       => $qType == 'PG' ? $this->request->getPost('option_c') : null,
                'option_d'       => $qType == 'PG' ? $this->request->getPost('option_d') : null,
                'option_e'       => $qType == 'PG' ? $this->request->getPost('option_e') : null,
                'correct_answer' => $qType == 'PG' ? $this->request->getPost('correct_answer') : null,
                'essay_answer'   => $qType == 'Essay' ? $this->request->getPost('essay_answer') : null,
                'difficulty'     => $this->request->getPost('difficulty') ?? 'Medium',
                'created_at'     => date('Y-m-d H:i:s')
            ];

            $this->db->table('learning_questions')->insert($data);
            return redirect()->back()->with('success', 'Butir Soal berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan soal: ' . $e->getMessage());
        }
    }

    public function deleteQuestion($id)
    {
        $this->db->table('learning_questions')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Butir soal telah dihapus.');
    }

    public function delete($id)
    {
        $this->db->table('learning_questions')->where('bank_id', $id)->delete();
        $this->db->table('learning_question_banks')->where('id', $id)->delete();
        return redirect()->to('/learning/bank_soal')->with('success', 'Bank Soal dan seluruh isinya berhasil dihapus permanen.');
    }

    public function distribute($bankId)
    {
        $bank = $this->db->table('learning_question_banks')->where('id', $bankId)->get()->getRowArray();
        $activeYear = $this->yearModel->getActive();
        
        if (!$bank || !$activeYear) {
            return redirect()->back()->with('error', 'Data Bank Soal atau Tahun Akademik Aktif tidak valid.');
        }

        $schedules = $this->db->table('acad_schedules')
            ->select('id, subject_id, class_name')
            ->where('subject_id', $bank['subject_id'])
            ->where('acad_year_id', $activeYear['id'])
            ->where('deleted_at', null)
            ->get()->getResultArray();

        if (empty($schedules)) {
            return redirect()->back()->with('error', 'Distribusi dibatalkan: Tidak ada kelas mahasiswa yang aktif mengambil mata kuliah ini pada semester sekarang.');
        }

        $targetWeeks = [];
        $questionCount = 0;
        $titlePrefix = "";
        
        switch ($bank['type']) {
            case 'UTS':
                $targetWeeks = [8]; 
                $questionCount = 50;
                $titlePrefix = "UTS (Ujian Tengah Semester)";
                break;
            case 'UAS':
                $targetWeeks = [16]; 
                $questionCount = 100;
                $titlePrefix = "UAS (Ujian Akhir Semester)";
                break;
            case 'Kuis':
            case 'Latihan':
                $targetWeeks = array_merge(range(1, 7), range(9, 15));
                $questionCount = 10;
                $titlePrefix = "Kuis Harian / Latihan";
                break;
            case 'Tugas': 
                $targetWeeks = array_merge(range(1, 7), range(9, 15));
                $titlePrefix = "Tugas Mingguan";
                break;
        }

        $distCount = 0;

        foreach ($schedules as $sch) {
            foreach ($targetWeeks as $week) {
                
                $rps = $this->db->table('learning_rps')
                    ->where('subject_id', $sch['subject_id'])
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()->getRow();
                
                if (!$rps) continue;

                $rpsDetail = $this->db->table('learning_rps_details')
                    ->where('rps_id', $rps->id)
                    ->where('week_number', $week)
                    ->get()->getRow();
                
                if (!$rpsDetail) continue;

                if ($bank['type'] == 'Tugas') {
                    $existAssign = $this->db->table('lms_assignments')
                        ->where('schedule_id', $sch['id'])
                        ->where('rps_detail_id', $rpsDetail->id)
                        ->countAllResults();
                    
                    if ($existAssign > 0) continue; 

                    $question = $this->db->table('learning_questions')->where('bank_id', $bankId)->get()->getRowArray();
                    $taskDesc = $question ? $question['question_text'] : $bank['description'];

                    $assignData = [
                        'schedule_id'   => $sch['id'],
                        'rps_detail_id' => $rpsDetail->id,
                        'title'         => $titlePrefix . " " . $week,
                        'description'   => $taskDesc,
                        'due_date'      => date('Y-m-d 23:59:00', strtotime('+7 days')),
                        'created_at'    => date('Y-m-d H:i:s')
                    ];
                    
                    $this->db->table('lms_assignments')->insert($assignData);
                    $distCount++;
                } 
                else {
                    $existQuiz = $this->db->table('lms_quizzes')
                        ->where('schedule_id', $sch['id'])
                        ->where('rps_detail_id', $rpsDetail->id)
                        ->countAllResults();
                    
                    if ($existQuiz > 0) continue; 

                    $quizTitle = ($bank['type'] == 'Kuis') ? "Kuis Pertemuan $week" : $titlePrefix;
                    
                    $quizData = [
                        'schedule_id'        => $sch['id'],
                        'rps_detail_id'      => $rpsDetail->id,
                        'title'              => $quizTitle,
                        'description'        => "Soal diambil otomatis dari sistem: " . $bank['title'],
                        'start_time'         => date('Y-m-d 08:00:00'), 
                        'end_time'           => date('Y-m-d 23:59:00'),
                        'duration'           => ($bank['type'] == 'UAS') ? 90 : (($bank['type'] == 'UTS') ? 60 : 15),
                        'is_random_question' => 1,
                        'is_random_option'   => 1,
                        'is_active'          => 0, 
                        'created_at'         => date('Y-m-d H:i:s')
                    ];
                    $this->db->table('lms_quizzes')->insert($quizData);
                    $newQuizId = $this->db->insertID();

                    $questions = $this->db->table('learning_questions')
                        ->where('bank_id', $bankId)
                        ->orderBy('RAND()')
                        ->limit($questionCount)
                        ->get()->getResultArray();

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
                    $distCount++;
                }
            }
        }

        if ($distCount > 0) {
            return redirect()->back()->with('success', "Sukses! Soal telah didistribusikan ke $distCount ruang E-Learning mahasiswa.");
        } else {
            return redirect()->back()->with('error', 'Gagal Distribusi: Jadwal kelas belum ada, atau evaluasi/tugas ini sudah ada di E-Learning.');
        }
    }
}