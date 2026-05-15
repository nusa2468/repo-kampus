<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-emerald-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="p-1.5 bg-emerald-500 rounded-lg">
                        <i class="fas fa-cog text-white text-xs"></i>
                    </div>
                    <h2 class="text-xs font-bold text-emerald-400 uppercase tracking-widest">System Configuration</h2>
                </div>
                <h1 class="text-3xl font-black mb-1">Skema Komisi Agen</h1>
                <p class="text-slate-400 text-sm">Atur besaran fee, insentif gelombang, dan bonus target secara dinamis.</p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pmb/admin/commission/update') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- CARD 1: FEE DASAR & GELOMBANG -->
                <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-700 flex items-center gap-2">
                            <i class="fas fa-money-bill-wave text-emerald-500"></i> Fee Dasar & Insentif
                        </h3>
                    </div>
                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Success Fee (Per Mahasiswa Lulus)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-bold">Rp</span>
                                <input type="number" name="base_fee" value="<?= $config['base_fee'] ?>" class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 text-lg font-black text-slate-800 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Komisi pokok yang diterima agen setiap kali mahasiswa referal melakukan daftar ulang.</p>
                        </div>

                        <div class="h-px bg-slate-100 w-full"></div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Bonus Gelombang 1</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-sm">Rp</span>
                                    <input type="number" name="wave_1_bonus" value="<?= $config['wave_1_bonus'] ?>" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-700 focus:ring-emerald-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Bonus Gelombang 2</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-sm">Rp</span>
                                    <input type="number" name="wave_2_bonus" value="<?= $config['wave_2_bonus'] ?>" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-700 focus:ring-emerald-500">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: BONUS MILESTONE (GAMIFIKASI) -->
                <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-700 flex items-center gap-2">
                            <i class="fas fa-trophy text-orange-500"></i> Bonus Target (Gamifikasi)
                        </h3>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">3</div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Target 3 Mahasiswa</label>
                                <input type="number" name="target_3_bonus" value="<?= $config['target_3_bonus'] ?>" class="w-full px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-700 focus:ring-orange-500">
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center font-bold">5</div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Target 5 Mahasiswa</label>
                                <input type="number" name="target_5_bonus" value="<?= $config['target_5_bonus'] ?>" class="w-full px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-700 focus:ring-orange-500">
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold">10</div>
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Target 10 Mahasiswa</label>
                                <input type="number" name="target_10_bonus" value="<?= $config['target_10_bonus'] ?>" class="w-full px-4 py-2 rounded-xl border border-slate-200 font-bold text-slate-700 focus:ring-orange-500">
                            </div>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 mt-4">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Bonus Progresif (>10 Mhs)</label>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400">Setiap kelipatan 5 mhs berikutnya tambah:</span>
                                <input type="number" name="progressive_bonus" value="<?= $config['progressive_bonus'] ?>" class="flex-1 px-3 py-2 rounded-lg border border-slate-200 font-bold text-slate-700 focus:ring-orange-500 text-sm">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ACTION BUTTON -->
            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-emerald-600 transition shadow-xl transform hover:-translate-y-1 flex items-center gap-3">
                    <i class="fas fa-save"></i> Simpan Pengaturan
                </button>
            </div>

        </form>
    </div>
</div>
<?= $this->endSection(); ?>