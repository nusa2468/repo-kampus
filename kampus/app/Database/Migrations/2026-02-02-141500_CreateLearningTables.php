<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningTables extends Migration
{
    public function up()
    {
        // =====================================================================
        // 1. Tabel Kurikulum (Diperbarui dengan Standar SN-Dikti S1 sd S3)
        // =====================================================================
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name'              => ['type' => 'VARCHAR', 'constraint' => 150], 
            'year'              => ['type' => 'YEAR'],
            'is_active'         => ['type' => 'BOOLEAN', 'default' => false],
            'sk_number'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], 
            'sk_date'           => ['type' => 'DATE', 'null' => true],
            
            // Regulasi Acuan
            'basis_regulation'  => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => 'Permendikbudristek No. 53 Tahun 2023 & SN-Dikti'],
            'evaluation_cycle'  => ['type' => 'INT', 'constraint' => 2, 'default' => 5], 
            
            // --- STANDAR SN-DIKTI, KKNI, & KAMPUS MERDEKA ---
            'min_sks_d3'        => ['type' => 'INT', 'constraint' => 3, 'default' => 108], // Standar D3 (6 Semester)
            'min_sks_d4'        => ['type' => 'INT', 'constraint' => 3, 'default' => 144], // Standar D4 (8 Semester)
            'min_sks_s2'        => ['type' => 'INT', 'constraint' => 3, 'default' => 54],  // Standar S2 / Magister Terapan
            'min_sks_s3'        => ['type' => 'INT', 'constraint' => 3, 'default' => 72],  // Standar S3 / Doktor Terapan
            
            'kkni_level_d3'     => ['type' => 'INT', 'constraint' => 2, 'default' => 5],   // Kesetaraan KKNI D3
            'kkni_level_d4'     => ['type' => 'INT', 'constraint' => 2, 'default' => 6],   // Kesetaraan KKNI D4
            'kkni_level_s2'     => ['type' => 'INT', 'constraint' => 2, 'default' => 8],   // Kesetaraan KKNI S2
            'kkni_level_s3'     => ['type' => 'INT', 'constraint' => 2, 'default' => 9],   // Kesetaraan KKNI S3
            
            'mbkm_flexibility'  => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'D3: Maks 3 Smt, D4: Maks 4 Smt di luar kampus'],
            
            // Dipertahankan untuk kompatibilitas data lama (Legacy)
            'total_minimum_sks' => ['type' => 'INT', 'constraint' => 3, 'default' => 144], 
            
            'description'       => ['type' => 'TEXT', 'null' => true], 
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('learning_curriculums');

        // =====================================================================
        // 2. Tabel Mata Kuliah (Ditambah Kelompok MK & Referensi CPL)
        // =====================================================================
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'curriculum_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'prodi_id'      => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true], 
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            
            // Rincian Bobot SKS (Teori, Praktikum, Praktek Lapangan)
            'credits'           => ['type' => 'INT', 'constraint' => 2], // Total SKS
            'credits_theory'    => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'credits_practicum' => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'credits_field'     => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            
            'semester'      => ['type' => 'INT', 'constraint' => 2],
            
            // --- STANDAR PENGELOMPOKAN SN-DIKTI TERBARU ---
            'category'      => ['type' => 'ENUM', 'constraint' => ['Wajib', 'Pilihan'], 'default' => 'Wajib'],
            'subject_group' => ['type' => 'ENUM', 'constraint' => ['MKDU', 'MK Keahlian', 'MK MBKM'], 'default' => 'MK Keahlian'],
            
            'cpl_reference' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Pemetaan MK ke Capaian Pembelajaran Lulusan (CPL-01, dll)
            'education_type'=> ['type' => 'ENUM', 'constraint' => ['Akademik', 'Vokasi', 'Profesi'], 'default' => 'Vokasi'], 
            'level'         => ['type' => 'ENUM', 'constraint' => ['D3', 'D4', 'S1', 'S2', 'S3', 'Profesi', 'Sp-1', 'Sp-2'], 'default' => 'D4'],
            
            'description'   => ['type' => 'TEXT', 'null' => true], 
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('curriculum_id', 'learning_curriculums', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'org_programs', 'id', 'SET NULL', 'CASCADE'); 
        $this->forge->createTable('learning_subjects');

        // =====================================================================
        // 3. Tabel Bahan Ajar (Material File)
        // =====================================================================
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'subject_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type'              => ['type' => 'ENUM', 'constraint' => ['silabus', 'rpp', 'rps', 'material', 'tugas', 'referensi'], 'default' => 'material'],
            'meeting_sequence'  => ['type' => 'INT', 'constraint' => 2, 'null' => true],
            'learning_method'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'link_url'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'uploaded_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'validation_status' => ['type' => 'ENUM', 'constraint' => ['draft', 'verified', 'approved'], 'default' => 'draft'],
            'verified_by'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'approved_by'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('subject_id', 'learning_subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('learning_materials');
        
        // =====================================================================
        // 4. Tabel RPS HEADER
        // =====================================================================
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'subject_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'semester_applied'  => ['type' => 'VARCHAR', 'constraint' => 20], 
            'cpl_prodi'         => ['type' => 'TEXT', 'null' => true], 
            'cpmk'              => ['type' => 'TEXT', 'null' => true], 
            'course_description'=> ['type' => 'TEXT', 'null' => true],
            'references'        => ['type' => 'TEXT', 'null' => true], 
            'authorized_by'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'created_by'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('subject_id', 'learning_subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('learning_rps');

        // =====================================================================
        // 5. Tabel RPS DETAIL (Mingguan)
        // =====================================================================
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'rps_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'week_number'         => ['type' => 'INT', 'constraint' => 2],
            'ability_final'       => ['type' => 'TEXT', 'null' => true],
            'learning_materials'  => ['type' => 'TEXT', 'null' => true],
            'methods'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'time_allocation'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'experience'          => ['type' => 'TEXT', 'null' => true],
            'assessment_criteria' => ['type' => 'TEXT', 'null' => true],
            'bobot'               => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'attachment_file'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'attachment_link'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            
            // Kolom untuk menyimpan teks/detail Esai langsung di RPS
            'task_description'    => ['type' => 'TEXT', 'null' => true],
            'task_answer_key'     => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('rps_id', 'learning_rps', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('learning_rps_details');

        // =====================================================================
        // 6. BANK SOAL HEADER
        // =====================================================================
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'subject_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rps_detail_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Tracer sumber pembuat soal otomatis
            'title'         => ['type' => 'VARCHAR', 'constraint' => 200], 
            'description'   => ['type' => 'TEXT', 'null' => true],
            
            // Ditambah enum 'Tugas' untuk tipe Esai
            'type'          => ['type' => 'ENUM', 'constraint' => ['Latihan', 'Kuis', 'UTS', 'UAS', 'Tugas'], 'default' => 'Latihan'],
            'created_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], 
            'is_active'     => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('subject_id', 'learning_subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('rps_detail_id', 'learning_rps_details', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('learning_question_banks');

        // =====================================================================
        // 7. BUTIR SOAL
        // =====================================================================
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bank_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            
            // Identifikasi jenis pertanyaan
            'question_type'  => ['type' => 'ENUM', 'constraint' => ['PG', 'Essay'], 'default' => 'PG'],
            'question_text'  => ['type' => 'TEXT'],
            
            // Kolom Pilihan Ganda (Bisa Null untuk Essay)
            'option_a'       => ['type' => 'TEXT', 'null' => true],
            'option_b'       => ['type' => 'TEXT', 'null' => true],
            'option_c'       => ['type' => 'TEXT', 'null' => true],
            'option_d'       => ['type' => 'TEXT', 'null' => true],
            'option_e'       => ['type' => 'TEXT', 'null' => true],
            
            // Mengubah correct_answer menjadi VARCHAR agar tidak error saat Essay (A, B, C, D)
            'correct_answer' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            
            // Kolom khusus kunci jawaban Essay
            'essay_answer'   => ['type' => 'TEXT', 'null' => true],

            'difficulty'     => ['type' => 'ENUM', 'constraint' => ['Easy', 'Medium', 'Hard'], 'default' => 'Medium'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bank_id', 'learning_question_banks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('learning_questions');

        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_learning', 'Mengelola Kurikulum dan Pembelajaran')");
    }

    public function down()
    {
        $this->forge->dropTable('learning_questions', true);
        $this->forge->dropTable('learning_question_banks', true);
        $this->forge->dropTable('learning_rps_details', true);
        $this->forge->dropTable('learning_rps', true);
        $this->forge->dropTable('learning_materials', true);
        $this->forge->dropTable('learning_subjects', true);
        $this->forge->dropTable('learning_curriculums', true);
    }
}