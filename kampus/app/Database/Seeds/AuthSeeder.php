<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AuthSeeder extends Seeder
{
    public function run()
    {
        // 0. Reset Data
        // Penting untuk menghindari duplicate entry error saat seeding ulang
        $this->db->disableForeignKeyChecks();
        $this->db->table('role_permissions')->truncate();
        $this->db->table('permissions')->truncate();
        $this->db->table('users')->truncate(); 
        $this->db->table('roles')->truncate();
        $this->db->enableForeignKeyChecks();

        // 1. Roles
        $roles = [
            ['id' => 1, 'name' => 'admin'],
            ['id' => 2, 'name' => 'dosen'],
            ['id' => 3, 'name' => 'mahasiswa'],
            ['id' => 4, 'name' => 'karyawan'],
            ['id' => 5, 'name' => 'agen'], // Role Agen Marketing
        ];
        $this->db->table('roles')->insertBatch($roles);

        // 2. Permissions (LENGKAP SEMUA MODUL)
        $perms = [
            // Repository (ID 1-2)
            ['id' => 1, 'name' => 'manage_repo', 'description' => 'Tambah, Edit, Hapus Dokumen'],
            ['id' => 2, 'name' => 'view_repo', 'description' => 'Melihat katalog dokumen'],
            
            // Settings & System (ID 3)
            ['id' => 3, 'name' => 'manage_settings', 'description' => 'Mengelola User dan Role'],
            
            // Learning / Kurikulum (ID 4 & 6)
            ['id' => 4, 'name' => 'manage_learning', 'description' => 'Mengelola Kurikulum & Bahan Ajar'], 
            ['id' => 6, 'name' => 'view_learning', 'description' => 'Melihat Data Kurikulum & Mata Kuliah'],
            
            // Institution / Kelembagaan (ID 5)
            ['id' => 5, 'name' => 'manage_institution', 'description' => 'Mengelola Struktur Organisasi Kampus'],

            // Employee / Kepegawaian (ID 7)
            ['id' => 7, 'name' => 'manage_employees', 'description' => 'Mengelola Data SDM & Pegawai'],

            // Student / Biodata (ID 8)
            ['id' => 8, 'name' => 'manage_students', 'description' => 'Mengelola Data Pokok Mahasiswa'],

            // Asset / Sarpras (ID 9)
            ['id' => 9, 'name' => 'manage_assets', 'description' => 'Mengelola Sarana dan Prasarana'],

            // Academic Lifecycle (ID 10) - NEW
            ['id' => 10, 'name' => 'manage_academic', 'description' => 'Mengelola Tahun Ajaran, KRS, Jadwal, & Kelulusan'],

            // E-Learning / LMS (ID 11) - NEW
            ['id' => 11, 'name' => 'manage_elearning', 'description' => 'Mengelola Ruang Kelas Digital & Materi Kuliah'],
            
            // Finance - Student (ID 12)
            ['id' => 12, 'name' => 'manage_finance', 'description' => 'Mengelola Keuangan Mahasiswa dan Tagihan'],

            // Finance - Payroll (ID 13)
            ['id' => 13, 'name' => 'manage_payroll', 'description' => 'Mengelola Penggajian Pegawai'],

            // PMB (ID 14)
            ['id' => 14, 'name' => 'manage_pmb', 'description' => 'Mengelola Penerimaan Mahasiswa Baru'],
            
            // Agen Portal (ID 15)
            ['id' => 15, 'name' => 'access_agent_portal', 'description' => 'Akses Portal Khusus Agen Marketing'],

            // Attendance (ID 16)
            ['id' => 16, 'name' => 'manage_attendance', 'description' => 'Mengelola Absensi Pegawai & Siswa'],

            // Data Management (ID 17) - NEW
            ['id' => 17, 'name' => 'manage_data', 'description' => 'Backup, Restore, Import & Export Data'],
        ];
        $this->db->table('permissions')->insertBatch($perms);

        // 3. Role Permissions Mapping
        $rolePerms = [
            // --- ADMIN (Full Access) ---
            ['role_id' => 1, 'permission_id' => 1], ['role_id' => 1, 'permission_id' => 2],
            ['role_id' => 1, 'permission_id' => 3], ['role_id' => 1, 'permission_id' => 4],
            ['role_id' => 1, 'permission_id' => 5], ['role_id' => 1, 'permission_id' => 6],
            ['role_id' => 1, 'permission_id' => 7], ['role_id' => 1, 'permission_id' => 8],
            ['role_id' => 1, 'permission_id' => 9], ['role_id' => 1, 'permission_id' => 10],
            ['role_id' => 1, 'permission_id' => 11], ['role_id' => 1, 'permission_id' => 12],
            ['role_id' => 1, 'permission_id' => 13], ['role_id' => 1, 'permission_id' => 14],
            ['role_id' => 1, 'permission_id' => 16], // Absensi
            ['role_id' => 1, 'permission_id' => 17], // Data Management

            // --- DOSEN ---
            ['role_id' => 2, 'permission_id' => 1],  // Manage Repo (Upload Karya)
            ['role_id' => 2, 'permission_id' => 2],  // View Repo
            ['role_id' => 2, 'permission_id' => 4],  // Manage Learning (Kelola RPS/Bahan Ajar)
            ['role_id' => 2, 'permission_id' => 6],  // View Learning
            ['role_id' => 2, 'permission_id' => 11], // Manage Elearning (Mengajar & Input Nilai)

            // --- MAHASISWA ---
            ['role_id' => 3, 'permission_id' => 2],  // View Repo
            ['role_id' => 3, 'permission_id' => 6],  // View Learning

            // --- KARYAWAN (Staf BAAK & Keuangan & SDM & PMB) ---
            ['role_id' => 4, 'permission_id' => 2],  // View Repo
            ['role_id' => 4, 'permission_id' => 4],  // Manage Learning (Input Data Akademik)
            ['role_id' => 4, 'permission_id' => 5],  // Manage Institution (Data Prodi)
            ['role_id' => 4, 'permission_id' => 6],  // View Learning
            ['role_id' => 4, 'permission_id' => 7],  // Manage Employees (Input Data Pegawai)
            ['role_id' => 4, 'permission_id' => 8],  // Manage Students (Input Data Mahasiswa)
            ['role_id' => 4, 'permission_id' => 9],  // Manage Assets (Input Inventaris)
            ['role_id' => 4, 'permission_id' => 10], // Manage Academic (Input Jadwal/KRS)
            ['role_id' => 4, 'permission_id' => 12], // Manage Finance (Input Tagihan/Verifikasi)
            ['role_id' => 4, 'permission_id' => 13], // Manage Payroll (Proses Gaji)
            ['role_id' => 4, 'permission_id' => 14], // Manage PMB (Data Pendaftar)
            ['role_id' => 4, 'permission_id' => 16], // Manage Attendance (Absensi)

            // --- AGEN MARKETING ---
            ['role_id' => 5, 'permission_id' => 15], // Access Agent Portal Only
        ];
        $this->db->table('role_permissions')->insertBatch($rolePerms);

        // 4. Users
        $users = [
            [
                'username' => 'admin_polmet',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'fullname' => 'Administrator Utama',
                'role_id'  => 1,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'dosen_polmet',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'fullname' => 'Dr. Tunas Nusantara',
                'role_id'  => 2,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'karyawan_polmet',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'fullname' => 'Staff Administrasi',
                'role_id'  => 4,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'mahasiswa_polmet',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'fullname' => 'Bimantara Mahasiswa',
                'role_id'  => 3,
                'created_at' => date('Y-m-d H:i:s')
            ],
            // USER AGEN
            [
                'username' => 'agen_asep',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'fullname' => 'Pak Asep (Guru BK)',
                'role_id'  => 5,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('users')->insertBatch($users);
    }
}