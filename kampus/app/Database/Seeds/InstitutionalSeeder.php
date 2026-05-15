<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InstitutionalSeeder extends Seeder
{
    public function run()
    {
        // 0. Matikan FK Check & Bersihkan Tabel
        $this->db->disableForeignKeyChecks();
        $this->db->table('org_positions')->truncate();
        $this->db->table('org_units')->truncate();
        $this->db->table('org_programs')->truncate();
        $this->db->table('org_departments')->truncate();
        $this->db->table('org_faculties')->truncate();
        $this->db->table('org_universities')->truncate();
        $this->db->table('org_foundations')->truncate();
        $this->db->enableForeignKeyChecks();

        // 1. Yayasan
        $this->db->table('org_foundations')->insert([
            'name'       => 'Yayasan Tunas Mineral Sumatra',
            'sk_number'  => 'AHU-00123.AH.01.04.Tahun.2024',
            'address'    => 'Kawasan Industri Mineral, Sumatra',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $yayasanId = $this->db->insertID();

        // 2. Perguruan Tinggi (POLMET SUMATRA)
        $this->db->table('org_universities')->insert([
            'foundation_id' => $yayasanId,
            'code'          => '055001', 
            'name'          => 'Politeknik Metalurgi Sumatra',
            'type'          => 'Politeknik',
            
            // Data Legalitas PT
            'establishment_sk_number' => 'SK-MENDIKBUDRISTEK-001/D/O/2024',
            'establishment_date'      => '2024-01-02',
            
            // Data Akreditasi PT
            'accreditation'             => 'Baik Sekali',
            'accreditation_sk_number'   => '100/SK/BAN-PT/Akred/PT/XII/2024',
            'accreditation_date'        => '2024-12-15',
            'accreditation_expiry_date' => '2029-12-15',
            
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $ptId = $this->db->insertID();

        // 3. DIREKTORAT (Pengganti Fakultas di Politeknik)
        // SINKRONISASI: Menambahkan Direktorat Pascasarjana
        $faculties = [
            ['id' => 1, 'university_id' => $ptId, 'code' => 'DIR-AKD', 'name' => 'Direktorat Akademik Politeknik', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'university_id' => $ptId, 'code' => 'DIR-PASC', 'name' => 'Sekolah Pascasarjana Terapan', 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('org_faculties')->insertBatch($faculties);

        // 4. JURUSAN
        // SINKRONISASI: Menambahkan Jurusan Pascasarjana Metalurgi
        $departments = [
            ['id' => 1, 'faculty_id' => 1, 'code' => 'JTM', 'name' => 'Teknik Metalurgi', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'faculty_id' => 1, 'code' => 'JTMO', 'name' => 'Teknik Mesin & Otomasi', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'faculty_id' => 1, 'code' => 'JMTL', 'name' => 'Manajemen Terapan & Logistik', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 4, 'faculty_id' => 2, 'code' => 'JPASC', 'name' => 'Studi Pascasarjana Metalurgi', 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('org_departments')->insertBatch($departments);

        // 5. PROGRAM STUDI
        // SINKRONISASI: Menggabungkan data D3/D4 Anda dengan data S2/S3
        $prodis = [
            // D3 & D4
            [
                'id' => 1, 'department_id' => 1, 'faculty_id' => 1, 'code' => '43401', 
                'name' => 'Teknologi Rekayasa Metalurgi', 'level' => 'D4', 'science_family' => 'Terapan', 'accreditation' => 'Baik Sekali',
                'establishment_sk_number' => 'SK-POLMET-01', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-TM-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            [
                'id' => 2, 'department_id' => 1, 'faculty_id' => 1, 'code' => '44401', 
                'name' => 'Teknologi Kimia Industri', 'level' => 'D3', 'science_family' => 'Terapan', 'accreditation' => 'Baik Sekali',
                'establishment_sk_number' => 'SK-POLMET-02', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-TKI-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            [
                'id' => 3, 'department_id' => 2, 'faculty_id' => 1, 'code' => '42401', 
                'name' => 'Teknologi Rekayasa Otomasi', 'level' => 'D3', 'science_family' => 'Terapan', 'accreditation' => 'Baik',
                'establishment_sk_number' => 'SK-POLMET-03', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-TRO-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            [
                'id' => 4, 'department_id' => 2, 'faculty_id' => 1, 'code' => '41301', 
                'name' => 'Teknik Perawatan Mesin Industri', 'level' => 'D3', 'science_family' => 'Terapan', 'accreditation' => 'Baik',
                'establishment_sk_number' => 'SK-POLMET-04', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-TPMI-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            [
                'id' => 5, 'department_id' => 3, 'faculty_id' => 1, 'code' => '61402', 
                'name' => 'Logistik Pertambangan & Mineral', 'level' => 'D4', 'science_family' => 'Terapan', 'accreditation' => 'Baik Sekali',
                'establishment_sk_number' => 'SK-POLMET-05', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-LPM-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            // PASCASARJANA (S2 & S3)
            [
                'id' => 6, 'department_id' => 4, 'faculty_id' => 2, 'code' => '43501', 
                'name' => 'Magister Terapan Teknik Metalurgi', 'level' => 'S2', 'science_family' => 'Terapan', 'accreditation' => 'Baik Sekali',
                'establishment_sk_number' => 'SK-POLMET-06', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-S2TM-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ],
            [
                'id' => 7, 'department_id' => 4, 'faculty_id' => 2, 'code' => '43601', 
                'name' => 'Doktor Terapan Teknik Metalurgi', 'level' => 'S3', 'science_family' => 'Terapan', 'accreditation' => 'Baik',
                'establishment_sk_number' => 'SK-POLMET-07', 'establishment_date' => '2024-01-02',
                'accreditation_sk_number' => 'BAN-PT-S3TM-2024', 'accreditation_date' => '2024-06-15', 'accreditation_expiry_date' => '2029-06-15'
            ]
        ];

        foreach ($prodis as &$p) { $p['created_at'] = date('Y-m-d H:i:s'); }
        $this->db->table('org_programs')->insertBatch($prodis);

        // 6. UNIT KERJA (Non-Akademik)
        $units = [
            ['id' => 1, 'university_id' => $ptId, 'code' => 'BAAK', 'name' => 'Bagian Administrasi Akademik & Kemahasiswaan', 'type' => 'Bagian'],
            ['id' => 2, 'university_id' => $ptId, 'code' => 'BAUK', 'name' => 'Bagian Administrasi Umum & Keuangan', 'type' => 'Bagian'],
            ['id' => 3, 'university_id' => $ptId, 'code' => 'P3M', 'name' => 'Pusat Penelitian dan Pengabdian Masyarakat', 'type' => 'Lembaga'],
            ['id' => 4, 'university_id' => $ptId, 'code' => 'UPT-TIK', 'name' => 'UPT Teknologi Informasi dan Komputer', 'type' => 'UPT'],
            ['id' => 5, 'university_id' => $ptId, 'code' => 'UPT-PERPUS', 'name' => 'UPT Perpustakaan Terpadu', 'type' => 'UPT'],
            ['id' => 6, 'university_id' => $ptId, 'code' => 'UPT-LAB', 'name' => 'UPT Laboratorium & Workshop Pengolahan', 'type' => 'UPT'],
        ];
        foreach ($units as &$u) { $u['created_at'] = date('Y-m-d H:i:s'); }
        $this->db->table('org_units')->insertBatch($units);

        // 7. JABATAN (SINKRON: Menambahkan Direktur Pascasarjana ke dalam struktur Dosen yang ditugaskan)
        $positions = [
            // YAYASAN (Level 0)
            ['id' => 1, 'parent_id' => null, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Ketua Dewan Pembina Yayasan', 'official_name' => 'Dr. Abdul Ghoni, M.Si.', 'type' => 'Struktural', 'level' => 0],
            ['id' => 2, 'parent_id' => 1, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Anggota Dewan Pembina Yayasan', 'official_name' => 'Ir. Siti Maimunah, M.Sc.', 'type' => 'Struktural', 'level' => 0],
            ['id' => 3, 'parent_id' => 1, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Ketua Dewan Pengawas Yayasan', 'official_name' => 'Dr. Budi Santoso, S.E., M.Si.', 'type' => 'Struktural', 'level' => 0],
            ['id' => 4, 'parent_id' => 1, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Ketua Pengurus Yayasan', 'official_name' => 'Ir. Iwan DS, M.T.', 'type' => 'Struktural', 'level' => 0],
            ['id' => 5, 'parent_id' => 4, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Sekretaris Yayasan', 'official_name' => 'Diana Lestari, S.H., M.Kn.', 'type' => 'Struktural', 'level' => 0],
            ['id' => 6, 'parent_id' => 4, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Bendahara Yayasan', 'official_name' => 'Kurniawan Saputra, S.E., Ak., CA.', 'type' => 'Struktural', 'level' => 0],

            // PUSAT POLITEKNIK (Level 1-2)
            ['id' => 7, 'parent_id' => 4, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Direktur', 'official_name' => 'Dr. Eng. Ridwan Hidayat, S.T., M.T.', 'type' => 'Struktural', 'level' => 1],
            ['id' => 8, 'parent_id' => 7, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Wakil Direktur I Bidang Akademik', 'official_name' => 'Dr. Ir. Fitri Handayani, M.Sc.', 'type' => 'Struktural', 'level' => 2],
            ['id' => 9, 'parent_id' => 7, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Wakil Direktur II Bid. Umum & Keuangan', 'official_name' => 'Bambang Sugiarto, S.E., M.M.', 'type' => 'Struktural', 'level' => 2],
            ['id' => 10, 'parent_id' => 7, 'unit_id' => null, 'program_id' => null, 'faculty_id' => null, 'name' => 'Wakil Direktur III Bid. Kemahasiswaan', 'official_name' => 'Ir. Agus Pratama, M.T.', 'type' => 'Struktural', 'level' => 2],
            
            // UNIT KERJA / BAAK / BAUK (Level 3)
            ['id' => 11, 'parent_id' => 8, 'unit_id' => 1, 'program_id' => null, 'faculty_id' => null, 'name' => 'Kepala BAAK', 'official_name' => 'Rina Wijaya, S.Kom., M.Kom.', 'type' => 'Struktural', 'level' => 3],
            ['id' => 12, 'parent_id' => 9, 'unit_id' => 2, 'program_id' => null, 'faculty_id' => null, 'name' => 'Kepala BAUK', 'official_name' => 'Hendra Setiawan, S.E., M.Ak.', 'type' => 'Struktural', 'level' => 3],
            ['id' => 13, 'parent_id' => 7, 'unit_id' => 3, 'program_id' => null, 'faculty_id' => null, 'name' => 'Kepala P3M', 'official_name' => 'Dr. Yudi Permana, S.T., M.T.', 'type' => 'Struktural', 'level' => 3],
            ['id' => 14, 'parent_id' => 7, 'unit_id' => 6, 'program_id' => null, 'faculty_id' => null, 'name' => 'Kepala UPT Lab & Workshop', 'official_name' => 'Ir. Joko Susilo, M.T.', 'type' => 'Struktural', 'level' => 3],

            // PRODI (Level 4)
            ['id' => 15, 'parent_id' => 8, 'unit_id' => null, 'program_id' => 1, 'faculty_id' => null, 'name' => 'Kaprodi Teknologi Rekayasa Metalurgi', 'official_name' => 'Dr. Wahyu Nugroho, S.T., M.T.', 'type' => 'Tugas Tambahan', 'level' => 4],
            ['id' => 16, 'parent_id' => 8, 'unit_id' => null, 'program_id' => 2, 'faculty_id' => null, 'name' => 'Kaprodi Teknologi Kimia Industri', 'official_name' => 'Dr. Rini Astuti, S.Si., M.Si.', 'type' => 'Tugas Tambahan', 'level' => 4],
            ['id' => 17, 'parent_id' => 8, 'unit_id' => null, 'program_id' => 3, 'faculty_id' => null, 'name' => 'Kaprodi Teknologi Rekayasa Otomasi', 'official_name' => 'Ir. Dedi Setiadi, M.T.', 'type' => 'Tugas Tambahan', 'level' => 4],
            ['id' => 18, 'parent_id' => 8, 'unit_id' => null, 'program_id' => 4, 'faculty_id' => null, 'name' => 'Kaprodi Teknik Perawatan Mesin', 'official_name' => 'Budi Santoso, S.T., M.T.', 'type' => 'Tugas Tambahan', 'level' => 4],
            ['id' => 19, 'parent_id' => 8, 'unit_id' => null, 'program_id' => 5, 'faculty_id' => null, 'name' => 'Kaprodi Logistik Pertambangan', 'official_name' => 'Siti Aminah, S.E., M.Log.', 'type' => 'Tugas Tambahan', 'level' => 4],
            
            // DIREKTUR PASCASARJANA (S2/S3)
            ['id' => 20, 'parent_id' => 8, 'unit_id' => null, 'program_id' => null, 'faculty_id' => 2, 'name' => 'Direktur Pascasarjana Terapan / Kaprodi S2-S3', 'official_name' => 'Prof. Dr. Andi Hermawan, S.T., M.T.', 'type' => 'Tugas Tambahan', 'level' => 3],
        ];

        foreach ($positions as &$pos) { $pos['created_at'] = date('Y-m-d H:i:s'); }
        $this->db->table('org_positions')->insertBatch($positions);
    }
}