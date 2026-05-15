<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run()
    {
        // 1. Jenis Pembayaran
        $types = [
            ['name' => 'Uang Pangkal / SPI', 'amount' => 12500000, 'type' => 'OneTime'],
            ['name' => 'SPP Tetap Semester', 'amount' => 4500000, 'type' => 'Semester'],
            ['name' => 'Biaya Praktikum & Laboratorium', 'amount' => 2500000, 'type' => 'Semester'],
            ['name' => 'Biaya Wisuda & Sertifikasi', 'amount' => 3500000, 'type' => 'OneTime'],
            ['name' => 'Denda Keterlambatan', 'amount' => 150000, 'type' => 'OneTime'],
        ];
        
        foreach ($types as $type) {
            $exist = $this->db->table('fin_payment_types')->where('name', $type['name'])->countAllResults();
            if ($exist == 0) {
                $type['created_at'] = date('Y-m-d H:i:s');
                $this->db->table('fin_payment_types')->insert($type);
            }
        }
        
        // 2. Buat Tagihan Dummy untuk SEMUA MAHASISWA AKTIF (15 Orang)
        $students = $this->db->table('std_students')->where('status', 'Aktif')->get()->getResultArray();
        $activeYear = $this->db->table('acad_years')->where('is_active', 1)->get()->getRow();
        
        $sppType = $this->db->table('fin_payment_types')->where('name', 'SPP Tetap Semester')->get()->getRow();
        $prakType = $this->db->table('fin_payment_types')->where('name', 'Biaya Praktikum & Laboratorium')->get()->getRow();
        $admin = $this->db->table('users')->where('username', 'admin')->get()->getRow();

        if ($activeYear && $sppType && !empty($students)) {
            $counter = 0;
            foreach ($students as $student) {
                $counter++;
                
                // Variasi Status Pembayaran untuk memeriahkan Grafik Dashboard
                $statusSpp = 'Unpaid';
                if ($counter % 2 == 0) $statusSpp = 'Paid';
                elseif ($counter % 3 == 0) $statusSpp = 'Pending';
                
                // A. INSERT TAGIHAN SPP UNTUK SEMUA MAHASISWA
                $invoiceSpp = 'INV-SPP-' . date('Ym') . '-' . str_pad($student['id'], 4, '0', STR_PAD_LEFT);
                $existSpp = $this->db->table('fin_bills')->where('invoice_number', $invoiceSpp)->countAllResults();
                
                if ($existSpp == 0) {
                    $this->db->table('fin_bills')->insert([
                        'student_id'      => $student['id'],
                        'payment_type_id' => $sppType->id,
                        'acad_year_id'    => $activeYear->id,
                        'invoice_number'  => $invoiceSpp,
                        'amount'          => $sppType->amount,
                        'due_date'        => date('Y-m-d', strtotime('2026-09-30')),
                        'status'          => $statusSpp,
                        'created_at'      => date('Y-m-d H:i:s')
                    ]);
                    $sppBillId = $this->db->insertID();

                    // Jika Paid, buatkan riwayat transaksinya agar Kwitansi bisa dicetak
                    if ($statusSpp == 'Paid') {
                        $this->db->table('fin_transactions')->insert([
                            'reference_code' => 'TRX-' . date('Ymd') . '-' . rand(1000, 9999) . $student['id'],
                            'bill_id'        => $sppBillId,
                            'payment_date'   => date('Y-m-d H:i:s', strtotime('-'.rand(1, 10).' days')),
                            'amount_paid'    => $sppType->amount,
                            'payment_method' => 'Transfer Bank Mandiri',
                            'status'         => 'Verified',
                            'verified_by'    => $admin ? $admin->id : 1,
                            'notes'          => 'Lunas via Auto-Seeder.',
                            'created_at'     => date('Y-m-d H:i:s')
                        ]);
                    }
                }

                // B. INSERT TAGIHAN PRAKTIKUM (Hanya untuk 1/3 mahasiswa secara acak)
                if ($prakType && $counter % 3 == 1) {
                    $invoicePrak = 'INV-PRK-' . date('Ym') . '-' . str_pad($student['id'], 4, '0', STR_PAD_LEFT);
                    $existPrak = $this->db->table('fin_bills')->where('invoice_number', $invoicePrak)->countAllResults();
                    
                    if ($existPrak == 0) {
                        $this->db->table('fin_bills')->insert([
                            'student_id'      => $student['id'],
                            'payment_type_id' => $prakType->id,
                            'acad_year_id'    => $activeYear->id,
                            'invoice_number'  => $invoicePrak,
                            'amount'          => $prakType->amount,
                            'due_date'        => date('Y-m-d', strtotime('2026-09-30')),
                            'status'          => 'Paid', // Lunas
                            'created_at'      => date('Y-m-d H:i:s')
                        ]);
                        $prakBillId = $this->db->insertID();

                        $this->db->table('fin_transactions')->insert([
                            'reference_code' => 'TRX-' . date('Ymd') . '-' . rand(1000, 9999) . $student['id'] . 'P',
                            'bill_id'        => $prakBillId,
                            'payment_date'   => date('Y-m-d H:i:s', strtotime('-'.rand(1, 5).' days')),
                            'amount_paid'    => $prakType->amount,
                            'payment_method' => 'VA BNI',
                            'status'         => 'Verified',
                            'verified_by'    => $admin ? $admin->id : 1,
                            'created_at'     => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }
        }
        
        // 3. Update Permission 'manage_finance'
        $perm = $this->db->table('permissions')->where('name', 'manage_finance')->get()->getRow();
        if ($perm) {
            $rolesToGrant = ['admin', 'superadmin', 'karyawan'];
            $roles = $this->db->table('roles')->whereIn('name', $rolesToGrant)->get()->getResultArray();
            
            foreach ($roles as $r) {
                $this->db->query("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES ({$r['id']}, {$perm->id})");
            }
        }
    }
}