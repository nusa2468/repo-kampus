<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
    // LOGIKA CERDAS: Menentukan Tab Aktif (Dashboard vs List)
    $activeTab = 'dashboard';
    
    // Jika ada parameter filter, otomatis buka tab 'list'
    if (isset($_GET['type']) || isset($_GET['search']) || isset($_GET['status']) || isset($_GET['condition']) || isset($_GET['prodi']) || isset($_GET['page_lands']) || isset($_GET['page_buildings']) || isset($_GET['page_rooms']) || isset($_GET['page_items']) || isset($_GET['page']) || (isset($_GET['tab']) && $_GET['tab'] != 'overview')) {
        $activeTab = 'list';
    }
    
    if (isset($_GET['tab']) && $_GET['tab'] == 'overview') {
        $activeTab = 'dashboard';
    }
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HERO SECTION (Solid Vision 2035) -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-campus-orange/20 to-transparent rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-campus-green/20 to-transparent rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>
        <div class="absolute top-20 left-20 w-16 h-16 bg-white/5 rounded-full blur-xl animate-pulse"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-green uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-green animate-pulse"></span>
                        Asset Management
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Sarana & <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Prasarana</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Sistem Inventarisasi Aset Tetap (Tanah/Gedung) dan Aset Bergerak (Peralatan) Universitas.
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <button class="px-5 py-3 rounded-2xl bg-white/5 border border-white/10 text-slate-300 font-bold text-xs hover:bg-white/10 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-file-export"></i> Export Laporan
                    </button>
                    <!-- Dinamis Button berdasarkan Tab -->
                    <?php 
                        $addLink = match($tab) {
                            'land' => '/asset/assets/new/land',
                            'building' => '/asset/assets/new/building',
                            'room' => '/asset/assets/new/room',
                            'item' => '/asset/assets/new/item',
                            default => '#'
                        };
                        $addLabel = match($tab) {
                            'land' => 'Input Tanah',
                            'building' => 'Input Gedung',
                            'room' => 'Input Ruangan',
                            'item' => 'Input Barang',
                            default => 'Tambah Data'
                        };
                    ?>
                    <?php if($tab != 'overview'): ?>
                    <a href="<?= $addLink ?>" class="group relative px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:shadow-2xl hover:bg-campus-orange hover:text-white transition-all duration-300 overflow-hidden flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        <span><?= $addLabel ?></span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-20 relative z-20">
        
        <!-- Tabs Navigation -->
        <div class="flex gap-2 mb-8 overflow-x-auto pb-4 no-scrollbar">
            <?php 
                $tabs = [
                    'overview' => ['icon' => 'fa-chart-pie', 'label' => 'Ringkasan'],
                    'land'     => ['icon' => 'fa-map-marked-alt', 'label' => 'Tanah & Lahan'],
                    'building' => ['icon' => 'fa-building', 'label' => 'Gedung'],
                    'room'     => ['icon' => 'fa-door-open', 'label' => 'Ruangan'],
                    'item'     => ['icon' => 'fa-boxes', 'label' => 'Inventaris']
                ];
                foreach($tabs as $k => $v): 
            ?>
            <a href="/asset/assets?tab=<?= $k ?>" class="group flex items-center gap-2 px-5 py-3 rounded-full font-bold text-xs whitespace-nowrap transition-all shadow-md <?= $tab == $k ? 'bg-campus-orange text-white ring-4 ring-orange-200' : 'bg-white text-slate-500 hover:text-campus-orange hover:bg-slate-50' ?>">
                <i class="fas <?= $v['icon'] ?>"></i>
                <?= $v['label'] ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3 animate-fade-in-down">
                <div class="w-8 h-8 bg-emerald-200 rounded-full flex items-center justify-center text-emerald-700">
                    <i class="fas fa-check"></i>
                </div>
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- =================================================================== -->
        <!-- TAB CONTENT: OVERVIEW (DASHBOARD) -->
        <!-- =================================================================== -->
        <?php if($tab == 'overview'): ?>
        
        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 animate-fade-in-up">
            <!-- Card 1: Items -->
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Aset Barang</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= number_format($stats['items'] ?? 0) ?></h3>
                    <p class="text-[10px] text-campus-orange font-bold mt-1">Unit Inventaris</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-campus-orange flex items-center justify-center text-xl shadow-inner group-hover:bg-orange-500 group-hover:text-white transition-colors">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>

            <!-- Card 2: Kondisi -->
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kondisi Rusak</p>
                    <h3 class="text-3xl font-black text-red-500"><?= number_format($stats['items_bad'] ?? 0) ?></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Perlu Perbaikan</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center text-xl shadow-inner group-hover:bg-red-500 group-hover:text-white transition-colors">
                    <i class="fas fa-tools"></i>
                </div>
            </div>

            <!-- Card 3: Ruangan -->
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Fasilitas Ruang</p>
                    <h3 class="text-3xl font-black text-blue-600"><?= number_format($stats['rooms'] ?? 0) ?></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Kelas & Lab</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-door-open"></i>
                </div>
            </div>

             <!-- Card 4: Gedung -->
             <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Aset Properti</p>
                    <h3 class="text-3xl font-black text-campus-green"><?= $stats['buildings'] ?? 0 ?> <span class="text-sm font-bold text-slate-400">/ <?= $stats['lands'] ?? 0 ?> Lahan</span></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Gedung Aktif</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>

        <!-- CHARTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 animate-fade-in-up">
            <!-- Chart 1: Kondisi Barang -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Kondisi Inventaris</h4>
                <div class="relative h-56 w-full flex justify-center">
                    <canvas id="conditionChart"></canvas>
                </div>
            </div>
            
            <!-- Chart 2: Sebaran Aset -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Sebaran Aset Properti</h4>
                <div class="relative h-56 w-full">
                    <canvas id="assetChart"></canvas>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- =================================================================== -->
        <!-- TAB CONTENT: DATA TABLES (LAND, BUILDING, ROOM, ITEM) -->
        <!-- =================================================================== -->
        <?php if($tab != 'overview'): ?>
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden flex flex-col min-h-[500px] animate-fade-in-up">
            
            <!-- TOOLBAR PENCARIAN & FILTER TERPADU -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
                <form action="" method="get" class="flex flex-col md:flex-row w-full gap-3 items-center">
                    <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                    
                    <!-- Search Box -->
                    <div class="relative w-full md:w-80 group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-campus-orange transition-colors">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="<?= esc($_GET['search'] ?? '') ?>" placeholder="Cari nama atau kode..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-0 focus:border-campus-orange shadow-sm bg-white font-bold text-slate-700">
                    </div>

                    <!-- Dynamic Filter based on Tab -->
                    <?php if($tab == 'land'): ?>
                        <select name="status" onchange="this.form.submit()" class="w-full md:w-48 px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-campus-orange font-bold text-slate-600 shadow-sm cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="Milik Sendiri" <?= (isset($_GET['status']) && $_GET['status'] == 'Milik Sendiri') ? 'selected' : '' ?>>Milik Sendiri</option>
                            <option value="Sewa" <?= (isset($_GET['status']) && $_GET['status'] == 'Sewa') ? 'selected' : '' ?>>Sewa</option>
                        </select>
                    <?php elseif($tab == 'building' || $tab == 'item'): ?>
                        <select name="condition" onchange="this.form.submit()" class="w-full md:w-48 px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-campus-orange font-bold text-slate-600 shadow-sm cursor-pointer">
                            <option value="">Semua Kondisi</option>
                            <option value="Baik" <?= (isset($_GET['condition']) && $_GET['condition'] == 'Baik') ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak" <?= (isset($_GET['condition']) && $_GET['condition'] == 'Rusak') ? 'selected' : '' ?>>Rusak/Perbaikan</option>
                        </select>
                    <?php elseif($tab == 'room'): ?>
                        <select name="type" onchange="this.form.submit()" class="w-full md:w-48 px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-campus-orange font-bold text-slate-600 shadow-sm cursor-pointer">
                            <option value="">Semua Jenis</option>
                            <option value="Kelas" <?= (isset($_GET['type']) && $_GET['type'] == 'Kelas') ? 'selected' : '' ?>>Kelas</option>
                            <option value="Laboratorium" <?= (isset($_GET['type']) && $_GET['type'] == 'Laboratorium') ? 'selected' : '' ?>>Laboratorium</option>
                            <option value="Kantor" <?= (isset($_GET['type']) && $_GET['type'] == 'Kantor') ? 'selected' : '' ?>>Kantor</option>
                            <option value="Fasilitas Umum" <?= (isset($_GET['type']) && $_GET['type'] == 'Fasilitas Umum') ? 'selected' : '' ?>>Fasilitas Umum</option>
                        </select>
                    <?php endif; ?>

                    <div class="flex gap-2 w-full md:w-auto">
                        <button type="submit" class="hidden md:inline-flex px-5 py-2.5 bg-slate-800 text-white rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-sm items-center gap-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        
                        <?php if(!empty($_GET['search']) || !empty($_GET['status']) || !empty($_GET['condition']) || !empty($_GET['type'])): ?>
                            <a href="?tab=<?= esc($tab) ?>" class="px-4 py-2.5 bg-red-50 text-red-600 rounded-xl text-sm font-bold border border-red-100 hover:bg-red-100 transition flex items-center justify-center shadow-sm" title="Reset Pencarian">
                                <i class="fas fa-undo"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- ============================================== -->
            <!-- TAB: TANAH -->
            <!-- ============================================== -->
            <?php if($tab == 'land'): ?>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Nama Lahan</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3 text-center">Luas (m2)</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        // LOGIKA PENOMORAN CERDAS UNTUK TANAH
                        $page = isset($_GET['page_lands']) ? (int)$_GET['page_lands'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
                        $no = 1 + (10 * ($page - 1));
                        foreach($lands as $l): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-4 py-2.5 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors"><?= $no++ ?></td>
                            <td class="px-4 py-2.5 font-bold text-slate-800"><?= $l['name'] ?></td>
                            <td class="px-4 py-2.5 text-xs max-w-xs truncate"><?= $l['location'] ?></td>
                            <td class="px-4 py-2.5 font-mono text-center font-bold text-campus-orange"><?= number_format($l['surface_area'], 0, ',', '.') ?></td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-black uppercase bg-blue-50 text-blue-600 border border-blue-100 block w-max mx-auto">
                                    <?= $l['ownership_status'] ?>
                                </span>
                                <div class="text-[9px] text-slate-400 mt-1 font-mono">No: <?= $l['certificate_no'] ?></div>
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity">
                                    <a href="/asset/assets/edit/land/<?= $l['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit"><i class="fas fa-edit text-xs"></i></a>
                                    <a href="/asset/assets/delete_land/<?= $l['id'] ?>" onclick="return confirm('Hapus data?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus"><i class="fas fa-trash-alt text-xs"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($lands)): ?>
                            <tr><td colspan="6" class="p-16 text-center text-slate-400 font-medium"><i class="fas fa-folder-open text-3xl mb-3 block text-slate-300"></i> Data tanah/lahan tidak ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4 mt-auto">
                <div class="text-xs text-slate-500 font-medium">
                    Total Data: <span class="font-bold text-slate-800 text-sm"><?= isset($pager) && $pager->getTotal('lands') ? number_format($pager->getTotal('lands')) : count($lands) ?></span> Lahan
                </div>
                <div class="ci4-pagination-wrapper">
                    <?= isset($pager) ? ($pager->links('lands', 'default_full') ?: $pager->links('default', 'default_full')) : '' ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB: GEDUNG -->
            <!-- ============================================== -->
            <?php if($tab == 'building'): ?>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Gedung</th>
                            <th class="px-4 py-3">Lokasi Tanah</th>
                            <th class="px-4 py-3 text-center">Spesifikasi</th>
                            <th class="px-4 py-3 text-center">Kondisi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        // LOGIKA PENOMORAN CERDAS UNTUK GEDUNG
                        $page = isset($_GET['page_buildings']) ? (int)$_GET['page_buildings'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
                        $no = 1 + (10 * ($page - 1));
                        foreach($buildings as $b): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-4 py-2.5 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors"><?= $no++ ?></td>
                            <td class="px-4 py-2.5 font-mono font-bold text-campus-orange"><?= $b['code'] ?></td>
                            <td class="px-4 py-2.5 font-bold text-slate-800"><?= $b['name'] ?></td>
                            <td class="px-4 py-2.5 text-xs font-medium text-slate-500"><?= $b['land_name'] ?></td>
                            <td class="px-4 py-2.5 text-center text-xs">
                                <span class="bg-slate-100 px-2 py-1 rounded font-bold"><?= $b['floor_count'] ?> Lt</span>
                                <span class="text-slate-400 mx-1">|</span>
                                <?= number_format($b['building_area'], 0) ?> m²
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-black uppercase <?= $b['condition']=='Baik'?'bg-emerald-50 text-emerald-600 border border-emerald-100':'bg-red-50 text-red-600 border border-red-100' ?>">
                                    <?= $b['condition'] ?>
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity">
                                    <a href="/asset/assets/edit/building/<?= $b['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm"><i class="fas fa-edit text-xs"></i></a>
                                    <a href="/asset/assets/delete_building/<?= $b['id'] ?>" onclick="return confirm('Hapus data?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm"><i class="fas fa-trash-alt text-xs"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($buildings)): ?>
                            <tr><td colspan="7" class="p-16 text-center text-slate-400 font-medium"><i class="fas fa-folder-open text-3xl mb-3 block text-slate-300"></i> Data gedung tidak ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4 mt-auto">
                <div class="text-xs text-slate-500 font-medium">
                    Total Data: <span class="font-bold text-slate-800 text-sm"><?= isset($pager) && $pager->getTotal('buildings') ? number_format($pager->getTotal('buildings')) : count($buildings) ?></span> Gedung
                </div>
                <div class="ci4-pagination-wrapper">
                    <?= isset($pager) ? ($pager->links('buildings', 'default_full') ?: $pager->links('default', 'default_full')) : '' ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB: RUANGAN -->
            <!-- ============================================== -->
            <?php if($tab == 'room'): ?>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Ruangan</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3 text-center">Jenis</th>
                            <th class="px-4 py-3 text-center">Kapasitas</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        // LOGIKA PENOMORAN CERDAS UNTUK RUANGAN
                        $page = isset($_GET['page_rooms']) ? (int)$_GET['page_rooms'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
                        $no = 1 + (10 * ($page - 1));
                        foreach($rooms as $r): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-4 py-2.5 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors"><?= $no++ ?></td>
                            <td class="px-4 py-2.5 font-mono font-bold text-campus-orange"><?= $r['code'] ?></td>
                            <td class="px-4 py-2.5 font-bold text-slate-800"><?= $r['name'] ?></td>
                            <td class="px-4 py-2.5 text-xs font-medium">
                                <?= $r['building_name'] ?> <span class="text-slate-300 mx-1">•</span> Lt. <?= $r['floor_number'] ?>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-[10px] font-black uppercase border border-slate-200 block w-max mx-auto">
                                    <?= $r['type'] ?>
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-center font-mono font-bold text-slate-700"><?= $r['capacity'] ?> Org</td>
                            <td class="px-4 py-2.5 text-right">
                                <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity">
                                    <a href="/asset/assets/edit/room/<?= $r['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm"><i class="fas fa-edit text-xs"></i></a>
                                    <a href="/asset/assets/delete_room/<?= $r['id'] ?>" onclick="return confirm('Hapus data?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm"><i class="fas fa-trash-alt text-xs"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($rooms)): ?>
                            <tr><td colspan="7" class="p-16 text-center text-slate-400 font-medium"><i class="fas fa-folder-open text-3xl mb-3 block text-slate-300"></i> Data ruangan tidak ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4 mt-auto">
                <div class="text-xs text-slate-500 font-medium">
                    Total Data: <span class="font-bold text-slate-800 text-sm"><?= isset($pager) && $pager->getTotal('rooms') ? number_format($pager->getTotal('rooms')) : count($rooms) ?></span> Ruangan
                </div>
                <div class="ci4-pagination-wrapper">
                    <?= isset($pager) ? ($pager->links('rooms', 'default_full') ?: $pager->links('default', 'default_full')) : '' ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB: INVENTARIS -->
            <!-- ============================================== -->
            <?php if($tab == 'item'): ?>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-10 text-center">No</th>
                            <th class="px-4 py-3">Kode/Nama Barang</th>
                            <th class="px-4 py-3">Lokasi Ruangan</th>
                            <th class="px-4 py-3">Kategori & Merek</th>
                            <th class="px-4 py-3 text-center">Kondisi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        // LOGIKA PENOMORAN CERDAS UNTUK BARANG
                        $page = isset($_GET['page_items']) ? (int)$_GET['page_items'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
                        $no = 1 + (10 * ($page - 1));
                        
                        foreach($items as $i): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-4 py-2.5 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors"><?= $no++ ?></td>
                            <td class="px-4 py-2.5">
                                <div class="font-bold text-slate-800"><?= $i['name'] ?></div>
                                <div class="text-[10px] font-mono text-campus-orange mt-0.5 bg-orange-50 inline-block px-1.5 rounded border border-orange-100"><?= $i['code'] ?></div>
                            </td>
                            <td class="px-4 py-2.5">
                                <?php if(!empty($i['room_name'])): ?>
                                    <div class="font-bold text-slate-700 text-xs"><?= $i['room_name'] ?></div>
                                    <div class="text-[10px] text-slate-400 mt-0.5"><?= $i['room_code'] ?></div>
                                <?php else: ?>
                                    <span class="text-slate-400 italic text-xs">Belum ditempatkan</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2.5 text-xs">
                                <span class="block font-bold text-slate-600"><?= $i['category'] ?></span>
                                <span class="text-slate-400"><?= $i['brand'] ?></span>
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-black uppercase <?= $i['condition']=='Baik'?'bg-emerald-50 text-emerald-600 border border-emerald-100':'bg-red-50 text-red-600 border border-red-100' ?> block w-max mx-auto">
                                    <?= $i['condition'] ?>
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity">
                                    <a href="/asset/assets/edit/item/<?= $i['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm"><i class="fas fa-edit text-xs"></i></a>
                                    <a href="/asset/assets/delete_item/<?= $i['id'] ?>" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash-alt text-xs"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($items)): ?>
                            <tr><td colspan="6" class="p-16 text-center text-slate-400 font-medium"><i class="fas fa-folder-open text-3xl mb-3 block text-slate-300"></i> Data inventaris tidak ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Info & Links -->
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4 mt-auto">
                <div class="text-xs text-slate-500 font-medium">
                    Total Data: <span class="font-bold text-slate-800 text-sm"><?= isset($pager) && $pager->getTotal('items') ? number_format($pager->getTotal('items')) : count($items) ?></span> Barang
                </div>
                <div class="ci4-pagination-wrapper">
                    <?= isset($pager) ? ($pager->links('items', 'default_full') ?: $pager->links('default', 'default_full')) : '' ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<?php if($tab == 'overview'): ?>
<!-- Chart Script -->
<script>
    // Grafik Kondisi Barang
    const ctxCondition = document.getElementById('conditionChart')?.getContext('2d');
    if(ctxCondition) {
        new Chart(ctxCondition, {
            type: 'doughnut',
            data: {
                labels: ['Baik', 'Rusak/Perbaikan'],
                datasets: [{
                    data: [<?= ($stats['items'] ?? 0) - ($stats['items_bad'] ?? 0) ?>, <?= $stats['items_bad'] ?? 0 ?>],
                    backgroundColor: ['#10b981', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10 } } }
                },
                cutout: '75%'
            }
        });
    }

    // Grafik Aset Properti
    const ctxAssets = document.getElementById('assetChart')?.getContext('2d');
    if(ctxAssets) {
        new Chart(ctxAssets, {
            type: 'bar',
            data: {
                labels: ['Tanah', 'Gedung', 'Ruangan'],
                datasets: [{
                    label: 'Jumlah Unit',
                    data: [<?= $stats['lands'] ?? 0 ?>, <?= $stats['buildings'] ?? 0 ?>, <?= $stats['rooms'] ?? 0 ?>],
                    backgroundColor: ['#f97316', '#3b82f6', '#8b5cf6'],
                    borderRadius: 4,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { display: true, borderDash: [2, 2], color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
<?php endif; ?>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    /* Styling Paginasi Bawaan CI4 agar Rapi dan Horizontal */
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
        background-color: #fff7ed;
        border-color: #fed7aa;
        color: #ea580c;
    }
    .ci4-pagination-wrapper nav ul li.active span {
        background-color: #f97316;
        border-color: #f97316;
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
<?= $this->endSection(); ?>