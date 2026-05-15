<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeeTables extends Migration
{
    public function up()
    {
        // 1. Tabel Pegawai (Dosen & Tendik)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            
            // 1. INFORMASI DASAR (IDENTITAS)
            'name_prefix'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'name_suffix'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'nik'           => ['type' => 'VARCHAR', 'constraint' => 16], // Wajib PDDikti
            'gender'        => ['type' => 'ENUM', 'constraint' => ['L', 'P'], 'default' => 'L'],
            'birth_place'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'birth_date'    => ['type' => 'DATE'],
            'email_campus'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'phone_number'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            
            // UPDATE: Menambahkan kolom Foto Profil
            'photo'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], 
            
            // 2. STATUS KEPEGAWAIAN & AKADEMIK
            'type'          => ['type' => 'ENUM', 'constraint' => ['Dosen', 'Tendik'], 'default' => 'Dosen'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Tugas Belajar', 'Cuti', 'Keluar', 'Pensiun', 'Wafat'], 'default' => 'Aktif'],
            'employment_status' => ['type' => 'ENUM', 'constraint' => ['PNS', 'Dosen Tetap Yayasan', 'Dosen Tidak Tetap', 'Honorer', 'Kontrak'], 'default' => 'Dosen Tetap Yayasan'],
            
            'nidn'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true], // NIDN/NIDK/NUP
            'homebase_id'   => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true], // Link ke Prodi
            
            'functional_position' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // Jafung
            'rank_group'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true], // Pangkat/Golongan
            'structural_position' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true], // Tugas Tambahan
            
            // 3. DATA AKADEMIK (PENDIDIKAN & BIDANG ILMU)
            'last_degree'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true], // S1, S2, S3, Sp-1
            'last_institution'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true], 
            'last_grad_year'      => ['type' => 'YEAR', 'null' => true],
            'expertise'           => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true], 
            
            // Data Tendik
            'job_position'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('homebase_id', 'org_programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('hr_employees');

        // 2. Tabel Penugasan Mengajar (BKD)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'employee_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'subject_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'academic_year' => ['type' => 'VARCHAR', 'constraint' => 20],
            'semester'      => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap', 'Pendek'], 'default' => 'Ganjil'],
            'class_name'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'sks_load'      => ['type' => 'INT', 'constraint' => 2],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('employee_id', 'hr_employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('subject_id', 'learning_subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('hr_teaching_assignments');

        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_employees', 'Mengelola Data SDM & PDDIKTI')");
    }

    public function down()
    {
        $this->forge->dropTable('hr_teaching_assignments');
        $this->forge->dropTable('hr_employees');
        $this->db->query("DELETE FROM permissions WHERE name = 'manage_employees'");
    }
}