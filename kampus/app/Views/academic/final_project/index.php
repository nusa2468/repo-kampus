<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION (Action Oriented) -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-green uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-green animate-pulse"></span>
                        Academic Research
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Tugas Akhir & <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Skripsi</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Manajemen pengajuan judul, bimbingan, dan sidang untuk PKL, Magang, Skripsi, dan Tesis.
                    </p>
                </div>
                
                <!-- TOMBOL AKSI UTAMA (NEW) -->
                <div class="flex gap-3">
                    <a href="/academic/final-project/new?type=PKL" class="group relative px-6 py-3 bg-white/5 border border-white/10 text-white rounded-2xl font-bold text-sm hover:bg-white/20 transition flex items-center gap-2">
                        <i class="fas fa-briefcase text-campus-green"></i>
                        <span>Ajukan PKL</span>
                    </a>
                    <a href="/academic/final-project/new?type=Skripsi" class="group relative px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:bg-campus-orange hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-scroll"></i>
                        <span>Ajukan Skripsi / TA</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-20 relative z-20">
        
        <!-- KPI CARDS (Moved Here) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Judul</p>
                    <h3 class="text-2xl font-black text-slate-800"><?= $stats['total'] ?></h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400"><i class="fas fa-database"></i></div>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Bimbingan</p>
                    <h3 class="text-2xl font-black text-blue-600"><?= $stats['bimbingan'] ?></h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500"><i class="fas fa-comments"></i></div>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sidang</p>
                    <h3 class="text-2xl font-black text-orange-500"><?= $stats['sidang'] ?></h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-500"><i class="fas fa-gavel"></i></div>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Lulus</p>
                    <h3 class="text-2xl font-black text-emerald-500"><?= $stats['lulus'] ?></h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>

        <!-- FLASH MESSAGE -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER & SEARCH -->
        <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200 mb-6">
            <form action="" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="relative md:col-span-1">
                    <input type="text" name="search" value="<?= esc($f_search) ?>" placeholder="Cari Judul / Mahasiswa..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 font-medium">
                    <i class="fas fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                </div>
                <div>
                    <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange text-slate-600 font-bold bg-white">
                        <option value="">-- Semua Prodi --</option>
                        <?php foreach($prodi_list as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($f_prodi == $p['id']) ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange text-slate-600 font-bold bg-white">
                        <option value="">-- Semua Status --</option>
                        <option value="Pengajuan" <?= ($f_status == 'Pengajuan') ? 'selected' : '' ?>>Pengajuan Judul</option>
                        <option value="Bimbingan" <?= ($f_status == 'Bimbingan') ? 'selected' : '' ?>>Sedang Bimbingan</option>
                        <option value="Sidang" <?= ($f_status == 'Sidang') ? 'selected' : '' ?>>Sidang Akhir</option>
                        <option value="Lulus" <?= ($f_status == 'Lulus') ? 'selected' : '' ?>>Lulus</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white rounded-xl text-sm font-bold hover:bg-campus-orange transition shadow-lg">Filter</button>
                    <?php if($f_search || $f_prodi || $f_status): ?>
                        <a href="/academic/final-project" class="px-3 py-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 transition border border-red-100 flex items-center justify-center"><i class="fas fa-undo text-xs"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABLE DATA -->
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5">Mahasiswa</th>
                            <th class="px-6 py-5">Judul Penelitian</th>
                            <th class="px-6 py-5">Pembimbing</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach($projects as $p): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800"><?= $p['student_name'] ?></div>
                                <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                                    <?= $p['nim'] ?> <span class="mx-1">•</span> <?= $p['prodi_code'] ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-700 font-medium leading-snug line-clamp-2" title="<?= esc($p['title']) ?>">
                                    <?= esc($p['title']) ?>
                                </div>
                                <div class="mt-1 inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase border border-slate-200">
                                    <?= $p['type'] ?> <?= $p['company_name'] ? ' - '.$p['company_name'] : '' ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-slate-600">
                                    <div class="flex items-center gap-1 mb-1">
                                        <span class="w-4 h-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[8px] font-bold">1</span>
                                        <?= $p['advisor1_name'] ? ($p['adv1_pre'].' '.$p['advisor1_name'].($p['adv1_suf']?', '.$p['adv1_suf']:'')) : '<span class="text-slate-300 italic">Belum ditentukan</span>' ?>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-4 h-4 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[8px] font-bold">2</span>
                                        <?= $p['advisor2_name'] ? ($p['adv2_pre'].' '.$p['advisor2_name'].($p['adv2_suf']?', '.$p['adv2_suf']:'')) : '<span class="text-slate-300 italic">-</span>' ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php 
                                    $statusColor = 'bg-slate-100 text-slate-500';
                                    if($p['status'] == 'Bimbingan') $statusColor = 'bg-blue-50 text-blue-600 border-blue-100';
                                    elseif($p['status'] == 'Seminar') $statusColor = 'bg-purple-50 text-purple-600 border-purple-100';
                                    elseif($p['status'] == 'Sidang') $statusColor = 'bg-orange-50 text-orange-600 border-orange-100';
                                    elseif($p['status'] == 'Lulus') $statusColor = 'bg-emerald-50 text-emerald-600 border-emerald-100';
                                ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide border <?= $statusColor ?>">
                                    <?= $p['status'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="/academic/final-project/guidance/<?= $p['id'] ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-campus-orange transition shadow-md">
                                    <i class="fas fa-book-reader"></i> Logbook
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($projects)): ?>
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 border-2 border-dashed border-slate-200 text-slate-300">
                                        <i class="fas fa-microscope text-3xl"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-600 uppercase tracking-widest">Belum ada Data</h3>
                                    <p class="text-xs text-slate-400 mt-1">Belum ada pengajuan judul TA/Skripsi.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                <?= $pager->links('projects', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>