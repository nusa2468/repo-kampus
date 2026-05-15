<?= $this->extend('layout/main_layout') ?>

<?= $this->section('title') ?>
    Manajemen Data Siswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    // --- 1. SESSION & ACCESS CONTROL ---
    $session = session();
    $userJenjang = strtoupper($session->get('kode_jenjang') ?? 'GLOBAL');
    $globalRoles = ['GLOBAL', 'YAYASAN', 'PUSAT'];
    $isSuperAdmin = in_array($userJenjang, $globalRoles);

    // --- 2. DATA PROCESSING ---
    $siswaData = $siswa_data ?? [];
    $totalSiswa = $pager->getTotal('siswa'); 
    
    // Hitung statistik visual untuk halaman ini
    $countAktif = 0; $countL = 0; $countP = 0;
    $statusDist = ['aktif'=>0, 'terdaftar'=>0, 'lulus'=>0, 'pindah'=>0, 'mutasi'=>0, 'dikeluarkan'=>0, 'meninggal'=>0];

    foreach ($siswaData as $row) {
        $s = (array) $row;
        $st = strtolower($s['status'] ?? 'terdaftar');
        if ($st == 'aktif') $countAktif++;
        if (isset($statusDist[$st])) $statusDist[$st]++; else $statusDist[$st] = ($statusDist[$st] ?? 0) + 1;
        
        $jk = strtoupper($s['jenis_kelamin'] ?? '');
        if ($jk == 'L') $countL++;
        if ($jk == 'P') $countP++;
    }

    // --- 3. HELPER FUNCTIONS ---
    if (!function_exists('getJenjangBadge')) {
        function getJenjangBadge($kode) {
            $kode = strtoupper($kode ?? '');
            return match ($kode) {
                'SD', 'MI' => 'bg-rose-100 text-rose-700 border-rose-200',
                'SMP', 'MTS' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                'SMA', 'SMK', 'MA' => 'bg-sky-100 text-sky-700 border-sky-200',
                'TK', 'PAUD' => 'bg-amber-100 text-amber-700 border-amber-200',
                default => 'bg-slate-100 text-slate-600 border-slate-200',
            };
        }
    }

    // Helper URL Pagination
    $currentQueryParams = $_GET;
    $buildPageUrl = function($pageNum) use ($currentQueryParams) {
        $params = $currentQueryParams;
        $params['page_siswa'] = $pageNum; 
        return current_url() . '?' . http_build_query($params);
    };
?>

