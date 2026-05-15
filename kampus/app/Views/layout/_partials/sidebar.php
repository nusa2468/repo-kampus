<?php
/**
 * Sidebar Partial - ERP POLMET SUMATRA
 * Re-organized for Portal Mahasiswa, Portal Dosen, and Administration
 */

$uri = service('uri');
$segments = $uri->getSegments();
$currentModule = $segments[0] ?? 'dashboard';
$subModule = $segments[1] ?? '';

// Data Session
$userName = session()->get('fullname') ?? 'User';
$userRole = session()->get('role') ?? 'guest';
$permissions = session()->get('permissions') ?? [];

// Helper Akses
$hasAccess = function($allowedRoles) use ($userRole) {
    if (empty($allowedRoles)) return true;
    return in_array($userRole, $allowedRoles);
};

$can = function($permission) use ($permissions) {
    return in_array($permission, $permissions);
};

// Style Generator (SOLID STYLE)
$getLinkClass = function($isActive) {
    $base = "group flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-bold transition-all duration-200 mb-1 ";
    
    if ($isActive) {
        return $base . "text-white bg-gradient-to-r from-orange-600 to-emerald-700 shadow-lg border border-white/10";
    } else {
        return $base . "text-gray-400 hover:text-white hover:bg-gray-800 hover:pl-5";
    }
};
?>

