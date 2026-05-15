<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLmsTables extends Migration
{
    public function up()
    {
        // =====================================================================
        // 1. FORUM & INTERAKSI KELAS
        // =====================================================================
        
        // A. LMS POSTS (Stream / Pengumuman / Share Video & Materi Pengayaan)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'schedule_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Link ke Jadwal (Ruang Kelas)
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Dosen/Mahasiswa yang posting
            'content'      => ['type' => 'TEXT'],
            'type'         => ['type' => 'ENUM', 'constraint' => ['announcement', 'material', 'assignment', 'quiz'], 'default' => 'announcement'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('schedule_id', 'acad_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_posts');

        // B. LMS COMMENTS (Komentar Diskusi di Post)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'post_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'content'      => ['type' => 'TEXT'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('post_id', 'lms_posts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_comments');


        // =====================================================================
        // 2. MODUL TUGAS (ASSIGNMENTS / ESAI DARI BANK SOAL)
        // =====================================================================

        // A. LMS ASSIGNMENTS (Header Tugas yang di-push dari RPS/Bank Soal)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'schedule_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rps_detail_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Link pelacakan RPS
            'title'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'   => ['type' => 'TEXT', 'null' => true], // Berisi soal essay
            'due_date'      => ['type' => 'DATETIME', 'null' => true], // Batas pengumpulan
            'max_score'     => ['type' => 'INT', 'constraint' => 3, 'default' => 100],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('schedule_id', 'acad_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('rps_detail_id', 'learning_rps_details', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('lms_assignments');

        // B. LMS SUBMISSIONS (Pengumpulan Jawaban/File oleh Mahasiswa)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'assignment_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_url'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'submitted_at'  => ['type' => 'DATETIME', 'null' => true],
            'score'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true], // Nilai dari Dosen
            'feedback'      => ['type' => 'TEXT', 'null' => true], // Ulasan dari Dosen
            'status'        => ['type' => 'ENUM', 'constraint' => ['submitted', 'graded', 'late'], 'default' => 'submitted'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('assignment_id', 'lms_assignments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_submissions');


        // =====================================================================
        // 3. MODUL KUIS (PILIHAN GANDA DARI BANK SOAL) -> **BARU DITAMBAHKAN**
        // =====================================================================

        // A. LMS QUIZZES (Header Kuis yang di-push dari RPS/Bank Soal)
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'schedule_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rps_detail_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'title'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'        => ['type' => 'TEXT', 'null' => true],
            'start_time'         => ['type' => 'DATETIME', 'null' => true], // Kapan kuis dibuka
            'end_time'           => ['type' => 'DATETIME', 'null' => true], // Kapan kuis ditutup
            'duration'           => ['type' => 'INT', 'constraint' => 5, 'default' => 0], // Durasi dalam menit
            'is_random_question' => ['type' => 'BOOLEAN', 'default' => true],
            'is_random_option'   => ['type' => 'BOOLEAN', 'default' => true],
            'is_active'          => ['type' => 'BOOLEAN', 'default' => false], // Dosen harus publish manual
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('schedule_id', 'acad_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('rps_detail_id', 'learning_rps_details', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('lms_quizzes');

        // B. LMS QUIZ QUESTIONS (Kopian Soal spesifik untuk kelas ini dari Bank Soal)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'quiz_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'question_text'  => ['type' => 'TEXT'],
            'option_a'       => ['type' => 'TEXT', 'null' => true],
            'option_b'       => ['type' => 'TEXT', 'null' => true],
            'option_c'       => ['type' => 'TEXT', 'null' => true],
            'option_d'       => ['type' => 'TEXT', 'null' => true],
            'option_e'       => ['type' => 'TEXT', 'null' => true],
            'correct_answer' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'points'         => ['type' => 'INT', 'constraint' => 3, 'default' => 10], // Bobot nilai per soal
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('quiz_id', 'lms_quizzes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_quiz_questions');

        // C. LMS QUIZ ATTEMPTS (Riwayat pengerjaan mahasiswa & Nilai Akhir Kuis)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'quiz_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'start_time' => ['type' => 'DATETIME', 'null' => true],
            'end_time'   => ['type' => 'DATETIME', 'null' => true],
            'score'      => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true], // Nilai akhir Auto-Calculate
            'status'     => ['type' => 'ENUM', 'constraint' => ['in_progress', 'finished', 'abandoned'], 'default' => 'in_progress'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('quiz_id', 'lms_quizzes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_quiz_attempts');

        // D. LMS QUIZ ANSWERS (Rekaman jawaban A/B/C/D per butir soal mahasiswa)
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'attempt_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'question_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'selected_answer' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'is_correct'      => ['type' => 'BOOLEAN', 'default' => false],
            'points_earned'   => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('attempt_id', 'lms_quiz_attempts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'lms_quiz_questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lms_quiz_answers');

    }

    public function down()
    {
        // Rollback / Drop tables secara berurutan dari child ke parent
        $this->forge->dropTable('lms_quiz_answers', true);
        $this->forge->dropTable('lms_quiz_attempts', true);
        $this->forge->dropTable('lms_quiz_questions', true);
        $this->forge->dropTable('lms_quizzes', true);
        
        $this->forge->dropTable('lms_submissions', true);
        $this->forge->dropTable('lms_assignments', true);
        
        $this->forge->dropTable('lms_comments', true);
        $this->forge->dropTable('lms_posts', true);
    }
}