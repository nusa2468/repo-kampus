<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePMBTables extends Migration
{
    public function up()
    {
        // 1. PERIODE PMB (Gelombang)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100], 
            'start_date'  => ['type' => 'DATE'],
            'end_date'    => ['type' => 'DATE'],
            'is_active'   => ['type' => 'BOOLEAN', 'default' => 0],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true], // Added
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pmb_periods');

        // 2. AGEN MARKETING
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], 
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true], 
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'type'          => ['type' => 'ENUM', 'constraint' => ['Internal', 'Eksternal', 'Mahasiswa'], 'default' => 'Eksternal'],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'bank_name'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'bank_account'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive'], 'default' => 'Active'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pmb_marketing_agents');

        // 3. DATA PENDAFTAR
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'period_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'marketing_agent_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'registration_no'    => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true], 
            'nik'             => ['type' => 'VARCHAR', 'constraint' => 16],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'gender'          => ['type' => 'ENUM', 'constraint' => ['L', 'P']],
            'school_origin'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'graduation_year' => ['type' => 'YEAR'],
            'prodi_choice_1'  => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'prodi_choice_2'  => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            'payment_proof'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'academic_document' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Baru', 'Verifikasi', 'Lulus', 'Gagal', 'Daftar Ulang'], 'default' => 'Baru'],
            'score_test'      => ['type' => 'INT', 'constraint' => 3, 'null' => true],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('period_id', 'pmb_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_choice_1', 'org_programs', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('marketing_agent_id', 'pmb_marketing_agents', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pmb_applicants');

        // 4. RIWAYAT KOMISI
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agent_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'applicant_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'amount'        => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'type'          => ['type' => 'ENUM', 'constraint' => ['Fee', 'Bonus', 'Withdrawal'], 'default' => 'Fee'],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved', 'Paid', 'Rejected'], 'default' => 'Pending'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true], // Added for consistency if needed
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('agent_id', 'pmb_marketing_agents', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('applicant_id', 'pmb_applicants', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pmb_commissions');

        // 5. KONFIGURASI KOMISI
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'base_fee'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 500000],
            'wave_1_bonus'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 150000],
            'wave_2_bonus'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 50000],
            'target_3_bonus'    => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 500000],
            'target_5_bonus'    => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 1000000],
            'target_10_bonus'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 2500000],
            'progressive_bonus' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 1500000],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true], // Added
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pmb_commission_configs');

        // Insert Default Data Config
        $this->db->table('pmb_commission_configs')->insert([
            'base_fee'          => 500000,
            'wave_1_bonus'      => 150000,
            'wave_2_bonus'      => 50000,
            'target_3_bonus'    => 500000,
            'target_5_bonus'    => 1000000,
            'target_10_bonus'   => 2500000,
            'progressive_bonus' => 1500000,
            'updated_at'        => date('Y-m-d H:i:s')
        ]);

        // Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_pmb', 'Mengelola Penerimaan Mahasiswa Baru')");
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('access_agent_portal', 'Akses Portal Agen Marketing')");
    }

    public function down()
    {
        $this->forge->dropTable('pmb_commission_configs');
        $this->forge->dropTable('pmb_commissions');
        $this->forge->dropTable('pmb_applicants');
        $this->forge->dropTable('pmb_marketing_agents');
        $this->forge->dropTable('pmb_periods');
        $this->db->query("DELETE FROM permissions WHERE name = 'manage_pmb'");
        $this->db->query("DELETE FROM permissions WHERE name = 'access_agent_portal'");
    }
}