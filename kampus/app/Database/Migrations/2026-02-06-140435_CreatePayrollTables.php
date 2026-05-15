<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayrollTables extends Migration
{
    public function up()
    {
        // 1. TABEL PENGGAJIAN HEADER (fin_payrolls)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'employee_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'period'        => ['type' => 'VARCHAR', 'constraint' => 7], // Format: YYYY-MM
            'basic_salary'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'total_allowance'=>['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0], // Total Tunjangan
            'total_deduction'=>['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0], // Total Potongan
            'net_salary'    => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0], // Gaji Bersih
            'payment_date'  => ['type' => 'DATETIME', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Draft', 'Paid'], 'default' => 'Draft'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('employee_id', 'hr_employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fin_payrolls');

        // 2. TABEL DETAIL KOMPONEN GAJI (fin_payroll_items)
        // Menyimpan rincian: Tunjangan Transport, Honor SKS, Potongan BPJS, dll
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'payroll_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100], // Misal: "Honor Mengajar (12 SKS)"
            'amount'        => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'type'          => ['type' => 'ENUM', 'constraint' => ['earning', 'deduction'], 'default' => 'earning'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('payroll_id', 'fin_payrolls', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fin_payroll_items');
    }

    public function down()
    {
        $this->forge->dropTable('fin_payroll_items', true);
        $this->forge->dropTable('fin_payrolls', true);
    }
}