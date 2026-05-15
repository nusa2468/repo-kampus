<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Ambil Data Referensi User (Mahasiswa)
        $roleMhs = $this->db->table('roles')->where('name', 'mahasiswa')->get()->getRow();
        $userMhs = $roleMhs ? $this->db->table('users')->where('role_id', $roleMhs->id)->get()->getRow() : $this->db->table('users')->where('username', 'mahasiswa_tn')->get()->getRow();
        $userMhsId = $userMhs ? $userMhs->id : null;

        // 2. Ambil Data 5 Program Studi POLMET SUMATRA
        $prodiMet = $this->db->table('org_programs')->where('code', '43401')->get()->getRow(); // Metalurgi
        $prodiKim = $this->db->table('org_programs')->where('code', '44401')->get()->getRow(); // Kimia Industri
        $prodiOto = $this->db->table('org_programs')->where('code', '42401')->get()->getRow(); // Otomasi
        $prodiMes = $this->db->table('org_programs')->where('code', '41301')->get()->getRow(); // Perawatan Mesin
        $prodiLog = $this->db->table('org_programs')->where('code', '61402')->get()->getRow(); // Logistik
        
        $fallbackProdi = $this->db->table('org_programs')->get()->getRow();

        // Helper ID Prodi
        $idMet = $prodiMet ? $prodiMet->id : ($fallbackProdi ? $fallbackProdi->id : null);
        $idKim = $prodiKim ? $prodiKim->id : $idMet;
        $idOto = $prodiOto ? $prodiOto->id : $idMet;
        $idMes = $prodiMes ? $prodiMes->id : $idMet;
        $idLog = $prodiLog ? $prodiLog->id : $idMet;

        // Helper Closure untuk generate data mahasiswa dengan cepat
        $createStudent = function($userId, $prodiId, $nim, $name, $gender) use ($now) {
            return [
                'user_id'           => $userId,
                'prodi_id'          => $prodiId,
                'nim'               => $nim,
                'name'              => $name,
                'nik'               => '1671' . rand(100000000000, 999999999999), // Dummy NIK Sumatera Selatan
                'gender'            => $gender,
                'birth_place'       => 'Palembang',
                'birth_date'        => '2004-' . str_pad(rand(1,12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1,28), 2, '0', STR_PAD_LEFT),
                'religion'          => 'Islam',
                'mother_name'       => 'Siti Aminah',
                'entry_year'        => '2024',
                'entry_period'      => 'Ganjil',
                'registration_type' => 'Peserta Didik Baru',
                'status'            => 'Aktif',
                'current_semester'  => 5,
                'email'             => strtolower(explode(' ', $name)[0]) . substr($nim, -3) . '@mhs.polmetsumatra.ac.id',
                'phone'             => '0812' . rand(10000000, 99999999),
                'photo'             => null,
                'thesis_title'      => null,
                'graduation_date'   => null,
                'diploma_number'    => null,
                'created_at'        => $now,
                'updated_at'        => $now
            ];
        };

        // 3. SUSUN DATA 15 MAHASISWA (3 PER PRODI)
        $students = [];

        if ($idMet) {
            // PRODI 1: TEKNOLOGI REKAYASA METALURGI
            $students[] = $createStudent($userMhsId, $idMet, '202443401001', 'Ahmad Budi Santoso', 'L'); // Akun Login
            $students[] = $createStudent(null, $idMet, '202443401002', 'Siti Maimunah', 'P');
            $students[] = $createStudent(null, $idMet, '202443401003', 'Rizky Pratama', 'L');
        }

        if ($idKim) {
            // PRODI 2: TEKNOLOGI KIMIA INDUSTRI
            $students[] = $createStudent(null, $idKim, '202444401001', 'Dian Pelangi', 'P');
            $students[] = $createStudent(null, $idKim, '202444401002', 'Eko Susanto', 'L');
            $students[] = $createStudent(null, $idKim, '202444401003', 'Fajar Nugraha', 'L');
        }

        if ($idOto) {
            // PRODI 3: TEKNOLOGI REKAYASA OTOMASI
            $students[] = $createStudent(null, $idOto, '202442401001', 'Gilang Ramadhan', 'L');
            $students[] = $createStudent(null, $idOto, '202442401002', 'Hesti Purwanti', 'P');
            $students[] = $createStudent(null, $idOto, '202442401003', 'Irfan Maulana', 'L');
        }

        if ($idMes) {
            // PRODI 4: TEKNIK PERAWATAN MESIN INDUSTRI (D3)
            $students[] = $createStudent(null, $idMes, '202441301001', 'Joko Firmansyah', 'L');
            $students[] = $createStudent(null, $idMes, '202441301002', 'Kartika Sari', 'P');
            $students[] = $createStudent(null, $idMes, '202441301003', 'Lukman Hakim', 'L');
        }

        if ($idLog) {
            // PRODI 5: LOGISTIK PERTAMBANGAN & MINERAL
            $students[] = $createStudent(null, $idLog, '202461402001', 'Maya Indah', 'P');
            $students[] = $createStudent(null, $idLog, '202461402002', 'Nina Zatulini', 'P');
            $students[] = $createStudent(null, $idLog, '202461402003', 'Oki Setiawan', 'L');
            
            // Tambahkan 1 Mahasiswa Lulus sebagai dummy tracer study / yudisium
            $mhsLulus = $createStudent(null, $idLog, '202061402050', 'Reza Rahadian', 'L');
            $mhsLulus['status'] = 'Lulus';
            $mhsLulus['current_semester'] = 8;
            $mhsLulus['thesis_title'] = 'Analisis Rantai Pasok Pengiriman Nikel ke Smelter Domestik';
            $mhsLulus['graduation_date'] = '2024-09-15';
            $mhsLulus['diploma_number'] = 'DN-031001-2024-0050';
            $students[] = $mhsLulus;
        }

        // 4. EKSEKUSI INSERT MAHASISWA
        if (!empty($students)) {
            foreach ($students as $std) {
                // Cek duplikasi NIM sebelum insert
                $exist = $this->db->table('std_students')->where('nim', $std['nim'])->countAllResults();
                if ($exist == 0) {
                    $this->db->table('std_students')->insert($std);
                }
            }
        }

        // 5. SEED AKTIVITAS KULIAH (AKM) UNTUK MAHASISWA UTAMA (Ahmad Budi Santoso)
        // Agar fitur KHS dan Transkrip tidak kosong melompong saat didemokan
        $budiRow = $this->db->table('std_students')->where('nim', '202443401001')->get()->getRow();
        
        if ($budiRow && $this->db->tableExists('std_semester_activities')) {
            $activities = [
                [
                    'student_id'    => $budiRow->id, 
                    'academic_year' => '2024/2025', 
                    'semester'      => 'Ganjil',
                    'status'        => 'Aktif', 
                    'ips'           => 3.65, 
                    'ipk'           => 3.65, 
                    'sks_semester'  => 22, 
                    'sks_total'     => 22,
                    'created_at'    => $now
                ],
                [
                    'student_id'    => $budiRow->id, 
                    'academic_year' => '2024/2025', 
                    'semester'      => 'Genap',
                    'status'        => 'Aktif', 
                    'ips'           => 3.80, 
                    'ipk'           => 3.72, 
                    'sks_semester'  => 24, 
                    'sks_total'     => 46,
                    'created_at'    => $now
                ],
                [
                    'student_id'    => $budiRow->id, 
                    'academic_year' => '2025/2026', 
                    'semester'      => 'Ganjil',
                    'status'        => 'Aktif', 
                    'ips'           => 3.90, 
                    'ipk'           => 3.78, 
                    'sks_semester'  => 20, 
                    'sks_total'     => 66,
                    'created_at'    => $now
                ]
            ];
            
            foreach ($activities as $act) {
                $exist = $this->db->table('std_semester_activities')
                    ->where('student_id', $act['student_id'])
                    ->where('academic_year', $act['academic_year'])
                    ->where('semester', $act['semester'])
                    ->countAllResults();
                    
                if ($exist == 0) {
                    $this->db->table('std_semester_activities')->insert($act);
                }
            }
        }
    }
}