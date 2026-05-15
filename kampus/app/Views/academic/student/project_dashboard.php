<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO HEADER -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10 text-white">
            <div class="flex justify-between items-end">
                <div>
                    <span class="text-campus-orange font-bold text-xs uppercase tracking-widest bg-white/10 px-3 py-1 rounded-lg border border-white/10">Portal Mahasiswa</span>
                    <h1 class="text-3xl md:text-4xl font-black mt-3 mb-1">Tugas Akhir & PKL</h1>
                    <p class="text-slate-400 text-sm">Monitoring progres penyelesaian studi akhir.</p>
                </div>
                <!-- Tombol Ajukan Baru (Hanya jika belum ada project) -->
                <?php if(!$project): ?>
                    <div class="flex gap-3">
                        <a href="/academic/student/project/apply?type=PKL" class="px-5 py-3 bg-white/10 border border-white/20 text-white rounded-xl font-bold text-xs hover:bg-white/20 transition flex items-center gap-2">
                            <i class="fas fa-briefcase"></i> PKL
                        </a>
                        <a href="/academic/student/project/apply?type=Skripsi" class="px-6 py-3 bg-white text-slate-900 rounded-xl font-bold text-sm hover:bg-campus-orange hover:text-white transition shadow-lg flex items-center gap-2">
                            <i class="fas fa-plus-circle"></i> Ajukan Skripsi
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT AREA -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <?php if(!$project): ?>
            <!-- EMPTY STATE -->
            <div class="bg-white rounded-[2.5rem] p-12 text-center shadow-xl border border-slate-200">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300 text-4xl border-2 border-dashed border-slate-200">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800">Belum Ada Pengajuan</h3>
                <p class="text-slate-500 mt-2 text-sm max-w-md mx-auto">Silakan ajukan judul Skripsi, Tesis, atau PKL Anda melalui tombol di atas untuk memulai proses bimbingan.</p>
            </div>
        <?php else: ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- LEFT COLUMN: Status & Form Logbook -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Status Card -->
                    <div class="bg-white rounded-[2rem] p-6 shadow-xl border border-slate-200">
                        <div class="flex justify-between items-start mb-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status Saat Ini</p>
                            <?php if($project['status'] == 'Pengajuan'): ?>
                                <a href="/academic/student/project/edit/<?= $project['id'] ?>" class="text-blue-600 hover:underline text-[10px] font-bold"><i class="fas fa-edit"></i> Edit</a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl font-bold text-white shadow-lg
                                <?= $project['status'] == 'Lulus' ? 'bg-emerald-500' : ($project['status'] == 'Bimbingan' ? 'bg-blue-600' : 'bg-orange-500') ?>">
                                <i class="fas <?= $project['status'] == 'Lulus' ? 'fa-check' : ($project['status'] == 'Bimbingan' ? 'fa-user-graduate' : 'fa-spinner') ?>"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-800"><?= $project['status'] ?></h3>
                                <p class="text-[10px] text-slate-500 font-mono">Sejak <?= date('d M Y', strtotime($project['created_at'])) ?></p>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 space-y-3">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Judul Penelitian</p>
                                <p class="text-sm font-bold text-slate-800 leading-snug">"<?= $project['title'] ?>"</p>
                            </div>
                            <?php if($project['company_name']): ?>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Lokasi PKL</p>
                                <p class="text-sm font-bold text-slate-700"><?= $project['company_name'] ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="pt-3 border-t border-slate-200">
                                <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Dosen Pembimbing</p>
                                <?php if($project['advisor1_name']): ?>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="w-4 h-4 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-[9px] font-bold">1</span>
                                        <p class="text-xs font-bold text-slate-700"><?= $project['a1_pre'] ?> <?= $project['advisor1_name'] ?> <?= $project['a1_suf'] ?></p>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-orange-500 italic">Menunggu penetapan Kaprodi...</span>
                                <?php endif; ?>

                                <?php if($project['advisor2_name']): ?>
                                    <div class="flex items-center gap-2">
                                        <span class="w-4 h-4 bg-slate-200 text-slate-600 rounded-full flex items-center justify-center text-[9px] font-bold">2</span>
                                        <p class="text-xs font-bold text-slate-600"><?= $project['a2_pre'] ?> <?= $project['advisor2_name'] ?> <?= $project['a2_suf'] ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Logbook (Muncul jika status Bimbingan) -->
                    <?php if($project['status'] == 'Bimbingan'): ?>
                    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2rem] p-6 shadow-xl text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                        
                        <h3 class="font-black text-sm uppercase tracking-widest mb-4 flex items-center gap-2 relative z-10">
                            <i class="fas fa-pen-nib"></i> Isi Logbook Harian
                        </h3>
                        
                        <form action="/academic/student/project/log" method="post" enctype="multipart/form-data" class="space-y-4 relative z-10">
                            <?= csrf_field() ?>
                            <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
                            
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-[9px] font-bold uppercase opacity-70 mb-1 block">Tanggal</label>
                                    <input type="date" name="date" class="w-full px-3 py-2 rounded-xl bg-white/20 border-none text-white text-xs font-bold focus:ring-2 focus:ring-white placeholder-white/50" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div>
                                    <label class="text-[9px] font-bold uppercase opacity-70 mb-1 block">Upload Draft</label>
                                    <input type="file" name="file_draft" class="w-full text-[9px] text-white/80 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[9px] file:bg-white file:text-blue-600 file:font-bold hover:file:bg-blue-50">
                                </div>
                            </div>
                            <div>
                                <label class="text-[9px] font-bold uppercase opacity-70 mb-1 block">Materi Diskusi / Progress</label>
                                <textarea name="discussion" rows="3" class="w-full px-3 py-2 rounded-xl bg-white/20 border-none text-white text-sm focus:ring-2 focus:ring-white placeholder-white/40" placeholder="Jelaskan perkembangan..." required></textarea>
                            </div>
                            
                            <button type="submit" class="w-full py-3 bg-white text-blue-700 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-orange-400 hover:text-white transition shadow-lg flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i> Kirim Laporan
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- RIGHT COLUMN: Timeline Logbook -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden min-h-[500px]">
                        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                            <h3 class="font-black text-slate-800 flex items-center gap-2">
                                <i class="fas fa-history text-campus-orange"></i> Riwayat Bimbingan
                            </h3>
                            <span class="text-[10px] font-bold bg-white border border-slate-200 px-3 py-1 rounded-full text-slate-500">
                                Total: <?= count($logs) ?>
                            </span>
                        </div>
                        
                        <div class="p-8">
                            <?php if(empty($logs)): ?>
                                <div class="flex flex-col items-center justify-center py-12 opacity-50">
                                    <i class="fas fa-clipboard-list text-4xl mb-2 text-slate-300"></i>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Belum ada catatan</p>
                                </div>
                            <?php else: ?>
                                <div class="relative border-l-2 border-slate-200 ml-3 space-y-8 pb-4">
                                    <?php foreach($logs as $log): ?>
                                    <div class="relative pl-8 group">
                                        <!-- Dot Indicator -->
                                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full border-4 border-white shadow-sm transition-colors <?= $log['status'] == 'Approved' ? 'bg-emerald-500' : 'bg-orange-400' ?>"></div>
                                        
                                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all hover:border-campus-orange/30">
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                    <?= date('d F Y', strtotime($log['date'])) ?>
                                                </span>
                                                <?php if($log['status'] == 'Approved'): ?>
                                                    <span class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded text-[9px] font-black uppercase border border-emerald-100 flex items-center gap-1">
                                                        <i class="fas fa-check-circle"></i> ACC
                                                    </span>
                                                <?php else: ?>
                                                    <span class="bg-orange-50 text-orange-700 px-2 py-0.5 rounded text-[9px] font-black uppercase border border-orange-100 flex items-center gap-1">
                                                        <i class="fas fa-clock"></i> Pending
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <p class="text-sm text-slate-700 leading-relaxed mb-3"><?= nl2br($log['discussion']) ?></p>
                                            
                                            <?php if($log['file_path']): ?>
                                                <a href="/uploads/academic/drafts/<?= $log['file_path'] ?>" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold hover:bg-slate-800 hover:text-white transition border border-slate-200">
                                                    <i class="fas fa-file-download"></i> Unduh Lampiran
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>