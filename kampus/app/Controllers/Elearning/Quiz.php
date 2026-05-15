<?php

namespace App\Controllers\Elearning;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Quiz extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text', 'date', 'number']);
    }

    // =========================================================================
    // AREA DOSEN: MANAJEMEN PENGATURAN KUIS
    // =========================================================================

    /**
     * Menampilkan halaman kelola kuis (Hanya Settings & Monitor Nilai Mahasiswa)
     */
    public function manage($quizId)
    {
        $userId = session()->get('userId');
        $role   = session()->get('role');

        $quiz = $this->db->table('lms_quizzes q')
                         ->select('q.*, s.class_name, ls.name as subject_name')
                         ->join('acad_schedules s', 's.id = q.schedule_id')
                         ->join('learning_subjects ls', 'ls.id = s.subject_id')
                         ->where('q.id', $quizId)
                         ->get()->getRowArray();
                         
        if (!$quiz) throw PageNotFoundException::forPageNotFound("Kuis tidak ditemukan.");

        // Validasi Akses Dosen (Opsional tapi direkomendasikan)
        if ($role == 'dosen') {
            $lecturer = $this->db->table('hr_employees')->where('user_id', $userId)->get()->getRow();
            $check = $this->db->table('acad_schedules')->where('id', $quiz['schedule_id'])->where('lecturer_id', $lecturer->id ?? 0)->countAllResults();
            if ($check == 0) return redirect()->to('/elearning')->with('error', 'Akses Ditolak.');
        }

        // Ambil Daftar Pertanyaan (Read-Only)
        $questions = $this->db->table('lms_quiz_questions')
                              ->where('quiz_id', $quizId)
                              ->orderBy('id', 'ASC')
                              ->get()->getResultArray();

        // Ambil Riwayat Pengerjaan Mahasiswa
        $attempts = $this->db->table('lms_quiz_attempts a')
                             ->select('a.*, s.nim, s.name as student_name, s.photo')
                             ->join('std_students s', 's.id = a.student_id')
                             ->where('a.quiz_id', $quizId)
                             ->orderBy('a.score', 'DESC')
                             ->get()->getResultArray();

        $data = [
            'title'     => 'Kelola Kuis: ' . $quiz['title'],
            'quiz'      => $quiz,
            'questions' => $questions,
            'attempts'  => $attempts,
            'role'      => $role
        ];

        return view('elearning/quiz/manage', $data);
    }

    /**
     * Update Pengaturan Waktu & Status Publish Kuis
     */
    public function updateSettings($quizId)
    {
        $data = [
            'start_time'         => $this->request->getPost('start_time'),
            'end_time'           => $this->request->getPost('end_time'),
            'duration'           => $this->request->getPost('duration'),
            'is_random_question' => $this->request->getPost('is_random_question') ? 1 : 0,
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0,
            'updated_at'         => date('Y-m-d H:i:s')
        ];

        $this->db->table('lms_quizzes')->where('id', $quizId)->update($data);

        $msg = $data['is_active'] ? 'Pengaturan kuis disimpan dan PUBLISHED.' : 'Pengaturan kuis disimpan (DRAFT).';
        return redirect()->back()->with('success', $msg);
    }

    /*
     * CATATAN PENTING: 
     * Method create(), saveQuestion(), importFromBank(), dan deleteQuestion() DIHAPUS.
     * Dosen dilarang mengedit soal secara manual di LMS. 
     * Semua soal murni berasal dari Master Data (Classroom::syncMasterData).
     */


    // =========================================================================
    // AREA MAHASISWA: MENGERJAKAN KUIS
    // =========================================================================

    /**
     * Halaman Persiapan Sebelum Memulai Kuis
     */
    public function start($quizId)
    {
        $userId = session()->get('userId');
        $student = $this->db->table('std_students')->where('user_id', $userId)->get()->getRow();
        if (!$student) return redirect()->to('/dashboard')->with('error', 'Profil mahasiswa tidak ditemukan.');

        $quiz = $this->db->table('lms_quizzes')->where('id', $quizId)->get()->getRowArray();
        if (!$quiz) throw PageNotFoundException::forPageNotFound();

        // Validasi Mahasiswa ada di kelas ini
        $isEnrolled = $this->db->table('acad_krs')->where('schedule_id', $quiz['schedule_id'])->where('student_id', $student->id)->countAllResults();
        if ($isEnrolled == 0) return redirect()->to('/elearning')->with('error', 'Anda tidak terdaftar di kelas ini.');

        // Cek status attempt
        $attempt = $this->db->table('lms_quiz_attempts')
                            ->where('quiz_id', $quizId)
                            ->where('student_id', $student->id)
                            ->get()->getRowArray();

        // Jika sudah selesai, langsung ke halaman hasil
        if ($attempt && $attempt['status'] == 'finished') {
            return redirect()->to('/elearning/quiz/result/' . $attempt['id']);
        }
        
        // Jika sedang berlangsung, arahkan kembali ke dalam tes
        if ($attempt && $attempt['status'] == 'in_progress') {
            return redirect()->to('/elearning/quiz/attempt/' . $quizId);
        }

        $data = ['title' => 'Mulai Kuis: ' . $quiz['title'], 'quiz' => $quiz];
        return view('elearning/quiz/start', $data);
    }

    /**
     * Halaman Mengerjakan Kuis (Live Timer)
     */
    public function attempt($quizId)
    {
        $userId = session()->get('userId');
        $student = $this->db->table('std_students')->where('user_id', $userId)->get()->getRow();
        if (!$student) return redirect()->to('/dashboard');

        $quiz = $this->db->table('lms_quizzes')->where('id', $quizId)->get()->getRowArray();
        
        // Validasi Apakah Kuis Sedang Aktif / Dibuka
        $now = date('Y-m-d H:i:s');
        if ($quiz['is_active'] == 0 || $now < $quiz['start_time'] || $now > $quiz['end_time']) {
            return redirect()->to('/elearning/class/' . $quiz['schedule_id'] . '?tab=classwork')->with('error', 'Kuis belum dibuka atau masa pengerjaan telah berakhir.');
        }

        // 1. Inisialisasi Attempt
        $attempt = $this->db->table('lms_quiz_attempts')
                            ->where('quiz_id', $quizId)
                            ->where('student_id', $student->id)
                            ->get()->getRowArray();

        if (!$attempt) {
            $this->db->table('lms_quiz_attempts')->insert([
                'quiz_id'    => $quizId, 
                'student_id' => $student->id, 
                'start_time' => $now, 
                'status'     => 'in_progress'
            ]);
            $attemptId = $this->db->insertID();
            $attempt = $this->db->table('lms_quiz_attempts')->where('id', $attemptId)->get()->getRowArray();
        } elseif ($attempt['status'] == 'finished') {
            return redirect()->to('/elearning/quiz/result/' . $attempt['id']);
        }

        // 2. Kalkulasi Sisa Waktu (Timer)
        $endTimeBasedOnDuration = strtotime($attempt['start_time']) + ($quiz['duration'] * 60);
        $endTimeBasedOnQuizLimit = strtotime($quiz['end_time']);
        
        // Pilih waktu berakhir yang paling cepat (Durasi vs Batas Akhir Kuis)
        $finalEndTime = min($endTimeBasedOnDuration, $endTimeBasedOnQuizLimit);
        $remaining = $finalEndTime - time();

        if ($remaining <= 0) {
            return $this->finish($attempt['id']); // Force finish jika waktu habis
        }

        // 3. Load Soal (Terapkan Fitur Acak)
        $builder = $this->db->table('lms_quiz_questions')->where('quiz_id', $quizId);
        if ($quiz['is_random_question']) {
            $builder->orderBy('RAND()');
        } else {
            $builder->orderBy('id', 'ASC');
        }
        $questions = $builder->get()->getResultArray();
        
        // 4. Load Jawaban Sementara yang sudah diklik
        $saved = $this->db->table('lms_quiz_answers')->where('attempt_id', $attempt['id'])->get()->getResultArray();
        $answers = [];
        foreach($saved as $s) {
            $answers[$s['question_id']] = $s['selected_answer'];
        }

        $data = [
            'title'     => 'Mengerjakan: ' . $quiz['title'],
            'quiz'      => $quiz, 
            'attempt'   => $attempt, 
            'questions' => $questions, 
            'answers'   => $answers, 
            'remaining' => $remaining
        ];

        return view('elearning/quiz/attempt', $data);
    }

    /**
     * AJAX Endpoint: Menyimpan jawaban mahasiswa secara real-time
     */
    public function submitAnswer()
    {
        $attemptId = $this->request->getPost('attempt_id');
        $qId       = $this->request->getPost('question_id');
        $ans       = $this->request->getPost('answer'); // A/B/C/D/E

        $q = $this->db->table('lms_quiz_questions')->where('id', $qId)->get()->getRow();
        if (!$q) return $this->response->setJSON(['status' => 'error', 'msg' => 'Soal tidak ditemukan.']);

        // Auto-Grading (Benar/Salah)
        $isCorrect = ($q->correct_answer === $ans) ? 1 : 0;
        $points = $isCorrect ? $q->points : 0;

        $exists = $this->db->table('lms_quiz_answers')->where('attempt_id', $attemptId)->where('question_id', $qId)->countAllResults();
        
        if ($exists > 0) {
            $this->db->table('lms_quiz_answers')
                     ->where('attempt_id', $attemptId)
                     ->where('question_id', $qId)
                     ->update([
                         'selected_answer' => $ans, 
                         'is_correct'      => $isCorrect, 
                         'points_earned'   => $points
                     ]);
        } else {
            $this->db->table('lms_quiz_answers')->insert([
                'attempt_id'      => $attemptId, 
                'question_id'     => $qId, 
                'selected_answer' => $ans, 
                'is_correct'      => $isCorrect, 
                'points_earned'   => $points
            ]);
        }

        return $this->response->setJSON(['status' => 'ok']);
    }

    /**
     * Memproses Kuis Selesai & Menghitung Nilai Akhir
     */
    public function finish($attemptId)
    {
        $attempt = $this->db->table('lms_quiz_attempts')->where('id', $attemptId)->get()->getRowArray();
        if (!$attempt) return redirect()->to('/dashboard');

        // 1. Hitung Poin yang didapat
        $earned = $this->db->table('lms_quiz_answers')->selectSum('points_earned')->where('attempt_id', $attemptId)->get()->getRow()->points_earned ?? 0;
        
        // 2. Hitung Total Poin Maksimal dari Kuis Ini
        $maxPoints = $this->db->table('lms_quiz_questions')->selectSum('points')->where('quiz_id', $attempt['quiz_id'])->get()->getRow()->points ?? 1;
        
        // 3. Konversi ke Skala 100
        $finalScore = ($maxPoints > 0) ? ($earned / $maxPoints) * 100 : 0;

        // 4. Kunci Attempt
        $this->db->table('lms_quiz_attempts')->update(
            [
                'end_time' => date('Y-m-d H:i:s'), 
                'score'    => round($finalScore, 2), 
                'status'   => 'finished'
            ], 
            ['id' => $attemptId]
        );

        return redirect()->to('/elearning/quiz/result/' . $attemptId)->with('success', 'Kuis telah selesai. Jawaban Anda berhasil dikirim.');
    }

    /**
     * Menampilkan Hasil Kuis
     */
    public function result($attemptId)
    {
        $attempt = $this->db->table('lms_quiz_attempts a')
            ->select('a.*, q.title, q.schedule_id, s.class_name, ls.name as subject_name')
            ->join('lms_quizzes q', 'q.id = a.quiz_id')
            ->join('acad_schedules s', 's.id = q.schedule_id')
            ->join('learning_subjects ls', 'ls.id = s.subject_id')
            ->where('a.id', $attemptId)
            ->get()->getRowArray();
            
        if (!$attempt) throw PageNotFoundException::forPageNotFound();

        $data = [
            'title'   => 'Hasil Kuis: ' . $attempt['title'],
            'attempt' => $attempt
        ];

        return view('elearning/quiz/result', $data);
    }
}