<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInstitutionalTables extends Migration
{
    public function up()
    {
        // 1. Tabel Yayasan (Foundation)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'sk_number'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'address'     => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('org_foundations');

        // 2. Tabel Perguruan Tinggi
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'foundation_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'type'          => [
                'type' => 'ENUM', 
                'constraint' => ['Universitas', 'Institut', 'Sekolah Tinggi', 'Politeknik', 'Akademi'], 
                'default' => 'Sekolah Tinggi'
            ],
            
            // Legalitas
            'establishment_sk_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'establishment_date'      => ['type' => 'DATE', 'null' => true],

            // Kontak & Alamat
            'address'                 => ['type' => 'TEXT', 'null' => true],
            'website'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'email'                   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'phone'                   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],

            // Akreditasi
            'accreditation'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Baik Sekali'],
            'accreditation_sk_number'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'accreditation_date'        => ['type' => 'DATE', 'null' => true],
            'accreditation_expiry_date' => ['type' => 'DATE', 'null' => true],

            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('foundation_id', 'org_foundations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('org_universities');

        // 3. Tabel Fakultas (Academic Unit / Direktorat)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'university_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'dean_name'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            
            // Tambahan: Urutan
            'sequence'      => ['type' => 'INT', 'constraint' => 5, 'default' => 0],

            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('university_id', 'org_universities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('org_faculties');

        // 4. Tabel Jurusan (Academic Department)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'faculty_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'head_name'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            
            // Tambahan: Urutan
            'sequence'   => ['type' => 'INT', 'constraint' => 5, 'default' => 0],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('faculty_id', 'org_faculties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('org_departments');

        // 5. Tabel Program Studi (Academic Program)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'department_id'  => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            'faculty_id'     => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 10],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'level'          => ['type' => 'ENUM', 'constraint' => ['D3', 'D4', 'S1', 'S2', 'S3', 'Profesi', 'Sp-1', 'Sp-2'], 'default' => 'S1'],
            'science_family' => ['type' => 'ENUM', 'constraint' => ['Agama', 'Humaniora', 'Sosial', 'Alam', 'Formal', 'Terapan'], 'default' => 'Terapan'],
            
            // Pendirian & Akreditasi
            'establishment_sk_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'establishment_date'      => ['type' => 'DATE', 'null' => true],
            'accreditation'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Baik'],
            'accreditation_sk_number'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'accreditation_date'        => ['type' => 'DATE', 'null' => true],
            'accreditation_expiry_date' => ['type' => 'DATE', 'null' => true],

            // Tambahan: Urutan
            'sequence'       => ['type' => 'INT', 'constraint' => 5, 'default' => 0],

            'is_active'      => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('department_id', 'org_departments', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('faculty_id', 'org_faculties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('org_programs');

        // 6. Tabel Unit Kerja (Non-Akademik)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'university_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'parent_id'     => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true], // Hierarki Unit
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'type'          => ['type' => 'ENUM', 'constraint' => ['Biro', 'Lembaga', 'UPT', 'Bagian', 'Seksi'], 'default' => 'Biro'],
            'sequence'      => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('university_id', 'org_universities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('parent_id', 'org_units', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('org_units');

        // 7. Tabel Jabatan (Struktural & Fungsional) - UPDATED
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            
            // Kolom Atasan (Parent Position)
            'parent_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], 
            
            // Relasi ke Unit (Polymorphic-like logic)
            'faculty_id'    => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            'program_id'    => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            'unit_id'       => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150], // Nama Jabatan (Rektor, Dekan)
            'official_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true], // NEW: Nama Orang/Pejabat yang menduduki
            'type'          => ['type' => 'ENUM', 'constraint' => ['Struktural', 'Fungsional', 'Tugas Tambahan'], 'default' => 'Struktural'],
            'level'         => ['type' => 'INT', 'constraint' => 2, 'default' => 99], // Eselon
            
            // Kolom Urutan
            'sequence'      => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            
            'is_active'     => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('parent_id', 'org_positions', 'id', 'SET NULL', 'CASCADE'); // Atasan
        $this->forge->addForeignKey('faculty_id', 'org_faculties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('program_id', 'org_programs', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('unit_id', 'org_units', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('org_positions');
        
        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_institution', 'Mengelola Struktur Organisasi Kampus')");
    }

    public function down()
    {
        $this->forge->dropTable('org_positions');
        $this->forge->dropTable('org_units');
        $this->forge->dropTable('org_programs');
        $this->forge->dropTable('org_departments');
        $this->forge->dropTable('org_faculties');
        $this->forge->dropTable('org_universities');
        $this->forge->dropTable('org_foundations');
    }
}