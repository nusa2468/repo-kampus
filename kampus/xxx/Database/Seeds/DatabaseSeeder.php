<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * DatabaseSeeder
 * Seeder Utama yang memanggil semua seeder modul lainnya secara berurutan.
 * Dilengkapi dengan fitur Clean Truncate untuk reset database total.
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Non-aktifkan foreign key checks untuk memastikan TRUNCATE berjalan lancar.
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');

        // 2. Daftar Tabel untuk dibersihkan (Urutan: Anak/Detail -> Induk/Master)
        $tables = [
            
            // Modul E-Learning
            'el_submissions', 'elearning_comments', 'elearning_posts', 'el_quiz_grades',
            'el_questions', 'el_quizzes', 'el_enrollment', 'el_contents', 'el_topics', 'el_courses',
            
            // Modul Pembelajaran
            'pembelajaran_evaluasi_belajar', 'pembelajaran_bank_soal', 'pembelajaran_bahan_ajar', 'pembelajaran_rpp', 'pembelajaran_silabus',
            
            // Modul Sapras
            'sapras_inventaris', 'sapras_peralatan', 'sapras_ruangan', 'sapras_gedung', 'sapras_tanah',
            
            // Modul Keuangan
            'anggaran_unit', 'pengeluaran', 'kategori_anggaran', 'pembayaran', 'tagihan', 'jenis_pembayaran',
            
            // Modul Kepegawaian Unified
            'riwayat_pendidikan', 
            'pegawai_dokumen', 
            'riwayat_kepegawaian',
            'riwayat_gaji_pegawai', 
            'gaji_pegawai', 
            'absensi_pegawai', 
            'pegawai',

            // Modul Kesiswaan (Prestasi/Pelanggaran)
            'siswa_kesiswaan',          // Legacy
            'kesiswaan_prestasi',       // ADDED: Tabel Prestasi Baru
            'kesiswaan_alumni',
            'kesiswaan_bk_catatan',
            'kesiswaan_bk_kategori',
            'kesiswaan_organisasi',
            'kesiswaan_ekskul_presensi',
            'kesiswaan_ekskul_anggota',
            'kesiswaan_ekskul',

            // Modul Akademik & Kesiswaan (Transaksional)
            'raport', 
            'nilai_siswa', 
            'peserta_ekskul', 
            'siswa_enrollment', 
            'siswa_akademik', 
            'siswa_keluarga', 
            'siswa_demografi', 
            'osis_pengurus', 'osis_periode', 'osis',
            'kenaikan_kelas', 'absensi_siswa', 'jadwal_pelajaran', 'grup_siswa', 'penugasan_mengajar',
            
            // Entitas Utama
            'pendaftar_biodata', 'siswa', 'orang_tua', 'kelas', 'mata_pelajaran', 'kurikulum', 'ekstrakurikuler',
            'jurusan', 'tahun_ajaran', 'organisasi', 'jabatan',
            
            // Master & System & CMS
            'foto', 'album_foto', 'agenda', 'pengumuman', 'berita',
            'settings', 'jenjang_sekolah', 'affiliates', 'alumni', 'kerjasama', 'kalender_pendidikan', 'bk',
            'role_permissions', 'users', 'roles', 'permissions',
        ];

        echo "Cleaning up database tables...\n";
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->db->table($table)->truncate();
                // Reset Auto Increment untuk MySQL agar ID mulai dari 1 lagi
                if ($this->db->getPlatform() === 'MySQLi') {
                    $this->db->query("ALTER TABLE {$table} AUTO_INCREMENT = 1");
                }
            }
        }

        // 3. Jalankan Seeder (WAJIB SESUAI URUTAN PARENT KE CHILD)

        // --- 3.1. Otorisasi & User (Level Fondasi) ---
        $this->call('PermissionsSeeder');
        $this->call('RoleSeeder');
        $this->call('InitialSeeder');

        // --- 3.2. Pengaturan Dasar & Master Referensi ---
        $this->call('JenjangSeeder'); 
        $this->call('SettingsSeeder');
        $this->call('OrganisasiAndJabatanSeeder'); 
        $this->call('TahunAjaranSeeder');
        $this->call('KurikulumSeeder');
        $this->call('MataPelajaranSeeder');
        $this->call('KalenderPendidikanSeeder');

        // --- 3.3. Kepegawaian (Dibutuhkan untuk Wali Kelas & Pengajar) ---
        $this->call('PegawaiSeeder'); 
        $this->call('PegawaiDetailSeeder'); 

        // --- 3.4. Modul Sarana Prasarana ---
        $this->call('SaprasSeeder');

        // --- 3.5. Master Akademik (Siswa, Kelas, Enrollment) ---
        $this->call('SiswaSeeder'); 
        
        // --- 3.6. Modul Keuangan ---
        $this->call('KeuanganSeeder');

        // --- 3.7. Transaksi Akademik & Hasil Belajar ---
        $this->call('AcademicDataSeeder');
        
        // --- 3.8. Kesiswaan & PPDB ---
        // Seeder ini sekarang sudah mengisi tabel kesiswaan_prestasi juga
        $this->call('KesiswaanMasterDataSeeder'); 
        $this->call('PpdbSeeder');
        
        // --- 3.9. Konten Publik (CMS / Humas) ---
        $this->call('CmsSeeder'); 
        $this->call('KerjasamaSeeder');

        // --- 3.10. Modul Pembelajaran ---
        $this->call('PembelajaranSeeder');

        // --- 3.11. Modul E-Learning ---
        $this->call('ElearningSeeder'); 

        // 4. Aktifkan kembali foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
        
        echo "\n>>> SELURUH PROSES SEEDING BERHASIL DISINKRONISASI! <<<\n";
    }
}