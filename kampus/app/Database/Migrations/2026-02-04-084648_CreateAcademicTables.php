<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicTables extends Migration
{
    public function up()
    {
        // 1. TAHUN AKADEMIK (acad_years)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 20], 
            'semester'      => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap', 'Pendek'], 'default' => 'Ganjil'],
            'is_active'     => ['type' => 'BOOLEAN', 'default' => false],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Perencanaan', 'Berjalan', 'Selesai'], 'default' => 'Perencanaan'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('acad_years');

        // 2. KALENDER AKADEMIK
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'acad_year_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'event_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'start_date' => ['type' => 'DATE'],
            'end_date' => ['type' => 'DATE'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('acad_year_id', 'acad_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_calendars');

        // 3. DOSEN WALI
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'lecturer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'assigned_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('lecturer_id', 'hr_employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_advisor_assignments');

        // 4. JADWAL KULIAH (UPDATE: Tambah Konfigurasi Bobot Nilai)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'acad_year_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'prodi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'subject_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'lecturer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'room_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'class_name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'day' => ['type' => 'ENUM', 'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']],
            'start_time' => ['type' => 'TIME'],
            'end_time' => ['type' => 'TIME'],
            'quota' => ['type' => 'INT', 'constraint' => 3, 'default' => 40],
            
            // --- KONFIGURASI BOBOT NILAI (Total harus 100%) ---
            'weight_presence' => ['type' => 'INT', 'constraint' => 3, 'default' => 10], // Bobot Absensi (Default 10%)
            'weight_task'     => ['type' => 'INT', 'constraint' => 3, 'default' => 20], // Bobot Rata-rata Tugas (Default 20%)
            'weight_mid'      => ['type' => 'INT', 'constraint' => 3, 'default' => 30], // Bobot UTS (Default 30%)
            'weight_final'    => ['type' => 'INT', 'constraint' => 3, 'default' => 40], // Bobot UAS (Default 40%)
            
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('acad_year_id', 'acad_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'org_programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('subject_id', 'learning_subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('lecturer_id', 'hr_employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('room_id', 'asset_rooms', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('acad_schedules');

        // 5. KRS (Nilai Akhir disimpan di sini: grade_letter)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'schedule_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'acad_year_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'approval_status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'Diajukan', 'Disetujui', 'Ditolak'], 'default' => 'Draft'],
            'grade_letter' => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'grade_point' => ['type' => 'DECIMAL', 'precision' => 3, 'scale' => 2, 'null' => true],
            'is_published' => ['type' => 'BOOLEAN', 'default' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('schedule_id', 'acad_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('acad_year_id', 'acad_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_krs');

        // 6. ABSENSI
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'schedule_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'meeting_number' => ['type' => 'INT', 'constraint' => 2],
            'status' => ['type' => 'ENUM', 'constraint' => ['H', 'S', 'I', 'A'], 'default' => 'A'],
            'date' => ['type' => 'DATE'],
            'notes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('schedule_id', 'acad_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_attendance');

        // 7. PKL & TUGAS AKHIR
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'prodi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['PKL', 'Magang', 'Skripsi', 'Tesis', 'Disertasi'], 'default' => 'Skripsi'],
            'title' => ['type' => 'TEXT'],
            'company_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['Pengajuan', 'Proses', 'Seminar', 'Sidang', 'Lulus'], 'default' => 'Pengajuan'],
            'advisor_1_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'advisor_2_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'sk_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'org_programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('acad_final_projects');

        // 8. LOG BIMBINGAN
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'date'          => ['type' => 'DATE'],
            'discussion'    => ['type' => 'TEXT'], 
            'file_path'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved'], 'default' => 'Pending'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'acad_final_projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_project_logs');

        // 9. YUDISIUM
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'prodi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'yudisium_date' => ['type' => 'DATE', 'null' => true],
            'graduation_date' => ['type' => 'DATE', 'null' => true],
            'diploma_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'total_credits' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'gpa' => ['type' => 'DECIMAL', 'precision' => 3, 'scale' => 2, 'default' => 0.00],
            'predicate' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'org_programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('acad_graduations');

        // 10. DETAIL NILAI (acad_gradings) - UPDATE STRUKTUR FLAT
        // Struktur kolom khusus untuk Absensi, Tugas 1-5, UTS, UAS sesuai permintaan
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'krs_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Relasi ke tabel KRS
            
            // Komponen Nilai (0.00 - 100.00)
            'score_presence' => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0], // Nilai Absensi
            'score_task_1'   => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0], 
            'score_task_2'   => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0],
            'score_task_3'   => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0],
            'score_task_4'   => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0],
            'score_task_5'   => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0],
            'score_mid'      => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0], // UTS
            'score_final'    => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0], // UAS
            
            // Total Nilai Akhir (Angka) sebelum konversi huruf
            'total_score'    => ['type' => 'DECIMAL', 'precision' => 5, 'scale' => 2, 'default' => 0],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('krs_id', 'acad_krs', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('acad_gradings');
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('acad_gradings', true);
        $this->forge->dropTable('acad_graduations', true);
        $this->forge->dropTable('acad_project_logs', true);
        $this->forge->dropTable('acad_final_projects', true);
        $this->forge->dropTable('acad_attendance', true);
        $this->forge->dropTable('acad_krs', true);
        $this->forge->dropTable('acad_schedules', true);
        $this->forge->dropTable('acad_advisor_assignments', true);
        $this->forge->dropTable('acad_calendars', true);
        $this->forge->dropTable('acad_years', true);
        $this->db->enableForeignKeyChecks();
    }
}