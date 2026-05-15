<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Mesin Absensi
        $machines = [
            [
                'name'          => 'Mesin Lobi Utama',
                'serial_number' => 'SN-LOBI-001',
                'ip_address'    => '192.168.1.201',
                'secret_key'    => 'secret123',
                'location'      => 'Lobi Gedung A',
                'status'        => 'Active',
                'created_at'    => date('Y-m-d H:i:s')
            ],
            [
                'name'          => 'Mesin Perpustakaan',
                'serial_number' => 'SN-LIB-002',
                'ip_address'    => '192.168.1.202',
                'secret_key'    => 'secret456',
                'location'      => 'Perpustakaan Lt. 1',
                'status'        => 'Active',
                'created_at'    => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('sys_machines')->insertBatch($machines);
        $machineId = $this->db->insertID(); // Ambil ID mesin pertama

        // 2. Ambil Data User (Dosen & Mahasiswa) untuk Dummy Log
        // Pastikan user ini ada (dari AuthSeeder)
        $dosen = $this->db->table('users')->where('username', 'dosen_tn')->get()->getRow();
        $mhs   = $this->db->table('users')->where('username', 'mahasiswa_tn')->get()->getRow();
        
        $emp   = $dosen ? $this->db->table('hr_employees')->where('user_id', $dosen->id)->get()->getRow() : null;
        $std   = $mhs ? $this->db->table('std_students')->where('user_id', $mhs->id)->get()->getRow() : null;

        // 3. Seed Attendance Logs & Daily Recap (Simulasi 3 Hari Terakhir)
        $dates = [
            date('Y-m-d', strtotime('-2 days')),
            date('Y-m-d', strtotime('-1 days')),
            date('Y-m-d') // Hari ini
        ];

        $logs = [];
        $daily = [];

        foreach ($dates as $date) {
            // --- DOSEN (Masuk 07:50, Pulang 16:05 - Rutin Hadir) ---
            if ($dosen && $emp) {
                // Log Masuk
                $logs[] = [
                    'machine_id'  => $machineId,
                    'user_id'     => $dosen->id,
                    'scan_time'   => $date . ' 07:50:00',
                    'verify_mode' => 'Finger',
                    'created_at'  => date('Y-m-d H:i:s')
                ];
                // Log Pulang (Untuk hari ini anggap belum pulang jika pagi)
                if ($date != date('Y-m-d') || date('H') > '16:00') {
                    $logs[] = [
                        'machine_id'  => $machineId,
                        'user_id'     => $dosen->id,
                        'scan_time'   => $date . ' 16:05:00',
                        'verify_mode' => 'Finger',
                        'created_at'  => date('Y-m-d H:i:s')
                    ];
                }
                
                // Recap Harian
                $daily[] = [
                    'user_id'      => $dosen->id,
                    'employee_id'  => $emp->id,
                    'student_id'   => null,
                    'date'         => $date,
                    'check_in'     => '07:50:00',
                    'check_out'    => ($date != date('Y-m-d') || date('H') > '16:00') ? '16:05:00' : null,
                    'late_minutes' => 0,
                    'status'       => 'Hadir',
                    'notes'        => null,
                    'created_at'   => date('Y-m-d H:i:s')
                ];
            }

            // --- MAHASISWA (Variasi: Hadir & Telat) ---
            if ($mhs && $std) {
                // Simulasi: Hari ini telat, kemarin tepat waktu
                $isLate = ($date == date('Y-m-d'));
                $checkInTime = $isLate ? '08:15:00' : '07:55:00'; 
                $status = $isLate ? 'Telat' : 'Hadir';
                $late = $isLate ? 15 : 0;

                // Log Masuk
                $logs[] = [
                    'machine_id'  => $machineId,
                    'user_id'     => $mhs->id,
                    'scan_time'   => $date . ' ' . $checkInTime,
                    'verify_mode' => 'Face',
                    'created_at'  => date('Y-m-d H:i:s')
                ];
                
                // Recap
                $daily[] = [
                    'user_id'      => $mhs->id,
                    'employee_id'  => null,
                    'student_id'   => $std->id,
                    'date'         => $date,
                    'check_in'     => $checkInTime,
                    'check_out'    => null, // Mahasiswa sering lupa tap pulang
                    'late_minutes' => $late,
                    'status'       => $status,
                    'notes'        => null,
                    'created_at'   => date('Y-m-d H:i:s')
                ];
            }
        }

        if (!empty($logs)) {
            $this->db->table('hr_attendance_logs')->insertBatch($logs);
        }
        if (!empty($daily)) {
            $this->db->table('hr_daily_attendance')->insertBatch($daily);
        }
    }
}