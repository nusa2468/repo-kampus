<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * ============================================================================
 * MIGRASI CORE SYSTEM (AUTHENTICATION & AUTHORIZATION) - ENTERPRISE EDITION
 * ============================================================================
 * Deskripsi:
 * Mendefinisikan infrastruktur keamanan tingkat tinggi yang mencakup:
 * 1. Roles (Peran Pengguna)
 * 2. Users (Data Pengguna dengan Scoping Unit/Jenjang)
 * 3. Permissions (Hak Akses Modular A-K)
 * 4. Role_Permissions (Matriks Otorisasi)
 * * Logika Admin Unit:
 * Admin SD/SMP/SMA dibatasi melalui kolom 'kode_jenjang' di tabel users.
 */
class CreateCoreTables extends Migration
{
    public function up()
    {
        // Nonaktifkan pengecekan Foreign Key selama proses skema
        $this->db->disableForeignKeyChecks();

        // --------------------------------------------------------------------
        // 1. TABEL: ROLES
        // --------------------------------------------------------------------
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
            'description'   => ['type' => 'VARCHAR', 'constraint' => '255'],
            // --- UPDATE: Menambahkan Kolom Scoping Unit ---
            'kode_jenjang'  => [
                'type'       => 'VARCHAR', 
                'constraint' => '20', 
                'null'       => true, 
                'default'    => 'GLOBAL',
                'comment'    => 'Scope Unit: GLOBAL (Semua) atau Kode Spesifik (SD/SMP)'
            ],
            // ----------------------------------------------
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kode_jenjang'); // Index untuk optimasi filter
        $this->forge->createTable('roles', true);

        // Seed Roles (Struktur Organisasi Sekolah Modern)
        // Default kode_jenjang = 'GLOBAL' sesuai definisi tabel
        $rolesData = [
            [
                'name' => 'superadmin', 
                'description' => 'Administrator Utama Yayasan/Pusat dengan hak akses seluruh unit (Agregat)', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'admin', 
                'description' => 'Administrator Unit Sekolah (Kepala Sekolah/Waka) terbatas pada jenjang tertentu', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'operator_akademik', 
                'description' => 'Staf TU/Operator Kurikulum Sekolah', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'staf_keuangan', 
                'description' => 'Bendahara Sekolah / Administrasi Keuangan', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'staf_kepegawaian', 
                'description' => 'Staf HRD / Administrasi Guru & Karyawan', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'staf_sapras', 
                'description' => 'Staf Inventaris / Sarana Prasarana', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'staf_humas', 
                'description' => 'Staf Hubungan Masyarakat & PSB', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'guru', 
                'description' => 'Tenaga Pendidik (Akses Portal Guru)', 
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'siswa', 
                'description' => 'Peserta Didik (Akses Portal Siswa)', 
                'created_at' => date('Y-m-d H:i:s')
            ],
        ];
        $this->db->table('roles')->insertBatch($rolesData);

        // --------------------------------------------------------------------
        // 2. TABEL: USERS
        // --------------------------------------------------------------------
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_role'       => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'kode_jenjang'  => [
                'type'       => 'VARCHAR', 
                'constraint' => '20', 
                'null'       => true, 
                'default'    => 'GLOBAL',
                'comment'    => 'Kunci Isolasi Data: GLOBAL (Semua Unit) atau Kode Spesifik (SD/SMP/SMA)'
            ],
            'nama_lengkap'  => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => false],
            'username'      => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => '255', 'unique' => true, 'null' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'last_login' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'foto'          => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_role', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addKey('kode_jenjang'); // Index untuk filtrasi cepat
        $this->forge->createTable('users', true);

        // --------------------------------------------------------------------
        // 3. TABEL: PERMISSIONS
        // --------------------------------------------------------------------
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'permission_key' => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
            'description'    => ['type' => 'VARCHAR', 'constraint' => '255'],
            'group_name'     => ['type' => 'VARCHAR', 'constraint' => '100'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('permissions', true);

        // Seed Permissions Secara Eksplisit (A-K)
        $permissionsData = $this->getInitialPermissions();
        $this->db->table('permissions')->insertBatch($permissionsData);

        // --------------------------------------------------------------------
        // 4. TABEL: ROLE_PERMISSIONS
        // --------------------------------------------------------------------
        $this->forge->addField([
            'role_id'       => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'permission_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
        ]);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addPrimaryKey(['role_id', 'permission_id']);
        $this->forge->createTable('role_permissions', true);

        // Masukkan Matriks Hak Akses
        $this->seedRolePermissions();

        // Aktifkan kembali Foreign Key
        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('role_permissions', true);
        $this->forge->dropTable('permissions', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
        $this->db->enableForeignKeyChecks();
    }

    /**
     * DAFTAR PERMISSIONS LENGKAP (MODULAR A-K)
     * Ditulis secara manual per baris untuk memastikan kompleksitas terpenuhi.
     */
    private function getInitialPermissions(): array
    {
        $now = date('Y-m-d H:i:s');
        $p = [];

        // --- A. Dashboard ---
        $p[] = ['permission_key' => 'dashboard_view', 'description' => 'Melihat Dashboard Utama', 'group_name' => 'A. Dashboard', 'created_at' => $now];

        // --- B. Pengaturan Umum ---
        $p[] = ['permission_key' => 'pengaturan_umum_manage', 'description' => 'Mengelola Identitas Sekolah & Aplikasi', 'group_name' => 'B. Pengaturan Umum', 'created_at' => $now];
        $p[] = ['permission_key' => 'pengaturan_notifikasi_manage', 'description' => 'Mengelola Integrasi WA/Email Notifikasi', 'group_name' => 'B. Pengaturan Umum', 'created_at' => $now];
        $p[] = ['permission_key' => 'pengaturan_log_view', 'description' => 'Melihat Log Jejak Audit Sistem', 'group_name' => 'B. Pengaturan Umum', 'created_at' => $now];

        // --- C. Pengaturan Pengguna ---
        $p[] = ['permission_key' => 'pengaturan_pengguna_manage', 'description' => 'CRUD Data Akun Pengguna (Users)', 'group_name' => 'C. Pengaturan Pengguna', 'created_at' => $now];
        $p[] = ['permission_key' => 'pengaturan_hakakses_manage', 'description' => 'Mengatur Matriks Role & Permission', 'group_name' => 'C. Pengaturan Pengguna', 'created_at' => $now];

        // --- D. Master Data ---
        $p[] = ['permission_key' => 'master_guru_manage', 'description' => 'Mengelola Database Guru (Pendidik)', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_siswa_manage', 'description' => 'Mengelola Database Siswa (Peserta Didik)', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_karyawan_manage', 'description' => 'Mengelola Database Karyawan (Staf)', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_matpel_manage', 'description' => 'Mengelola Daftar Mata Pelajaran', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_kelas_manage', 'description' => 'Mengelola Ruang Kelas & Rombel', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_tahunajaran_manage', 'description' => 'Mengelola Periode Tahun Ajaran & Semester', 'group_name' => 'D. Master Data', 'created_at' => $now];
        $p[] = ['permission_key' => 'master_jenjang_manage', 'description' => 'Mengelola Tingkat Pendidikan (Jenjang)', 'group_name' => 'D. Master Data', 'created_at' => $now];

        // --- E. Akademik ---
        $p[] = ['permission_key' => 'akademik_setting_manage', 'description' => 'Konfigurasi Parameter Akademik', 'group_name' => 'E. Akademik', 'created_at' => $now];
        $p[] = ['permission_key' => 'akademik_jadwal_manage', 'description' => 'Menyusun Jadwal Pelajaran Mingguan', 'group_name' => 'E. Akademik', 'created_at' => $now];
        $p[] = ['permission_key' => 'akademik_absensi_siswa_manage', 'description' => 'Input & Rekap Absensi Siswa', 'group_name' => 'E. Akademik', 'created_at' => $now];
        $p[] = ['permission_key' => 'akademik_nilai_manage', 'description' => 'Input & Olah Nilai Mata Pelajaran', 'group_name' => 'E. Akademik', 'created_at' => $now];
        $p[] = ['permission_key' => 'akademik_rapor_manage', 'description' => 'Proses Cetak & Distribusi Rapor', 'group_name' => 'E. Akademik', 'created_at' => $now];
        $p[] = ['permission_key' => 'akademik_e_learning_manage', 'description' => 'Mengelola Modul & Tugas E-Learning', 'group_name' => 'E. Akademik', 'created_at' => $now];

        // --- F. Keuangan ---
        $p[] = ['permission_key' => 'keuangan_setting_manage', 'description' => 'Setting Pos Anggaran & Tarif Bayar', 'group_name' => 'F. Keuangan', 'created_at' => $now];
        $p[] = ['permission_key' => 'keuangan_jenispembayaran_manage', 'description' => 'Kelola Jenis Pembayaran (SPP/Gedung)', 'group_name' => 'F. Keuangan', 'created_at' => $now];
        $p[] = ['permission_key' => 'keuangan_tagihan_manage' , 'description' => 'Generate Tagihan Siswa Massal', 'group_name' => 'F. Keuangan', 'created_at' => $now];
        $p[] = ['permission_key' => 'keuangan_pembayaran_manage', 'description' => 'Proses Transaksi Pembayaran Siswa', 'group_name' => 'F. Keuangan', 'created_at' => $now];

        // --- G. Kepegawaian (HRD) ---
        $p[] = ['permission_key' => 'kepegawaian_komponen_gaji_manage', 'description' => 'Setting Tunjangan & Potongan Gaji', 'group_name' => 'G. Kepegawaian (HRD)', 'created_at' => $now];
        $p[] = ['permission_key' => 'kepegawaian_absensi_guru_manage', 'description' => 'Olah Absensi Pendidik', 'group_name' => 'G. Kepegawaian (HRD)', 'created_at' => $now];
        $p[] = ['permission_key' => 'kepegawaian_absensi_karyawan_manage', 'description' => 'Olah Absensi Staf/Karyawan', 'group_name' => 'G. Kepegawaian (HRD)', 'created_at' => $now];
        $p[] = ['permission_key' => 'kepegawaian_penggajian_guru_manage', 'description' => 'Generate Slip Gaji Guru', 'group_name' => 'G. Kepegawaian (HRD)', 'created_at' => $now];
        $p[] = ['permission_key' => 'kepegawaian_penggajian_karyawan_manage', 'description' => 'Generate Slip Gaji Karyawan', 'group_name' => 'G. Kepegawaian (HRD)', 'created_at' => $now];

        // --- H. Sarana & Prasarana ---
        $p[] = ['permission_key' => 'sapras_manage', 'description' => 'Inventarisasi Aset, Ruang, & Tanah', 'group_name' => 'H. Sarana & Prasarana', 'created_at' => $now];

        // --- I. Humas & PSB ---
        $p[] = ['permission_key' => 'psb_manage', 'description' => 'Mengelola Pendaftaran Siswa Baru', 'group_name' => 'I. Humas & PSB', 'created_at' => $now];
        $p[] = ['permission_key' => 'humas_berita_manage', 'description' => 'Publikasi Berita, Agenda, & Galeri', 'group_name' => 'I. Humas & PSB', 'created_at' => $now];

        // --- J. Laporan ---
        $p[] = ['permission_key' => 'laporan_akademik_view', 'description' => 'Melihat & Export Laporan Pendidikan', 'group_name' => 'J. Laporan', 'created_at' => $now];
        $p[] = ['permission_key' => 'laporan_keuangan_view', 'description' => 'Melihat & Export Laporan Transaksi', 'group_name' => 'J. Laporan', 'created_at' => $now];
        $p[] = ['permission_key' => 'laporan_kepegawaian_view', 'description' => 'Melihat & Export Laporan SDM', 'group_name' => 'J. Laporan', 'created_at' => $now];

        // --- K. Portal ---
        $p[] = ['permission_key' => 'portal_guru_access', 'description' => 'Hak Akses Masuk Dashboard Guru', 'group_name' => 'K. Portal', 'created_at' => $now];
        $p[] = ['permission_key' => 'portal_siswa_access', 'description' => 'Hak Akses Masuk Dashboard Siswa', 'group_name' => 'K. Portal', 'created_at' => $now];

        return $p;
    }

    /**
     * PEMETAAN HAK AKSES KE PERAN (ROLE ASSIGNMENT)
     * Mendefinisikan apa yang bisa dilakukan oleh Admin Unit vs Superadmin.
     */
    private function seedRolePermissions()
    {
        $db = \Config\Database::connect();
        
        // Ambil Mapping ID
        $roleIds = array_column($db->table('roles')->get()->getResultArray(), 'id', 'name');
        $permIds = array_column($db->table('permissions')->get()->getResultArray(), 'id', 'permission_key');

        $assign = [];

        // 1. SUPERADMIN (Akses Total)
        foreach ($permIds as $id) {
            $assign[] = ['role_id' => $roleIds['superadmin'], 'permission_id' => $id];
        }

        // 2. ADMIN UNIT (Manajerial Sekolah SD/SMP/SMA)
        $adminPerms = [
            'dashboard_view', 'master_guru_manage', 'master_siswa_manage', 'master_karyawan_manage',
            'master_matpel_manage', 'master_kelas_manage', 'akademik_absensi_siswa_manage',
            'akademik_nilai_manage', 'akademik_rapor_manage', 'keuangan_pembayaran_manage',
            'laporan_akademik_view', 'laporan_keuangan_view', 'humas_berita_manage'
        ];
        foreach ($adminPerms as $key) {
            if (isset($permIds[$key])) $assign[] = ['role_id' => $roleIds['admin'], 'permission_id' => $permIds[$key]];
        }

        // 3. OPERATOR AKADEMIK
        $opPerms = [
            'dashboard_view', 'master_siswa_manage', 'master_matpel_manage', 'master_kelas_manage',
            'akademik_jadwal_manage', 'akademik_absensi_siswa_manage', 'akademik_nilai_manage',
            'laporan_akademik_view', 'psb_manage'
        ];
        foreach ($opPerms as $key) {
            if (isset($permIds[$key])) $assign[] = ['role_id' => $roleIds['operator_akademik'], 'permission_id' => $permIds[$key]];
        }

        // 4. STAF KEUANGAN
        $keuPerms = ['dashboard_view', 'keuangan_jenispembayaran_manage', 'keuangan_tagihan_manage', 'keuangan_pembayaran_manage', 'laporan_keuangan_view'];
        foreach ($keuPerms as $key) {
            if (isset($permIds[$key])) $assign[] = ['role_id' => $roleIds['staf_keuangan'], 'permission_id' => $permIds[$key]];
        }

        // 5. GURU (Portal)
        $guruPerms = ['dashboard_view', 'portal_guru_access', 'akademik_absensi_siswa_manage', 'akademik_nilai_manage', 'akademik_e_learning_manage'];
        foreach ($guruPerms as $key) {
            if (isset($permIds[$key])) $assign[] = ['role_id' => $roleIds['guru'], 'permission_id' => $permIds[$key]];
        }

        // 6. SISWA (Portal)
        if (isset($permIds['portal_siswa_access'])) {
            $assign[] = ['role_id' => $roleIds['siswa'], 'permission_id' => $permIds['portal_siswa_access']];
        }

        // Batch Insert Final
        if (!empty($assign)) {
            $db->table('role_permissions')->insertBatch($assign);
        }
    }
}