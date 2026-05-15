<?php

namespace App\Controllers\API;

use CodeIgniter\RESTful\ResourceController;

class AttendanceApi extends ResourceController
{
    protected $format = 'json';

    /**
     * Endpoint untuk menerima data dari Mesin (Push SDK / ADMS)
     * URL: /api/attendance/push
     * Method: POST
     */
    public function push()
    {
        $db = \Config\Database::connect();
        
        // 1. Ambil Data JSON
        $json = $this->request->getJSON();
        
        if (!$json) {
            return $this->fail('Invalid JSON Data', 400);
        }

        // Simulasi struktur data umum mesin (misal: SN, UserID, Time)
        // Data: { "sn": "X123", "logs": [ {"uid": 1, "time": "2026-02-09 08:00:00"} ] }
        
        $machineSn = $json->sn ?? null;
        $logs = $json->logs ?? [];

        // 2. Validasi Mesin
        $machine = $db->table('sys_machines')->where('serial_number', $machineSn)->get()->getRow();
        if (!$machine) {
            // Jika mesin belum terdaftar, bisa auto-register atau tolak (disini kita tolak)
            return $this->fail('Machine not registered', 401);
        }

        $inserted = 0;
        foreach ($logs as $log) {
            $userId = $log->uid; // Asumsi UID di mesin = ID User di DB
            $time   = $log->time;

            // 3. Simpan Log Mentah
            $db->table('hr_attendance_logs')->insert([
                'machine_id' => $machine->id,
                'user_id'    => $userId,
                'scan_time'  => $time,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // 4. Proses Rekap Harian (Realtime Logic)
            $this->processDaily($userId, $time);
            $inserted++;
        }

        return $this->respondCreated(['status' => 'success', 'inserted' => $inserted]);
    }

    /**
     * Logika Bisnis: Menentukan Masuk/Pulang otomatis
     */
    private function processDaily($userId, $scanTime)
    {
        $db = \Config\Database::connect();
        $date = date('Y-m-d', strtotime($scanTime));
        $time = date('H:i:s', strtotime($scanTime));

        // Cek data pegawai/mahasiswa untuk relasi
        $emp = $db->table('hr_employees')->where('user_id', $userId)->get()->getRow();
        $std = $db->table('std_students')->where('user_id', $userId)->get()->getRow();

        // Cek apakah sudah ada record hari ini
        $daily = $db->table('hr_daily_attendance')
                    ->where('user_id', $userId)
                    ->where('date', $date)
                    ->get()->getRow();

        if (!$daily) {
            // CHECK IN (Absen Pertama hari ini)
            $status = 'Hadir';
            $late = 0;

            // Aturan Jam Masuk (Contoh: Jam 08:00)
            if ($time > '08:00:00') {
                $status = 'Telat';
                // Hitung selisih menit
                $to_time = strtotime($time);
                $from_time = strtotime('08:00:00');
                $late = round(abs($to_time - $from_time) / 60, 0);
            }

            $db->table('hr_daily_attendance')->insert([
                'user_id'     => $userId,
                'employee_id' => $emp ? $emp->id : null,
                'student_id'  => $std ? $std->id : null,
                'date'        => $date,
                'check_in'    => $time,
                'status'      => $status,
                'late_minutes'=> $late,
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } else {
            // CHECK OUT (Absen Terakhir hari ini -> Update Check Out)
            // Hanya update jika waktu scan lebih besar dari check_in dan check_out sebelumnya
            if ($time > $daily->check_in && ($daily->check_out == null || $time > $daily->check_out)) {
                $db->table('hr_daily_attendance')
                   ->where('id', $daily->id)
                   ->update([
                       'check_out' => $time,
                       'updated_at' => date('Y-m-d H:i:s')
                   ]);
            }
        }
    }
}