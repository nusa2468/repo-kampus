<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>

<?php
    // Helper: Ambil Tahun Aktif jika belum dikirim dari Controller
    if (!isset($activeYear)) {
        $yearModel = new \App\Models\Academic\YearModel();
        $activeYear = $yearModel->getActive();
    }
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex-grow">
                    <h1 class="text-3xl font-black mb-1">Bimbingan Akademik</h1>
                    <p class="text-slate-400 text-sm">Monitoring Skripsi & Tugas Akhir Mahasiswa.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- (1) Label Tahun Akademik (VISIBLE ON MOBILE NOW) -->
                    <?php if($activeYear): ?>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2 rounded-2xl text-right shadow-lg">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode</div>
                        <div class="text-lg font-black text-white"><?= $activeYear['name'] ?></div>
                        <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($lecturer)): ?>
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-campus-orange to-red-500 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            <?= substr($lecturer['name'], 0, 1) ?>
                        </div>
                        <div class="hidden sm:block">
                            <div class="text-white font-bold text-sm"><?= $lecturer['name_prefix'] ?> <?= $lecturer['name'] ?></div>
                            <div class="text-[10px] text-slate-300 font-mono">Dosen Pembimbing</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Project List -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <?php if(empty($projects)): ?>
            <div class="bg-white rounded-[2.5rem] p-12 text-center shadow-xl border border-slate-200">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 border-2 border-dashed border-slate-200">
                    <i class="fas fa-user-graduate text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-700">Belum Ada Mahasiswa Bimbingan</h3>
                <p class="text-sm text-slate-500 mt-1">Anda belum ditugaskan sebagai pembimbing Skripsi/PKL saat ini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($projects as $p): ?>
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-200 overflow-hidden group flex flex-col h-full hover:shadow-xl transition-shadow duration-300">
                    <div class="p-6 flex-grow">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-lg overflow-hidden flex-shrink-0">
                                <?php if($p['photo']): ?>
                                    <img src="<?= base_url('uploads/students/'.$p['photo']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <?= substr($p['student_name'], 0, 1) ?>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 line-clamp-1"><?= $p['student_name'] ?></h4>
                                <p class="text-xs text-slate-500 font-mono"><?= $p['nim'] ?></p>
                                <span class="inline-block mt-1 px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider"><?= $p['type'] ?></span>
                            </div>
                        </div>
                        
                        <h5 class="text-sm font-bold text-slate-700 mb-2 line-clamp-2" title="<?= $p['title'] ?>">
                            <?= $p['title'] ?>
                        </h5>
                        <p class="text-xs text-slate-400 mb-4"><?= $p['prodi_name'] ?></p>
                        
                        <div class="flex items-center justify-between text-xs mt-auto">
                            <span class="px-2.5 py-1 rounded-lg font-bold 
                                <?= $p['status'] == 'Lulus' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-50 text-blue-600' ?>">
                                <?= $p['status'] ?>
                            </span>
                            <?php if($p['pending_logs'] > 0): ?>
                                <span class="flex items-center gap-1 text-orange-600 font-bold animate-pulse">
                                    <i class="fas fa-bell"></i> <?= $p['pending_logs'] ?> Log Baru
                                </span>
                            <?php else: ?>
                                <span class="text-slate-400"><i class="fas fa-check-circle"></i> Up to date</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- (2) Tombol Lihat Progress ACTIVE -->
                    <a href="<?= base_url('lecturer/bimbingan/' . $p['id']) ?>" class="w-full block p-4 bg-slate-50 text-center text-xs font-bold text-slate-600 hover:bg-slate-900 hover:text-white transition border-t border-slate-100 uppercase tracking-widest">
                        Lihat Progress
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>