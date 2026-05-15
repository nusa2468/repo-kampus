<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAttendanceTables extends Migration
{
    public function up()
    {
        // 1. TABEL MESIN ABSENSI
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100], // Contoh: Mesin Lobi Utama
            'serial_number'=> ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'secret_key'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Untuk keamanan API
            'location'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'status'      => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive'], 'default' => 'Active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('sys_machines');

        // 2. TABEL LOG MENTAH (Realtime Stream)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'machine_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Link ke Users
            'scan_time'   => ['type' => 'DATETIME'],
            'verify_mode' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Finger/Face'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        // Index untuk performa query cepat
        $this->forge->addKey(['user_id', 'scan_time']); 
        $this->forge->createTable('hr_attendance_logs');

        // 3. TABEL REKAP HARIAN (Processed)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'employee_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Jika Pegawai
            'student_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Jika Mahasiswa
            'date'          => ['type' => 'DATE'],
            'check_in'      => ['type' => 'TIME', 'null' => true],
            'check_out'     => ['type' => 'TIME', 'null' => true],
            'late_minutes'  => ['type' => 'INT', 'default' => 0], // Keterlambatan dalam menit
            'status'        => ['type' => 'ENUM', 'constraint' => ['Hadir', 'Telat', 'Izin', 'Sakit', 'Alpha', 'Libur'], 'default' => 'Alpha'],
            'notes'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['date', 'user_id']);
        $this->forge->createTable('hr_daily_attendance');

        // Tambah Permission
        $this->db->query("INSERT IGNORE INTO permissions (name, description) VALUES ('manage_attendance', 'Mengelola Absensi Pegawai & Siswa')");
    }

    public function down()
    {
        $this->forge->dropTable('hr_daily_attendance');
        $this->forge->dropTable('hr_attendance_logs');
        $this->forge->dropTable('sys_machines');
    }
}