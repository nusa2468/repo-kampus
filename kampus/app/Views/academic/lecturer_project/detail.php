<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HEADER HERO -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <!-- Breadcrumb -->
            <a href="<?= base_url('lecturer/bimbingan') ?>" class="inline-flex items-center gap-2 text-slate-400 hover:text-white mb-6 transition group">
                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-campus-orange transition">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="text-sm font-bold">Kembali ke Daftar</span>
            </a>

            <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                <div>
                    <h1 class="text-2xl md:text-4xl font-black mb-2 leading-tight"><?= esc($project['title']) ?></h1>
                    <p class="text-slate-400 text-sm font-medium">Skripsi / Tugas Akhir • <?= esc($project['prodi_name']) ?></p>
                </div>
                
                <div class="text-right">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mb-1">Mahasiswa Bimbingan</p>
                    <p class="text-xl font-bold text-white"><?= esc($project['student_name']) ?></p>
                    <p class="text-xs text-campus-orange font-mono"><?= esc($project['nim']) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT -->
    <div class="container mx-auto px-6 -mt-12 relative z-20">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: Profile & Status Control -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Profile Card -->
                <div class="bg-white p-6 rounded-[2.5rem] shadow-lg border border-slate-200 text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-24 bg-slate-50 border-b border-slate-100"></div>
                    <div class="relative z-10">
                        <div class="w-24 h-24 rounded-full bg-white p-1 mx-auto mb-3 shadow-md">
                            <div class="w-full h-full rounded-full bg-slate-200 flex items-center justify-center overflow-hidden">
                                <?php if($project['photo']): ?>
                                    <img src="<?= base_url('uploads/students/'.$project['photo']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <span class="text-3xl font-bold text-slate-400"><?= substr($project['student_name'],0,1) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <h3 class="font-bold text-slate-800 text-lg"><?= esc($project['student_name']) ?></h3>
                        <p class="text-xs text-slate-500 mb-6">Angkatan <?= substr($project['nim'], 0, 4) ?></p>
                        
                        <div class="flex justify-center gap-3">
                            <?php if($project['email']): ?>
                                <a href="mailto:<?= $project['email'] ?>" class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Kirim Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            <?php endif; ?>
                            <?php if($project['phone']): ?>
                                <a href="https://wa.me/<?= $project['phone'] ?>" target="_blank" class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition shadow-sm" title="WhatsApp">
                                    <i class="fab fa-whatsapp text-lg"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Update Status Card -->
                <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-200">
                    <h4 class="font-bold text-slate-700 text-sm border-b border-slate-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fas fa-tasks text-campus-orange"></i> Update Status Progres
                    </h4>
                    
                    <form action="<?= base_url('lecturer/bimbingan/update_status/'.$project['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="space-y-4">
                            <div class="relative">
                                <select name="status" class="w-full pl-4 pr-10 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-bold text-slate-700 focus:ring-campus-orange focus:border-campus-orange appearance-none cursor-pointer">
                                    <option value="Pengajuan" <?= $project['status']=='Pengajuan'?'selected':'' ?>>Pengajuan Judul</option>
                                    <option value="Proses" <?= $project['status']=='Proses'?'selected':'' ?>>Proses Bimbingan</option>
                                    <option value="Seminar" <?= $project['status']=='Seminar'?'selected':'' ?>>Siap Seminar</option>
                                    <option value="Sidang" <?= $project['status']=='Sidang'?'selected':'' ?>>Siap Sidang</option>
                                    <option value="Lulus" <?= $project['status']=='Lulus'?'selected':'' ?>>Lulus</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-campus-orange transition shadow-lg transform active:scale-95">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: Riwayat Bimbingan (Logbook) -->
            <div class="lg:col-span-2">

                <!-- FITUR BARU: FORM ISI LEMBAR KONTROL (CATATAN DOSEN) -->
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-200 p-6 mb-8 relative overflow-hidden group hover:shadow-xl transition-shadow">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-campus-orange/10 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                    
                    <h3 class="font-bold text-slate-700 text-sm border-b border-slate-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fas fa-pen-fancy text-campus-orange"></i> Isi Lembar Kontrol Bimbingan
                    </h3>
                    
                    <form action="<?= base_url('lecturer/bimbingan/add_log_lecturer/'.$project['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tanggal</label>
                                <input type="date" name="date" value="<?= date('Y-m-d') ?>" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm font-bold text-slate-700 focus:ring-campus-orange focus:border-campus-orange" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Topik / Agenda</label>
                                <input type="text" name="topic" placeholder="Contoh: Revisi Bab 1 Latar Belakang" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm font-bold text-slate-700 focus:ring-campus-orange focus:border-campus-orange" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Detail Catatan / Arahan</label>
                            <textarea name="discussion" rows="3" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm text-slate-700 focus:ring-campus-orange focus:border-campus-orange" placeholder="Tuliskan catatan detail revisi atau arahan untuk mahasiswa..."></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-campus-orange transition shadow-lg flex items-center gap-2 transform active:scale-95">
                                <i class="fas fa-save"></i> Simpan Catatan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden min-h-[600px]">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-black text-slate-700 flex items-center gap-2">
                            <i class="fas fa-history text-slate-400"></i> Riwayat Bimbingan
                        </h3>
                        <span class="text-xs font-bold bg-white border border-slate-200 px-3 py-1 rounded-full text-slate-500 shadow-sm">
                            <?= count($logs) ?> Catatan
                        </span>
                    </div>

                    <div class="p-6 md:p-8">
                        <?php if(empty($logs)): ?>
                            <div class="text-center py-16">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200 border-2 border-dashed border-slate-100">
                                    <i class="fas fa-book-open text-2xl"></i>
                                </div>
                                <p class="text-slate-400 italic text-sm">Belum ada catatan bimbingan yang tercatat.</p>
                            </div>
                        <?php else: ?>
                            <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
                                <?php foreach($logs as $log): ?>
                                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                        
                                        <!-- Dot Indicator -->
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
                                        
                                        <!-- Content Card -->
                                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                                            <div class="flex justify-between items-start mb-2">
                                                <time class="text-xs font-black text-slate-400 uppercase tracking-wider"><?= date('d F Y', strtotime($log['date'])) ?></time>
                                                <?php if($log['status'] == 'Pending'): ?>
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-600 border border-orange-100">MENUNGGU</span>
                                                <?php elseif($log['status'] == 'Approved'): ?>
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">DISETUJUI</span>
                                                <?php else: ?>
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-50 text-red-600 border border-red-100">REVISI</span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <p class="text-slate-600 text-sm leading-relaxed mb-4 whitespace-pre-line"><?= esc($log['discussion']) ?></p>
                                            
                                            <?php if($log['file_path']): ?>
                                                <a href="<?= base_url('uploads/projects/'.$log['file_path']) ?>" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-100 transition mb-4">
                                                    <i class="fas fa-paperclip"></i> Lihat Lampiran
                                                </a>
                                            <?php endif; ?>

                                            <!-- Approval Actions (Only if Pending) -->
                                            <?php if($log['status'] == 'Pending'): ?>
                                                <div class="flex gap-2 pt-3 border-t border-slate-100">
                                                    <form action="<?= base_url('lecturer/bimbingan/approve_log/'.$log['id']) ?>" method="post" class="flex-1">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="status" value="Approved">
                                                        <button type="submit" class="w-full py-2 bg-emerald-500 text-white rounded-lg text-xs font-bold hover:bg-emerald-600 transition shadow-md shadow-emerald-500/20">
                                                            <i class="fas fa-check mr-1"></i> Setujui
                                                        </button>
                                                    </form>
                                                    <form action="<?= base_url('lecturer/bimbingan/approve_log/'.$log['id']) ?>" method="post" class="flex-1">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="status" value="Rejected">
                                                        <button type="submit" class="w-full py-2 bg-white border border-red-200 text-red-500 rounded-lg text-xs font-bold hover:bg-red-50 transition">
                                                            <i class="fas fa-times mr-1"></i> Revisi
                                                        </button>
                                                    </form>
                                                </div>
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