<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    
    <!-- Header Hero -->
    <div class="bg-slate-900 pt-10 pb-28 rounded-b-[3rem] shadow-xl border-b-8 border-campus-green text-center relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -ml-16 -mt-16 pointer-events-none"></div>
        <div class="relative z-10 container mx-auto px-6">
            <h1 class="text-3xl font-black text-white mb-2 tracking-tight">Status Kelulusan</h1>
            <p class="text-slate-400 text-sm">Pengecekan Syarat Yudisium - <?= $student['name'] ?></p>
            
            <?php if(isset($isAdmin) && $isAdmin): ?>
                <div class="mt-6">
                    <a href="<?= base_url('academic/graduation') ?>" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold transition backdrop-blur-md border border-white/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Daftar
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-16 relative z-10">
        
        <?php if($graduation): ?>
            <!-- JIKA SUDAH LULUS -->
            <div class="bg-white rounded-[2rem] p-8 shadow-2xl border border-emerald-200 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-emerald-400 to-green-600"></div>
                
                <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-600 shadow-lg">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                
                <h2 class="text-2xl font-black text-slate-800 mb-2">SELAMAT! TELAH LULUS</h2>
                <p class="text-slate-500 mb-8">SK Yudisium telah diterbitkan.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal Yudisium</div>
                        <div class="text-lg font-black text-slate-800 mt-1"><?= date('d F Y', strtotime($graduation['yudisium_date'])) ?></div>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">IPK Akhir</div>
                        <div class="text-lg font-black text-campus-green mt-1"><?= $graduation['gpa'] ?></div>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Predikat</div>
                        <div class="text-lg font-black text-campus-orange mt-1"><?= $graduation['predicate'] ?></div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- JIKA BELUM LULUS (Checklist) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Status Card -->
                <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-slate-200">
                    <h3 class="font-bold text-slate-800 text-lg mb-6">Progres Akademik</h3>
                    
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between items-end mb-2">
                                <span class="text-sm font-bold text-slate-500">Total SKS Ditempuh</span>
                                <span class="font-black text-2xl <?= $is_eligible ? 'text-emerald-600' : 'text-slate-700' ?>">
                                    <?= $transcript['total_sks'] ?> <span class="text-sm text-slate-400 font-normal">/ 144</span>
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                <?php $percent = min(100, ($transcript['total_sks']/144)*100); ?>
                                <div class="bg-campus-orange h-3 rounded-full transition-all duration-1000" style="width: <?= $percent ?>%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div>
                                <div class="text-xs font-bold text-slate-400 uppercase">IPK Saat Ini</div>
                                <div class="text-2xl font-black text-slate-800"><?= $transcript['gpa'] ?></div>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Box & Actions -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-[2rem] p-8 shadow-xl text-white flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                    
                    <div>
                        <h3 class="font-bold text-lg mb-2">Status: Belum Lulus</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Mahasiswa belum memenuhi syarat minimal untuk mengikuti Yudisium.
                        </p>
                    </div>

                    <div class="mt-8">
                        <?php if($is_eligible): ?>
                            <div class="bg-emerald-500/20 border border-emerald-500/50 p-4 rounded-xl flex items-center gap-3 mb-4">
                                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <p class="font-bold text-emerald-100 text-sm">Syarat SKS Terpenuhi!</p>
                                    <p class="text-xs text-emerald-200/70">Siap untuk diproses Yudisium.</p>
                                </div>
                            </div>
                            
                            <?php if(isset($isAdmin) && $isAdmin): ?>
                                <form action="<?= base_url('graduation/process/'.$student['id']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin memproses Yudisium untuk mahasiswa ini? Status akan berubah menjadi Lulus.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="w-full py-3 bg-campus-orange hover:bg-orange-600 text-white font-bold rounded-xl shadow-lg transition text-sm">
                                        Proses Yudisium Sekarang
                                    </button>
                                </form>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="bg-white/10 border border-white/10 p-4 rounded-xl flex items-center gap-3">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <p class="font-bold text-orange-100 text-sm">SKS Belum Mencukupi</p>
                                    <p class="text-xs text-slate-300">Kurang <?= 144 - $transcript['total_sks'] ?> SKS lagi.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
<?= $this->endSection(); ?>