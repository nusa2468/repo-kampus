<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header Hero -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black mb-1">Tugas Akhir & Skripsi</h1>
                <p class="text-slate-400 text-sm">Manajemen penyelesaian studi akhir.</p>
            </div>
            
            <?php if($project): ?>
            <div class="bg-white/10 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10 text-right">
                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mb-1">Status Saat Ini</p>
                <?php 
                    $statusColor = match($project['status']) {
                        'Lulus' => 'text-emerald-400',
                        'Sidang', 'Seminar' => 'text-blue-400',
                        'Proses' => 'text-campus-orange',
                        'Revisi' => 'text-red-400',
                        default => 'text-slate-300'
                    };
                ?>
                <p class="text-2xl font-black <?= $statusColor ?>"><?= strtoupper($project['status']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. Content Container -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">

        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(!$project): ?>
            <!-- CASE 1: BELUM ADA JUDUL (FORM PENGAJUAN) -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden max-w-2xl mx-auto">
                <div class="p-8 md:p-10">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-500 text-3xl">
                            <i class="fas fa-pen-nib"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-800">Ajukan Judul</h2>
                        <p class="text-slate-500 text-sm mt-2">Silakan ajukan judul proposal Skripsi atau PKL Anda.</p>
                    </div>

                    <form action="<?= base_url('student/project/create') ?>" method="post" class="space-y-6">
                        <?= csrf_field() ?>
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Pengajuan</label>
                            <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-campus-orange font-bold text-slate-600">
                                <option value="Skripsi">Skripsi (S1)</option>
                                <option value="Tugas Akhir">Tugas Akhir (D3)</option>
                                <option value="PKL">Praktek Kerja Lapangan (PKL)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Judul Penelitian</label>
                            <input type="text" name="title" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-campus-orange placeholder-slate-400 font-medium" placeholder="Contoh: Analisis Pengaruh...">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat / Rumusan Masalah</label>
                            <textarea name="description" rows="4" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-campus-orange placeholder-slate-400"></textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-campus-orange transition shadow-lg transform active:scale-95">
                            Kirim Pengajuan
                        </button>
                    </form>
                </div>
            </div>

        <?php else: ?>
            <!-- CASE 2: SUDAH ADA JUDUL (DASHBOARD) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Info Project -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-200">
                        <div class="flex items-center gap-2 mb-4 text-slate-400 text-xs font-bold uppercase tracking-widest border-b border-slate-100 pb-2">
                            <i class="fas fa-file-alt"></i> Detail Penelitian
                        </div>
                        
                        <h3 class="font-bold text-slate-800 text-lg leading-snug mb-3"><?= esc($project['title']) ?></h3>
                        
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 mb-4">
                            <!-- PERBAIKAN: Cek apakah description ada -->
                            <p class="text-xs text-slate-500 leading-relaxed">
                                <?= !empty($project['description']) ? nl2br(esc($project['description'])) : 'Tidak ada deskripsi.' ?>
                            </p>
                        </div>

                        <!-- Pembimbing -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold border border-indigo-100">
                                    P1
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-bold">Pembimbing 1</p>
                                    <p class="text-xs font-bold text-slate-700">
                                        <?= $project['advisor1_name'] ? $project['adv1_pre'].' '.$project['advisor1_name'].$project['adv1_suf'] : '<span class="text-slate-400 italic">Menunggu Penetapan</span>' ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold border border-blue-100">
                                    P2
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-bold">Pembimbing 2</p>
                                    <p class="text-xs font-bold text-slate-700">
                                        <?= $project['advisor2_name'] ? $project['adv2_pre'].' '.$project['advisor2_name'].$project['adv2_suf'] : '<span class="text-slate-400 italic">Menunggu Penetapan</span>' ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <?php if(in_array($project['status'], ['Pengajuan', 'Revisi'])): ?>
                            <button onclick="document.getElementById('modalEdit').classList.remove('hidden')" class="w-full mt-6 py-3 border-2 border-slate-100 text-slate-500 rounded-xl font-bold text-xs uppercase tracking-widest hover:border-campus-orange hover:text-campus-orange transition">
                                Edit Judul
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Logbook & Bimbingan -->
                <div class="lg:col-span-2">
                    
                    <!-- Form Tambah Log -->
                    <?php if($project['advisor_1_id'] || $project['advisor_2_id']): ?>
                    <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-200 mb-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-campus-orange/5 rounded-full blur-2xl -mr-10 -mt-10"></div>
                        
                        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-plus-circle text-campus-orange"></i> Catat Bimbingan Baru
                        </h3>
                        
                        <form action="<?= base_url('student/project/log') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                <div>
                                    <input type="date" name="date" value="<?= date('Y-m-d') ?>" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-campus-orange font-bold text-slate-600" required>
                                </div>
                                <div class="md:col-span-2">
                                    <input type="file" name="attachment" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-600 hover:file:bg-slate-200">
                                </div>
                            </div>
                            <textarea name="discussion" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange placeholder-slate-400 mb-3" placeholder="Apa yang dibahas? Apa revisinya?" required></textarea>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="px-6 py-2 bg-slate-900 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-campus-orange transition shadow-lg">
                                    Simpan Log
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php else: ?>
                        <div class="bg-orange-50 border-l-4 border-orange-400 p-4 rounded-r-xl text-orange-700 text-sm font-bold mb-8">
                            <i class="fas fa-info-circle mr-2"></i> Menunggu penetapan Dosen Pembimbing untuk memulai bimbingan.
                        </div>
                    <?php endif; ?>

                    <!-- Timeline Logbook -->
                    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden min-h-[400px]">
                        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-black text-slate-700 uppercase tracking-tight text-sm">Riwayat Bimbingan</h3>
                        </div>
                        
                        <div class="p-6">
                            <?php if(empty($logs)): ?>
                                <div class="text-center py-12 text-slate-400 italic text-sm">Belum ada catatan bimbingan.</div>
                            <?php else: ?>
                                <div class="space-y-6 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
                                    <?php foreach($logs as $log): ?>
                                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                        <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-slate-50 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 
                                            <?= $log['status'] == 'Approved' ? 'bg-emerald-500' : ($log['status'] == 'Rejected' ? 'bg-red-500' : 'bg-orange-500 animate-pulse') ?>">
                                            <?php if($log['status'] == 'Approved'): ?>
                                                <i class="fas fa-check text-white text-xs"></i>
                                            <?php elseif($log['status'] == 'Rejected'): ?>
                                                <i class="fas fa-times text-white text-xs"></i>
                                            <?php else: ?>
                                                <i class="fas fa-clock text-white text-xs"></i>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                                            <div class="flex justify-between items-start mb-1">
                                                <time class="text-[10px] font-black text-slate-400 uppercase tracking-wider"><?= date('d F Y', strtotime($log['date'])) ?></time>
                                                <span class="text-[9px] font-bold px-2 py-0.5 rounded border 
                                                    <?= $log['status'] == 'Approved' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : ($log['status'] == 'Rejected' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-orange-50 text-orange-600 border-orange-100') ?>">
                                                    <?= strtoupper($log['status']) ?>
                                                </span>
                                            </div>
                                            <div class="text-slate-600 text-sm leading-relaxed whitespace-pre-line"><?= esc($log['discussion']) ?></div>
                                            
                                            <?php if($log['file_path']): ?>
                                                <a href="<?= base_url('uploads/projects/'.$log['file_path']) ?>" target="_blank" class="mt-3 inline-flex items-center gap-1 text-[10px] font-bold text-blue-500 hover:underline">
                                                    <i class="fas fa-paperclip"></i> Lampiran File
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

            <!-- Modal Edit -->
            <div id="modalEdit" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in-up">
                    <form action="<?= base_url('student/project/update/'.$project['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="current_status" value="<?= $project['status'] ?>">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                            <h3 class="font-bold text-slate-800">Edit Judul</h3>
                            <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="p-6 space-y-4">
                            <div><label class="block text-sm font-bold text-slate-700 mb-1">Judul</label><input type="text" name="title" value="<?= esc($project['title']) ?>" required class="w-full rounded-xl border-slate-300"></div>
                            <div><label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-xl border-slate-300"><?= esc($project['description'] ?? '') ?></textarea></div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-campus-orange">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
<?= $this->endSection(); ?>