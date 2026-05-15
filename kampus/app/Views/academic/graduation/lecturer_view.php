<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>

<?php
    // Helper: Ambil Tahun Aktif jika belum dikirim dari Controller
    // Ini memastikan label tahun akademik selalu muncul meskipun controller lupa mengirimnya
    if (!isset($activeYear)) {
        $yearModel = new \App\Models\Academic\YearModel();
        $activeYear = $yearModel->getActive();
    }
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header Hero (Vision 2035 Style) -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-orange/5 rounded-full blur-3xl -ml-16 -mb-16 pointer-events-none"></div>

        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-campus-orange rounded-lg">
                            <i class="fas fa-graduation-cap text-white text-xs"></i>
                        </div>
                        <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">Academic Monitoring</h2>
                    </div>
                    <h1 class="text-3xl font-black mb-1">Info Wisuda</h1>
                    <p class="text-slate-400 text-sm">Pantau status kelulusan mahasiswa bimbingan Anda.</p>
                </div>
                
                <div class="flex flex-col items-end gap-3">
                    <!-- Label Tahun Akademik -->
                    <?php if($activeYear): ?>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode Aktif</div>
                        <div class="text-lg font-black text-white"><?= $activeYear['name'] ?></div>
                        <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                    </div>
                    <?php endif; ?>

                    <!-- Info Dosen -->
                    <?php if(isset($lecturer)): ?>
                    <div class="flex items-center gap-3 text-right">
                        <div>
                            <div class="text-white font-bold text-sm"><?= $lecturer['name_prefix'] ?> <?= $lecturer['name'] ?></div>
                            <div class="text-[10px] text-slate-400 font-mono">NIDN: <?= $lecturer['nidn'] ?></div>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-campus-orange to-red-500 flex items-center justify-center text-white font-bold text-sm shadow-md border-2 border-slate-800">
                            <?= substr($lecturer['name'], 0, 1) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Mini Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8 max-w-lg">
                <div class="bg-white/5 backdrop-blur-sm p-4 rounded-2xl border border-white/10 flex items-center gap-4 group hover:bg-white/10 transition">
                    <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Total Lulusan</p>
                        <p class="text-2xl font-black text-white"><?= count($graduates) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Content Table -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-black text-slate-800 uppercase tracking-tight flex items-center gap-2 text-sm">
                    <i class="fas fa-list-ul text-campus-orange"></i> Daftar Alumni Bimbingan
                </h3>
                <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide border border-slate-200">
                    Terurut Tanggal Yudisium
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5">Mahasiswa</th>
                            <th class="px-6 py-5">Program Studi</th>
                            <th class="px-6 py-5">Tanggal Yudisium</th>
                            <th class="px-6 py-5 text-center">IPK Akhir</th>
                            <th class="px-6 py-5">Predikat</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($graduates)): ?>
                            <tr><td colspan="6" class="p-12 text-center text-slate-400 italic">Belum ada mahasiswa bimbingan yang lulus.</td></tr>
                        <?php else: ?>
                            <?php foreach($graduates as $g): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-50 border border-indigo-100 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                            <?php if($g['photo']): ?>
                                                <img src="<?= base_url('uploads/students/'.$g['photo']) ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <span class="font-bold text-indigo-400 text-xs"><?= substr($g['student_name'],0,1) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800"><?= $g['student_name'] ?></div>
                                            <div class="text-[10px] text-campus-orange font-mono font-bold bg-orange-50 inline-block px-1.5 rounded mt-0.5 border border-orange-100">
                                                <?= $g['nim'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700 text-xs"><?= $g['prodi_name'] ?></div>
                                    <div class="text-[10px] text-slate-400">Fakultas Ekonomi</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                                        <i class="far fa-calendar-alt text-slate-400"></i>
                                        <?= date('d M Y', strtotime($g['yudisium_date'])) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-lg font-black text-xs shadow-sm">
                                        <?= $g['gpa'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-[10px] font-bold text-slate-600 uppercase tracking-wide bg-slate-100 px-2 py-1 rounded border border-slate-200">
                                        <?= $g['predicate'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= base_url('academic/graduation?student_id='.$g['student_id']) ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-campus-orange transition shadow-md group-hover:scale-105">
                                        <i class="fas fa-eye"></i> Detail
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