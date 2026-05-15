<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">

    <!-- 1. HERO SECTION (Solid Dark Style - Vision 2035 Standard) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Breadcrumb Navigation -->
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1">
                    <i class="fas fa-home"></i> Home
                </a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/learning/rps" class="hover:text-white transition">RPS</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange">Detail Rencana</span>
            </nav>

            <div class="max-w-4xl">
                <!-- Badge Identifier -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                    Rencana Pembelajaran Semester (RPS)
                </div>

                <!-- Title (Nama MK) -->
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4 drop-shadow-md">
                    <?= esc($rps['mk_name']) ?>
                </h1>
                
                <!-- Metadata Row (SINKRON: T-P-L & Kelompok MK) -->
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-300 mt-6">
                    <div class="flex items-center gap-2 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-white/10 shadow-inner">
                        <i class="fas fa-barcode text-campus-orange"></i>
                        <span class="font-mono font-bold text-white tracking-wide"><?= esc($rps['mk_code']) ?></span>
                    </div>
                    
                    <div class="flex items-center gap-2 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-white/10 shadow-inner">
                        <i class="fas fa-layer-group text-campus-green"></i>
                        <span class="font-black text-white"><?= $rps['sks'] ?> SKS</span>
                        <span class="text-[10px] font-bold text-slate-400 font-mono tracking-wider ml-1">
                            (<?= $rps['credits_theory'] ?? 0 ?>T-<?= $rps['credits_practicum'] ?? 0 ?>P-<?= $rps['credits_field'] ?? 0 ?>L)
                        </span>
                    </div>
                    
                    <div class="flex items-center gap-2 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-white/10 shadow-inner">
                        <i class="fas fa-calendar-alt text-blue-400"></i>
                        <span class="font-bold text-white">Smt <?= $rps['semester'] ?></span>
                    </div>
                    
                    <?php if(!empty($rps['subject_group'])): ?>
                    <div class="flex items-center gap-2 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-white/10 shadow-inner">
                        <i class="fas fa-tags text-purple-400"></i>
                        <span class="font-bold text-white uppercase text-[10px] tracking-wider"><?= esc($rps['subject_group']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-10 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- LEFT COLUMN: Main Details & Timeline -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Info Card (Deskripsi & CPL) -->
                <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <div class="mb-8">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="fas fa-info-circle text-blue-500"></i> Deskripsi Mata Kuliah
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-sm bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <?= nl2br(esc($rps['course_description'])) ?>
                        </p>
                    </div>
                    
                    <div class="pt-6 border-t border-slate-100">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-bullseye text-campus-green"></i> Capaian Pembelajaran (CPL & CPMK)
                        </h3>
                        <div class="bg-emerald-50/50 rounded-2xl p-5 border border-emerald-100 text-sm text-slate-700 leading-relaxed space-y-4">
                            <?php if(!empty($rps['cpl_prodi'])): ?>
                                <div class="pb-4 border-b border-emerald-100/50">
                                    <strong class="text-[10px] font-black uppercase tracking-widest text-emerald-600 block mb-1">CPL Program Studi:</strong>
                                    <?= nl2br(esc($rps['cpl_prodi'])) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <strong class="text-[10px] font-black uppercase tracking-widest text-campus-orange block mb-1">Capaian Pembelajaran Mata Kuliah (CPMK):</strong>
                                <?= nl2br(esc($rps['cpmk'])) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline Pertemuan -->
                <div class="relative bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-lg font-black text-slate-800 mb-8 flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 text-campus-orange flex items-center justify-center shadow-inner">
                            <i class="fas fa-stream"></i>
                        </div>
                        Rencana Kegiatan Mingguan
                    </h3>
                    
                    <!-- Vertical Line -->
                    <div class="absolute left-12 top-[120px] bottom-10 w-0.5 bg-slate-100"></div>

                    <div class="space-y-6">
                        <?php foreach($details as $d): ?>
                        <div class="relative pl-14 group">
                            <!-- Dot Marker -->
                            <div class="absolute left-[7px] top-4 w-4 h-4 rounded-full border-4 border-white bg-slate-300 group-hover:bg-campus-orange transition-colors shadow-sm z-10"></div>
                            
                            <div class="bg-slate-50/50 rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md hover:border-campus-orange/30 hover:bg-white transition-all">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-3 gap-2">
                                    <span class="inline-flex text-[10px] font-black uppercase tracking-widest text-campus-green bg-green-100 px-3 py-1.5 rounded-lg border border-green-200 shadow-sm">
                                        Minggu Ke-<?= $d['week_number'] ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm">
                                        <i class="fas fa-clock text-slate-400"></i> <?= esc($d['time_allocation']) ?>
                                    </span>
                                </div>
                                
                                <h4 class="text-base font-black text-slate-800 mb-2 leading-tight"><?= esc($d['ability_final']) ?></h4>
                                <p class="text-sm text-slate-600 mb-4 leading-relaxed bg-white p-4 rounded-xl border border-slate-100">
                                    <?= nl2br(esc($d['learning_materials'])) ?>
                                </p>

                                <div class="flex flex-wrap gap-2 pt-4 border-t border-slate-200/60 items-center justify-between">
                                    <div class="flex flex-wrap gap-2">
                                        <!-- Metode -->
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold border border-slate-200">
                                            <i class="fas fa-chalkboard-teacher text-slate-400"></i> <?= esc($d['methods']) ?>
                                        </span>
                                        
                                        <!-- SINKRONISASI: Penanda Tugas Otomatis di Timeline -->
                                        <?php if(!empty($d['task_description'])): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-bold border border-indigo-100 shadow-sm">
                                            <i class="fas fa-edit"></i> Evaluasi/Tugas
                                        </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex flex-wrap gap-2 mt-2 sm:mt-0">
                                        <!-- Attachments -->
                                        <?php if($d['attachment_file']): ?>
                                        <a href="<?= base_url('uploads/materials/'.$d['attachment_file']) ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 text-white text-[10px] font-bold hover:bg-blue-700 shadow-md transition-colors">
                                            <i class="fas fa-file-pdf"></i> Modul / Materi
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if($d['attachment_link']): ?>
                                        <a href="<?= esc($d['attachment_link']) ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-100 text-[10px] font-bold hover:bg-red-100 hover:border-red-200 transition-colors shadow-sm">
                                            <i class="fab fa-youtube"></i> Tautan Video
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Sidebar Info & Actions -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Admin Actions Card -->
                <div class="bg-white rounded-[2rem] p-6 shadow-xl shadow-slate-200/50 border border-slate-100 sticky top-24">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 text-center border-b border-slate-100 pb-3">Manajemen Dokumen</h3>
                    
                    <div class="space-y-3">
                        <a href="/learning/rps/edit/<?= $rps['id'] ?>" class="block w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold text-sm text-center shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 transition-all transform hover:-translate-y-0.5">
                            <i class="fas fa-edit mr-2"></i> Edit RPS
                        </a>
                        
                        <a href="/learning/rps/delete/<?= $rps['id'] ?>" onclick="return confirm('Hapus RPS ini secara permanen? Seluruh Bank Soal yang terkait juga akan dihapus.')" class="block w-full py-3.5 rounded-xl bg-white border border-red-200 text-red-500 font-bold text-sm text-center hover:bg-red-50 hover:border-red-300 transition-colors shadow-sm">
                            <i class="fas fa-trash-alt mr-2"></i> Hapus RPS
                        </a>

                        <a href="/learning/rps" class="block w-full py-3.5 rounded-xl bg-slate-50 text-slate-500 font-bold text-sm text-center hover:bg-slate-100 hover:text-slate-700 transition-colors border border-slate-200 mt-4">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                        </a>
                    </div>

                    <!-- Metadata List -->
                    <div class="mt-8 pt-6 border-t border-slate-100 space-y-5">
                        <div>
                            <span class="block text-[9px] uppercase tracking-widest text-slate-400 font-bold mb-1">Dosen Pengembang</span>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-xs border border-slate-200">
                                    <?= substr($rps['dosen_name'], 0, 1) ?>
                                </div>
                                <span class="text-slate-700 font-bold text-sm leading-tight"><?= esc($rps['dosen_name']) ?></span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Masa Berlaku</span>
                            <span class="font-mono font-bold text-slate-600 bg-slate-100 border border-slate-200 px-2 py-1 rounded text-xs shadow-sm"><?= esc($rps['semester_applied']) ?></span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Status RPS</span>
                            <span class="text-emerald-600 font-black text-[10px] uppercase tracking-wider bg-emerald-50 px-2.5 py-1.5 rounded-lg border border-emerald-200 shadow-sm flex items-center gap-1.5">
                                <i class="fas fa-check-circle"></i> <?= esc($rps['status']) ?>
                            </span>
                        </div>

                        <?php if(!empty($rps['mk_cpl'])): ?>
                        <div class="pt-4 border-t border-slate-100">
                            <span class="block text-[9px] uppercase tracking-widest text-slate-400 font-bold mb-2">Pemetaan CPL Master</span>
                            <span class="inline-block bg-blue-50 text-blue-600 text-[10px] font-bold px-2.5 py-1 rounded border border-blue-100">
                                <?= esc($rps['mk_cpl']) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- References Card -->
                <div class="bg-orange-50/50 rounded-[2rem] p-6 border border-orange-100 shadow-sm relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-20 h-20 bg-orange-100 rounded-bl-[3rem] flex justify-center pt-3 pl-3 text-orange-300">
                        <i class="fas fa-book text-3xl"></i>
                    </div>
                    <h3 class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-4 flex items-center gap-2 relative z-10">
                        Daftar Pustaka Utama
                    </h3>
                    <div class="text-xs text-slate-600 leading-relaxed font-serif italic relative z-10">
                        <?= nl2br(esc($rps['references'] ?? 'Tidak ada referensi tercatat.')) ?>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>