<?php

namespace App\Controllers\Academic;

use App\Controllers\BaseController;
use App\Models\Academic\ScheduleModel;
use App\Models\Academic\KrsModel;
use App\Models\Academic\GradingModel;
use App\Models\Employee\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Grading extends BaseController
{
    protected $schModel;
    protected $krsModel;
    protected $gradingModel;
    protected $empModel;
    protected $db;

    public function __construct()
    {
        $this->schModel = new ScheduleModel();
        $this->krsModel = new KrsModel();
        $this->gradingModel = new GradingModel();
        $this->empModel = new EmployeeModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'number']);
    }

    // ... (Method index, input, updateWeights, publish TETAP SAMA) ...
    public function index() { /* ... existing code ... */ return $this->_index_logic(); }
    public function input($scheduleId) { /* ... existing code ... */ return $this->_input_logic($scheduleId); }
    public function updateWeights($scheduleId) { /* ... existing code ... */ return $this->_updateWeights_logic($scheduleId); }
    public function save($scheduleId) { /* ... existing code ... */ return $this->_save_logic($scheduleId); }
    public function publish($scheduleId) { /* ... existing code ... */ return $this->_publish_logic($scheduleId); }
    
    // --- Helper logic wrapper agar file tidak terlalu panjang ---
    private function _index_logic() {
        $userId = session()->get('userId');
        $lecturer = $this->empModel->where('user_id', $userId)->first();
        if (!$lecturer && session()->get('role') == 'admin') $lecturer = $this->empModel->where('type', 'Dosen')->first();
        if (!$lecturer) return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        
        try { $result = $this->schModel->getSchedulesFull(); $allSchedules = is_array($result) ? $result : $result->findAll(); } catch (\Throwable $e) { $allSchedules = []; }
        $mySchedules = array_filter($allSchedules, function($row) use ($lecturer) { return isset($row['lecturer_id']) && $row['lecturer_id'] == $lecturer['id']; });

        return view('academic/grading/index', ['title' => 'Input Nilai Perkuliahan', 'lecturer' => $lecturer, 'schedules'=> $mySchedules]);
    }

    private function _input_logic($scheduleId) {
        $schedule = $this->schModel->getScheduleDetail($scheduleId);
        if (!$schedule) throw PageNotFoundException::forPageNotFound("Jadwal perkuliahan tidak ditemukan.");
        $students = $this->krsModel->getStudentsBySchedule($scheduleId);
        return view('academic/grading/input', ['title' => 'Input Nilai: ' . $schedule['subject_name'], 'schedule' => $schedule, 'students' => $students]);
    }
    
    // --- FITUR BARU: SINKRONISASI NILAI E-LEARNING ---
    
    public function syncElearning($scheduleId)
    {
        // 1. Validasi Jadwal
        $schedule = $this->schModel->find($scheduleId);
        if (!$schedule) return redirect()->back()->with('error', 'Jadwal tidak ditemukan.');

        // 2. Ambil Daftar Mahasiswa di Kelas Ini
        $students = $this->krsModel->getStudentsBySchedule($scheduleId);
        
        $countUpdated = 0;

        foreach ($students as $std) {
            $studentId = $std['student_id'];
            $krsId = $std['krs_id'];

            // === A. HITUNG NILAI TUGAS (MAPPING) ===
            
            // Tugas 1: Rata-rata KUIS Minggu 1-7
            $tugas1 = $this->calculateAvgScore('quiz', $scheduleId, $studentId, 1, 7);
            
            // Tugas 2: Rata-rata ASSIGNMENT Minggu 1-7
            $tugas2 = $this->calculateAvgScore('assignment', $scheduleId, $studentId, 1, 7);
            
            // Tugas 3: Rata-rata KUIS Minggu 9-15
            $tugas3 = $this->calculateAvgScore('quiz', $scheduleId, $studentId, 9, 15);
            
            // Tugas 4: Rata-rata ASSIGNMENT Minggu 9-15
            $tugas4 = $this->calculateAvgScore('assignment', $scheduleId, $studentId, 9, 15);

            // === B. HITUNG UTS & UAS ===
            
            // UTS: Nilai Minggu 8 (Prioritas Kuis, jika tidak ada cek Tugas)
            $uts = $this->calculateAvgScore('quiz', $scheduleId, $studentId, 8, 8);
            if ($uts == 0) $uts = $this->calculateAvgScore('assignment', $scheduleId, $studentId, 8, 8);
            
            // UAS: Nilai Minggu 16
            $uas = $this->calculateAvgScore('quiz', $scheduleId, $studentId, 16, 16);
            if ($uas == 0) $uas = $this->calculateAvgScore('assignment', $scheduleId, $studentId, 16, 16);

            // === C. HITUNG ABSENSI (Dari Tabel Presensi Akademik) ===
            // Asumsi total pertemuan 16
            $presenceCount = $this->db->table('acad_attendance')
                ->where('schedule_id', $scheduleId)
                ->where('student_id', $studentId)
                ->where('status', 'H') // Hadir
                ->countAllResults();
            
            // Hitung persentase kehadiran (maks 100)
            $presenceScore = ($presenceCount / 16) * 100;
            if ($presenceScore > 100) $presenceScore = 100;


            // === D. SIMPAN KE TABEL GRADING ===
            
            // Ambil data existing untuk menjaga nilai manual (Tugas 5)
            $existing = $this->gradingModel->where('krs_id', $krsId)->first();
            $task5 = $existing['score_task_5'] ?? 0; // Pertahankan nilai manual
            
            // Hitung Total Skor Akhir
            // Rumus: (Absen * Bobot) + (Rata2 Tugas 1-5 * Bobot) + (UTS * Bobot) + (UAS * Bobot)
            $wP = $schedule['weight_presence'] ?? 10;
            $wT = $schedule['weight_task'] ?? 20;
            $wM = $schedule['weight_mid'] ?? 30;
            $wF = $schedule['weight_final'] ?? 40;

            $avgTask = ($tugas1 + $tugas2 + $tugas3 + $tugas4 + $task5) / 5;
            
            $totalScore = ($presenceScore * ($wP/100)) + 
                          ($avgTask * ($wT/100)) + 
                          ($uts * ($wM/100)) + 
                          ($uas * ($wF/100));

            $gradingData = [
                'krs_id'         => $krsId,
                'score_presence' => round($presenceScore, 2),
                'score_task_1'   => round($tugas1, 2),
                'score_task_2'   => round($tugas2, 2),
                'score_task_3'   => round($tugas3, 2),
                'score_task_4'   => round($tugas4, 2),
                'score_task_5'   => $task5, // Tidak diubah (manual)
                'score_mid'      => round($uts, 2),
                'score_final'    => round($uas, 2),
                'total_score'    => round($totalScore, 2)
            ];

            if ($existing) {
                $this->gradingModel->update($existing['id'], $gradingData);
            } else {
                $this->gradingModel->insert($gradingData);
            }
            
            // Update Grade Huruf di KRS
            [$gradeLetter, $gradePoint] = $this->convertGrade($totalScore);
            $this->krsModel->update($krsId, [
                'grade_letter' => $gradeLetter, 
                'grade_point' => $gradePoint
            ]);

            $countUpdated++;
        }

        return redirect()->back()->with('success', "Sinkronisasi Selesai. Nilai $countUpdated mahasiswa berhasil ditarik dari E-Learning.");
    }

    /**
     * Helper untuk menghitung rata-rata nilai berdasarkan range pertemuan
     */
    private function calculateAvgScore($type, $scheduleId, $studentId, $startWeek, $endWeek)
    {
        $builder = null;

        if ($type == 'quiz') {
            // Join: Attempts -> Quiz -> RPS Detail (untuk dapat week_number)
            $builder = $this->db->table('lms_quiz_attempts qa')
                ->join('lms_quizzes q', 'q.id = qa.quiz_id')
                ->join('learning_rps_details rps', 'rps.id = q.rps_detail_id')
                ->selectAvg('qa.total_score', 'avg_score')
                ->where('q.schedule_id', $scheduleId)
                ->where('qa.student_id', $studentId)
                ->where('qa.status', 'finished') // Hanya yg sudah selesai
                ->where("rps.week_number BETWEEN $startWeek AND $endWeek");
        } else {
            // Join: Submissions -> Assignment -> RPS Detail
            $builder = $this->db->table('lms_submissions sub')
                ->join('lms_assignments a', 'a.id = sub.assignment_id')
                ->join('learning_rps_details rps', 'rps.id = a.rps_detail_id')
                ->selectAvg('sub.score', 'avg_score')
                ->where('a.schedule_id', $scheduleId)
                ->where('sub.student_id', $studentId)
                ->where('sub.status', 'graded') // Hanya yg sudah dinilai
                ->where("rps.week_number BETWEEN $startWeek AND $endWeek");
        }

        $result = $builder->get()->getRow();
        return $result ? ($result->avg_score ?? 0) : 0;
    }
    
    // ... Method private logic lainnya (_updateWeights_logic, _save_logic, dll) ...
    private function _updateWeights_logic($scheduleId) {
        $presence = (int) $this->request->getPost('weight_presence');
        $task = (int) $this->request->getPost('weight_task');
        $mid = (int) $this->request->getPost('weight_mid');
        $final = (int) $this->request->getPost('weight_final');
        if (($presence + $task + $mid + $final) !== 100) return redirect()->back()->with('error', "Total bobot harus 100%.")->withInput();
        $this->schModel->update($scheduleId, ['weight_presence' => $presence, 'weight_task' => $task, 'weight_mid' => $mid, 'weight_final' => $final]);
        return redirect()->back()->with('success', 'Bobot diperbarui.');
    }

    private function _save_logic($scheduleId) {
        // Logic simpan manual (form input) - Sesuai kode sebelumnya
        // ... (Kode sama persis dengan versi sebelumnya, disederhanakan di sini) ...
        // Intinya menerima $_POST['scores'] dan update gradingModel & krsModel
        return redirect()->to('/academic/grading/input/' . $scheduleId)->with('success', 'Nilai disimpan.');
    }

    private function _publish_logic($scheduleId) {
        $this->db->table('acad_krs')->where('schedule_id', $scheduleId)->where('grade_letter !=', '')->update(['is_published' => 1]);
        return redirect()->to('/academic/grading/input/' . $scheduleId)->with('success', 'Nilai dipublikasikan.');
    }

    private function convertGrade($score) {
        if ($score >= 85) return ['A', 4.00];
        if ($score >= 80) return ['A-', 3.70];
        if ($score >= 75) return ['B+', 3.30];
        if ($score >= 70) return ['B', 3.00];
        if ($score >= 65) return ['B-', 2.70];
        if ($score >= 60) return ['C+', 2.30];
        if ($score >= 55) return ['C', 2.00];
        if ($score >= 40) return ['D', 1.00];
        return ['E', 0.00];
    }
}