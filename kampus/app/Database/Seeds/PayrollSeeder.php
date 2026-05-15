<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run()
    {
        // 1. Ambil SEMUA Data Pegawai yang Aktif (Dosen & Tendik)
        $employees = $this->db->table('hr_employees')->where('status', 'Aktif')->get()->getResultArray();
        
        // Atur periode penggajian (Bulan ini)
        $period = date('Y-m');
        $now = date('Y-m-d H:i:s');
        $paymentDate = date('Y-m-25 09:00:00'); // Asumsi gajian tiap tanggal 25

        if (empty($employees)) return; // Skip jika tidak ada pegawai

        foreach ($employees as $emp) {
            // Cek apakah slip gaji untuk pegawai ini di periode ini sudah ada
            $exist = $this->db->table('fin_payrolls')
                              ->where('employee_id', $emp['id'])
                              ->where('period', $period)
                              ->countAllResults();

            if ($exist == 0) {
                $items = [];
                $basicSalary = 0;
                $totalAllowance = 0;
                $totalDeduction = 0;

                // =====================================================
                // A. SKENARIO GAJI DOSEN (POLMET SUMATRA)
                // =====================================================
                if ($emp['type'] == 'Dosen') {
                    $basicSalary = 4500000;
                    
                    // Tunjangan Fungsional (Dinamis berdasarkan jabatan)
                    $jabFungsional = $emp['functional_position'] ?? 'Asisten Ahli';
                    $tunjFungsional = 1500000;
                    if ($jabFungsional == 'Lektor Kepala') $tunjFungsional = 3500000;
                    if ($jabFungsional == 'Guru Besar') $tunjFungsional = 5500000;

                    $items[] = ['name' => 'Tunjangan Fungsional (' . $jabFungsional . ')', 'amount' => $tunjFungsional, 'type' => 'earning'];
                    $items[] = ['name' => 'Honor Mengajar (Kelebihan SKS)', 'amount' => rand(10, 15) * 150000, 'type' => 'earning'];
                    $items[] = ['name' => 'Tunjangan Riset Terapan & Inovasi', 'amount' => 1250000, 'type' => 'earning'];
                    
                    // Tunjangan Struktural (Jika menjabat Kaprodi/Direktur)
                    if (!empty($emp['structural_position'])) {
                        $items[] = ['name' => 'Tunjangan Jabatan (' . $emp['structural_position'] . ')', 'amount' => 2500000, 'type' => 'earning'];
                    }

                    // Potongan Dosen
                    $items[] = ['name' => 'Iuran BPJS Kesehatan & Ketenagakerjaan', 'amount' => 250000, 'type' => 'deduction'];
                    $items[] = ['name' => 'Pajak PPh 21', 'amount' => 300000, 'type' => 'deduction'];
                } 
                // =====================================================
                // B. SKENARIO GAJI TENDIK / STAFF
                // =====================================================
                else {
                    $basicSalary = 3200000;
                    $items[] = ['name' => 'Tunjangan Transport & Uang Makan', 'amount' => 850000, 'type' => 'earning'];
                    
                    // Tunjangan Spesifik Berdasarkan Jabatan
                    $jabatan = strtolower($emp['job_position'] ?? '');
                    if (strpos($jabatan, 'lab') !== false || strpos($jabatan, 'teknisi') !== false) {
                        $items[] = ['name' => 'Tunjangan Risiko K3 / Laboratorium', 'amount' => 750000, 'type' => 'earning'];
                    } elseif (strpos($jabatan, 'it') !== false || strpos($jabatan, 'programmer') !== false) {
                        $items[] = ['name' => 'Tunjangan Keahlian Khusus (IT)', 'amount' => 1000000, 'type' => 'earning'];
                    } else {
                        $items[] = ['name' => 'Tunjangan Kinerja / Tukin', 'amount' => 600000, 'type' => 'earning'];
                    }

                    $items[] = ['name' => 'Uang Lembur (Overtime)', 'amount' => rand(5, 15) * 35000, 'type' => 'earning'];
                    
                    // Potongan Tendik
                    $items[] = ['name' => 'Iuran BPJS Kesehatan', 'amount' => 150000, 'type' => 'deduction'];
                    $items[] = ['name' => 'Potongan Koperasi Pegawai', 'amount' => 50000, 'type' => 'deduction'];
                }

                // Kalkulasi Otomatis
                foreach ($items as $item) {
                    if ($item['type'] == 'earning') $totalAllowance += $item['amount'];
                    if ($item['type'] == 'deduction') $totalDeduction += $item['amount'];
                }
                $netSalary = $basicSalary + $totalAllowance - $totalDeduction;

                // Insert Header Slip Gaji
                $this->db->table('fin_payrolls')->insert([
                    'employee_id'     => $emp['id'],
                    'period'          => $period,
                    'basic_salary'    => $basicSalary,
                    'total_allowance' => $totalAllowance,
                    'total_deduction' => $totalDeduction,
                    'net_salary'      => $netSalary,
                    'status'          => 'Paid',
                    'payment_date'    => $paymentDate,
                    'created_at'      => $now
                ]);
                $payrollId = $this->db->insertID();

                // Insert Detail Rincian Gaji
                $insertItems = [];
                foreach ($items as $item) {
                    $insertItems[] = [
                        'payroll_id' => $payrollId,
                        'name'       => $item['name'],
                        'amount'     => $item['amount'],
                        'type'       => $item['type']
                    ];
                }
                $this->db->table('fin_payroll_items')->insertBatch($insertItems);
            }
        }
    }
}