<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run()
    {
        // 1. Ambil Data Pendukung (Jadwal & RPS)
        // Cari jadwal mata kuliah (utamakan MGT-201 Manajemen Pemasaran)
        $schedule = $this->db->table('acad_schedules')
            ->select('acad_schedules.id, acad_schedules.subject_id')
            ->join('learning_subjects', 'learning_subjects.id = acad_schedules.subject_id')
            ->like('learning_subjects.code', 'MGT') 
            ->get()->getRow();

        if (!$schedule) {
            // Fallback: Ambil jadwal apapun yang tersedia
            $schedule = $this->db->table('acad_schedules')->get()->getRow();
        }

        if ($schedule) {
            // Cari RPS Detail (Pertemuan ke-3) yang sesuai dengan mata kuliah di jadwal
            $rpsDetail = $this->db->table('learning_rps_details')
                ->select('learning_rps_details.id')
                ->join('learning_rps', 'learning_rps.id = learning_rps_details.rps_id')
                ->where('learning_rps.subject_id', $schedule->subject_id)
                ->where('learning_rps_details.week_number', 3)
                ->get()->getRow();
            
            // Fallback: Ambil sembarang detail RPS jika tidak ketemu yang spesifik
            if (!$rpsDetail) {
                 $rpsDetail = $this->db->table('learning_rps_details')->limit(1)->get()->getRow();
            }
            
            $rpsDetailId = $rpsDetail ? $rpsDetail->id : null;

            // 2. Buat Header Kuis
            // Cek duplikasi agar tidak double saat seed ulang
            $existQuiz = $this->db->table('lms_quizzes')
                ->where('schedule_id', $schedule->id)
                ->where('title', 'Kuis 1: Konsep Dasar Pemasaran')
                ->get()->getRow();

            $quizId = null;

            if (!$existQuiz) {
                $this->db->table('lms_quizzes')->insert([
                    'schedule_id'        => $schedule->id,
                    'rps_detail_id'      => $rpsDetailId,
                    'title'              => 'Kuis 1: Konsep Dasar Pemasaran',
                    'description'        => 'Kuis pilihan ganda untuk menguji pemahaman materi pertemuan 1-3. Kerjakan dengan jujur.',
                    'start_time'         => date('Y-m-d H:i:s'),
                    'end_time'           => date('Y-m-d H:i:s', strtotime('+7 days')),
                    'duration'           => 30, // 30 Menit
                    'is_random_question' => 1,
                    'is_random_option'   => 1,
                    'is_active'          => 1,
                    'created_at'         => date('Y-m-d H:i:s')
                ]);
                $quizId = $this->db->insertID();
            } else {
                $quizId = $existQuiz->id;
            }

            // 3. Buat Soal (Jika kuis belum memiliki soal)
            $countQ = $this->db->table('lms_quiz_questions')->where('quiz_id', $quizId)->countAllResults();
            
            if ($countQ == 0) {
                $questions = [
                    [
                        'quiz_id'       => $quizId,
                        'question_text' => 'Apa tujuan utama dari pemasaran dalam bisnis modern?',
                        'option_a'      => 'Meningkatkan kapasitas produksi pabrik',
                        'option_b'      => 'Memenuhi kebutuhan dan keinginan konsumen secara menguntungkan',
                        'option_c'      => 'Mencari karyawan baru yang kompeten',
                        'option_d'      => 'Membuat laporan keuangan tahunan',
                        'option_e'      => 'Menghindari pembayaran pajak',
                        'correct_answer'=> 'B',
                        'points'        => 20,
                        'created_at'    => date('Y-m-d H:i:s')
                    ],
                    [
                        'quiz_id'       => $quizId,
                        'question_text' => 'Elemen Bauran Pemasaran (Marketing Mix) klasik terdiri dari 4P, kecuali...',
                        'option_a'      => 'Product (Produk)',
                        'option_b'      => 'Price (Harga)',
                        'option_c'      => 'Place (Tempat/Distribusi)',
                        'option_d'      => 'Process (Proses)', // Process masuk 7P Jasa
                        'option_e'      => 'Promotion (Promosi)',
                        'correct_answer'=> 'D',
                        'points'        => 20,
                        'created_at'    => date('Y-m-d H:i:s')
                    ],
                    [
                        'quiz_id'       => $quizId,
                        'question_text' => 'Segmentasi pasar berdasarkan wilayah geografis (negara, kota, iklim) disebut segmentasi...',
                        'option_a'      => 'Demografis',
                        'option_b'      => 'Geografis',
                        'option_c'      => 'Psikografis',
                        'option_d'      => 'Perilaku',
                        'option_e'      => 'Teknografis',
                        'correct_answer'=> 'B',
                        'points'        => 20,
                        'created_at'    => date('Y-m-d H:i:s')
                    ],
                    [
                        'quiz_id'       => $quizId,
                        'question_text' => 'Analisis SWOT digunakan untuk mengevaluasi lingkungan bisnis. Huruf "T" dalam SWOT singkatan dari...',
                        'option_a'      => 'Time (Waktu)',
                        'option_b'      => 'Target (Target)',
                        'option_c'      => 'Technology (Teknologi)',
                        'option_d'      => 'Threats (Ancaman)',
                        'option_e'      => 'Team (Tim)',
                        'correct_answer'=> 'D',
                        'points'        => 20,
                        'created_at'    => date('Y-m-d H:i:s')
                    ],
                    [
                        'quiz_id'       => $quizId,
                        'question_text' => 'Strategi penetapan harga tinggi di awal peluncuran produk baru disebut...',
                        'option_a'      => 'Penetration Pricing',
                        'option_b'      => 'Bundle Pricing',
                        'option_c'      => 'Skimming Pricing',
                        'option_d'      => 'Cost-Plus Pricing',
                        'option_e'      => 'Psychological Pricing',
                        'correct_answer'=> 'C',
                        'points'        => 20,
                        'created_at'    => date('Y-m-d H:i:s')
                    ]
                ];
                
                $this->db->table('lms_quiz_questions')->insertBatch($questions);
            }

            // 4. Simulasi Mahasiswa Mengerjakan (Attempt)
            // Ambil Mahasiswa Budi
            $student = $this->db->table('std_students')->where('nim', '202361201001')->get()->getRow();
            
            if ($student) {
                // Cek apakah sudah ada attempt
                $existAttempt = $this->db->table('lms_quiz_attempts')
                    ->where('quiz_id', $quizId)
                    ->where('student_id', $student->id)
                    ->get()->getRow();

                if (!$existAttempt) {
                    // Buat Attempt (Status: Finished)
                    $this->db->table('lms_quiz_attempts')->insert([
                        'quiz_id'     => $quizId,
                        'student_id'  => $student->id,
                        'start_at'    => date('Y-m-d H:i:s', strtotime('-1 hour')),
                        'finish_at'   => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                        'total_score' => 80.00, // Simulasi nilai (Salah 1)
                        'status'      => 'finished'
                    ]);
                    $attemptId = $this->db->insertID();

                    // Simpan Jawaban Dummy untuk Review
                    $qs = $this->db->table('lms_quiz_questions')->where('quiz_id', $quizId)->get()->getResult();
                    
                    if (!empty($qs)) {
                        $answers = [];
                        $idx = 0;
                        foreach($qs as $q) {
                            // Simulasi: Soal terakhir salah jawab
                            $isCorrect = ($idx < 4); 
                            $ans = $isCorrect ? $q->correct_answer : ($q->correct_answer == 'A' ? 'B' : 'A'); 
                            
                            $answers[] = [
                                'attempt_id'   => $attemptId,
                                'question_id'  => $q->id,
                                'answer'       => $ans,
                                'is_correct'   => $isCorrect ? 1 : 0,
                                'score_earned' => $isCorrect ? $q->points : 0
                            ];
                            $idx++;
                        }
                        $this->db->table('lms_quiz_answers')->insertBatch($answers);
                    }
                }
            }
        }
    }
}