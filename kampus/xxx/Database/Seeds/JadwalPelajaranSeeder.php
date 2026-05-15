<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * Seeder Jadwal Pelajaran - SINKRONISASI UNIT & GRUP SISWA
 * Mengambil data guru dari tabel 'pegawai' (Unified).
 * UPDATED: Menambahkan pengecekan kolom 'id_grup_siswa', 'id_kurikulum', 'id_ruangan', DAN 'is_aktif' untuk stabilitas.
 */
class JadwalPelajaranSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        echo "\n>>> Menjalankan Seeder Jadwal Pelajaran (Sinkronisasi Rombel)...\n";
        
        // 1. Matikan FK Check untuk keamanan insert batch
        $db->query('SET FOREIGN_KEY_CHECKS=0;');
        
        // 2. Bersihkan tabel
        $db->table('jadwal_pelajaran')->truncate();
        
        // 3. AMBIL DATA MASTER (SINKRONISASI TABEL PEGAWAI)
        // ----------------------------------------------------
        // FIX: Ambil Guru dari tabel 'pegawai'
        $guruList = $db->table('pegawai')
                       ->select('id')
                       ->where('jenis_pegawai', 'guru')
                       ->where('status_aktif', 'aktif')
                       ->limit(20) // Ambil sampel cukup banyak
                       ->get()
                       ->getResultArray();
                       
        $mapelList = $db->table('mata_pelajaran')->select('id')->limit(15)->get()->getResultArray();
        
        // Ambil Grup Siswa (Rombel) yang valid
        $listGrup = $db->table('grup_siswa')
                       ->select('id, kode_jenjang, id_kelas')
                       ->get()
                       ->getResultArray();

        // Validasi Kritis
        if (empty($listGrup)) {
            echo " [SKIP] Data Grup Siswa (Rombel) kosong. Jalankan PrimaryAcademicDataSeeder terlebih dahulu.\n";
            $db->query('SET FOREIGN_KEY_CHECKS=1;');
            return;
        }
        if (empty($guruList)) {
            echo " [SKIP] Data Guru (Pegawai) kosong. Jalankan PegawaiSeeder terlebih dahulu.\n";
            $db->query('SET FOREIGN_KEY_CHECKS=1;');
            return;
        }
        if (empty($mapelList)) {
            echo " [SKIP] Data Mata Pelajaran kosong. Jalankan MataPelajaranSeeder terlebih dahulu.\n";
            $db->query('SET FOREIGN_KEY_CHECKS=1;');
            return;
        }

        // Ambil Tahun Ajaran Aktif
        $taAktif = $db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRow();
        $idTA = $taAktif ? $taAktif->id : 1;

        // Ambil Ruangan (Opsional)
        $ruangan = [];
        if ($db->tableExists('sapras_ruangan')) {
            $ruangan = $db->table('sapras_ruangan')->select('id')->limit(10)->get()->getResultArray();
        }

        $jadwalBatch = [];
        $hariLokal = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jamMulai = ['07:30:00', '08:15:00', '09:00:00', '10:00:00', '10:45:00'];
        
        // Helper faker
        $faker = \Faker\Factory::create('id_ID');

        // Cek keberadaan kolom opsional sebelum loop agar tidak error
        $hasGrupColumn      = $db->fieldExists('id_grup_siswa', 'jadwal_pelajaran');
        $hasKurikulumColumn = $db->fieldExists('id_kurikulum', 'jadwal_pelajaran');
        $hasRuanganColumn   = $db->fieldExists('id_ruangan', 'jadwal_pelajaran'); 
        $hasIsAktifColumn   = $db->fieldExists('is_aktif', 'jadwal_pelajaran'); // FIX: Cek kolom is_aktif

        // 4. GENERATE JADWAL PER ROMBEL
        foreach ($listGrup as $grup) {
            $unit = $grup['kode_jenjang']; 
            
            // SKIP jika unit adalah Global/Agregat
            if (in_array(strtoupper($unit), ['GLOBAL', 'YAYASAN', 'PUSAT'])) continue;

            // Ambil ID Kelas induk dari grup ini
            $idKelas = $grup['id_kelas'];
            
            // Ambil ID Kurikulum (ambil dari kelas -> kurikulum)
            $kelasInfo = $db->table('kelas')->select('id_kurikulum')->where('id', $idKelas)->get()->getRow();
            $idKurikulum = $kelasInfo ? $kelasInfo->id_kurikulum : 1;

            // Generate jadwal sampel untuk 5 hari kerja
            foreach ($hariLokal as $h) {
                // Pilih 2 mapel acak per hari agar tidak terlalu penuh
                $mapelAcak = $faker->randomElements($mapelList, 2);
                
                foreach ($mapelAcak as $index => $mapel) {
                    $jam_start = $jamMulai[$index];
                    $jam_end   = date('H:i:s', strtotime($jam_start) + (45 * 60)); // +45 menit

                    // Pilih guru secara acak dari list pegawai
                    $guruRandom = $faker->randomElement($guruList);
                    $ruangRandom = !empty($ruangan) ? $faker->randomElement($ruangan)['id'] : null;

                    $row = [
                        'kode_jenjang'      => $unit,
                        'id_kelas'          => $idKelas,
                        'id_mata_pelajaran' => $mapel['id'],
                        'id_guru'           => $guruRandom['id'], // ID Pegawai
                        'id_tahun_ajaran'   => $idTA,
                        // 'id_kurikulum'      => $idKurikulum, // DIPINDAHKAN KE BAWAH DENGAN PENGECEKAN
                        // 'id_ruangan'        => $ruangRandom, // DIPINDAHKAN KE BAWAH DENGAN PENGECEKAN
                        'hari'              => $h,
                        'jam_mulai'         => $jam_start,
                        'jam_selesai'       => $jam_end,
                        // 'is_aktif'          => 1, // DIPINDAHKAN KE BAWAH DENGAN PENGECEKAN
                        'created_at'        => Time::now(),
                        'updated_at'        => Time::now()
                    ];

                    // Hanya tambahkan kolom jika ada di tabel
                    if ($hasGrupColumn) {
                        $row['id_grup_siswa'] = $grup['id'];
                    }
                    if ($hasKurikulumColumn) {
                        $row['id_kurikulum'] = $idKurikulum;
                    }
                    if ($hasRuanganColumn) {
                        $row['id_ruangan'] = $ruangRandom;
                    }
                    if ($hasIsAktifColumn) { // FIX: Tambahkan is_aktif jika kolom ada
                        $row['is_aktif'] = 1;
                    }

                    $jadwalBatch[] = $row;
                }
            }
        }

        // 5. Insert Batch
        if (!empty($jadwalBatch)) {
            // Chunking untuk menghindari query terlalu besar
            $chunks = array_chunk($jadwalBatch, 100);
            $totalInserted = 0;
            
            foreach($chunks as $chunk) {
                $db->table('jadwal_pelajaran')->insertBatch($chunk);
                $totalInserted += count($chunk);
            }
            
            echo ">>> SUCCESS: " . $totalInserted . " Baris Jadwal Pelajaran berhasil disinkronkan.\n";
        } else {
            echo " [INFO] Tidak ada jadwal yang dibuat (Mungkin data grup kosong atau filter unit skip).\n";
        }
        
        $db->query('SET FOREIGN_KEY_CHECKS=1;');
    }
}