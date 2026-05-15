<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">

    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-green/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Navigasi -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <nav class="flex items-center text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                    <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i></a>
                    <span class="mx-2 opacity-30">/</span>
                    <a href="/academic/final-project" class="hover:text-white transition">Tugas Akhir</a>
                    <span class="mx-2 opacity-30">/</span>
                    <span class="text-campus-orange">Logbook</span>
                </nav>
                <a href="/academic/final-project" class="px-4 py-2 rounded-xl bg-white/10 border border-white/10 text-white font-bold text-xs hover:bg-white/20 transition flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Profile & Judul -->
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <div class="relative flex-shrink-0">
                    <div class="w-24 h-24 rounded-2xl bg-white p-1 shadow-lg rotate-3 overflow-hidden">
                        <?php if(!empty($project['student_photo'])): ?>
                            <img src="/uploads/students/<?= $project['student_photo'] ?>" class="w-full h-full object-cover rounded-xl">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($project['student_name']) ?>&background=random" class="w-full h-full object-cover rounded-xl">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex-1 text-white">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-campus-green text-white px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border border-green-400">
                            <?= $project['type'] ?>
                        </span>
                        <span class="text-xs font-mono text-slate-300"><?= $project['nim'] ?></span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-black leading-snug mb-4">
                        "<?= $project['title'] ?>"
                    </h1>
                    <div class="flex flex-wrap gap-6 text-xs text-slate-300">
                        <div>
                            <span class="block text-[9px] uppercase font-bold text-slate-500 mb-0.5">Mahasiswa</span>
                            <span class="font-bold text-white"><?= $project['student_name'] ?></span>
                        </div>
                        <div>
                            <span class="block text-[9px] uppercase font-bold text-slate-500 mb-0.5">Pembimbing 1</span>
                            <span class="font-bold text-white"><?= $project['a1_pre'] ?> <?= $project['advisor1_name'] ?><?= $project['a1_suf'] ?></span>
                        </div>
                        <div>
                            <span class="block text-[9px] uppercase font-bold text-slate-500 mb-0.5">Pembimbing 2</span>
                            <span class="font-bold text-white"><?= $project['advisor2_name'] ? ($project['a2_pre'].' '.$project['advisor2_name'].$project['a2_suf']) : '-' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT AREA -->
    <div class="container mx-auto px-6 -mt-20 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT: Form Input Log (Sticky) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6 sticky top-24">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-campus-orange flex items-center justify-center text-lg">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-sm uppercase tracking-wide">Catat Bimbingan</h3>
                            <p class="text-[10px] text-slate-400">Upload draft & isi progres.</p>
                        </div>
                    </div>

                    <!-- UPDATE: Tambahkan enctype -->
                    <form action="/academic/final-project/add_log/<?= $project['id'] ?>" method="post" enctype="multipart/form-data" class="space-y-4">
                        <?= csrf_field() ?>
                        
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal Bimbingan</label>
                            <input type="date" name="date" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-700" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Materi Diskusi</label>
                            <textarea name="discussion" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0" placeholder="Tuliskan poin-poin revisi..." required></textarea>
                        </div>

                        <!-- INPUT FILE DRAFT -->
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <label class="block text-[10px] font-bold text-blue-500 uppercase mb-2"><i class="fas fa-paperclip mr-1"></i> Upload Draft (PDF/Doc)</label>
                            <input type="file" name="file_draft" class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:bg-white file:text-blue-600 hover:file:bg-blue-100 cursor-pointer">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Progres</label>
                            <select name="status" class="w-full px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold">
                                <option value="Pending">Perlu Revisi (Pending)</option>
                                <option value="Approved">Disetujui (ACC)</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-emerald-600 transition shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan Log
                        </button>
                    </form>
                </div>
            </div>

            <!-- RIGHT: Timeline Logbook -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                    <div class="p-6 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-black text-slate-700 text-sm uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-history text-slate-400"></i> Riwayat Konsultasi
                        </h3>
                        <span class="bg-white px-3 py-1 rounded-full text-[10px] font-bold text-slate-500 border border-slate-200 shadow-sm">
                            Total: <?= count($logs) ?> Pertemuan
                        </span>
                    </div>

                    <div class="p-8">
                        <?php if(empty($logs)): ?>
                            <div class="text-center py-10">
                                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                    <i class="fas fa-book-open text-2xl"></i>
                                </div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Belum ada catatan bimbingan.</p>
                            </div>
                        <?php else: ?>
                            <div class="relative border-l-2 border-slate-200 ml-3 space-y-8">
                                <?php foreach($logs as $log): ?>
                                <div class="relative pl-8 group">
                                    <!-- Timeline Dot -->
                                    <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full border-4 border-white shadow-sm transition-colors 
                                        <?= $log['status'] == 'Approved' ? 'bg-emerald-500' : 'bg-orange-400' ?>">
                                    </div>
                                    
                                    <!-- Card -->
                                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all group-hover:border-slate-300">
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
                                                    <i class="fas fa-clock"></i> Revisi
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="prose prose-sm max-w-none text-slate-600 text-sm leading-relaxed mb-3">
                                            <?= nl2br($log['discussion']) ?>
                                        </div>

                                        <!-- LINK DOWNLOAD DRAFT -->
                                        <?php if(!empty($log['file_path'])): ?>
                                            <a href="/uploads/academic/drafts/<?= $log['file_path'] ?>" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 text-xs font-bold hover:bg-blue-100 transition border border-blue-100">
                                                <i class="fas fa-file-download"></i> Unduh Draft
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
    </div>
</div>
<?= $this->endSection(); ?>