<div class="space-y-6" x-data="{ activeTab: 'master' }">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1 italic">
                <ol class="inline-flex items-center space-x-2">
                    <li><a href="<?= base_url('app/masterdata/dashboard') ?>" class="hover:text-indigo-600 transition-colors">MASTER DATA</a></li>
                    <li><i class="fas fa-chevron-right text-[7px] opacity-50"></i></li>
                    <li class="text-slate-600">SISWA</li>
                </ol>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                Database Master Siswa
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Manajemen identitas, demografi, dan riwayat akademik siswa.
            </p>
        </div>
        
        <div class="flex flex-col xl:flex-row gap-3">
            
            <!-- GROUP FILTER FORM -->
            <form action="" method="get" class="contents">
                <?php if ($current_filter['search']): ?>
                    <input type="hidden" name="search" value="<?= esc($current_filter['search']) ?>">
                <?php endif; ?>

                <!-- 1. Limit Selector -->
                <div class="relative">
                    <select name="per_page" onchange="this.form.submit()"
                            class="w-full pl-3 pr-8 py-2 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-200 shadow-sm appearance-none cursor-pointer font-bold">
                        <option value="10" <?= ($current_filter['per_page'] == 10) ? 'selected' : '' ?>>10 Baris</option>
                        <option value="25" <?= ($current_filter['per_page'] == 25) ? 'selected' : '' ?>>25 Baris</option>
                        <option value="50" <?= ($current_filter['per_page'] == 50) ? 'selected' : '' ?>>50 Baris</option>
                        <option value="100" <?= ($current_filter['per_page'] == 100) ? 'selected' : '' ?>>100 Baris</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                </div>

                <!-- 2. Unit Filter -->
                <div class="relative z-20"> 
                    <i class="fas fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs z-30 pointer-events-none"></i>
                    <select name="unit" onchange="this.form.submit()" 
                            class="w-full pl-8 pr-8 py-2 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-200 shadow-sm appearance-none cursor-pointer relative z-20 sm:w-auto font-bold uppercase">
                        
                        <?php if ($isSuperAdmin): ?>
                            <option value="GLOBAL">Semua Unit</option>
                        <?php endif; ?>

                        <?php if(isset($jenjang_list) && is_iterable($jenjang_list)): ?>
                            <?php foreach ($jenjang_list as $j): 
                                $j_kode = is_object($j) ? $j->kode_jenjang : $j['kode_jenjang'];
                                if (strtoupper($j_kode) === 'GLOBAL') continue;
                            ?>
                                <option value="<?= $j_kode ?>" <?= (($current_filter['unit'] ?? '') == $j_kode) ? 'selected' : '' ?>>
                                    Unit <?= strtoupper($j_kode) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none z-30"></i>
                </div>

                <!-- 3. Jurusan Filter (FIXED) -->
                <?php if (!empty($jurusan_list)): ?>
                <div class="relative z-20"> 
                    <i class="fas fa-graduation-cap absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs z-30 pointer-events-none"></i>
                    <select name="jurusan" onchange="this.form.submit()" 
                            class="w-full pl-8 pr-8 py-2 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-200 shadow-sm appearance-none cursor-pointer relative z-20 sm:w-auto font-bold uppercase">
                        <option value="">Semua Jurusan</option>
                        <?php foreach ($jurusan_list as $jur): 
                            $jur_id = is_object($jur) ? $jur->id : $jur['id'];
                            $jur_nama = is_object($jur) ? $jur->nama_jurusan : $jur['nama_jurusan'];
                        ?>
                            <option value="<?= $jur_id ?>" <?= (($current_filter['jurusan'] ?? '') == $jur_id) ? 'selected' : '' ?>>
                                <?= $jur_nama ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none z-30"></i>
                </div>
                <?php endif; ?>

            </form>

            <!-- Search Bar -->
            <form action="" method="get" class="relative z-10 flex-1 xl:max-w-xs">
                 <input type="hidden" name="per_page" value="<?= esc($current_filter['per_page']) ?>">
                 <input type="hidden" name="unit" value="<?= esc($current_filter['unit']) ?>">
                 <input type="hidden" name="jurusan" value="<?= esc($current_filter['jurusan']) ?>">
                 
                 <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs z-20"></i>
                 <input type="text" name="search" value="<?= esc($current_filter['search']) ?>" placeholder="Cari Nama/NIS/NISN..." 
                        class="w-full pl-8 pr-4 py-2 text-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-slate-200 shadow-sm relative z-10">
            </form>

            <a href="<?= route_to('siswa_new') ?>" 
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-lg shadow-indigo-600/20 transition-all hover:-translate-y-0.5 active:scale-95 whitespace-nowrap">
                <i class="fas fa-user-plus"></i> <span>Tambah</span>
            </a>
        </div>
    </div>

    <!-- FITUR NAVIGASI TAB MODUL AKADEMIK -->
    <div class="flex items-center gap-2 p-1.5 bg-slate-100 dark:bg-slate-900 rounded-2xl w-fit overflow-x-auto custom-scrollbar no-scrollbar">
        <a href="<?= base_url('app/masterdata/kurikulum') ?>" class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-500 hover:text-indigo-600 hover:bg-white/50 whitespace-nowrap">
            <i class="fas fa-scroll mr-2 opacity-50"></i> Kurikulum
        </a>
        <a href="<?= base_url('app/masterdata/matapelajaran') ?>" class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-500 hover:text-indigo-600 hover:bg-white/50 whitespace-nowrap">
            <i class="fas fa-book mr-2 opacity-50"></i> Mata Pelajaran
        </a>
        <a href="<?= base_url('app/masterdata/kelas') ?>" class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-500 hover:text-indigo-600 hover:bg-white/50 whitespace-nowrap">
            <i class="fas fa-door-open mr-2 opacity-50"></i> Rombongan Belajar
        </a>
        <a href="<?= base_url('app/masterdata/jurusan') ?>" class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-500 hover:text-indigo-600 hover:bg-white/50 whitespace-nowrap">
            <i class="fas fa-graduation-cap mr-2 opacity-50"></i> Jurusan
        </a>
        <a href="<?= base_url('app/masterdata/tahunajaran') ?>" class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all text-slate-500 hover:text-indigo-600 hover:bg-white/50 whitespace-nowrap">
            <i class="fas fa-calendar-alt mr-2 opacity-50"></i> Tahun Ajaran
        </a>
        <a href="<?= base_url('app/masterdata/siswa') ?>" class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-white text-indigo-600 shadow-sm whitespace-nowrap">
            <i class="fas fa-users mr-2"></i> Data Siswa
        </a>
    </div>

    <!-- Analytics Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Card Total -->
        <div class="bg-indigo-600 text-white p-5 rounded-2xl shadow-lg shadow-indigo-500/20 border-0 flex items-center justify-between relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-indigo-100 uppercase tracking-widest mb-1">Total Database</p>
                <h3 class="text-3xl font-black text-white"><?= number_format($totalSiswa) ?> <span class="text-xs font-bold text-indigo-100 opacity-80">Siswa</span></h3>
            </div>
            <div class="relative z-10 w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white backdrop-blur-sm">
                <i class="fas fa-database text-xl"></i>
            </div>
        </div>

        <!-- Card Aktif -->
        <div class="bg-emerald-600 text-white p-5 rounded-2xl shadow-lg shadow-emerald-500/20 border-0 flex items-center justify-between relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-emerald-100 uppercase tracking-widest mb-1">Status Aktif (Page)</p>
                <h3 class="text-3xl font-black text-white"><?= $countAktif ?> <span class="text-xs font-bold text-emerald-100 opacity-80">Jiwa</span></h3>
            </div>
            <div class="relative z-10 w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white backdrop-blur-sm">
                <i class="fas fa-user-check text-xl"></i>
            </div>
        </div>

        <!-- Card Gender -->
        <div class="bg-rose-600 text-white p-5 rounded-2xl shadow-lg shadow-rose-500/20 border-0 flex items-center justify-between relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-rose-100 uppercase tracking-widest mb-1">Gender (Page)</p>
                <h3 class="text-3xl font-black text-white">
                    <?= $countL ?><span class="text-sm font-bold opacity-80 mx-1">L</span>
                    <span class="opacity-50 text-sm">/</span> 
                    <?= $countP ?><span class="text-sm font-bold opacity-80 ml-1">P</span>
                </h3>
            </div>
            <div class="relative z-10 w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white backdrop-blur-sm">
                <i class="fas fa-venus-mars text-xl"></i>
            </div>
        </div>

        <!-- Card Chart -->
        <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border-2 border-slate-100 dark:border-slate-700 shadow-sm flex items-center gap-4">
            <div class="relative w-16 h-16 shrink-0">
                <canvas id="chartStatusSiswa"></canvas>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Rasio Aktif</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-2xl font-black text-slate-800 dark:text-white">
                        <?= count($siswaData) > 0 ? round(($countAktif / count($siswaData)) * 100) : 0 ?>%
                    </span>
                    <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500">Halaman Ini</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Handler -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 p-4 shadow-sm flex items-center justify-between animate-fade-in-down">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                <span class="text-sm font-bold text-emerald-800 dark:text-emerald-200 uppercase tracking-tight"><?= session()->getFlashdata('success') ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif ?>
    
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="rounded-xl bg-rose-50 dark:bg-rose-900/20 border-l-4 border-rose-500 p-4 shadow-sm flex items-center justify-between animate-fade-in-down">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-rose-500 mr-3"></i>
                <span class="text-sm font-bold text-rose-800 dark:text-rose-200 uppercase tracking-tight"><?= session()->getFlashdata('error') ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif ?>

    <!-- Main Content Tabs -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-lg overflow-hidden flex flex-col min-h-[500px] relative z-0">
        
        <!-- Tab Navigation -->
        <div class="border-b border-slate-200 dark:border-slate-800 overflow-x-auto custom-scrollbar bg-slate-50 dark:bg-slate-950">
            <nav class="flex px-4 gap-6 min-w-max" aria-label="Tabs">
                <?php foreach(['master'=>'Data Pokok', 'demografi'=>'Demografi', 'akademik'=>'Akademik', 'keluarga'=>'Keluarga'] as $key => $label): ?>
                <button @click="activeTab = '<?= $key ?>'" 
                        :class="activeTab === '<?= $key ?>' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400 bg-white dark:bg-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300'"
                        class="py-4 px-4 border-b-2 font-black text-xs uppercase tracking-widest whitespace-nowrap transition-all flex items-center gap-2">
                    <i class="fas <?= $key == 'master' ? 'fa-id-card' : ($key == 'demografi' ? 'fa-map-marker-alt' : ($key == 'akademik' ? 'fa-graduation-cap' : 'fa-users')) ?>"></i> <?= $label ?>
                </button>
                <?php endforeach; ?>
            </nav>
        </div>

        <div class="p-0 flex-1 relative bg-white dark:bg-slate-900">
            <!-- TAB 1: DATA POKOK -->
            <div x-show="activeTab === 'master'" x-transition:enter.opacity.duration.300ms class="overflow-x-auto h-full">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-extrabold uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="px-6 py-4 w-10 text-center">No</th>
                            <th class="px-6 py-4">Identitas / NIS</th>
                            <th class="px-6 py-4 text-center">Jenjang</th>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4 text-center">Gender</th>
                            <th class="px-6 py-4 text-center">Angkatan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php 
                        $page = $current_filter['per_page'] ?? 10;
                        $currentPage = $pager->getCurrentPage('siswa');
                        $startNo = ($currentPage - 1) * $page + 1;
                        foreach ($siswaData as $row): 
                            $s = (array) $row;
                        ?>
                            <tr class="hover:bg-indigo-50/30 dark:hover:bg-slate-800/50 transition-colors group">
                                <td class="px-6 py-4 text-center text-slate-400 font-bold"><?= $startNo++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="font-black text-indigo-600 dark:text-indigo-400 mb-0.5"><?= esc($s['nis'] ?? '-') ?></div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 font-mono bg-slate-100 px-1.5 py-0.5 rounded inline-block">NISN: <?= esc($s['nisn'] ?? '-') ?></div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php $kj = $s['kode_jenjang'] ?? '-'; ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-black border uppercase tracking-wider shadow-sm <?= getJenjangBadge($kj) ?>">
                                        <?= esc($kj) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-800 dark:text-white"><?= esc($s['nama_lengkap'] ?? 'N/A') ?></td>
                                <td class="px-6 py-4 text-center font-bold text-slate-600 dark:text-slate-400"><?= esc($s['jenis_kelamin'] ?? '-') ?></td>
                                <td class="px-6 py-4 text-center font-bold text-slate-700 dark:text-slate-300"><?= esc($s['angkatan'] ?? '-') ?></td>
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                    $st = strtolower($s['status'] ?? 'terdaftar');
                                    $statusClass = match($st) {
                                        'aktif', 'terdaftar' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'lulus' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                        default => 'bg-amber-100 text-amber-700 border-amber-200'
                                    };
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider border <?= $statusClass ?>">
                                        <?= esc($st) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                        <?php $id = $s['id'] ?? 0; ?>
                                        <a href="<?= route_to('siswa_show', $id) ?>" 
                                           class="w-8 h-8 inline-flex items-center justify-center bg-white border-2 border-slate-200 text-indigo-500 hover:border-indigo-500 hover:bg-indigo-50 rounded-lg shadow-sm transition-all" 
                                           title="Profil">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                        <a href="<?= route_to('siswa_edit', $id) ?>" 
                                           class="w-8 h-8 inline-flex items-center justify-center bg-white border-2 border-slate-200 text-amber-500 hover:border-amber-500 hover:bg-amber-50 rounded-lg shadow-sm transition-all" 
                                           title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?= $id ?>, '<?= esc($s['nama_lengkap']) ?>')" 
                                                class="w-8 h-8 inline-flex items-center justify-center bg-white border-2 border-slate-200 text-rose-500 hover:border-rose-500 hover:bg-rose-50 rounded-lg shadow-sm transition-all" 
                                                title="Hapus">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TAB 2: DEMOGRAFI -->
            <div x-show="activeTab === 'demografi'" x-cloak class="overflow-x-auto h-full">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-extrabold uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="px-6 py-4 w-10 text-center">No</th>
                            <th class="px-6 py-4">Nama Siswa</th>
                            <th class="px-6 py-4">Alamat Tinggal</th>
                            <th class="px-6 py-4">Orang Tua</th>
                            <th class="px-6 py-4">Telepon Ortu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php 
                        $startNo = ($currentPage - 1) * $page + 1;
                        foreach ($siswaData as $row): 
                            $s = (array) $row;
                        ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-6 py-4 text-center text-slate-400 font-bold"><?= $startNo++ ?></td>
                                <td class="px-6 py-4 font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap'] ?? '-') ?></td>
                                <td class="px-6 py-4">
                                    <div class="truncate max-w-[250px] font-medium text-slate-600 dark:text-slate-300 italic" title="<?= esc($s['alamat_demografi'] ?? '') ?>"><?= esc($s['alamat_demografi'] ?? '-') ?></div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-400">
                                    <div class="flex flex-col gap-1">
                                        <div><span class="font-black text-slate-400 uppercase mr-1">Ayah:</span> <span class="font-bold"><?= esc($s['nama_ayah'] ?? '-') ?></span></div>
                                        <div><span class="font-black text-slate-400 uppercase mr-1">Ibu:</span> <span class="font-bold"><?= esc($s['nama_ibu'] ?? '-') ?></span></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-slate-600 dark:text-slate-400 font-bold">
                                    <?= esc($s['telepon_ortu'] ?? '-') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TAB 3: AKADEMIK -->
            <div x-show="activeTab === 'akademik'" x-cloak class="overflow-x-auto h-full">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-extrabold uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="px-6 py-4 w-10 text-center">No</th>
                            <th class="px-6 py-4">Nama Siswa</th>
                            <th class="px-6 py-4 text-center">Kelas Saat Ini</th>
                            <th class="px-6 py-4 text-center">Tahun Ajaran</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php 
                        $startNo = ($currentPage - 1) * $page + 1;
                        foreach ($siswaData as $row): 
                            $s = (array) $row;
                            $en = $s['akademik'] ?? []; // Struktur dari Controller
                        ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-6 py-4 text-center text-slate-400 font-bold"><?= $startNo++ ?></td>
                                <td class="px-6 py-4 font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap'] ?? '-') ?></td>
                                <td class="px-6 py-4 text-center">
                                    <?php if (!empty($s['nama_kelas'])): ?>
                                        <span class="inline-flex px-3 py-1 rounded-md bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-black uppercase tracking-wider">
                                            <?= esc($s['nama_kelas']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-slate-400 text-xs italic font-bold">Belum Masuk Kelas</span>
                                    <?php endif; ?>
                                </td>
                                <!-- Fix: Menggunakan variable 'nama_tahun' yang dikirim controller -->
                                <td class="px-6 py-4 text-center font-bold text-sky-600 dark:text-sky-400 text-xs"><?= esc($s['nama_tahun'] ?? '-') ?></td>
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= route_to('siswa_show', $s['id'] ?? 0) ?>" class="text-indigo-600 hover:text-indigo-800 underline decoration-2 font-bold text-xs">Lihat Histori</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TAB 4: KELUARGA (Placeholder) -->
            <div x-show="activeTab === 'keluarga'" x-cloak class="overflow-x-auto h-full p-12 text-center text-slate-500 border-t border-slate-100">
                <i class="fas fa-users text-4xl mb-4 text-slate-300"></i>
                <h5 class="font-bold text-slate-600 uppercase tracking-widest text-xs">Data Keluarga Detail</h5>
                <p class="text-xs mt-2 text-slate-400">Silakan klik tombol "Profil" (ikon mata) pada Tab Data Pokok untuk melihat rincian keluarga.</p>
            </div>

        </div>

        <!-- Pagination Controls Footer -->
        <div class="border-t border-slate-200 dark:border-slate-800 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-50/50 dark:bg-slate-900/50">
            <?php 
                $startRecord = ($totalSiswa == 0) ? 0 : ($currentPage - 1) * $page + 1;
                $endRecord = min($currentPage * $page, $totalSiswa);
                $totalPages = $pager->getPageCount('siswa');
                
                // Logic window halaman
                $delta = 2; 
                $range = [];
                for ($i = max(1, $currentPage - $delta); $i <= min($totalPages, $currentPage + $delta); $i++) {
                    $range[] = $i;
                }
                if ($range && $range[0] > 1) {
                    if ($range[0] > 2) array_unshift($range, '...');
                    array_unshift($range, 1);
                }
                if ($range && end($range) < $totalPages) {
                    if (end($range) < $totalPages - 1) $range[] = '...';
                    $range[] = $totalPages;
                }
            ?>
            <div class="text-xs text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wide">
                Menampilkan <span class="text-slate-900 dark:text-white"><?= $startRecord ?></span> - <span class="text-slate-900 dark:text-white"><?= $endRecord ?></span> dari <span class="text-slate-900 dark:text-white"><?= number_format($totalSiswa) ?></span> data
            </div>
            
            <div class="flex items-center gap-1.5">
                <!-- Prev -->
                <?php if ($currentPage > 1): ?>
                    <a href="<?= $buildPageUrl($currentPage - 1) ?>" 
                       class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm" title="Sebelumnya">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </a>
                <?php else: ?>
                    <button disabled class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-slate-100 bg-slate-50 text-slate-300 cursor-not-allowed">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                <?php endif; ?>
                
                <!-- Pages -->
                <div class="hidden sm:flex items-center gap-1">
                    <?php foreach ($range as $p): ?>
                        <?php if ($p === '...'): ?>
                            <span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs font-black tracking-widest">...</span>
                        <?php else: ?>
                            <a href="<?= $buildPageUrl($p) ?>" 
                               class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-black border-2 transition-all shadow-sm
                               <?= $currentPage == $p 
                                   ? 'bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700' 
                                   : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:text-indigo-600 hover:border-indigo-300' 
                               ?>">
                                <?= $p ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
                <!-- Next -->
                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= $buildPageUrl($currentPage + 1) ?>" 
                       class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm" title="Selanjutnya">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                <?php else: ?>
                    <button disabled class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-slate-100 bg-slate-50 text-slate-300 cursor-not-allowed">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div id="deleteModal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border-t-8 border-rose-600">
            <div class="bg-white px-6 pt-6 pb-4 sm:p-8">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-rose-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-trash-alt text-rose-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-black text-slate-900 uppercase italic tracking-tight">Hapus Siswa?</h3>
                        <div class="mt-2">
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">
                                Anda akan menghapus data siswa: <strong id="deleteTargetName" class="text-slate-800 underline"></strong>.<br>
                                Data ini akan dipindahkan ke sampah (Soft Delete) dan dapat dipulihkan jika diperlukan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-slate-50 px-6 py-4 sm:px-8 sm:flex sm:flex-row-reverse gap-2">
                <form id="deleteForm" action="" method="post" class="w-full sm:w-auto">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-rose-600 text-xs font-black text-white uppercase tracking-widest hover:bg-rose-700 focus:outline-none sm:w-auto transition-all">
                        Ya, Hapus
                    </button>
                </form>
                <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-xl border-2 border-slate-200 shadow-sm px-4 py-2 bg-white text-xs font-black text-slate-700 uppercase tracking-widest hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto transition-all">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctxSiswa = document.getElementById('chartStatusSiswa');
        if (ctxSiswa) {
            new Chart(ctxSiswa.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Terdaftar', 'Lulus', 'Lainnya'],
                    datasets: [{
                        data: [
                            <?= $statusDist['aktif'] ?>, 
                            <?= $statusDist['terdaftar'] ?>, 
                            <?= $statusDist['lulus'] ?>, 
                            <?= $statusDist['pindah'] + $statusDist['mutasi'] + $statusDist['dikeluarkan'] + $statusDist['meninggal'] ?>
                        ],
                        backgroundColor: ['#10b981', '#0ea5e9', '#6366f1', '#f59e0b'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: { legend: { display: false } }
                }
            });
        }
    });

    // Modal Logic
    function confirmDelete(id, nama) {
        const modal = document.getElementById('deleteModal');
        const nameSpan = document.getElementById('deleteTargetName');
        const form = document.getElementById('deleteForm');
        
        nameSpan.textContent = nama;
        form.action = '<?= base_url('app/masterdata/siswa/delete/') ?>/' + id;
        
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") closeModal();
    });
</script>
<?= $this->endSection() ?>