<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js untuk Grafik KPI -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
    // LOGIKA CERDAS: Menentukan Tab Aktif (Dashboard vs List)
    $activeTab = 'dashboard';
    
    // Jika ada parameter filter, otomatis buka tab 'list'
    if (isset($_GET['type']) || isset($_GET['search']) || isset($_GET['status']) || isset($_GET['prodi']) || isset($_GET['page_employees']) || (isset($_GET['tab']) && $_GET['tab'] == 'list')) {
        $activeTab = 'list';
    }
    
    if (isset($_GET['tab']) && $_GET['tab'] == 'dashboard') {
        $activeTab = 'dashboard';
    }
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header Hero -->
    <div class="bg-slate-900 pt-8 pb-24 rounded-b-[3rem] shadow-lg border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center text-white gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-campus-orange rounded-lg">
                            <i class="fas fa-users text-white text-xs"></i>
                        </div>
                        <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">HR Management</h2>
                    </div>
                    <h1 class="text-3xl font-black">Data SDM & PDDIKTI</h1>
                    <p class="text-slate-400 text-sm mt-1">Manajemen Dosen dan Tenaga Kependidikan.</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="https://pddikti.kemdiktisaintek.go.id" target="_blank" class="bg-white/10 hover:bg-white/20 px-5 py-2.5 rounded-xl font-bold text-sm transition flex items-center gap-2 border border-white/10 shadow-lg">
                        <i class="fas fa-search-location"></i> Portal PDDikti
                    </a>
                    <a href="/employee/staff/new" class="bg-campus-orange hover:bg-orange-600 px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center gap-2 transform hover:-translate-y-0.5">
                        <i class="fas fa-user-plus"></i> Pegawai Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 px-5 py-4 rounded-xl mb-6 shadow-lg flex items-center gap-3 animate-fade-in-down">
                <i class="fas fa-check-circle text-xl"></i> 
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 px-5 py-4 rounded-xl mb-6 shadow-lg flex items-center gap-3 animate-fade-in-down">
                <i class="fas fa-exclamation-circle text-xl"></i> 
                <span class="font-bold text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- 2. NAVIGASI TABS (PERBAIKAN WARNA TOMBOL AGAR TIDAK HILANG) -->
        <div class="flex bg-white p-1.5 rounded-2xl shadow-lg border border-slate-200 mb-8 overflow-x-auto no-scrollbar w-full xl:w-max">
            <a href="?tab=dashboard" class="flex-1 xl:flex-none min-w-[120px] px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all <?= $activeTab == 'dashboard' ? 'bg-blue-600 text-white shadow-md transform scale-[1.02]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' ?>">
                <i class="fas fa-chart-pie mr-1"></i> Dashboard
            </a>
            <a href="?tab=list&type=" class="flex-1 xl:flex-none min-w-[120px] px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all <?= $activeTab == 'list' && empty($filter_type) ? 'bg-blue-600 text-white shadow-md transform scale-[1.02]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' ?>">
                <i class="fas fa-list mr-1"></i> Semua Data
            </a>
            <a href="?tab=list&type=Dosen" class="flex-1 xl:flex-none min-w-[120px] px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all <?= $activeTab == 'list' && $filter_type == 'Dosen' ? 'bg-blue-600 text-white shadow-md transform scale-[1.02]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' ?>">
                <i class="fas fa-chalkboard-teacher mr-1"></i> Dosen
            </a>
            <a href="?tab=list&type=Tendik" class="flex-1 xl:flex-none min-w-[120px] px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-center transition-all <?= $activeTab == 'list' && $filter_type == 'Tendik' ? 'bg-blue-600 text-white shadow-md transform scale-[1.02]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' ?>">
                <i class="fas fa-user-tie mr-1"></i> Tendik
            </a>
        </div>

        <!-- =================================================================== -->
        <!-- TAB CONTENT: DASHBOARD (STATISTIK KPI & GRAFIK) -->
        <!-- =================================================================== -->
        <?php if ($activeTab === 'dashboard'): ?>
            <div class="animate-fade-in-up">
                <!-- KPI GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Pegawai -->
                    <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pegawai</p>
                            <h3 class="text-3xl font-black text-slate-800"><?= number_format($stats['total'] ?? 0) ?></h3>
                            <p class="text-[10px] text-campus-orange font-bold mt-1">Terdaftar</p>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-orange-50 text-campus-orange flex items-center justify-center text-2xl shadow-inner group-hover:bg-campus-orange group-hover:text-white transition">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <!-- Total Dosen -->
                    <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Dosen</p>
                            <h3 class="text-3xl font-black text-blue-600"><?= number_format($stats['dosen'] ?? 0) ?></h3>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">Tenaga Pendidik</p>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl shadow-inner group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                    <!-- Total Tendik -->
                    <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tendik</p>
                            <h3 class="text-3xl font-black text-purple-600"><?= number_format($stats['tendik'] ?? 0) ?></h3>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">Staf & Karyawan</p>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl shadow-inner group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <!-- Status Aktif -->
                    <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Aktif</p>
                            <h3 class="text-3xl font-black text-emerald-600"><?= number_format($stats['aktif'] ?? 0) ?></h3>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">Bekerja</p>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shadow-inner group-hover:bg-emerald-600 group-hover:text-white transition">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>

                <!-- CHARTS ROW -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Chart Status -->
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 flex flex-col justify-center">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center">
                            Sebaran Status Pegawai
                        </h4>
                        <div class="relative h-56 w-full">
                            <canvas id="employeeStatusChart"></canvas>
                        </div>
                    </div>
                    <!-- Chart Jenjang Pendidikan (Dosen) -->
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 flex flex-col justify-center">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center">
                            Kualifikasi Dosen (S2/S3)
                        </h4>
                        <div class="relative h-56 w-full">
                            <canvas id="pendidikanChart"></canvas>
                        </div>
                    </div>
                    <!-- Chart Jabatan Fungsional (Dosen) -->
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 flex flex-col justify-center">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center">
                            Jabatan Fungsional Dosen
                        </h4>
                        <div class="relative h-56 w-full">
                            <canvas id="jafungChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        <!-- =================================================================== -->
        <!-- TAB CONTENT: DAFTAR DATA (TABEL) -->
        <!-- =================================================================== -->
        <?php else: ?>
            <div class="animate-fade-in-up">
                
                <!-- 3. TOOLBAR: Advanced Filters -->
                <div class="bg-white p-4 rounded-[2rem] shadow-lg border border-slate-200 mb-8 flex justify-end">
                    <form action="" method="get" class="flex flex-col lg:flex-row gap-3 w-full items-center justify-end">
                        <input type="hidden" name="tab" value="list">
                        <?php if(isset($filter_type) && $filter_type): ?>
                            <input type="hidden" name="type" value="<?= esc($filter_type) ?>">
                        <?php endif; ?>
                        
                        <!-- Search Box -->
                        <div class="relative w-full lg:w-64 group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-campus-orange transition-colors">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Cari Nama / NIK..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:border-campus-orange focus:ring-campus-orange transition-all bg-slate-50 focus:bg-white">
                        </div>

                        <!-- Filter Prodi (Hanya relevan jika type = Dosen atau Semua) -->
                        <?php if(!isset($filter_type) || $filter_type !== 'Tendik'): ?>
                        <select name="prodi" class="w-full lg:w-48 px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-slate-50 focus:border-campus-orange font-bold text-slate-600 transition">
                            <option value="">-- Semua Prodi --</option>
                            <?php if(isset($prodis)): foreach($prodis as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (isset($f_prodi) && $f_prodi == $p['id']) ? 'selected' : '' ?>><?= $p['name'] ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <?php endif; ?>

                        <!-- Filter Status -->
                        <select name="status" class="w-full lg:w-40 px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-slate-50 focus:border-campus-orange font-bold text-slate-600 transition">
                            <option value="">-- Semua Status --</option>
                            <option value="Aktif" <?= (isset($f_status) && $f_status == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                            <option value="Cuti" <?= (isset($f_status) && $f_status == 'Cuti') ? 'selected' : '' ?>>Cuti/TB</option>
                            <option value="Resign" <?= (isset($f_status) && $f_status == 'Resign') ? 'selected' : '' ?>>Resign</option>
                        </select>

                        <div class="flex gap-2 w-full lg:w-auto">
                            <button type="submit" class="w-full lg:w-auto bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-md flex items-center justify-center gap-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            
                            <!-- Reset Filter Button -->
                            <?php if((isset($f_search) && $f_search) || (isset($f_prodi) && $f_prodi) || (isset($f_status) && $f_status)): ?>
                                <a href="?tab=list<?= isset($filter_type) && $filter_type ? '&type='.esc($filter_type) : '' ?>" class="bg-red-50 text-red-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 flex items-center justify-center" title="Hapus Pencarian">
                                    <i class="fas fa-undo"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- 4. TABLE SECTION -->
                <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
                    <div class="overflow-x-auto flex-grow">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5 w-16 text-center">No</th>
                                    <th class="px-6 py-5">Nama Lengkap</th>
                                    <th class="px-6 py-5">Identitas PDDikti</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5">Jabatan / Homebase</th>
                                    <th class="px-6 py-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($employees)): ?>
                                    <tr>
                                        <td colspan="6" class="py-24 text-center text-slate-400">
                                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-50 mb-4 border-2 border-dashed border-slate-200">
                                                <i class="fas fa-users-slash text-3xl text-slate-300"></i>
                                            </div>
                                            <p class="font-bold text-slate-600 mb-1 text-lg">Data Tidak Ditemukan</p>
                                            <p class="text-xs">Cobalah mengubah filter atau kata kunci pencarian Anda.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <!-- KALKULASI PENOMORAN CERDAS -->
                                    <?php 
                                        $page = isset($pager) ? ($pager->getCurrentPage('employees') ?? 1) : 1;
                                        $perPage = isset($pager) ? ($pager->getPerPage('employees') ?? 10) : 10;
                                        $no = 1 + ($perPage * ($page - 1));
                                    ?>
                                    <?php foreach($employees as $e): ?>
                                    <tr class="hover:bg-slate-50 transition duration-200 group">
                                        
                                        <!-- Cell Nomor Urut -->
                                        <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors">
                                            <?= $no++ ?>
                                        </td>

                                        <!-- Nama & Foto -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-2xl overflow-hidden border border-slate-200 shadow-sm flex-shrink-0 bg-slate-100">
                                                    <?php if(!empty($e['photo'])): ?>
                                                        <img src="<?= base_url('uploads/photos/' . $e['photo']) ?>" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($e['name']) ?>&background=f8fafc&color=475569&bold=true" class="w-full h-full object-cover">
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-800 text-sm md:text-base leading-tight">
                                                        <?= $e['name_prefix'] ?> <?= $e['name'] ?><?= $e['name_suffix'] ? ', '.$e['name_suffix'] : '' ?>
                                                    </div>
                                                    <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1 font-medium">
                                                        <i class="fas fa-envelope text-slate-300"></i> <?= $e['email_campus'] ?: '-' ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- NIDN/NIK -->
                                        <td class="px-6 py-4">
                                            <?php if($e['type'] == 'Dosen'): ?>
                                                <span class="font-mono text-campus-orange font-bold tracking-wide bg-orange-50 px-2.5 py-1 rounded border border-orange-100 shadow-sm text-xs"><?= $e['nidn'] ?? '-' ?></span>
                                                <div class="text-[9px] text-slate-400 mt-1.5 font-bold uppercase tracking-wider">NIDN / NIDK</div>
                                            <?php else: ?>
                                                <span class="font-mono text-slate-600 font-bold bg-slate-100 px-2.5 py-1 rounded border border-slate-200 shadow-sm text-xs"><?= $e['nik'] ?></span>
                                                <div class="text-[9px] text-slate-400 mt-1.5 font-bold uppercase tracking-wider">NIK KTP</div>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm <?= $e['status'] == 'Aktif' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-red-50 text-red-600 border border-red-100' ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $e['status'] == 'Aktif' ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' ?>"></span>
                                                <?= $e['status'] ?>
                                            </span>
                                            <div class="text-[9px] font-bold text-slate-400 mt-2 uppercase tracking-wide truncate max-w-[120px] mx-auto" title="<?= $e['employment_status'] ?>">
                                                <?= $e['employment_status'] ?>
                                            </div>
                                        </td>

                                        <!-- Jabatan & Homebase -->
                                        <td class="px-6 py-4">
                                            <?php if($e['type'] == 'Dosen'): ?>
                                                <div class="text-[10px] text-campus-orange bg-orange-50 px-2 py-0.5 rounded border border-orange-100 inline-block font-bold uppercase tracking-wider mb-1">
                                                    Dosen
                                                </div>
                                                <div class="text-xs font-bold text-slate-700"><?= $e['functional_position'] ?? 'Tenaga Pengajar' ?></div>
                                                
                                                <?php if(!empty($e['structural_position'])): ?>
                                                    <div class="mt-1.5">
                                                        <span class="inline-block px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[9px] font-black uppercase tracking-wider border border-purple-100 shadow-sm truncate max-w-[180px]" title="<?= $e['structural_position'] ?>">
                                                            <?= $e['structural_position'] ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="text-[10px] text-slate-500 mt-1.5 flex items-center gap-1.5 font-medium">
                                                    <i class="fas fa-home text-slate-300"></i>
                                                    <?= $e['homebase_name'] ?? 'Lintas Prodi' ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100 inline-block font-bold uppercase tracking-wider mb-1">
                                                    Tenaga Kependidikan
                                                </div>
                                                <div class="text-xs font-bold text-slate-700"><?= $e['job_position'] ?? '-' ?></div>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity duration-300">
                                                <a href="/employee/staff/detail/<?= $e['id'] ?>" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 border border-slate-200 flex items-center justify-center hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all shadow-sm" title="Lihat Profil">
                                                    <i class="fas fa-id-card text-xs"></i>
                                                </a>
                                                <a href="https://pddikti.kemdiktisaintek.go.id/search?q=<?= urlencode($e['name']) ?>" target="_blank" class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 border border-orange-100 flex items-center justify-center hover:bg-orange-600 hover:text-white transition-all shadow-sm" title="Cari di PDDikti">
                                                    <i class="fas fa-search-location text-xs"></i>
                                                </a>
                                                <a href="/employee/staff/edit/<?= $e['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit Data">
                                                    <i class="fas fa-edit text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Info & Links -->
                    <div class="p-6 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-xs text-slate-500 font-medium">
                            <?php if(isset($pager)): ?>
                                Total Data: <span class="font-bold text-slate-800 text-sm"><?= number_format($pager->getTotal('employees')) ?></span> Terfilter
                            <?php endif; ?>
                        </div>
                        <div class="ci4-pagination-wrapper">
                            <?= isset($pager) ? $pager->links('employees', 'default_full') : '' ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Styling Khusus untuk memperbaiki tampilan Pagination bawaan CodeIgniter 4 -->
<style>
    .ci4-pagination-wrapper nav ul {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 0;
        padding: 0;
    }
    .ci4-pagination-wrapper nav ul li {
        list-style: none;
    }
    .ci4-pagination-wrapper nav ul li a, 
    .ci4-pagination-wrapper nav ul li span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
    }
    .ci4-pagination-wrapper nav ul li a:hover {
        background-color: #eff6ff; /* blue-50 */
        border-color: #bfdbfe; /* blue-200 */
        color: #2563eb; /* blue-600 */
    }
    .ci4-pagination-wrapper nav ul li.active span {
        background-color: #2563eb; /* blue-600 */
        border-color: #2563eb;
        color: #ffffff;
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.4s ease-out forwards;
    }
</style>

<!-- Script Charts HANYA dirender jika berada di tab Dashboard -->
<?php if ($activeTab === 'dashboard'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Chart Status Umum
        const ctxStatus = document.getElementById('employeeStatusChart')?.getContext('2d');
        if(ctxStatus) {
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Cuti', 'Resign'],
                    datasets: [{
                        data: [<?= $stats['aktif'] ?? 0 ?>, <?= $stats['cuti'] ?? 0 ?>, <?= $stats['resign'] ?? 0 ?>],
                        backgroundColor: ['#10b981', '#f97316', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10 } } }
                    },
                    cutout: '70%'
                }
            });
        }

        // 2. Chart Jenjang Pendidikan (Dosen)
        const ctxPend = document.getElementById('pendidikanChart')?.getContext('2d');
        if(ctxPend) {
            new Chart(ctxPend, {
                type: 'pie',
                data: {
                    labels: ['S2 (Magister)', 'S3 (Doktor)', 'Lainnya'],
                    datasets: [{
                        data: [
                            <?= $dosenStats['pendidikan']['S2'] ?? 0 ?>, 
                            <?= $dosenStats['pendidikan']['S3'] ?? 0 ?>, 
                            <?= $dosenStats['pendidikan']['Lainnya'] ?? 0 ?>
                        ],
                        backgroundColor: ['#3b82f6', '#f97316', '#cbd5e1'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10 } } }
                    }
                }
            });
        }

        // 3. Chart Jabatan Fungsional (Jafung)
        const ctxJafung = document.getElementById('jafungChart')?.getContext('2d');
        if(ctxJafung) {
            new Chart(ctxJafung, {
                type: 'bar',
                data: {
                    labels: ['Pengajar', 'Asisten Ahli', 'Lektor', 'Lektor K.', 'Guru Besar'],
                    datasets: [{
                        label: 'Jumlah Dosen',
                        data: [
                            <?= $dosenStats['jafung']['Pengajar'] ?? 0 ?>, 
                            <?= $dosenStats['jafung']['Asisten Ahli'] ?? 0 ?>, 
                            <?= $dosenStats['jafung']['Lektor'] ?? 0 ?>, 
                            <?= $dosenStats['jafung']['Lektor K.'] ?? 0 ?>, 
                            <?= $dosenStats['jafung']['Guru Besar'] ?? 0 ?>
                        ],
                        backgroundColor: ['#94a3b8', '#38bdf8', '#3b82f6', '#8b5cf6', '#f59e0b'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 2], color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                        x: { grid: { display: false }, ticks: { font: { size: 9 } } }
                    }
                }
            });
        }
    });
</script>
<?php endif; ?>

<?= $this->endSection(); ?>