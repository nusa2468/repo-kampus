<?php

namespace App\Controllers\HR;

use App\Controllers\BaseController;

class Attendance extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url', 'text', 'date']);
    }

    /**
     * Dashboard Absensi Harian (Realtime Monitor)
     */
    public function index()
    {
        $date = $this->request->getGet('date') ?? date('Y-m-d');
        $type = $this->request->getGet('type') ?? 'Pegawai'; 

        // 1. Query Data Absensi Harian
        $builder = $this->db->table('hr_daily_attendance da')
            ->select('da.*, u.fullname, u.username, emp.name as emp_name, std.name as std_name, 
                      emp.nik as emp_code, std.nim as std_code')
            ->join('users u', 'u.id = da.user_id')
            ->join('hr_employees emp', 'emp.id = da.employee_id', 'left')
            ->join('std_students std', 'std.id = da.student_id', 'left')
            ->where('da.date', $date);

        if ($type == 'Pegawai') {
            $builder->where('da.employee_id IS NOT NULL');
        } else {
            $builder->where('da.student_id IS NOT NULL');
        }

        $attendance = $builder->orderBy('da.check_in', 'DESC')->get()->getResultArray();

        // 2. Hitung Statistik Harian
        $stats = [
            'hadir' => 0, 'telat' => 0, 'izin' => 0, 'alpha' => 0
        ];
        foreach($attendance as $a) {
            if($a['status'] == 'Hadir') $stats['hadir']++;
            if($a['status'] == 'Telat') $stats['telat']++;
            if(in_array($a['status'], ['Izin', 'Sakit', 'Cuti'])) $stats['izin']++;
            if($a['status'] == 'Alpha') $stats['alpha']++;
        }

        // 3. Ambil List User untuk Dropdown Input Manual
        $usersList = [];
        if ($type == 'Pegawai') {
            $usersList = $this->db->table('hr_employees')
                ->select('user_id, name, nik as code')
                ->where('status', 'Aktif')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray();
        } else {
            $usersList = $this->db->table('std_students')
                ->select('user_id, name, nim as code')
                ->where('status', 'Aktif')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray();
        }

        $data = [
            'title'      => 'Monitoring Absensi Realtime',
            'attendance' => $attendance,
            'f_date'     => $date,
            'f_type'     => $type,
            'stats'      => $stats,
            'usersList'  => $usersList 
        ];

        return view('hr/attendance/index', $data);
    }
    
    /**
     * Fitur Manual Check-in / Input Izin
     */
    public function manual_entry()
    {
        if (!$this->validate([
            'user_id' => 'required',
            'date'    => 'required|valid_date',
            'time'    => 'required',
            'status'  => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data input tidak lengkap.');
        }

        $userId = $this->request->getPost('user_id');
        $date   = $this->request->getPost('date');
        $time   = $this->request->getPost('time'); 
        $status = $this->request->getPost('status');
        $notes  = $this->request->getPost('notes');

        // Log Audit
        $this->db->table('hr_attendance_logs')->insert([
            'user_id'     => $userId,
            'scan_time'   => $date . ' ' . $time . ':00',
            'verify_mode' => 'Manual Input (' . session()->get('username') . ')',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        $emp = $this->db->table('hr_employees')->where('user_id', $userId)->get()->getRow();
        $std = $this->db->table('std_students')->where('user_id', $userId)->get()->getRow();

        $existing = $this->db->table('hr_daily_attendance')
                         ->where('user_id', $userId)
                         ->where('date', $date)
                         ->get()->getRow();

        if ($existing) {
            $updateData = [
                'status'     => $status,
                'notes'      => $notes ? ($existing->notes . ' | ' . $notes) : $existing->notes,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($status == 'Hadir' || $status == 'Telat') {
                if ($existing->check_in && $time > $existing->check_in) {
                    $updateData['check_out'] = $time . ':00';
                } elseif (!$existing->check_in) {
                    $updateData['check_in'] = $time . ':00';
                }
            }
            $this->db->table('hr_daily_attendance')->where('id', $existing->id)->update($updateData);

        } else {
            $late = 0;
            $checkIn = null;

            if (in_array($status, ['Hadir', 'Telat'])) {
                $checkIn = $time . ':00';
                if ($time > '08:00') {
                    $status = 'Telat';
                    $to_time = strtotime($time);
                    $from_time = strtotime('08:00');
                    $late = round(abs($to_time - $from_time) / 60, 0);
                }
            }

            $this->db->table('hr_daily_attendance')->insert([
                'user_id'     => $userId,
                'employee_id' => $emp ? $emp->id : null,
                'student_id'  => $std ? $std->id : null,
                'date'        => $date,
                'check_in'    => $checkIn,
                'check_out'   => null,
                'status'      => $status,
                'late_minutes'=> $late,
                'notes'       => $notes,
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->back()->with('success', 'Data absensi manual berhasil disimpan.');
    }

    /**
     * Halaman Rekap Bulanan (Print Ready)
     */
    public function recap()
    {
        $month = $this->request->getGet('month') ?? date('Y-m');
        $type  = $this->request->getGet('type') ?? 'Pegawai';

        // Query Data Sebulan
        $builder = $this->db->table('hr_daily_attendance da')
            ->select('da.*, u.fullname, emp.name as emp_name, emp.nik, std.name as std_name, std.nim')
            ->join('users u', 'u.id = da.user_id')
            ->join('hr_employees emp', 'emp.id = da.employee_id', 'left')
            ->join('std_students std', 'std.id = da.student_id', 'left')
            ->like('da.date', $month, 'after'); // Filter bulan YYYY-MM
            
        if ($type == 'Pegawai') {
            $builder->where('da.employee_id IS NOT NULL');
        } else {
            $builder->where('da.student_id IS NOT NULL');
        }
        
        $attendance = $builder->orderBy('da.date', 'ASC')
                              ->orderBy('da.check_in', 'ASC')
                              ->get()->getResultArray();
        
        // Grouping Data per User untuk Laporan
        $report = [];
        foreach ($attendance as $row) {
            $id   = $row['user_id'];
            $name = $row['emp_name'] ?? $row['std_name'] ?? $row['fullname'];
            $code = $row['nik'] ?? $row['nim'] ?? '-';
            
            if (!isset($report[$id])) {
                $report[$id] = [
                    'name' => $name,
                    'code' => $code,
                    'log'  => [],
                    'summary' => ['Hadir' => 0, 'Telat' => 0, 'Izin' => 0, 'Alpha' => 0]
                ];
            }
            
            // Simpan log harian
            $day = (int) date('d', strtotime($row['date']));
            $report[$id]['log'][$day] = $row;
            
            // Hitung Summary
            $status = $row['status'];
            if ($status == 'Sakit' || $status == 'Cuti') $status = 'Izin'; // Grouping
            
            if (isset($report[$id]['summary'][$status])) {
                $report[$id]['summary'][$status]++;
            }
        }

        $data = [
            'title'  => "Laporan Absensi Bulanan - $type",
            'month'  => $month,
            'type'   => $type,
            'report' => $report,
            'daysInMonth' => date('t', strtotime($month . '-01'))
        ];
        
        return view('hr/attendance/recap', $data);
    }
}