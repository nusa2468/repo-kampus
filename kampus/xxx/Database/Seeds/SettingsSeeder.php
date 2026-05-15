<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now();
        
        // Nonaktifkan check foreign key dan bersihkan data lama
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0;');
        $this->db->table('settings')->truncate();
        $this->db->table('jenjang_sekolah')->truncate();

        // --- 1. SEEDING TABEL: jenjang_sekolah (Master Data Unit) ---
        $jenjangData = [
            [
                'nama_jenjang' => 'Pusat Yayasan (Global)',
                'kode_jenjang' => 'Global',
                'urutan'       => 1,
                'status'       => 'aktif',
                'keterangan'   => 'Kantor pusat administrasi dan manajemen yayasan.',
                'created_at'   => $now, 'updated_at'   => $now
            ],
            [
                'nama_jenjang' => 'SDIT Al-Azhar Jaya Indonesia',
                'kode_jenjang' => 'SD',
                'urutan'       => 2,
                'status'       => 'aktif',
                'keterangan'   => 'Unit pendidikan tingkat dasar (Elementary School).',
                'created_at'   => $now, 'updated_at'   => $now
            ],
            [
                'nama_jenjang' => 'SMPIT Al-Azhar Jaya Indonesia',
                'kode_jenjang' => 'SMP',
                'urutan'       => 3,
                'status'       => 'aktif',
                'keterangan'   => 'Unit pendidikan tingkat menengah pertama (Junior High School).',
                'created_at'   => $now, 'updated_at'   => $now
            ],
            [
                'nama_jenjang' => 'SMAIT Al-Azhar Jaya Indonesia',
                'kode_jenjang' => 'SMA',
                'urutan'       => 4,
                'status'       => 'aktif',
                'keterangan'   => 'Unit pendidikan tingkat menengah atas (Senior High School).',
                'created_at'   => $now, 'updated_at'   => $now
            ],
        ];
        $this->db->table('jenjang_sekolah')->insertBatch($jenjangData);

        // --- 2. SEEDING TABEL: settings (Konfigurasi & Profil) ---
        $data = [];

        // --- DATA GLOBAL (YAYASAN) ---
        $globalConfigs = [
            ['key' => 'nama_yayasan',    'value' => 'Yayasan Pendidikan Al-Azhar Jaya Indonesia'],
            ['key' => 'nama_sekolah',    'value' => 'Pusat Pendidikan Al-Azhar Jaya Indonesia'],
            ['key' => 'motto',           'value' => 'Membangun Peradaban dengan Ilmu dan Amal'],
            ['key' => 'email',           'value' => 'info@aji.zb'],
            ['key' => 'telepon',         'value' => '021-1234567'],
            ['key' => 'alamat',          'value' => 'Jl. Siri Prada, Kota Inovasi'],
            ['key' => 'kepala_sekolah',  'value' => 'H. Novian Akbar, ST (Ketua Yayasan)'],
            ['key' => 'sejarah',         'value' => 'Didirikan pada tahun 1995 untuk menyediakan akses pendidikan Islam berkualitas tinggi yang mengintegrasikan spiritualitas dengan sains modern.'],
            ['key' => 'visi',            'value' => 'Menjadi pusat keunggulan pendidikan Islam yang integratif dan kompetitif.'],
            ['key' => 'misi',            'value' => "1. Kurikulum berbasis karakter Qurani.\n2. Infrastruktur teknologi modern.\n3. Jaringan kolaborasi global."],
        ];

        // --- DATA SD ---
        $sdConfigs = [
            ['key' => 'nama_sekolah',    'value' => 'SDIT Al-Azhar Jaya Indonesia'],
            ['key' => 'motto',           'value' => 'Cerdas, Kreatif, Berakhlak Mulia'],
            ['key' => 'email',           'value' => 'info@sdit.aji.zb'],
            ['key' => 'telepon',         'value' => '021-1234568'],
            ['key' => 'alamat',          'value' => 'Jl. Siri Prada (Gedung A)'],
            ['key' => 'kepala_sekolah',  'value' => 'Hj. Choiriawati, ST'],
            ['key' => 'sejarah',         'value' => 'Beroperasi sejak 1998 sebagai unit pertama yayasan dengan fokus pada tahfidz dan karakter dini.'],
            ['key' => 'visi',            'value' => 'Terwujudnya generasi hafidz, mandiri, dan cinta lingkungan.'],
            ['key' => 'misi',            'value' => "1. Pembiasaan ibadah harian.\n2. Pembelajaran aktif berbasis alam.\n3. Penanaman kemandirian siswa."],
        ];

        // --- DATA SMP ---
        $smpConfigs = [
            ['key' => 'nama_sekolah',    'value' => 'SMPIT Al-Azhar Jaya Indonesia'],
            ['key' => 'motto',           'value' => 'Unggul dalam Prestasi, Santun dalam Perilaku'],
            ['key' => 'email',           'value' => 'info@smpit.aji.zb'],
            ['key' => 'telepon',         'value' => '021-1234569'],
            ['key' => 'alamat',          'value' => 'Jl. Siri Prada (Gedung B)'],
            ['key' => 'kepala_sekolah',  'value' => 'Dr. Ahmad Subarjo, M.Pd.'],
            ['key' => 'sejarah',         'value' => 'Didirikan tahun 2005 untuk memperkuat transisi remaja dengan disiplin adab dan teknologi.'],
            ['key' => 'visi',            'value' => 'Terbaik dalam pembinaan adab dan literasi digital.'],
            ['key' => 'misi',            'value' => "1. Digitalisasi pembelajaran.\n2. Pengabdian masyarakat.\n3. Riset siswa."],
        ];

        // --- DATA SMA ---
        $smaConfigs = [
            ['key' => 'nama_sekolah',    'value' => 'SMAIT Al-Azhar Jaya Indonesia'],
            ['key' => 'motto',           'value' => 'Menyiapkan Pemimpin Masa Depan Berintegritas'],
            ['key' => 'email',           'value' => 'info@smait.aji.zb'],
            ['key' => 'telepon',         'value' => '021-1234570'],
            ['key' => 'alamat',          'value' => 'Jl. Siri Prada No. 01 (Gedung C)'],
            ['key' => 'kepala_sekolah',  'value' => 'H. Irfan Hakim, S.Si., M.Kom.'],
            ['key' => 'sejarah',         'value' => 'Didirikan tahun 2010 untuk inkubasi kepemimpinan dan persiapan pendidikan tinggi global.'],
            ['key' => 'visi',            'value' => 'Pusat unggulan sains dan teknologi berlandaskan iman.'],
            ['key' => 'misi',            'value' => "1. Intensif masuk PTN/Luar Negeri.\n2. Laboratorium robotik.\n3. Inkubasi kepemimpinan."],
        ];

        // Pemrosesan batch insert
        $this->processConfigs($data, $globalConfigs, 'Global', $now);
        $this->processConfigs($data, $sdConfigs, 'SD', $now);
        $this->processConfigs($data, $smpConfigs, 'SMP', $now);
        $this->processConfigs($data, $smaConfigs, 'SMA', $now);

        $this->db->table('settings')->insertBatch($data);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1;');
    }

    /**
     * Helper untuk memproses array data settings
     */
    private function processConfigs(array &$target, array $source, string $jenjang, $time)
    {
        foreach ($source as $item) {
            $target[] = [
                'jenjang'    => $jenjang,
                'key'        => $item['key'],
                'value'      => $item['value'],
                'created_at' => $time,
                'updated_at' => $time
            ];
        }
    }
}