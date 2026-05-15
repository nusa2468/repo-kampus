<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HEADER HERO -->
    <div class="bg-slate-900 pt-10 pb-28 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <!-- Breadcrumb -->
            <a href="<?= base_url('pmb/admin/agents') ?>" class="inline-flex items-center gap-2 text-slate-400 hover:text-white mb-6 transition group">
                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-campus-orange transition">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="text-sm font-bold">Kembali ke Daftar Agen</span>
            </a>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-campus-orange to-red-600 flex items-center justify-center text-white font-black text-3xl shadow-lg border-2 border-white/20">
                        <?= substr($agent['name'], 0, 1) ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-bold px-2 py-0.5 rounded border border-emerald-500/30 uppercase tracking-wider">
                                <?= $agent['type'] ?>
                            </span>
                            <span class="bg-white/10 text-slate-300 text-[10px] font-mono px-2 py-0.5 rounded border border-white/10">
                                #<?= $agent['code'] ?>
                            </span>
                        </div>
                        <h1 class="text-3xl font-black leading-tight"><?= esc($agent['name']) ?></h1>
                        <p class="text-slate-400 text-sm mt-1 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full <?= $agent['status'] == 'Active' ? 'bg-emerald-500' : 'bg-red-500' ?>"></span>
                            <?= $agent['status'] == 'Active' ? 'Agen Aktif' : 'Non-Aktif' ?>
                        </p>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="<?= base_url('pmb/admin/agents/edit/'.$agent['id']) ?>" class="px-5 py-2.5 bg-white/10 border border-white/20 hover:bg-white hover:text-slate-900 text-white rounded-xl font-bold text-sm transition flex items-center gap-2">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- KPI STATS CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Leads -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Leads</p>
                    <p class="text-3xl font-black text-slate-800"><?= $stats['total_leads'] ?? 0 ?></p>
                </div>
            </div>
            
            <!-- Konversi Sukses -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-full bg-campus-orange/10 text-campus-orange flex items-center justify-center text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Mahasiswa Lulus</p>
                    <p class="text-3xl font-black text-slate-800"><?= $stats['total_referral'] ?? 0 ?></p>
                </div>
            </div>

            <!-- Total Komisi -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-20 h-20 bg-emerald-500/10 rounded-full blur-xl -mr-5 -mt-5"></div>
                <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition z-10">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="z-10">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Pendapatan</p>
                    <p class="text-2xl font-black text-emerald-600">Rp <?= number_format($agent['total_income'] ?? 0, 0, ',', '.') ?></p>
                    <?php if(($agent['commission_bonus'] ?? 0) > 0): ?>
                        <span class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded font-bold">+Bonus</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: Informasi Kontak & Bank -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
                    <div class="p-6 bg-slate-50 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-sm uppercase tracking-widest">Informasi Agen</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <!-- Kontak -->
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Kontak</p>
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 text-sm font-medium text-slate-700">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500"><i class="fas fa-phone"></i></div>
                                    <?= esc($agent['phone'] ?: '-') ?>
                                </div>
                                <div class="flex items-center gap-3 text-sm font-medium text-slate-700">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500"><i class="fas fa-envelope"></i></div>
                                    <?= esc($agent['email'] ?: '-') ?>
                                </div>
                            </div>
                        </div>

                        <div class="h-px bg-slate-100 w-full"></div>

                        <!-- Bank -->
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Rekening Bank</p>
                            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-1">
                                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-emerald-600 shadow-sm"><i class="fas fa-university"></i></div>
                                    <span class="font-bold text-emerald-800"><?= esc($agent['bank_name'] ?: 'Belum diset') ?></span>
                                </div>
                                <p class="font-mono font-black text-lg text-slate-700 pl-11"><?= esc($agent['bank_account'] ?: '----') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Daftar Referal -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden min-h-[500px]">
                    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 text-sm uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-users text-campus-orange"></i> Daftar Referal
                        </h3>
                        
                        <!-- Mini Filter (Dummy UI) -->
                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-500 cursor-pointer hover:border-campus-orange">Semua</span>
                            <span class="px-3 py-1 bg-emerald-100 border border-emerald-200 rounded-lg text-xs font-bold text-emerald-700 cursor-pointer">Lulus</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4">Nama Calon Mhs</th>
                                    <th class="px-6 py-4">No. Registrasi</th>
                                    <th class="px-6 py-4">Tanggal Daftar</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-right">Potensi Fee</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($referrals)): ?>
                                    <tr><td colspan="5" class="p-12 text-center text-slate-400 italic">Belum ada data referal.</td></tr>
                                <?php else: ?>
                                    <?php foreach($referrals as $ref): ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-800"><?= esc($ref['name']) ?></td>
                                        <td class="px-6 py-4 font-mono text-xs text-slate-500"><?= esc($ref['registration_no']) ?></td>
                                        <td class="px-6 py-4 text-xs text-slate-500"><?= date('d M Y', strtotime($ref['created_at'])) ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase 
                                                <?= $ref['status']=='Lulus'?'bg-emerald-100 text-emerald-700':($ref['status']=='Baru'?'bg-blue-100 text-blue-700':'bg-slate-100 text-slate-500') ?>">
                                                <?= $ref['status'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-mono font-bold text-emerald-600">
                                            <?= $ref['status']=='Lulus' ? 'Rp 500.000' : '<span class="text-slate-300">-</span>' ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>