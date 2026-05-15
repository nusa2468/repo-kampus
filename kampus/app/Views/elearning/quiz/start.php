<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    
    <div class="max-w-2xl w-full bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden relative">
        
        <!-- Header Banner -->
        <div class="bg-slate-900 p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-500/10 rounded-full blur-3xl -ml-10 -mb-10 pointer-events-none"></div>
            
            <div class="relative z-10">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-6 border border-white/10 text-campus-orange shadow-lg">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <!-- Icon Stopwatch -->
                    <i class="fas fa-stopwatch text-4xl"></i>
                </div>
                <h1 class="text-2xl md:text-3xl font-black text-white mb-2"><?= esc($quiz['title']) ?></h1>
                <p class="text-slate-400 text-sm">Persiapan Ujian Online</p>
            </div>
        </div>

        <!-- Body Content -->
        <div class="p-8 md:p-10">
            
            <!-- Description -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-8 text-slate-600 text-sm leading-relaxed text-center">
                <?= nl2br(esc($quiz['description'] ?? 'Tidak ada deskripsi khusus untuk ujian ini.')) ?>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="p-4 rounded-2xl border border-slate-100 bg-white shadow-sm text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Durasi</p>
                    <p class="text-xl font-black text-slate-800"><?= $quiz['duration'] ?> <span class="text-xs font-normal text-slate-500">Menit</span></p>
                </div>
                <div class="p-4 rounded-2xl border border-slate-100 bg-white shadow-sm text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Batas Waktu</p>
                    <p class="text-sm font-bold text-slate-800 mt-1"><?= date('d M H:i', strtotime($quiz['end_time'])) ?></p>
                </div>
            </div>

            <!-- Warning -->
            <div class="flex items-start gap-3 p-4 mb-8 bg-orange-50 border border-orange-100 rounded-xl text-orange-700 text-xs">
                <i class="fas fa-exclamation-triangle mt-0.5 text-lg"></i>
                <div>
                    <span class="font-bold block mb-1">Perhatian:</span>
                    <ul class="list-disc list-inside space-y-1 opacity-90">
                        <li>Waktu akan berjalan otomatis saat Anda menekan tombol mulai.</li>
                        <li>Pastikan koneksi internet Anda stabil.</li>
                        <li>Jangan menutup browser sebelum menyelesaikan ujian.</li>
                    </ul>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col gap-3">
                <a href="<?= base_url('elearning/quiz/attempt/' . $quiz['id']) ?>" class="w-full py-4 bg-slate-900 hover:bg-campus-orange text-white rounded-xl font-black text-sm uppercase tracking-widest shadow-xl hover:shadow-orange-500/20 transition-all transform hover:-translate-y-1 text-center">
                    Mulai Mengerjakan
                </a>
                <a href="<?= base_url('elearning/class/' . $quiz['schedule_id'] . '?tab=classwork') ?>" class="w-full py-3 bg-white border-2 border-slate-100 text-slate-500 rounded-xl font-bold text-xs uppercase tracking-widest hover:border-slate-300 hover:text-slate-700 transition text-center">
                    Batal & Kembali
                </a>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>