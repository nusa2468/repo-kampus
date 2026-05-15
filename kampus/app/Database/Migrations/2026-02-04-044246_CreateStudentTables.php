<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentTables extends Migration
{
    public function up()
    {
        // 1. Tabel Induk Mahasiswa (Biodata & Akademik Dasar)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'prodi_id'       => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true], // Link ke Prodi
            
            // Identitas Utama (PDDikti Key)
            'nim'            => ['type' => 'VARCHAR', 'constraint' => 20], // Nomor Induk Mahasiswa (Unique)
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'nik'            => ['type' => 'VARCHAR', 'constraint' => 16], // Wajib 16 digit
            'gender'         => ['type' => 'ENUM', 'constraint' => ['L', 'P'], 'default' => 'L'],
            'birth_place'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'birth_date'     => ['type' => 'DATE'],
            'religion'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Islam'],
            'mother_name'    => ['type' => 'VARCHAR', 'constraint' => 150], // Wajib untuk verifikasi Ijazah
            
            // Data Akademik
            'entry_year'     => ['type' => 'YEAR'], // Angkatan (2023, 2024)
            'entry_period'   => ['type' => 'VARCHAR', 'constraint' => 20], // 2024/2025 Ganjil
            'registration_type' => ['type' => 'ENUM', 'constraint' => ['Peserta Didik Baru', 'Pindahan', 'Alih Jenjang'], 'default' => 'Peserta Didik Baru'],
            
            // Status Terkini
            'status'         => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Cuti', 'Non-Aktif', 'Lulus', 'Keluar', 'Drop Out'], 'default' => 'Aktif'],
            'current_semester' => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            
            // Data Kontak & Foto
            'email'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'photo'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],

            // Data Tugas Akhir (Jika Lulus)
            'thesis_title'   => ['type' => 'TEXT', 'null' => true],
            'graduation_date'=> ['type' => 'DATE', 'null' => true],
            'diploma_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // No Ijazah

            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nim');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'org_programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('std_students');

        // 2. Tabel Aktivitas Kuliah Mahasiswa (AKM) per Semester
        // Mencatat sejarah status, IPS, IPK, dan SKS yang diambil
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'academic_year'  => ['type' => 'VARCHAR', 'constraint' => 20], // 2024/2025
            'semester'       => ['type' => 'ENUM', 'constraint' => ['Ganjil', 'Genap', 'Pendek'], 'default' => 'Ganjil'],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Cuti', 'Non-Aktif'], 'default' => 'Aktif'],
            'ips'            => ['type' => 'DECIMAL', 'constraint' => '4,2', 'default' => 0.00], // Indeks Prestasi Semester
            'ipk'            => ['type' => 'DECIMAL', 'constraint' => '4,2', 'default' => 0.00], // Indeks Prestasi Kumulatif
            'sks_semester'   => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'sks_total'      => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('std_semester_activities');

        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_students', 'Mengelola Data Mahasiswa & Akademik')");
        
        // Auto assign to Admin (ID 1) & Karyawan (ID 4 - Bagian Akademik/BAAK)
        $permId = $this->db->insertID();
        if ($permId) {
            $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (1, $permId)");
            $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (4, $permId)");
        }
    }

    public function down()
    {
        $this->forge->dropTable('std_semester_activities');
        $this->forge->dropTable('std_students');
        $this->db->query("DELETE FROM permissions WHERE name = 'manage_students'");
    }
}