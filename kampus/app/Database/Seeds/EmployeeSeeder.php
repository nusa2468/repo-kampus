<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        // 1. Ambil Data Referensi User dengan Smart Fallback (Berdasarkan Role)
        $roleDosen = $this->db->table('roles')->where('name', 'dosen')->get()->getRow();
        $roleStaff = $this->db->table('roles')->where('name', 'karyawan')->get()->getRow();

        $userDosen = $roleDosen ? $this->db->table('users')->where('role_id', $roleDosen->id)->get()->getRow() : $this->db->table('users')->where('username', 'dosen_tn')->get()->getRow();
        $userStaff = $roleStaff ? $this->db->table('users')->where('role_id', $roleStaff->id)->get()->getRow() : $this->db->table('users')->where('username', 'karyawan_stie')->get()->getRow();
        
        // Ambil Referensi Semua Prodi POLMET SUMATRA
        $prodiMet = $this->db->table('org_programs')->where('code', '43401')->get()->getRow();
        $prodiKim = $this->db->table('org_programs')->where('code', '44401')->get()->getRow();
        $prodiOto = $this->db->table('org_programs')->where('code', '42401')->get()->getRow();
        $prodiMes = $this->db->table('org_programs')->where('code', '41301')->get()->getRow();
        $prodiLog = $this->db->table('org_programs')->where('code', '61402')->get()->getRow();
        
        $fallbackProdi = $this->db->table('org_programs')->get()->getRow();

        // Helper untuk meminimalisir null error
        $idMet = $prodiMet ? $prodiMet->id : ($fallbackProdi ? $fallbackProdi->id : null);
        $idKim = $prodiKim ? $prodiKim->id : $idMet;
        $idOto = $prodiOto ? $prodiOto->id : $idMet;
        $idMes = $prodiMes ? $prodiMes->id : $idMet;
        $idLog = $prodiLog ? $prodiLog->id : $idMet;

        $employees = [];
        $now = date('Y-m-d H:i:s');

        // ========================================================================
        // 2. DATA 25 DOSEN TETAP (MINIMAL 5 DOSEN PER PROGRAM STUDI - STANDAR BAN-PT)
        // ========================================================================
        $dosenData = [
            // --------------------------------------------------------------------
            // A. PRODI D4 TEKNOLOGI REKAYASA METALURGI (5 Dosen)
            // --------------------------------------------------------------------
            [ 
                'user_id' => $userDosen ? $userDosen->id : null, // (Punya Akun Login)
                'name_prefix' => 'Dr. Eng.', 'name' => 'Wahyu Nugroho', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000001', 'gender' => 'L', 'birth_place' => 'Palembang', 'birth_date' => '1982-05-20',
                'email_campus' => 'wahyu.nugroho@polmetsumatra.ac.id', 'phone_number' => '081234567801',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0320058201', 'homebase_id' => $idMet, 'functional_position' => 'Lektor Kepala',
                'rank_group' => 'Pembina (IV/a)', 'structural_position' => 'Kaprodi Teknologi Rekayasa Metalurgi',
                'last_degree' => 'S3', 'last_institution' => 'Kyushu University, Japan', 'last_grad_year' => '2016',
                'expertise' => 'Ekstraksi Metalurgi & Material Baru', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Rina Kusuma', 'name_suffix' => 'S.T., M.Sc.',
                'nik' => '3175000000000003', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '1985-11-12',
                'email_campus' => 'rina.kusuma@polmetsumatra.ac.id', 'phone_number' => '081234567803',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0312118502', 'homebase_id' => $idMet, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S3', 'last_institution' => 'ITB', 'last_grad_year' => '2019',
                'expertise' => 'Korosi & Proteksi Material', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Ir.', 'name' => 'Budi Susanto', 'name_suffix' => 'M.T.',
                'nik' => '3175000000000014', 'gender' => 'L', 'birth_place' => 'Jambi', 'birth_date' => '1988-02-15',
                'email_campus' => 'budi.susanto@polmetsumatra.ac.id', 'phone_number' => '081234567814',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0315028801', 'homebase_id' => $idMet, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'ITS', 'last_grad_year' => '2015',
                'expertise' => 'Termodinamika Metalurgi', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Anton Wibowo', 'name_suffix' => 'S.T., M.Sc.',
                'nik' => '3175000000000015', 'gender' => 'L', 'birth_place' => 'Pekanbaru', 'birth_date' => '1990-07-22',
                'email_campus' => 'anton.wibowo@polmetsumatra.ac.id', 'phone_number' => '081234567815',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0322079001', 'homebase_id' => $idMet, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Indonesia', 'last_grad_year' => '2016',
                'expertise' => 'Metalurgi Fisik', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Siti Hawa', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000016', 'gender' => 'P', 'birth_place' => 'Padang', 'birth_date' => '1984-12-10',
                'email_campus' => 'siti.hawa@polmetsumatra.ac.id', 'phone_number' => '081234567816',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0310128401', 'homebase_id' => $idMet, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S3', 'last_institution' => 'Universiti Malaya', 'last_grad_year' => '2020',
                'expertise' => 'Mineral Dressing', 'job_position' => null
            ],

            // --------------------------------------------------------------------
            // B. PRODI D4 TEKNOLOGI KIMIA INDUSTRI (5 Dosen)
            // --------------------------------------------------------------------
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Rini Astuti', 'name_suffix' => 'S.Si., M.Si.',
                'nik' => '3175000000000004', 'gender' => 'P', 'birth_place' => 'Padang', 'birth_date' => '1980-03-25',
                'email_campus' => 'rini.astuti@polmetsumatra.ac.id', 'phone_number' => '081234567804',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0325038001', 'homebase_id' => $idKim, 'functional_position' => 'Lektor Kepala',
                'rank_group' => 'Pembina (IV/a)', 'structural_position' => 'Kaprodi Teknologi Kimia Industri',
                'last_degree' => 'S3', 'last_institution' => 'UGM', 'last_grad_year' => '2015',
                'expertise' => 'Rekayasa Reaksi Kimia & Katalis', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Prof. Dr.', 'name' => 'Andi Hermawan', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000005', 'gender' => 'L', 'birth_place' => 'Pekanbaru', 'birth_date' => '1975-07-08',
                'email_campus' => 'andi.hermawan@polmetsumatra.ac.id', 'phone_number' => '081234567805',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0308077501', 'homebase_id' => $idKim, 'functional_position' => 'Guru Besar',
                'rank_group' => 'Pembina Utama (IV/e)', 'structural_position' => 'Kepala Pusat P3M',
                'last_degree' => 'S3', 'last_institution' => 'Tohoku University, Japan', 'last_grad_year' => '2010',
                'expertise' => 'Termodinamika Kimia', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Citra Dewi', 'name_suffix' => 'S.Si., M.T.',
                'nik' => '3175000000000017', 'gender' => 'P', 'birth_place' => 'Batam', 'birth_date' => '1989-05-14',
                'email_campus' => 'citra.dewi@polmetsumatra.ac.id', 'phone_number' => '081234567817',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0314058901', 'homebase_id' => $idKim, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'ITB', 'last_grad_year' => '2016',
                'expertise' => 'Kimia Analitik Instrumen', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Dony Setiawan', 'name_suffix' => 'S.T., M.Eng.',
                'nik' => '3175000000000018', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '1991-08-30',
                'email_campus' => 'dony.setiawan@polmetsumatra.ac.id', 'phone_number' => '081234567818',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0330089101', 'homebase_id' => $idKim, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'UGM', 'last_grad_year' => '2017',
                'expertise' => 'Pengolahan Limbah Industri', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Eka Saputra', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000019', 'gender' => 'L', 'birth_place' => 'Medan', 'birth_date' => '1983-11-05',
                'email_campus' => 'eka.saputra@polmetsumatra.ac.id', 'phone_number' => '081234567819',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0305118301', 'homebase_id' => $idKim, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S3', 'last_institution' => 'Universitas Sumatera Utara', 'last_grad_year' => '2018',
                'expertise' => 'Hidrometalurgi & Elektrometalurgi', 'job_position' => null
            ],

            // --------------------------------------------------------------------
            // C. PRODI D3 TEKNOLOGI REKAYASA OTOMASI (5 Dosen)
            // --------------------------------------------------------------------
            [ 
                'user_id' => null,
                'name_prefix' => 'Ir.', 'name' => 'Dedi Setiadi', 'name_suffix' => 'M.T.',
                'nik' => '3175000000000006', 'gender' => 'L', 'birth_place' => 'Batam', 'birth_date' => '1983-09-30',
                'email_campus' => 'dedi.setiadi@polmetsumatra.ac.id', 'phone_number' => '081234567806',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0330098301', 'homebase_id' => $idOto, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => 'Kaprodi Teknologi Rekayasa Otomasi',
                'last_degree' => 'S2', 'last_institution' => 'ITS', 'last_grad_year' => '2012',
                'expertise' => 'PLC & Sistem Kontrol Industri', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Fajar Pratama', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000020', 'gender' => 'L', 'birth_place' => 'Palembang', 'birth_date' => '1987-04-11',
                'email_campus' => 'fajar.pratama@polmetsumatra.ac.id', 'phone_number' => '081234567820',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0311048701', 'homebase_id' => $idOto, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Indonesia', 'last_grad_year' => '2014',
                'expertise' => 'Robotika Industri', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Gita Pertiwi', 'name_suffix' => 'S.T., M.Sc.',
                'nik' => '3175000000000021', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '1992-09-09',
                'email_campus' => 'gita.pertiwi@polmetsumatra.ac.id', 'phone_number' => '081234567821',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0309099201', 'homebase_id' => $idOto, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'ITB', 'last_grad_year' => '2018',
                'expertise' => 'Sensor Industri & IIoT', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Hendra Gunawan', 'name_suffix' => 'M.T.',
                'nik' => '3175000000000022', 'gender' => 'L', 'birth_place' => 'Medan', 'birth_date' => '1985-06-16',
                'email_campus' => 'hendra.gunawan@polmetsumatra.ac.id', 'phone_number' => '081234567822',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0316068501', 'homebase_id' => $idOto, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Sumatera Utara', 'last_grad_year' => '2013',
                'expertise' => 'HMI & SCADA', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Indra Kusuma', 'name_suffix' => 'S.T., M.Eng.',
                'nik' => '3175000000000023', 'gender' => 'L', 'birth_place' => 'Jambi', 'birth_date' => '1981-12-01',
                'email_campus' => 'indra.kusuma@polmetsumatra.ac.id', 'phone_number' => '081234567823',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0301128101', 'homebase_id' => $idOto, 'functional_position' => 'Lektor Kepala',
                'rank_group' => 'Pembina (IV/a)', 'structural_position' => null,
                'last_degree' => 'S3', 'last_institution' => 'NTUST, Taiwan', 'last_grad_year' => '2019',
                'expertise' => 'Sistem Otomasi Cerdas', 'job_position' => null
            ],

            // --------------------------------------------------------------------
            // D. PRODI D3 TEKNIK PERAWATAN MESIN INDUSTRI (5 Dosen)
            // --------------------------------------------------------------------
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Budi Santoso', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000007', 'gender' => 'L', 'birth_place' => 'Jambi', 'birth_date' => '1986-02-14',
                'email_campus' => 'budi.santoso@polmetsumatra.ac.id', 'phone_number' => '081234567807',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0314028601', 'homebase_id' => $idMes, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => 'Kaprodi Teknik Perawatan Mesin',
                'last_degree' => 'S2', 'last_institution' => 'Universitas Diponegoro', 'last_grad_year' => '2015',
                'expertise' => 'Perawatan Mesin Alat Berat', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Bayu Anggara', 'name_suffix' => 'S.T., M.T.',
                'nik' => '3175000000000024', 'gender' => 'L', 'birth_place' => 'Padang', 'birth_date' => '1989-03-22',
                'email_campus' => 'bayu.anggara@polmetsumatra.ac.id', 'phone_number' => '081234567824',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0322038901', 'homebase_id' => $idMes, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Andalas', 'last_grad_year' => '2016',
                'expertise' => 'Sistem Transmisi & Conveyor', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Candra Wijaya', 'name_suffix' => 'S.T., M.Eng.',
                'nik' => '3175000000000025', 'gender' => 'L', 'birth_place' => 'Pekanbaru', 'birth_date' => '1991-10-10',
                'email_campus' => 'candra.wijaya@polmetsumatra.ac.id', 'phone_number' => '081234567825',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0310109101', 'homebase_id' => $idMes, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'UGM', 'last_grad_year' => '2017',
                'expertise' => 'Pengelasan & Fabrikasi', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Dika Ramadhan', 'name_suffix' => 'M.T.',
                'nik' => '3175000000000026', 'gender' => 'L', 'birth_place' => 'Palembang', 'birth_date' => '1987-08-05',
                'email_campus' => 'dika.ramadhan@polmetsumatra.ac.id', 'phone_number' => '081234567826',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0305088701', 'homebase_id' => $idMes, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Sriwijaya', 'last_grad_year' => '2014',
                'expertise' => 'Manajemen Pemeliharaan & Tribologi', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Eko Prasetyo', 'name_suffix' => 'S.T., M.Sc.',
                'nik' => '3175000000000027', 'gender' => 'L', 'birth_place' => 'Batam', 'birth_date' => '1984-01-19',
                'email_campus' => 'eko.prasetyo@polmetsumatra.ac.id', 'phone_number' => '081234567827',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0319018401', 'homebase_id' => $idMes, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'ITB', 'last_grad_year' => '2011',
                'expertise' => 'Mesin Fluida & Pompa', 'job_position' => null
            ],

            // --------------------------------------------------------------------
            // E. PRODI D4 LOGISTIK PERTAMBANGAN & MINERAL (5 Dosen)
            // --------------------------------------------------------------------
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Siti Aminah', 'name_suffix' => 'S.E., M.Log.',
                'nik' => '3175000000000008', 'gender' => 'P', 'birth_place' => 'Bandar Lampung', 'birth_date' => '1988-12-05',
                'email_campus' => 'siti.aminah@polmetsumatra.ac.id', 'phone_number' => '081234567808',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0305128801', 'homebase_id' => $idLog, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => 'Kaprodi Logistik Pertambangan',
                'last_degree' => 'S2', 'last_institution' => 'Universitas Airlangga', 'last_grad_year' => '2016',
                'expertise' => 'Manajemen Rantai Pasok', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => 'Dr.', 'name' => 'Hendra Wijaya', 'name_suffix' => 'S.E., M.B.A.',
                'nik' => '3175000000000009', 'gender' => 'L', 'birth_place' => 'Pangkal Pinang', 'birth_date' => '1978-04-21',
                'email_campus' => 'hendra.wijaya@polmetsumatra.ac.id', 'phone_number' => '081234567809',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0321047801', 'homebase_id' => $idLog, 'functional_position' => 'Lektor Kepala',
                'rank_group' => 'Pembina (IV/a)', 'structural_position' => null,
                'last_degree' => 'S3', 'last_institution' => 'University of Melbourne', 'last_grad_year' => '2014',
                'expertise' => 'Ekonomi Mineral & Komoditas', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Anita Sari', 'name_suffix' => 'S.E., M.Log.',
                'nik' => '3175000000000028', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '1990-02-28',
                'email_campus' => 'anita.sari@polmetsumatra.ac.id', 'phone_number' => '081234567828',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0328029001', 'homebase_id' => $idLog, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda Tk. I (III/b)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Indonesia', 'last_grad_year' => '2016',
                'expertise' => 'Manajemen Transportasi', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Bayu Saputra', 'name_suffix' => 'S.T., M.M.',
                'nik' => '3175000000000029', 'gender' => 'L', 'birth_place' => 'Palembang', 'birth_date' => '1985-05-17',
                'email_campus' => 'bayu.saputra@polmetsumatra.ac.id', 'phone_number' => '081234567829',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0317058501', 'homebase_id' => $idLog, 'functional_position' => 'Lektor',
                'rank_group' => 'Penata (III/c)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Sriwijaya', 'last_grad_year' => '2012',
                'expertise' => 'Manajemen Pergudangan (Stockpile)', 'job_position' => null
            ],
            [ 
                'user_id' => null,
                'name_prefix' => '', 'name' => 'Cinta Laura', 'name_suffix' => 'S.E., M.Sc.',
                'nik' => '3175000000000030', 'gender' => 'P', 'birth_place' => 'Jakarta', 'birth_date' => '1992-11-20',
                'email_campus' => 'cinta.laura@polmetsumatra.ac.id', 'phone_number' => '081234567830',
                'type' => 'Dosen', 'status' => 'Aktif', 'employment_status' => 'Dosen Tetap Yayasan',
                'nidn' => '0320119201', 'homebase_id' => $idLog, 'functional_position' => 'Asisten Ahli',
                'rank_group' => 'Penata Muda (III/a)', 'structural_position' => null,
                'last_degree' => 'S2', 'last_institution' => 'Universitas Diponegoro', 'last_grad_year' => '2017',
                'expertise' => 'Trade Finance & Kepabeanan', 'job_position' => null
            ]
        ];

        // Tambahkan atribut timestamp untuk Dosen
        foreach ($dosenData as &$d) {
            $d['created_at'] = $now;
            $d['updated_at'] = $now;
            $employees[] = $d;
        }

        // ========================================================================
        // 3. DATA 5 TENDIK / STAFF DARI BERBAGAI BAGIAN
        // ========================================================================
        $tendikData = [
            [ // Tendik 1 (Punya Akun Login Admin/Karyawan)
                'user_id'             => $userStaff ? $userStaff->id : null,
                'name_prefix'         => '', 'name' => 'Budi Prakoso', 'name_suffix' => 'S.Kom.',
                'nik'                 => '3175000000000002', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '1990-08-17',
                'email_campus'        => 'budi.baak@polmetsumatra.ac.id', 'phone_number' => '08987654321', 'photo' => null,
                'type'                => 'Tendik', 'status' => 'Aktif', 'employment_status' => 'Tenaga Kependidikan Tetap',
                'nidn'                => null, 'homebase_id' => null, 'functional_position' => null, 'rank_group' => null, 'structural_position' => null,
                'last_degree'         => 'S1', 'last_institution' => 'STMIK Bandung', 'last_grad_year' => '2014', 'expertise' => null,
                'job_position'        => 'Staff Administrasi Akademik (BAAK)',
            ],
            [ // Tendik 2
                'user_id'             => null,
                'name_prefix'         => '', 'name' => 'Siti Rohmah', 'name_suffix' => 'S.E.',
                'nik'                 => '3175000000000010', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '1992-03-12',
                'email_campus'        => 'siti.bauk@polmetsumatra.ac.id', 'phone_number' => '081234567810', 'photo' => null,
                'type'                => 'Tendik', 'status' => 'Aktif', 'employment_status' => 'Tenaga Kependidikan Tetap',
                'nidn'                => null, 'homebase_id' => null, 'functional_position' => null, 'rank_group' => null, 'structural_position' => null,
                'last_degree'         => 'S1', 'last_institution' => 'Universitas Sumatera Utara', 'last_grad_year' => '2015', 'expertise' => null,
                'job_position'        => 'Staff Keuangan (BAUK)',
            ],
            [ // Tendik 3
                'user_id'             => null,
                'name_prefix'         => '', 'name' => 'Ahmad Fauzi', 'name_suffix' => 'A.Md.T.',
                'nik'                 => '3175000000000011', 'gender' => 'L', 'birth_place' => 'Palembang', 'birth_date' => '1995-11-25',
                'email_campus'        => 'ahmad.lab@polmetsumatra.ac.id', 'phone_number' => '081234567811', 'photo' => null,
                'type'                => 'Tendik', 'status' => 'Aktif', 'employment_status' => 'Tenaga Kependidikan Tetap',
                'nidn'                => null, 'homebase_id' => null, 'functional_position' => null, 'rank_group' => null, 'structural_position' => null,
                'last_degree'         => 'D3', 'last_institution' => 'Politeknik Negeri Sriwijaya', 'last_grad_year' => '2016', 'expertise' => null,
                'job_position'        => 'Teknisi Laboratorium Metalurgi',
            ],
            [ // Tendik 4
                'user_id'             => null,
                'name_prefix'         => '', 'name' => 'Dewi Lestari', 'name_suffix' => 'S.I.P.',
                'nik'                 => '3175000000000012', 'gender' => 'P', 'birth_place' => 'Padang', 'birth_date' => '1993-07-08',
                'email_campus'        => 'dewi.perpus@polmetsumatra.ac.id', 'phone_number' => '081234567812', 'photo' => null,
                'type'                => 'Tendik', 'status' => 'Aktif', 'employment_status' => 'Tenaga Kependidikan Tetap',
                'nidn'                => null, 'homebase_id' => null, 'functional_position' => null, 'rank_group' => null, 'structural_position' => null,
                'last_degree'         => 'S1', 'last_institution' => 'Universitas Andalas', 'last_grad_year' => '2015', 'expertise' => null,
                'job_position'        => 'Pustakawan (UPT Perpustakaan)',
            ],
            [ // Tendik 5
                'user_id'             => null,
                'name_prefix'         => '', 'name' => 'Rizal Firmansyah', 'name_suffix' => 'S.Kom.',
                'nik'                 => '3175000000000013', 'gender' => 'L', 'birth_place' => 'Pekanbaru', 'birth_date' => '1994-09-15',
                'email_campus'        => 'rizal.it@polmetsumatra.ac.id', 'phone_number' => '081234567813', 'photo' => null,
                'type'                => 'Tendik', 'status' => 'Aktif', 'employment_status' => 'Tenaga Kependidikan Tetap',
                'nidn'                => null, 'homebase_id' => null, 'functional_position' => null, 'rank_group' => null, 'structural_position' => null,
                'last_degree'         => 'S1', 'last_institution' => 'Universitas Riau', 'last_grad_year' => '2017', 'expertise' => null,
                'job_position'        => 'IT Support & Programmer (UPT TIK)',
            ]
        ];

        // Tambahkan atribut timestamp untuk tendik
        foreach ($tendikData as &$t) {
            $t['created_at'] = $now;
            $t['updated_at'] = $now;
            $employees[] = $t;
        }

        // ========================================================================
        // 4. EKSEKUSI INSERT PEGAWAI (DOSEN & TENDIK)
        // ========================================================================
        if (!empty($employees)) {
            foreach ($employees as $emp) {
                // Cek duplikasi NIK sebelum insert
                $exist = $this->db->table('hr_employees')->where('nik', $emp['nik'])->countAllResults();
                if ($exist == 0) {
                    $this->db->table('hr_employees')->insert($emp);
                }
            }
        }
        
        // ========================================================================
        // 5. SEED DATA MENGAJAR AWAL (Teaching Assignments)
        // ========================================================================
        $dosenRow = $this->db->table('hr_employees')->where('nik', '3175000000000001')->get()->getRow(); // Dr. Wahyu
        $mk = $this->db->table('learning_subjects')->like('code', 'MET')->get()->getRow();
        
        if($dosenRow && $mk && $this->db->tableExists('hr_teaching_assignments')) {
            $assignData = [
                'employee_id'   => $dosenRow->id,
                'subject_id'    => $mk->id,
                'academic_year' => '2026/2027',
                'semester'      => 'Ganjil',
                'class_name'    => 'Reguler A',
                'sks_load'      => $mk->credits ?? 3,
                'created_at'    => $now
            ];

            $existAssign = $this->db->table('hr_teaching_assignments')
                ->where('employee_id', $assignData['employee_id'])
                ->where('subject_id', $assignData['subject_id'])
                ->where('class_name', $assignData['class_name'])
                ->countAllResults();

            if ($existAssign == 0) {
                $this->db->table('hr_teaching_assignments')->insert($assignData);
            }
        }
    }
}