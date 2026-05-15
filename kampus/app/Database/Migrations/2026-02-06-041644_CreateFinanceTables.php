<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFinanceTables extends Migration
{
    public function up()
    {
        // 1. JENIS PEMBAYARAN (fin_payment_types)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100], // SPP, Uang Gedung, Wisuda
            'amount'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0], // Nominal Default
            'type'          => ['type' => 'ENUM', 'constraint' => ['OneTime', 'Semester'], 'default' => 'Semester'],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true], // Added deleted_at
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('fin_payment_types');

        // 2. TAGIHAN MAHASISWA (fin_bills)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'acad_year_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Jika terkait semester
            'invoice_number'=> ['type' => 'VARCHAR', 'constraint' => 50],
            'amount'        => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'due_date'      => ['type' => 'DATE'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Unpaid', 'Pending', 'Paid', 'Overdue'], 'default' => 'Unpaid'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true], // Added deleted_at
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'std_students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('payment_type_id', 'fin_payment_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('acad_year_id', 'acad_years', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('fin_bills');

        // 3. TRANSAKSI PEMBAYARAN (fin_transactions)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'reference_code'=> ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true], // KODE TRANSAKSI UNIK (BARU)
            'bill_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_date'  => ['type' => 'DATETIME'],
            'amount_paid'   => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'payment_method'=> ['type' => 'VARCHAR', 'constraint' => 50], // Transfer, Cash, VA
            'proof_file'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Bukti Transfer
            'status'        => ['type' => 'ENUM', 'constraint' => ['Pending', 'Verified', 'Rejected'], 'default' => 'Pending'],
            'verified_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // User ID Staff
            'notes'         => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true], // Added deleted_at
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bill_id', 'fin_bills', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fin_transactions');

        // Tambah Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_finance', 'Mengelola Keuangan dan Tagihan')");
    }

    public function down()
    {
        // Matikan FK Check agar Drop Table berjalan aman
        $this->db->disableForeignKeyChecks();
        
        $this->forge->dropTable('fin_transactions', true);
        $this->forge->dropTable('fin_bills', true);
        $this->forge->dropTable('fin_payment_types', true);
        $this->db->query("DELETE FROM permissions WHERE name = 'manage_finance'");
        
        $this->db->enableForeignKeyChecks();
    }
}