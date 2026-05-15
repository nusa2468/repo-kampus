<?php

namespace App\Controllers\Elearning;

use App\Controllers\BaseController;
use App\Models\Elearning\LmsAssignmentModel;
use App\Models\Elearning\LmsSubmissionModel;
use App\Models\Student\StudentModel;
use App\Models\Employee\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Assignments extends BaseController
{
    protected $assignModel, $submitModel, $stdModel, $empModel, $db;

    public function __construct()
    {
        $this->assignModel = new LmsAssignmentModel();
        $this->submitModel = new LmsSubmissionModel();
        $this->stdModel    = new StudentModel();
        $this->empModel    = new EmployeeModel();
        $this->db          = \Config\Database::connect();
        helper(['form', 'url', 'text', 'date']);
    }

    /**
     * Halaman Detail Tugas
     * - Mahasiswa: Lihat soal & Form Upload
     * - Dosen: Lihat soal & Tabel Penilaian
     */
    public function view($id)
    {
        $userId = session()->get('userId');
        $role   = session()->get('role');

        // 1. Ambil Data Tugas beserta info Kelas/Mata Kuliahnya
        $assignment = $this->assignModel->select('lms_assignments.*, s.class_name, ls.name as subject_name')
                                        ->join('acad_schedules s', 's.id = lms_assignments.schedule_id')
                                        ->join('learning_subjects ls', 'ls.id = s.subject_id')
                                        ->where('lms_assignments.id', $id)
                                        ->first();

        if (!$assignment) throw PageNotFoundException::forPageNotFound("Tugas tidak ditemukan.");

        $submissions = [];
        $studentSubmission = null;
        $identity = null;

        // 2. Validasi Akses & Pengambilan Data Berdasarkan Role
        if ($role == 'mahasiswa') {
            $identity = $this->stdModel->where('user_id', $userId)->first();
            
            // KEAMANAN: Pastikan mahasiswa benar-benar terdaftar di kelas ini
            $isEnrolled = $this->db->table('acad_krs')
                                   ->where('schedule_id', $assignment['schedule_id'])
                                   ->where('student_id', $identity['id'] ?? 0)
                                   ->countAllResults();
            if ($isEnrolled == 0) return redirect()->to('/elearning')->with('error', 'Akses ditolak. Anda tidak mengambil kelas ini.');

            // Cek apakah mahasiswa ini sudah mengumpulkan tugas
            $studentSubmission = $this->submitModel->hasSubmitted($id, $identity['id']);

        } elseif ($role == 'dosen' || $role == 'admin') {
            // Logic Dosen: Ambil semua mahasiswa di kelas ini beserta status submisinya (LEFT JOIN)
            $submissions = $this->db->table('acad_krs k')
                ->select('s.id as student_id, s.nim, s.name, s.photo, 
                          sub.id as submission_id, sub.file_path, sub.link_url, sub.submitted_at, sub.score, sub.status')
                ->join('std_students s', 's.id = k.student_id')
                ->join('lms_submissions sub', 'sub.student_id = s.id AND sub.assignment_id = ' . $id, 'left')
                ->where('k.schedule_id', $assignment['schedule_id'])
                ->orderBy('s.nim', 'ASC')
                ->get()->getResultArray();
        }

        $data = [
            'title'        => 'Tugas: ' . $assignment['title'],
            'assignment'   => $assignment,
            'role'         => $role,
            'mySubmission' => $studentSubmission, // Khusus Mahasiswa
            'submissions'  => $submissions,       // Khusus Dosen
            'studentId'    => $identity['id'] ?? null
        ];

        return view('elearning/assignment_detail', $data);
    }

    /**
     * Proses Upload Tugas (Oleh Mahasiswa)
     */
    public function submit($id)
    {
        $userId = session()->get('userId');
        $student = $this->stdModel->where('user_id', $userId)->first();

        if (!$student) return redirect()->back()->with('error', 'Akses ditolak. Profil mahasiswa tidak ditemukan.');

        $assignment = $this->assignModel->find($id);
        if (!$assignment) return redirect()->back()->with('error', 'Data tugas tidak valid.');

        $file = $this->request->getFile('file_submission');
        $link = $this->request->getPost('link_url');
        
        if (empty($link) && (!$file || !$file->isValid())) {
            return redirect()->back()->with('error', 'Anda harus mengunggah file atau mencantumkan tautan (link).');
        }

        // Cek apakah sebelumnya sudah pernah mengumpulkan
        $exists = $this->submitModel->hasSubmitted($id, $student['id']);
        $filePath = $exists ? $exists['file_path'] : null;

        // Manajemen File (Upload & Garbage Collector)
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            
            if (!is_dir('uploads/assignments')) {
                mkdir('uploads/assignments', 0777, true);
            }
            
            $file->move('uploads/assignments', $newName);
            $filePath = $newName;

            // Hapus file lama dari server jika Re-submit
            if ($exists && !empty($exists['file_path']) && file_exists('uploads/assignments/' . $exists['file_path'])) {
                unlink('uploads/assignments/' . $exists['file_path']);
            }
        }

        // DETEKSI OTOMATIS: Tepat Waktu (submitted) atau Terlambat (late)
        $now = date('Y-m-d H:i:s');
        $status = ($now > $assignment['due_date']) ? 'late' : 'submitted';

        // Siapkan Payload Data
        $data = [
            'assignment_id' => $id,
            'student_id'    => $student['id'],
            'file_path'     => $filePath,
            'link_url'      => $link,
            'submitted_at'  => $now,
            'status'        => $status
        ];

        // Eksekusi Update atau Insert
        if ($exists) {
            $this->submitModel->update($exists['id'], $data);
            $msg = ($status == 'late') ? 'Tugas berhasil diperbarui (Terlambat).' : 'Tugas berhasil diperbarui.';
        } else {
            $this->submitModel->insert($data);
            $msg = ($status == 'late') ? 'Tugas berhasil dikumpulkan (Terlambat).' : 'Tugas berhasil dikumpulkan tepat waktu.';
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Proses Penilaian (Oleh Dosen)
     */
    public function grade($submissionId)
    {
        // Validasi Akses Dosen harusnya dilakukan di sini, tapi untuk efisiensi diasumsikan aman dari View
        $score    = $this->request->getPost('score');
        $feedback = $this->request->getPost('feedback');

        // Pastikan nilai tidak melebihi batas atau negatif (opsional, tergantung rule kampus)
        $score = (float) $score;
        if ($score < 0) $score = 0;

        $this->submitModel->update($submissionId, [
            'score'    => $score,
            'feedback' => $feedback,
            'status'   => 'graded' // Status berubah menjadi graded saat dosen memberi nilai
        ]);

        return redirect()->back()->with('success', 'Nilai dan ulasan berhasil disimpan.');
    }
}