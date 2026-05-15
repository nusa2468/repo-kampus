<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class TahunajaranSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        // 1. Non-aktifkan Foreign Key Check sementara
        $db->query('SET FOREIGN_KEY_CHECKS=0');

        $tableName = 'tahun_ajaran';
        $now = Time::now();
        $currentDate = $now->format('Y-m-d');
        $timestamp = $now->toDateTimeString();

        // 2. Konfigurasi Loop
        $startYear = 2020; // Mulai dari 2020 sesuai permintaan
        $endYear   = $now->getYear() + 1; // Generate sampai tahun depan untuk persiapan

        $data = [];

        // 3. Loop Generate Data (2020 s/d Tahun Depan)
        for ($y = $startYear; $y <= $endYear; $y++) {
            $tahunAjaran = $y . '/' . ($y + 1);

            // --- Semester Ganjil (Juli - Desember) ---
            $startGanjil = "$y-07-01";
            $endGanjil   = "$y-12-31";
            
            // Cek apakah hari ini berada dalam rentang Ganjil tahun ini
            $isGanjilAktif = ($currentDate >= $startGanjil && $currentDate <= $endGanjil);

            $data[] = [
                'tahun_ajaran'    => $tahunAjaran,
                'semester'        => 'Ganjil',
                'status'          => $isGanjilAktif ? 'aktif' : 'tidak aktif',
                'tanggal_mulai'   => $startGanjil,
                'tanggal_selesai' => $endGanjil,
                'keterangan'      => "Semester Ganjil T.A. $tahunAjaran",
                'kode_jenjang'    => null, // Global
                'created_at'      => $timestamp,
                'updated_at'      => $timestamp,
            ];

            // --- Semester Genap (Januari - Juni Tahun Berikutnya) ---
            $nextY = $y + 1;
            $startGenap = "$nextY-01-01";
            $endGenap   = "$nextY-06-30";

            // Cek apakah hari ini berada dalam rentang Genap
            $isGenapAktif = ($currentDate >= $startGenap && $currentDate <= $endGenap);

            $data[] = [
                'tahun_ajaran'    => $tahunAjaran,
                'semester'        => 'Genap',
                'status'          => $isGenapAktif ? 'aktif' : 'tidak aktif',
                'tanggal_mulai'   => $startGenap,
                'tanggal_selesai' => $endGenap,
                'keterangan'      => "Semester Genap T.A. $tahunAjaran",
                'kode_jenjang'    => null, // Global
                'created_at'      => $timestamp,
                'updated_at'      => $timestamp,
            ];
        }

        // 4. Proses Insert yang Aman
        if ($db->tableExists($tableName)) {
            
            // Mendapatkan nama kolom yang ada di tabel saat ini
            $fieldNames = $db->getFieldNames($tableName);
            
            $dataToInsert = [];
            foreach ($data as $row) {
                $newRow = [];
                
                // Mapping kolom agar aman
                $possibleColumns = [
                    'tahun_ajaran', 'semester', 'status', 
                    'tanggal_mulai', 'tanggal_selesai', 'keterangan', 
                    'kode_jenjang', 
                    'created_at', 'updated_at'
                ];

                foreach ($possibleColumns as $column) {
                    if (in_array($column, $fieldNames)) {
                        if (array_key_exists($column, $row)) {
                            $newRow[$column] = $row[$column];
                        } elseif ($column === 'kode_jenjang') {
                            $newRow[$column] = null; 
                        }
                    }
                }

                if (!empty($newRow)) {
                    $dataToInsert[] = $newRow;
                }
            }

            // Jalankan insert batch
            if (!empty($dataToInsert)) {
                // Pastikan tidak ada status aktif ganda sebelum insert (safety)
                $db->table($tableName)->update(['status' => 'tidak aktif']);

                $db->table($tableName)->insertBatch($dataToInsert);
                echo "Seeder Berhasil: Data Tahun Ajaran dari 2020 s/d " . ($endYear + 1) . " telah dibuat.\n";
            }
        } else {
            echo "Tabel '$tableName' tidak ditemukan. Skipping seeder.\n";
        }

        // 5. Aktifkan kembali Foreign Key Check
        $db->query('SET FOREIGN_KEY_CHECKS=1');
    }
}