<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * KurikulumSeeder (Enterprise Version)
 * Menyediakan data dasar Kurikulum untuk SD, SMP, dan SMA.
 * Menggunakan logika Upsert berdasarkan kode_kurikulum untuk integritas data.
 */
class KurikulumSeeder extends Seeder
{
    public function run()
    {
        // Definisi Unit/Jenjang yang akan digenerate
        $units = ['SD', 'SMP', 'SMA'];
        
        $data = [];

        foreach ($units as $unit) {
            // 1. Kurikulum Merdeka (Standar Aktif Saat Ini)
            $data[] = [
                'kode_jenjang'   => $unit,
                'kode_kurikulum' => 'KM-' . $unit, 
                'nama_kurikulum' => 'Kurikulum Merdeka ' . $unit,
                'deskripsi'      => 'Kurikulum dengan pembelajaran intrakurikuler yang beragam dengan konten esensial.',
                'keterangan'     => 'Kurikulum utama yang berlaku aktif untuk seluruh tingkat.',
                'status'         => 'aktif',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ];

            // 2. Kurikulum 2013 (Status: Tidak Aktif/Arsip)
            $data[] = [
                'kode_jenjang'   => $unit,
                'kode_kurikulum' => 'K13-' . $unit,
                'nama_kurikulum' => 'Kurikulum 2013 ' . $unit,
                'deskripsi'      => 'Kurikulum berbasis kompetensi yang menekankan pada aspek kognitif, afektif, dan psikomotor.',
                'keterangan'     => 'Hanya digunakan untuk data transisi atau referensi nilai lama.',
                'status'         => 'tidak aktif',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ];

            // 3. KTSP (Status: Arsip Lama)
            $data[] = [
                'kode_jenjang'   => $unit,
                'kode_kurikulum' => 'KTSP-' . $unit,
                'nama_kurikulum' => 'KTSP ' . $unit,
                'deskripsi'      => 'Kurikulum Tingkat Satuan Pendidikan (2006).',
                'keterangan'     => 'Data arsip historis untuk alumni angkatan lama.',
                'status'         => 'tidak aktif',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ];
        }

        // Proses Sinkronisasi (Upsert Logic)
        $countSuccess = 0;
        foreach ($data as $row) {
            $builder = $this->db->table('kurikulum');
            
            // Cek apakah kode_kurikulum sudah ada
            $exists = $builder->where('kode_kurikulum', $row['kode_kurikulum'])->countAllResults();
                               
            if ($exists > 0) {
                // UPDATE: Sync ulang data tetapi pertahankan created_at asli
                $updateData = $row;
                unset($updateData['created_at']);
                
                $builder->where('kode_kurikulum', $row['kode_kurikulum'])
                        ->update($updateData);
            } else {
                // INSERT: Data baru
                $builder->insert($row);
            }
            $countSuccess++;
        }
        
        echo " [SUCCESS] {$countSuccess} Data Kurikulum (SD/SMP/SMA) berhasil disinkronkan.\n";
    }
}