<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h1 class="text-3xl font-black mb-1">Perwalian Akademik</h1>
                    <p class="text-slate-400 text-sm">Tahun Akademik: <span class="text-campus-orange font-bold"><?= $activeYear['name'] ?> <?= $activeYear['semester'] ?></span></p>
                </div>
                
                <!-- Dosen Info -->
                <?php if(isset($lecturer)): ?>
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-campus-orange to-red-500 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        <?= substr($lecturer['name'], 0, 1) ?>
                    </div>
                    <div>
                        <div class="text-white font-bold text-sm"><?= $lecturer['name_prefix'] ?> <?= $lecturer['name'] ?> <?= $lecturer['name_suffix'] ?></div>
                        <div class="text-[10px] text-slate-300 font-mono">NIDN: <?= $lecturer['nidn'] ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                <div class="bg-white/5 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Total Bimbingan</p>
                    <p class="text-2xl font-black text-white mt-1"><?= $stats['total_mhs'] ?></p>
                </div>
                <div class="bg-campus-orange/20 backdrop-blur-sm rounded-xl p-4 border border-campus-orange/30">
                    <p class="text-[10px] uppercase font-bold text-orange-200 tracking-widest">Butuh Approval</p>
                    <!-- FIX: Gunakan need_approval, bukan sudah_ada_pa -->
                    <p class="text-2xl font-black text-campus-orange mt-1"><?= $stats['need_approval'] ?></p>
                </div>
                <div class="bg-white/5 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Mahasiswa Aktif</p>
                    <p class="text-2xl font-black text-emerald-400 mt-1"><?= $stats['active_mhs'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Student List -->
    <div class="container mx-auto px-6 -mt-12 relative z-20">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden min-h-[500px]">
            
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Daftar Mahasiswa Bimbingan
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Mahasiswa</th>
                            <th class="px-6 py-4 text-center">Angkatan</th>
                            <th class="px-6 py-4 text-center">Status Mhs</th>
                            <th class="px-6 py-4 text-center">Status KRS</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($students)): ?>
                            <tr><td colspan="5" class="p-12 text-center text-slate-400 italic">Belum ada mahasiswa bimbingan yang ditugaskan.</td></tr>
                        <?php else: ?>
                            <?php foreach($students as $s): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800"><?= $s['name'] ?></div>
                                    <div class="text-xs text-slate-400 font-mono mt-0.5"><?= $s['nim'] ?></div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-bold"><?= $s['entry_year'] ?></span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                        $statusClass = match($s['status']) {
                                            'Aktif' => 'bg-emerald-100 text-emerald-700',
                                            'Cuti' => 'bg-yellow-100 text-yellow-700',
                                            'Lulus' => 'bg-blue-100 text-blue-700',
                                            default => 'bg-slate-100 text-slate-500'
                                        };
                                    ?>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider <?= $statusClass ?>">
                                        <?= $s['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($s['krs_count'] > 0): ?>
                                        <?php if($s['krs_status'] == 'Diajukan'): ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold border border-orange-200 animate-pulse">
                                                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                                                Butuh Approval
                                            </span>
                                        <?php elseif($s['krs_status'] == 'Disetujui'): ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold border border-emerald-100">
                                                <i class="fas fa-check-circle"></i> Disetujui
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-xs italic">Draft (<?= $s['krs_count'] ?> MK)</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-slate-300 text-xs italic">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= base_url('academic/advising/krs_review/'.$s['id']) ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:border-campus-orange hover:text-campus-orange transition shadow-sm">
                                        Review KRS
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>