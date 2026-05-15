<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header Hero -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h1 class="text-3xl font-black mb-1">Jadwal Mengajar</h1>
                    <p class="text-slate-400 text-sm">
                        <?= $lecturer['name_prefix'] ?> <?= $lecturer['name'] ?> <?= $lecturer['name_suffix'] ?>
                    </p>
                </div>
                
                <?php if(isset($activeYear)): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Semester Aktif</div>
                    <div class="text-xl font-black text-white"><?= $activeYear['name'] ?></div>
                    <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Quick Stats -->
            <div class="mt-8 flex gap-4">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Total Kelas</p>
                        <p class="text-lg font-black text-white"><?= count($schedules) ?></p>
                    </div>
                </div>
                
                <?php 
                    $totalSks = 0;
                    foreach($schedules as $s) $totalSks += $s['sks'];
                ?>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center text-campus-orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Beban SKS</p>
                        <p class="text-lg font-black text-white"><?= $totalSks ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule List -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <?php if(empty($schedules)): ?>
            <div class="bg-white rounded-[2.5rem] p-12 text-center shadow-xl border border-slate-200">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 border-2 border-dashed border-slate-200">
                    <i class="fas fa-calendar-times text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-700">Belum Ada Jadwal</h3>
                <p class="text-sm text-slate-500">Anda tidak memiliki jadwal mengajar pada semester ini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($schedules as $s): ?>
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-200 overflow-hidden hover:-translate-y-1 transition-all duration-300 group">
                    <!-- Card Banner -->
                    <div class="bg-slate-900 p-5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 rounded-full blur-xl -mr-10 -mt-10"></div>
                        
                        <div class="flex justify-between items-start mb-3">
                            <span class="bg-white/10 text-white text-[10px] font-mono px-2 py-1 rounded backdrop-blur-sm border border-white/10">
                                <?= $s['subject_code'] ?>
                            </span>
                            <span class="text-xs font-bold text-campus-orange bg-orange-500/10 px-2 py-1 rounded border border-orange-500/20">
                                <?= $s['sks'] ?> SKS
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-black text-white leading-tight mb-1 group-hover:text-campus-orange transition-colors">
                            <?= $s['subject_name'] ?>
                        </h3>
                        <p class="text-slate-400 text-xs font-medium">Kelas <?= $s['class_name'] ?></p>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shadow-sm border border-blue-100">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Waktu</p>
                                <p class="font-bold text-slate-700">
                                    <?= $s['day'] ?>, <?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg shadow-sm border border-purple-100">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Ruangan</p>
                                <p class="font-bold text-slate-700">
                                    <?= $s['room_name'] ?? 'Online' ?> <span class="text-xs font-normal text-slate-400">(<?= $s['room_code'] ?? '-' ?>)</span>
                                </p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <a href="<?= base_url('elearning/class/' . $s['id']) ?>" class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-campus-orange transition shadow-md">
                                <i class="fas fa-laptop-code"></i> E-Learning
                            </a>
                            <a href="<?= base_url('academic/grading/input/' . $s['id']) ?>" class="flex items-center justify-center gap-2 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 transition">
                                <i class="fas fa-marker"></i> Input Nilai
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>