<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * ============================================================================
 * SEEDER DATA AKADEMIK (TRANSAKSIONAL)
 * ============================================================================
 * Mengisi: Jadwal, Nilai, Absensi, Raport, Kesiswaan.
 */
class AcademicDataSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID');
        $db = \Config\Database::connect();
        
        // Matikan FK Check untuk bulk insert
        $db->query('SET FOREIGN_KEY_CHECKS=0;');

        echo "\n>>> Menjalankan AcademicDataSeeder...\n";

        // --------------------------------------------------------------------
        // 1. CLEANUP TABLE
        // --------------------------------------------------------------------
        $tables = [
            'siswa_kesiswaan',
            'kenaikan_kelas',
            'raport',
            'absensi_siswa',
            'nilai_siswa',
            'jadwal_pelajaran'
        ];

        foreach ($tables as $t) {
            if ($db->tableExists($t)) {
                $db->table($t)->truncate();
            }
        }

        // --------------------------------------------------------------------
        // 2. PERSIAPAN DATA PENDUKUNG
        // --------------------------------------------------------------------
        $this->_ensureMataPelajaran($db);
        
        $mapelList = $db->table('mata_pelajaran')->get()->getResultArray();
        $guruList  = $db->table('pegawai')->where('jenis_pegawai', 'guru')->get()->getResultArray();
        
        $guruIds = !empty($guruList) ? array_column($guruList, 'id') : [1];
        $mapelIds = !empty($mapelList) ? array_column($mapelList, 'id') : [];

        // Ambil Data Enrollment (Siswa Aktif)
        $enrollments = $db->table('siswa_enrollment')
                          ->select('siswa_enrollment.*, kelas.kode_jenjang')
                          ->join('kelas', 'kelas.id = siswa_enrollment.id_kelas')
                          ->where('status_akademik', 'Aktif')
                          ->get()->getResultArray();

        if (empty($enrollments)) {
            echo " [SKIP] Tidak ada data enrollment siswa. Jalankan SiswaSeeder terlebih dahulu.\n";
            $db->query('SET FOREIGN_KEY_CHECKS=1;');
            return;
        }

        // Group Enrollment by Kelas
        $kelasMap = [];
        foreach ($enrollments as $enr) {
            $kelasMap[$enr['id_kelas']][] = $enr;
        }

        // --------------------------------------------------------------------
        // 3. GENERATE JADWAL & NILAI PER KELAS
        // --------------------------------------------------------------------
        foreach ($kelasMap as $idKelas => $siswaDiKelas) {
            echo " Processing Kelas ID: $idKelas (" . count($siswaDiKelas) . " siswa)...\n";
            
            $firstSiswa = $siswaDiKelas[0];
            $idTA       = $firstSiswa['id_tahun_ajaran'];
            $jenjang    = $firstSiswa['kode_jenjang'];

            // A. GENERATE JADWAL PELAJARAN
            $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            $jadwalIds = [];

            foreach ($hariList as $hari) {
                // Generate 2 mapel per hari
                for ($jam = 1; $jam <= 2; $jam++) {
                    $idMapel = $faker->randomElement($mapelIds);
                    $idGuru  = $faker->randomElement($guruIds);
                    
                    $jamMulai = ($jam == 1) ? '07:30:00' : '09:00:00';
                    $jamSelesai = ($jam == 1) ? '09:00:00' : '10:30:00';

                    $db->table('jadwal_pelajaran')->insert([
                        'kode_jenjang'      => $jenjang,
                        'id_kelas'          => $idKelas,
                        'id_mata_pelajaran' => $idMapel,
                        'id_guru'           => $idGuru,
                        'id_tahun_ajaran'   => $idTA,
                        'hari'              => $hari,
                        'jam_mulai'         => $jamMulai,
                        'jam_selesai'       => $jamSelesai,
                        'is_aktif'          => 1,
                        'created_at'        => Time::now()
                    ]);
                    $jadwalIds[] = $db->insertID();

                    // B. GENERATE NILAI SISWA (Per Mapel di Jadwal ini)
                    foreach ($siswaDiKelas as $siswa) {
                        $nilaiAkhir = $faker->randomFloat(2, 70, 98);
                        
                        $db->table('nilai_siswa')->insert([
                            'id_enrollment'     => $siswa['id'],
                            'id_kelas'          => $idKelas,
                            'id_siswa'          => $siswa['id_siswa'],
                            'id_mata_pelajaran' => $idMapel,
                            'id_guru'           => $idGuru,
                            'id_tahun_ajaran'   => $idTA,
                            'semester'          => $siswa['semester'],
                            'kode_jenjang'      => $jenjang,
                            'kategori_nilai'    => 'PH',
                            'nilai_tugas'       => $faker->numberBetween(70, 95),
                            'nilai_uts'         => $faker->numberBetween(65, 90),
                            'nilai_uas'         => $faker->numberBetween(70, 95),
                            'nilai_akhir'       => $nilaiAkhir,
                            'nilai_huruf'       => $this->_getPredikat($nilaiAkhir),
                            'keterangan'        => 'Tuntas',
                            'created_at'        => Time::now()
                        ]);
                    }
                }
            }

            // C. GENERATE DATA PER SISWA (Absensi, Raport, Kesiswaan)
            foreach ($siswaDiKelas as $siswa) {
                
                // 1. Absensi (Random 3-5 hari terakhir)
                for ($i = 0; $i < 3; $i++) {
                    $targetJadwal = $faker->randomElement($jadwalIds);
                    $status = $faker->randomElement(['hadir', 'hadir', 'hadir', 'sakit', 'izin']);
                    
                    $db->table('absensi_siswa')->insert([
                        'kode_jenjang' => $jenjang,
                        'id_jadwal'    => $targetJadwal,
                        'id_siswa'     => $siswa['id_siswa'],
                        'tanggal'      => Time::now()->subDays($i)->toDateString(),
                        'status'       => $status,
                        'keterangan'   => ($status != 'hadir') ? 'Keterangan dari ortu' : null,
                        'created_at'   => Time::now()
                    ]);
                }

                // 2. Raport
                $rataRataRapor = $faker->randomFloat(2, 75, 95);
                $db->table('raport')->insert([
                    'id_enrollment'       => $siswa['id'],
                    'semester'            => $siswa['semester'],
                    'rata_rata'           => $rataRataRapor,
                    'total_sakit'         => $faker->numberBetween(0, 3),
                    'total_izin'          => $faker->numberBetween(0, 2),
                    'total_alpa'          => 0,
                    'catatan_wali_kelas'  => "Tingkatkan terus prestasimu.",
                    'catatan_karakter'    => "Baik.",
                    'predikat_spiritual'  => 'SB',
                    'predikat_sosial'     => 'B',
                    'status_raport'       => 'Published',
                    'created_at'          => Time::now()
                ]);

                // 3. Kesiswaan (10% siswa)
                if ($faker->boolean(10)) {
                    $jenis = $faker->randomElement(['Prestasi', 'Pelanggaran']);
                    $poin = ($jenis == 'Prestasi') ? 10 : -5;
                    $ket = ($jenis == 'Prestasi') ? 'Juara Kelas' : 'Terlambat Masuk';

                    $db->table('siswa_kesiswaan')->insert([
                        'id_siswa'        => $siswa['id_siswa'],
                        'id_tahun_ajaran' => $idTA,
                        'jenis_data'      => $jenis,
                        'tanggal_kejadian'=> Time::now()->subDays(rand(1, 30)),
                        'keterangan'      => $ket,
                        'poin'            => $poin,
                        'level_prestasi'  => ($jenis == 'Prestasi') ? 'Sekolah' : null,
                        'created_at'      => Time::now()
                    ]);
                }
            }
        }

        $db->query('SET FOREIGN_KEY_CHECKS=1;');
        echo ">>> AcademicDataSeeder SELESAI.\n";
    }

    // --- HELPER FUNCTIONS ---

    private function _ensureMataPelajaran($db)
    {
        if ($db->table('mata_pelajaran')->countAllResults() == 0) {
            $mapels = [
                // Kelompok A (Wajib)
                ['Pendidikan Agama Islam dan Budi Pekerti', 'PAI'],
                ['Pendidikan Pancasila dan Kewarganegaraan', 'PPKn'],
                ['Bahasa Indonesia', 'BIN'],
                ['Matematika (Umum)', 'MAT'],
                ['Sejarah Indonesia', 'SEJ'],
                ['Bahasa Inggris', 'BIG'],
                // Kelompok B (Wajib)
                ['Seni Budaya', 'SBD'],
                ['Pendidikan Jasmani, Olahraga, dan Kesehatan', 'PJOK'],
                ['Prakarya dan Kewirausahaan', 'PKWU'],
                // Peminatan & Jenjang Lain
                ['Matematika (Peminatan)', 'MAT-P'],
                ['Biologi', 'BIO'],
                ['Fisika', 'FIS'],
                ['Kimia', 'KIM'],
                ['Geografi', 'GEO'],
                ['Sejarah (Peminatan)', 'SEJ-P'],
                ['Sosiologi', 'SOS'],
                ['Ekonomi', 'EKO'],
                ['Ilmu Pengetahuan Alam', 'IPA'],
                ['Ilmu Pengetahuan Sosial', 'IPS'],
                ['Informatika', 'INF'],
                ['Bimbingan Konseling', 'BK']
            ];

            foreach ($mapels as $m) {
                $db->table('mata_pelajaran')->insert([
                    'nama_mapel' => $m[0],
                    'kode_mapel' => $m[1],
                    'status'     => 'aktif',
                    'created_at' => Time::now()
                ]);
            }
        }
    }

    private function _getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        return 'D';
    }
}