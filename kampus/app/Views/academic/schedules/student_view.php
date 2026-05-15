<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<?php
// SMART LOGIC: Menarik Nama Prodi dari Array Jadwal (jika ada isinya)
$prodiName = 'Katalog Program Studi';
if (!empty($schedules) && isset($schedules[0]['prodi_name'])) {
    $prodiName = $schedules[0]['prodi_level'] . ' - ' . $schedules[0]['prodi_name'];
}
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HEADER HERO -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-orange/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-orange uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-orange animate-pulse"></span>
                        Katalog Kelas Akademik
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black mb-2 tracking-tight">Jadwal Kuliah</h1>
                    <p class="text-slate-400 text-sm font-medium">
                        Daftar kelas yang dibuka untuk <span class="text-white font-bold"><?= $prodiName ?></span>
                    </p>
                </div>
                
                <?php if(isset($activeYear) && $activeYear): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg shrink-0">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Semester Aktif</div>
                    <div class="text-xl font-black text-white"><?= $activeYear['name'] ?></div>
                    <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Quick Stats -->
            <div class="mt-8 flex gap-4">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-4 shadow-sm hover:bg-white/10 transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400 shadow-inner">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Total Kelas Ditawarkan</p>
                        <p class="text-2xl font-black text-white"><?= count($schedules) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. SCHEDULE LIST GRID -->
    <div class="container mx-auto px-6 -mt-10 relative z-10">
        <?php if(empty($schedules)): ?>
            <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-xl border border-slate-200">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300 border-2 border-dashed border-slate-200">
                    <i class="fas fa-calendar-times text-4xl"></i>
                </div>
                <h3 class="font-black text-slate-700 text-2xl mb-2">Belum Ada Jadwal</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed">Jadwal kelas untuk program studi Anda belum diterbitkan oleh bagian akademik semester ini.</p>
                <a href="/dashboard" class="mt-6 inline-block px-6 py-3 bg-slate-900 text-white rounded-xl text-sm font-bold shadow-lg hover:bg-campus-orange transition-colors">Kembali ke Dashboard</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($schedules as $s): ?>
                
                <div class="bg-white rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-200 overflow-hidden hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                    
                    <!-- Card Banner -->
                    <?php 
                        // Warna dinamis berdasarkan ID
                        $colors = ['from-blue-600 to-indigo-700', 'from-emerald-600 to-teal-700', 'from-orange-500 to-red-600', 'from-purple-600 to-violet-700', 'from-pink-600 to-rose-700'];
                        $bgClass = $colors[$s['id'] % count($colors)];
                    ?>
                    <div class="bg-gradient-to-br <?= $bgClass ?> p-6 relative overflow-hidden shrink-0 h-36 flex flex-col justify-between">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                        
                        <div class="flex justify-between items-start relative z-10">
                            <span class="bg-white/20 text-white text-[10px] font-bold font-mono px-2.5 py-1 rounded backdrop-blur-sm border border-white/10 shadow-sm">
                                <?= $s['subject_code'] ?>
                            </span>
                            <span class="text-xs font-black text-white bg-black/20 px-2.5 py-1 rounded border border-white/10 shadow-sm backdrop-blur-sm">
                                <?= $s['sks'] ?> SKS
                            </span>
                        </div>
                        
                        <div class="relative z-10">
                            <h3 class="text-lg font-black text-white leading-tight line-clamp-2 drop-shadow-md" title="<?= esc($s['subject_name']) ?>">
                                <?= $s['subject_name'] ?>
                            </h3>
                            <div class="flex gap-2 mt-1">
                                <span class="text-white/80 text-[10px] font-bold uppercase tracking-wider drop-shadow-sm">Smt <?= $s['mk_semester'] ?? '-' ?></span>
                                <span class="text-white/80 text-[10px] font-bold">|</span>
                                <span class="text-white/80 text-[10px] font-bold uppercase tracking-wider drop-shadow-sm">Kelas <?= $s['class_name'] ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div class="space-y-5">
                            <!-- Dosen -->
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shadow-inner border border-blue-100 shrink-0">
                                    <?= substr($s['lecturer_name'] ?? 'T', 0, 1) ?>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Dosen Pengampu</p>
                                    <p class="font-bold text-slate-700 text-sm truncate" title="<?= esc($s['lecturer_name'] ?? 'TBA') ?>">
                                        <?= esc($s['lecturer_name'] ?? 'TBA (To Be Announced)') ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Waktu -->
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shadow-inner border border-emerald-100 shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Waktu Perkuliahan</p>
                                    <p class="font-bold text-slate-700 text-sm truncate">
                                        <?= esc($s['day']) ?>, <?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?> WIB
                                    </p>
                                </div>
                            </div>

                            <!-- Ruangan & Kuota -->
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg shadow-inner border border-purple-100 shrink-0">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="flex-1 min-w-0 flex justify-between items-center gap-2">
                                    <div class="min-w-0">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Ruang</p>
                                        <p class="font-bold text-slate-700 text-sm truncate">
                                            <?= esc($s['room_name'] ?? 'Online/TBA') ?>
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Kuota</p>
                                        <p class="font-mono text-sm font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200"><?= $s['quota'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Alert KRS (Informasi tambahan untuk mhs) -->
            <div class="mt-8 bg-blue-50 border border-blue-200 p-5 rounded-2xl flex items-start gap-4 shadow-sm">
                <i class="fas fa-info-circle text-blue-500 text-xl mt-0.5"></i>
                <div>
                    <h4 class="font-bold text-blue-800 text-sm">Informasi Pengambilan Kelas</h4>
                    <p class="text-xs text-blue-600 mt-1 leading-relaxed">
                        Ini adalah daftar keseluruhan kelas yang ditawarkan untuk program studi Anda. Untuk secara resmi bergabung ke dalam kelas dan mendapatkan akses E-Learning, Anda harus melakukan pengajuan mata kuliah di menu <strong>KRS Online</strong>.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>