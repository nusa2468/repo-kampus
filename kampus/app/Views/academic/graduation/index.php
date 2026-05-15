<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    
    <!-- Header Hero -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-black mb-1 tracking-tight">Yudisium & Wisuda</h1>
                    <p class="text-slate-400 text-sm">Rekapitulasi kelulusan mahasiswa.</p>
                </div>
                
                <div class="flex flex-col md:items-end gap-3">
                    <!-- Label Tahun Akademik -->
                    <?php if(isset($activeYear) && $activeYear): ?>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode Akademik</div>
                        <div class="text-xl font-black text-white"><?= $activeYear['name'] ?></div>
                        <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                    </div>
                    <?php endif; ?>

                    <div class="text-right">
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Total Alumni</p>
                        <p class="text-3xl font-black text-campus-green"><?= $pager->getTotal('graduates') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden flex flex-col min-h-[600px]">
            
            <!-- Toolbar: Filter & Search -->
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row justify-between items-center gap-4">
                
                <!-- Fitur Find (Search) -->
                <form action="" method="get" class="relative w-full xl:w-96 group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-campus-orange transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="<?= esc($f_keyword ?? '') ?>" placeholder="Cari Nama / NIM / No. Ijazah..." class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-campus-orange focus:ring-campus-orange transition-all shadow-sm">
                    <!-- Pertahankan filter lain saat search -->
                    <?php if(isset($f_prodi) && $f_prodi): ?><input type="hidden" name="prodi" value="<?= $f_prodi ?>"><?php endif; ?>
                    <?php if(isset($f_year) && $f_year): ?><input type="hidden" name="year" value="<?= $f_year ?>"><?php endif; ?>
                </form>

                <!-- Fitur Filter (Prodi & Tahun) -->
                <form action="" method="get" class="w-full xl:w-auto flex flex-col sm:flex-row items-center gap-3">
                    <!-- Pertahankan search saat filter -->
                    <?php if(isset($f_keyword) && $f_keyword): ?><input type="hidden" name="search" value="<?= esc($f_keyword) ?>"><?php endif; ?>
                    
                    <!-- Filter Tahun Yudisium -->
                    <div class="relative w-full sm:w-48">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <select name="year" onchange="this.form.submit()" class="w-full bg-white border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-campus-orange focus:border-campus-orange block pl-10 p-2.5 font-bold shadow-sm cursor-pointer hover:bg-slate-50 transition">
                            <option value="">Semua Tahun</option>
                            <?php if(isset($yearsList)): ?>
                                <?php foreach($yearsList as $y): ?>
                                    <option value="<?= $y ?>" <?= (isset($f_year) && $f_year == $y) ? 'selected' : '' ?>>Yudisium <?= $y ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Filter Prodi -->
                    <div class="relative w-full sm:w-64">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <select name="prodi" onchange="this.form.submit()" class="w-full bg-white border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-campus-orange focus:border-campus-orange block pl-10 p-2.5 font-bold shadow-sm cursor-pointer hover:bg-slate-50 transition">
                            <option value="">Semua Program Studi</option>
                            <?php if(isset($prodis)): ?>
                                <?php foreach($prodis as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= (isset($f_prodi) && $f_prodi == $p['id']) ? 'selected' : '' ?>>
                                        <?= $p['level'] ?> - <?= $p['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5 w-16 text-center">No</th>
                            <th class="px-6 py-5">Mahasiswa</th>
                            <th class="px-6 py-5">Program Studi</th>
                            <th class="px-6 py-5">Tgl Yudisium</th>
                            <th class="px-6 py-5 text-center">IPK Akhir</th>
                            <th class="px-6 py-5">Predikat</th>
                            <th class="px-6 py-5 text-right">No. Ijazah</th>
                            <th class="px-6 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($graduates)): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-slate-400 italic">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span>Tidak ada data wisudawan yang ditemukan.</span>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                                // Hitung nomor urut berdasarkan pagination
                                $page = isset($currentPage) ? $currentPage : 1;
                                $limit = isset($perPage) ? $perPage : 10;
                                $no = 1 + ($limit * ($page - 1)); 
                            ?>
                            <?php foreach($graduates as $g): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center font-mono text-xs text-slate-400 group-hover:text-campus-orange font-bold">
                                    <?= $no++ ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-base"><?= $g['student_name'] ?></div>
                                    <div class="text-[10px] text-campus-orange font-mono font-bold bg-orange-50 inline-block px-1.5 rounded mt-1 border border-orange-100">
                                        <?= $g['nim'] ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700"><?= $g['prodi_name'] ?></div>
                                    <!-- Label Fakultas (Opsional) -->
                                    <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider mt-0.5">Fakultas Ekonomi</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs font-medium text-slate-500">
                                    <?= date('d M Y', strtotime($g['yudisium_date'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-lg font-black text-xs shadow-sm">
                                        <?= $g['gpa'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold uppercase tracking-wide text-slate-600">
                                    <?= $g['predicate'] ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php if($g['diploma_number']): ?>
                                        <span class="font-mono text-xs font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded border border-slate-200">
                                            <?= $g['diploma_number'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-slate-300">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= base_url('academic/graduation?student_id='.$g['student_id']) ?>" class="text-blue-600 hover:text-blue-800 font-bold text-xs bg-blue-50 px-3 py-1 rounded-lg border border-blue-100 transition inline-block">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Footer Pagination & Stats -->
            <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-xs font-bold text-slate-500">
                    Total Alumni: <span class="text-slate-900"><?= $pager->getTotal('graduates') ?></span>
                </div>
                <div>
                    <?= $pager->links('graduates', 'default_full') ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>