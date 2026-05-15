<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 max-w-lg w-full text-center overflow-hidden animate-fade-in-up">
        
        <!-- Header Decoration -->
        <div class="h-32 bg-slate-900 relative">
            <div class="absolute top-0 right-0 w-48 h-48 bg-campus-orange/20 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-campus-green/20 rounded-full blur-3xl -ml-10 -mb-10 pointer-events-none"></div>
            
            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2">
                <div class="w-24 h-24 bg-white rounded-full p-2 shadow-xl border-4 border-slate-50">
                    <div class="w-full h-full bg-emerald-100 rounded-full flex items-center justify-center text-4xl shadow-inner">
                        🏆
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="pt-16 pb-10 px-8">
            <h2 class="text-2xl font-black text-slate-800 mb-1">Ujian Selesai!</h2>
            <p class="text-slate-500 text-sm mb-8 font-medium">Terima kasih telah mengerjakan<br><span class="text-campus-orange"><?= esc($attempt['title']) ?></span></p>
            
            <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 mb-8 relative overflow-hidden group hover:border-emerald-200 transition">
                <div class="absolute inset-0 bg-emerald-500/5 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nilai Akhir Anda</p>
                <h1 class="text-6xl font-black text-emerald-600 tracking-tighter drop-shadow-sm">
                    <?= floatval($attempt['total_score']) ?>
                </h1>
            </div>
            
            <!-- PERBAIKAN: Link Kembali ke Kelas (Tab Classwork) -->
            <a href="<?= base_url('elearning/class/' . $attempt['schedule_id'] . '?tab=classwork') ?>" class="block w-full py-4 bg-slate-900 text-white rounded-xl font-black text-sm uppercase tracking-widest hover:bg-campus-orange transition-all shadow-lg hover:shadow-orange-500/30 transform hover:-translate-y-1">
                Kembali ke Kelas
            </a>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>