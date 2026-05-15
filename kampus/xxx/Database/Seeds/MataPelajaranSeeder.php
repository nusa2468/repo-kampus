<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder Mata Pelajaran (Versi Perbaikan Integritas)
 * Memastikan data SD, SMP, dan SMA tidak bercampur.
 * Menambahkan kolom 'tingkat' untuk spesifikasi kelas.
 */
class MataPelajaranSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        // --- 1. MEMBERSIHKAN DATA LAMA (Opsional: Uncomment jika ingin reset total) ---
        // $db->table('mata_pelajaran')->truncate();

        // --- 2. AMBIL ID KURIKULUM BERDASARKAN UNIT ---
        // Pastikan tabel 'kurikulum' ada dan memiliki data aktif untuk setiap jenjang
        $kurikulumSD  = $db->table('kurikulum')->where('kode_jenjang', 'SD')->where('status', 'aktif')->get()->getRowArray();
        $kurikulumSMP = $db->table('kurikulum')->where('kode_jenjang', 'SMP')->where('status', 'aktif')->get()->getRowArray();
        $kurikulumSMA = $db->table('kurikulum')->where('kode_jenjang', 'SMA')->where('status', 'aktif')->get()->getRowArray();

        // Fallback dummy ID jika tabel kurikulum belum siap (Agar seeder tidak error fatal)
        $idSd  = $kurikulumSD['id'] ?? 1;
        $idSmp = $kurikulumSMP['id'] ?? 2;
        $idSma = $kurikulumSMA['id'] ?? 3;

        $data = [];

        // --- 3. DATA UNTUK UNIT SD (Kelas 1 - 6) ---
        $sdItems = [
            ['kode' => 'SD-PAI', 'nama' => 'Pendidikan Agama Islam', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SD-PKN', 'nama' => 'Pendidikan Pancasila', 'kelompok' => 'A', 'jp' => 2],
            ['kode' => 'SD-BIN', 'nama' => 'Bahasa Indonesia', 'kelompok' => 'A', 'jp' => 6],
            ['kode' => 'SD-MAT', 'nama' => 'Matematika', 'kelompok' => 'A', 'jp' => 5],
            ['kode' => 'SD-IPAS', 'nama' => 'Ilmu Pengetahuan Alam dan Sosial', 'kelompok' => 'A', 'jp' => 5],
            ['kode' => 'SD-PJOK', 'nama' => 'PJOK', 'kelompok' => 'B', 'jp' => 3],
            ['kode' => 'SD-SBK', 'nama' => 'Seni Budaya', 'kelompok' => 'B', 'jp' => 3],
            ['kode' => 'SD-ENG', 'nama' => 'Bahasa Inggris', 'kelompok' => 'B', 'jp' => 2],
            ['kode' => 'SD-MLK', 'nama' => 'Muatan Lokal', 'kelompok' => 'B', 'jp' => 2],
        ];

        // Loop untuk setiap tingkat kelas SD (1-6)
        for ($kelas = 1; $kelas <= 6; $kelas++) {
            foreach ($sdItems as $item) {
                $data[] = $this->prepareData($item, $idSd, 'SD', $kelas);
            }
        }

        // --- 4. DATA UNTUK UNIT SMP (Kelas 7 - 9) ---
        $smpItems = [
            ['kode' => 'SMP-PAI', 'nama' => 'Pendidikan Agama Islam', 'kelompok' => 'A', 'jp' => 3],
            ['kode' => 'SMP-PKN', 'nama' => 'Pendidikan Pancasila', 'kelompok' => 'A', 'jp' => 3],
            ['kode' => 'SMP-BIN', 'nama' => 'Bahasa Indonesia', 'kelompok' => 'A', 'jp' => 6],
            ['kode' => 'SMP-MAT', 'nama' => 'Matematika', 'kelompok' => 'A', 'jp' => 5],
            ['kode' => 'SMP-IPA', 'nama' => 'IPA', 'kelompok' => 'A', 'jp' => 5],
            ['kode' => 'SMP-IPS', 'nama' => 'IPS', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SMP-BIG', 'nama' => 'Bahasa Inggris', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SMP-INF', 'nama' => 'Informatika', 'kelompok' => 'A', 'jp' => 3],
            ['kode' => 'SMP-PJOK', 'nama' => 'PJOK', 'kelompok' => 'B', 'jp' => 3],
            ['kode' => 'SMP-SBK', 'nama' => 'Seni Budaya', 'kelompok' => 'B', 'jp' => 3],
        ];

        // Loop untuk setiap tingkat kelas SMP (7-9)
        for ($kelas = 7; $kelas <= 9; $kelas++) {
            foreach ($smpItems as $item) {
                $data[] = $this->prepareData($item, $idSmp, 'SMP', $kelas);
            }
        }

        // --- 5. DATA UNTUK UNIT SMA (Kelas 10 - 12) ---
        $smaItems = [
            // Mata Pelajaran Umum
            ['kode' => 'SMA-PAI', 'nama' => 'Pendidikan Agama Islam', 'kelompok' => 'A', 'jp' => 3],
            ['kode' => 'SMA-PKN', 'nama' => 'Pendidikan Pancasila', 'kelompok' => 'A', 'jp' => 2],
            ['kode' => 'SMA-BIN', 'nama' => 'Bahasa Indonesia', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SMA-MAT', 'nama' => 'Matematika Wajib', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SMA-BIG', 'nama' => 'Bahasa Inggris', 'kelompok' => 'A', 'jp' => 4],
            ['kode' => 'SMA-SEJ', 'nama' => 'Sejarah', 'kelompok' => 'A', 'jp' => 2],
            ['kode' => 'SMA-PJOK', 'nama' => 'PJOK', 'kelompok' => 'B', 'jp' => 3],
            ['kode' => 'SMA-SBK', 'nama' => 'Seni Budaya', 'kelompok' => 'B', 'jp' => 2],
            // Peminatan MIPA
            ['kode' => 'SMA-FIS', 'nama' => 'Fisika', 'kelompok' => 'C', 'jp' => 5],
            ['kode' => 'SMA-KIM', 'nama' => 'Kimia', 'kelompok' => 'C', 'jp' => 5],
            ['kode' => 'SMA-BIO', 'nama' => 'Biologi', 'kelompok' => 'C', 'jp' => 5],
            ['kode' => 'SMA-MAT-P', 'nama' => 'Matematika Peminatan', 'kelompok' => 'C', 'jp' => 5],
            // Peminatan IPS
            ['kode' => 'SMA-EKO', 'nama' => 'Ekonomi', 'kelompok' => 'C', 'jp' => 5],
            ['kode' => 'SMA-SOS', 'nama' => 'Sosiologi', 'kelompok' => 'C', 'jp' => 5],
            ['kode' => 'SMA-GEO', 'nama' => 'Geografi', 'kelompok' => 'C', 'jp' => 5],
        ];

        // Loop untuk setiap tingkat kelas SMA (10-12)
        for ($kelas = 10; $kelas <= 12; $kelas++) {
            foreach ($smaItems as $item) {
                $data[] = $this->prepareData($item, $idSma, 'SMA', $kelas);
            }
        }

        // --- 6. PROSES INSERT ---
        if (!empty($data)) {
            // Menggunakan insertBatch dengan ignore(true) untuk menghindari error duplicate entry jika dijalankan ulang
            $db->table('mata_pelajaran')->ignore(true)->insertBatch($data);
        }
    }

    /**
     * Helper untuk menyusun array data sesuai skema tabel
     */
    private function prepareData($item, $kurikulumId, $jenjang, $tingkat)
    {
        // Ubah format kode dari 'SD-MAT' menjadi 'SD.MAT'
        $kodeBase = str_replace('-', '.', $item['kode']);
        
        // Tambahkan digit tingkat dengan padding (misal: 1 jadi 01)
        // Hasil akhir: SD.MAT.01
        $kodeFinal = $kodeBase . '.' . str_pad($tingkat, 2, '0', STR_PAD_LEFT);

        return [
            'kurikulum_id'      => $kurikulumId,
            'kode_jenjang'      => $jenjang,
            'tingkat'           => $tingkat,
            'kode_mapel'        => $kodeFinal, 
            'nama_mapel'        => $item['nama'],
            'kelompok'          => $item['kelompok'],
            'status'            => 'aktif',
            'jumlah_jp'         => $item['jp'],
            'bobot_tugas'       => 0.40,
            'bobot_uts'         => 0.20,
            'bobot_uas'         => 0.30,
            'bobot_absensi'     => 0.10,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];
    }
}