<!-- ROOT CONTAINER -->
<div class="flex flex-col min-h-screen w-full bg-gray-900 text-gray-300 relative">
    
    <!-- 1. BRANDING (Sticky Top) -->
    <div class="sticky top-0 z-30 flex shrink-0 items-center h-20 px-6 bg-gray-900 border-b border-gray-800 shadow-sm">
        <div class="flex items-center w-full gap-3">
            <div class="flex items-center justify-center text-white shadow-lg w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500 to-emerald-600">
                <i class="fas fa-university text-lg"></i>
            </div>
            <div class="flex flex-col overflow-hidden leading-tight">
                <span class="text-lg font-black tracking-tight text-white truncate">POLMET SUMATRA</span>
                <span class="text-[10px] font-bold text-orange-500 uppercase tracking-wider truncate">Academic System</span>
            </div>
        </div>
    </div>

    <!-- 2. NAVIGATION MENU -->
    <div class="flex-1 px-4 py-6 space-y-8 bg-gray-900 overflow-y-auto custom-scrollbar">
        
        <!-- GROUP: UTAMA (All Roles) -->
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Utama</p>
            <div class="space-y-1">
                <a href="<?= base_url('dashboard') ?>" class="<?= $getLinkClass($currentModule === 'dashboard') ?>">
                    <div class="w-6 text-center"><i class="fas fa-th-large text-lg"></i></div>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- GROUP: PORTAL MAHASISWA -->
        <!-- ========================================== -->
        <?php if ($userRole === 'mahasiswa'): ?>
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-emerald-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Portal Mahasiswa</p>
            <div class="space-y-1">
                <a href="<?= base_url('academic/enrollment') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'enrollment') ?>">
                    <div class="w-6 text-center"><i class="fas fa-edit text-lg"></i></div>
                    <span>KRS Online</span>
                </a>
                <a href="<?= base_url('academic/schedules') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'schedules') ?>">
                    <div class="w-6 text-center"><i class="fas fa-clock text-lg"></i></div>
                    <span>Jadwal Kuliah</span>
                </a>
                <a href="<?= base_url('elearning') ?>" class="<?= $getLinkClass($currentModule === 'elearning') ?>">
                    <div class="w-6 text-center"><i class="fas fa-laptop-code text-lg"></i></div>
                    <span>E-Learning (LMS)</span>
                </a>
                <!-- MENU KEUANGAN MAHASISWA -->
                <a href="<?= base_url('finance') ?>" class="<?= $getLinkClass($currentModule === 'finance') ?>">
                    <div class="w-6 text-center"><i class="fas fa-wallet text-lg"></i></div>
                    <span>Keuangan & Pembayaran</span>
                </a>
                <a href="<?= base_url('student/khs') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'khs') ?>">
                    <div class="w-6 text-center"><i class="fas fa-file-invoice text-lg"></i></div>
                    <span>Kartu Hasil Studi</span>
                </a>
                <a href="<?= base_url('student/transcript') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'transcript') ?>">
                    <div class="w-6 text-center"><i class="fas fa-scroll text-lg"></i></div>
                    <span>Transkrip Nilai</span>
                </a>
                <a href="<?= base_url('student/project') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'project') ?>">
                    <div class="w-6 text-center"><i class="fas fa-user-graduate text-lg"></i></div>
                    <span>Tugas Akhir / PKL</span>
                </a>
                <a href="<?= base_url('academic/graduation') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'graduation') ?>">
                    <div class="w-6 text-center"><i class="fas fa-certificate text-lg"></i></div>
                    <span>Pendaftaran Wisuda</span>
                </a>
                <!-- FIX: Link ke Portal Repository (Baca) -->
                <a href="<?= base_url('portal/repository') ?>" class="<?= $getLinkClass($currentModule === 'portal' && $subModule === 'repository') ?>">
                    <div class="w-6 text-center"><i class="fas fa-book text-lg"></i></div>
                    <span>Perpustakaan Digital</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- GROUP: PORTAL DOSEN -->
        <!-- ========================================== -->
        <?php if ($userRole === 'dosen'): ?>
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-orange-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Portal Dosen</p>
            <div class="space-y-1">
                <a href="<?= base_url('academic/schedules') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'schedules') ?>">
                    <div class="w-6 text-center"><i class="fas fa-chalkboard text-lg"></i></div>
                    <span>Jadwal Mengajar</span>
                </a>
                <a href="<?= base_url('academic/advising') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'advising') ?>">
                    <div class="w-6 text-center"><i class="fas fa-user-friends text-lg"></i></div>
                    <span>Perwalian (PA)</span>
                </a>
                <a href="<?= base_url('elearning') ?>" class="<?= $getLinkClass($currentModule === 'elearning') ?>">
                    <div class="w-6 text-center"><i class="fas fa-laptop-code text-lg"></i></div>
                    <span>E-Learning (LMS)</span>
                </a>
                <!-- MENU BIMBINGAN SKRIPSI -->
                <a href="<?= base_url('lecturer/bimbingan') ?>" class="<?= $getLinkClass($currentModule === 'lecturer' && $subModule === 'bimbingan') ?>">
                    <div class="w-6 text-center"><i class="fas fa-comments text-lg"></i></div>
                    <span>Bimbingan Skripsi</span>
                </a>
                
                <!-- MENU SLIP GAJI (KHUSUS DOSEN) -->
                <a href="<?= base_url('finance/payroll/me') ?>" class="<?= $getLinkClass($currentModule === 'finance' && $subModule === 'payroll') ?>">
                    <div class="w-6 text-center"><i class="fas fa-file-invoice-dollar text-lg"></i></div>
                    <span>Slip Gaji Saya</span>
                </a>

                <a href="<?= base_url('academic/grading') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'grading') ?>">
                    <div class="w-6 text-center"><i class="fas fa-marker text-lg"></i></div>
                    <span>Input Nilai</span>
                </a>
                <a href="<?= base_url('student/khs') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'khs') ?>">
                    <div class="w-6 text-center"><i class="fas fa-file-invoice text-lg"></i></div>
                    <span>Lihat KHS (Monitor)</span>
                </a>
                <a href="<?= base_url('student/transcript') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'transcript') ?>">
                    <div class="w-6 text-center"><i class="fas fa-scroll text-lg"></i></div>
                    <span>Lihat Transkrip (Monitor)</span>
                </a>
                <a href="<?= base_url('academic/graduation') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'graduation') ?>">
                    <div class="w-6 text-center"><i class="fas fa-certificate text-lg"></i></div>
                    <span>Info Wisuda Bimbingan</span>
                </a>

                <!-- REPOSITORY (DUAL MODE) -->
                <a href="<?= base_url('portal/repository') ?>" class="<?= $getLinkClass($currentModule === 'portal' && $subModule === 'repository') ?>">
                    <div class="w-6 text-center"><i class="fas fa-book-reader text-lg"></i></div>
                    <span>Perpustakaan Digital</span>
                </a>
                <a href="<?= base_url('repository') ?>" class="<?= $getLinkClass($currentModule === 'repository') ?>">
                    <div class="w-6 text-center"><i class="fas fa-archive text-lg"></i></div>
                    <span>Kelola Repository</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- GROUP: ADMINISTRASI (Admin, Karyawan, Superadmin) -->
        <!-- ========================================== -->
        <?php if (in_array($userRole, ['admin', 'karyawan', 'superadmin'])): ?>
        
        <!-- KURIKULUM & PEMBELAJARAN (DIPINDAH KE ATAS) -->
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Kurikulum & Pembelajaran</p>
            <div class="space-y-1">
                <a href="<?= base_url('learning/curriculum') ?>" class="<?= $getLinkClass($currentModule === 'learning' && $subModule === 'curriculum') ?>">
                    <div class="w-6 text-center"><i class="fas fa-scroll text-lg"></i></div>
                    <span>Data Kurikulum</span>
                </a>
                <a href="<?= base_url('learning/subjects') ?>" class="<?= $getLinkClass($currentModule === 'learning' && $subModule === 'subjects') ?>">
                    <div class="w-6 text-center"><i class="fas fa-book-open text-lg"></i></div>
                    <span>Mata Kuliah</span>
                </a>
                <a href="<?= base_url('learning/rps') ?>" class="<?= $getLinkClass($currentModule === 'learning' && $subModule === 'rps') ?>">
                    <div class="w-6 text-center"><i class="fas fa-list-alt text-lg"></i></div>
                    <span>Monitoring RPS</span>
                </a>
                <a href="<?= base_url('learning/bank_soal') ?>" class="<?= $getLinkClass($currentModule === 'learning' && $subModule === 'bank_soal') ?>">
                    <div class="w-6 text-center"><i class="fas fa-database text-lg"></i></div>
                    <span>Bank Soal (Master)</span>
                </a>
            </div>
        </div>

        <!-- ADMINISTRASI AKADEMIK -->
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Administrasi Akademik</p>
            <div class="space-y-1">
                <a href="<?= base_url('academic/config') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'config') ?>">
                    <div class="w-6 text-center"><i class="fas fa-cogs text-lg"></i></div>
                    <span>Konfigurasi Tahun</span>
                </a>
                <a href="<?= base_url('academic/schedules') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'schedules') ?>">
                    <div class="w-6 text-center"><i class="fas fa-clock text-lg"></i></div>
                    <span>Jadwal & Ruang</span>
                </a>
                <a href="<?= base_url('academic/enrollment') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'enrollment') ?>">
                    <div class="w-6 text-center"><i class="fas fa-edit text-lg"></i></div>
                    <span>Manajemen KRS</span>
                </a>
                <!-- MENU E-LEARNING (ADMIN MONITORING) -->
                <a href="<?= base_url('elearning') ?>" class="<?= $getLinkClass($currentModule === 'elearning') ?>">
                    <div class="w-6 text-center"><i class="fas fa-laptop-code text-lg"></i></div>
                    <span>E-Learning (Monitor)</span>
                </a>
                <a href="<?= base_url('academic/grading') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'grading') ?>">
                    <div class="w-6 text-center"><i class="fas fa-marker text-lg"></i></div>
                    <span>Input Nilai (Monitor)</span>
                </a>
                <a href="<?= base_url('student/khs') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'khs') ?>">
                    <div class="w-6 text-center"><i class="fas fa-file-invoice text-lg"></i></div>
                    <span>Kartu Hasil Studi</span>
                </a>
                <a href="<?= base_url('student/transcript') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'transcript') ?>">
                    <div class="w-6 text-center"><i class="fas fa-scroll text-lg"></i></div>
                    <span>Transkrip Nilai</span>
                </a>
                <a href="<?= base_url('academic/advising') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'advising') ?>">
                    <div class="w-6 text-center"><i class="fas fa-user-friends text-lg"></i></div>
                    <span>Plotting Dosen Wali</span>
                </a>
                <a href="<?= base_url('academic/final-project') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'final-project') ?>">
                    <div class="w-6 text-center"><i class="fas fa-graduation-cap text-lg"></i></div>
                    <span>Tugas Akhir</span>
                </a>
                <a href="<?= base_url('academic/graduation') ?>" class="<?= $getLinkClass($currentModule === 'academic' && $subModule === 'graduation') ?>">
                    <div class="w-6 text-center"><i class="fas fa-certificate text-lg"></i></div>
                    <span>Wisuda</span>
                </a>
                <!-- PMB -->
                <a href="<?= base_url('pmb/admin') ?>" class="<?= $getLinkClass($currentModule === 'pmb') ?>">
                    <div class="w-6 text-center"><i class="fas fa-user-plus text-lg"></i></div>
                    <span>Penerimaan Mhs Baru</span>
                </a>
            </div>
        </div>

        <!-- ADMINISTRASI KEUANGAN -->
        <?php if ($can('manage_finance') || $can('manage_payroll') || $userRole == 'admin'): ?>
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Administrasi Keuangan</p>
            <div class="space-y-1">
                <!-- Tagihan Mahasiswa -->
                <a href="<?= base_url('finance') ?>" class="<?= $getLinkClass($currentModule === 'finance' && $subModule === '') ?>">
                    <div class="w-6 text-center"><i class="fas fa-file-invoice-dollar text-lg"></i></div>
                    <span>Tagihan Mahasiswa</span>
                </a>
                
                <!-- Penggajian Pegawai -->
                <a href="<?= base_url('finance/payroll') ?>" class="<?= $getLinkClass($currentModule === 'finance' && $subModule === 'payroll') ?>">
                    <div class="w-6 text-center"><i class="fas fa-money-check-alt text-lg"></i></div>
                    <span>Penggajian (Payroll)</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- KELEMBAGAAN & SDM -->
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Data Induk</p>
            <div class="space-y-1">
                <a href="<?= base_url('institution/organization') ?>" class="<?= $getLinkClass($currentModule === 'institution') ?>">
                    <div class="w-6 text-center"><i class="fas fa-university text-lg"></i></div>
                    <span>Kelembagaan</span>
                </a>
                <a href="<?= base_url('employee/staff') ?>" class="<?= $getLinkClass($currentModule === 'employee' && $subModule === 'staff') ?>">
                    <div class="w-6 text-center"><i class="fas fa-id-card text-lg"></i></div>
                    <span>Data Pegawai (SDM)</span>
                </a>
                <!-- MENU ABSENSI PEGAWAI -->
                <a href="<?= base_url('hr/attendance') ?>" class="<?= $getLinkClass($currentModule === 'hr' && $subModule === 'attendance') ?>">
                    <div class="w-6 text-center"><i class="fas fa-fingerprint text-lg"></i></div>
                    <span>Absensi HR</span>
                </a>

                <a href="<?= base_url('student/mahasiswa') ?>" class="<?= $getLinkClass($currentModule === 'student' && $subModule === 'mahasiswa') ?>">
                    <div class="w-6 text-center"><i class="fas fa-users text-lg"></i></div>
                    <span>Data Mahasiswa</span>
                </a>
                <a href="<?= base_url('asset/assets') ?>" class="<?= $getLinkClass($currentModule === 'asset') ?>">
                    <div class="w-6 text-center"><i class="fas fa-cubes text-lg"></i></div>
                    <span>Aset & Inventaris</span>
                </a>
                <a href="<?= base_url('repository') ?>" class="<?= $getLinkClass($currentModule === 'repository') ?>">
                    <div class="w-6 text-center"><i class="fas fa-server text-lg"></i></div>
                    <span>Repository (Admin)</span>
                </a>
            </div>
        </div>

        <!-- SYSTEM -->
        <?php if ($can('manage_settings')): ?>
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">System</p>
            <div class="space-y-1">
                <a href="<?= base_url('settings/users') ?>" class="<?= $getLinkClass($currentModule === 'settings' && $subModule === 'users') ?>">
                    <div class="w-6 text-center"><i class="fas fa-users-cog text-lg"></i></div>
                    <span>User Management</span>
                </a>
                <a href="<?= base_url('settings/roles') ?>" class="<?= $getLinkClass($currentModule === 'settings' && $subModule === 'roles') ?>">
                    <div class="w-6 text-center"><i class="fas fa-shield-alt text-lg"></i></div>
                    <span>Role & Permissions</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- MENU PUSAT DATA -->
        <?php if ($can('manage_data')): ?>
        <div>
            <div class="space-y-1">
                <a href="<?= base_url('settings/data') ?>" class="<?= $getLinkClass($currentModule === 'settings' && $subModule === 'data') ?>">
                    <div class="w-6 text-center"><i class="fas fa-database text-lg"></i></div>
                    <span>Pusat Data (Backup)</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <?php endif; ?>
        
        <!-- MENU PORTAL AGEN -->
        <?php if ($userRole === 'agen'): ?>
        <div>
            <p class="px-4 mb-3 text-[10px] font-black text-orange-500 uppercase tracking-[0.2em] border-b border-gray-800 pb-2">Portal Agen</p>
            <div class="space-y-1">
                <a href="<?= base_url('pmb/agent') ?>" class="<?= $getLinkClass($currentModule === 'pmb') ?>">
                    <div class="w-6 text-center"><i class="fas fa-chart-line text-lg"></i></div>
                    <span>Dashboard & Komisi</span>
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="h-10"></div>
    </div>

    <!-- 3. USER PROFILE SECTION (Sticky Bottom) -->
    <div class="sticky bottom-0 z-30 p-4 mt-auto bg-gray-900 border-t border-gray-800">
        <div class="p-3 transition-colors border border-gray-800 shadow-lg bg-gray-800 rounded-xl hover:border-orange-500/50 group">
            <div class="flex items-center gap-3">
                <div class="relative shrink-0">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName) ?>&background=ea580c&color=fff&bold=true" class="w-10 h-10 border-2 border-gray-700 rounded-lg shadow-sm" alt="User">
                    <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-gray-800 rounded-full animate-pulse"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-white truncate transition-colors group-hover:text-orange-500"><?= esc($userName) ?></p>
                    <p class="text-[10px] text-gray-500 truncate font-black uppercase tracking-wider"><?= strtoupper(esc($userRole)) ?></p>
                </div>
                <a href="<?= base_url('logout') ?>" class="p-2.5 text-gray-500 hover:text-white hover:bg-red-600 rounded-xl transition-all shadow-sm" title="Logout System">
                    <i class="fas fa-power-off text-sm"></i>
                </a>
            </div>
        </div>
        <div class="mt-4 text-center">
            <p class="text-[9px] text-gray-600 font-bold tracking-wider">
                &copy; <?= date('Y') ?> POLMET SUMATRA
            </p>
        </div>
    </div>
</div>