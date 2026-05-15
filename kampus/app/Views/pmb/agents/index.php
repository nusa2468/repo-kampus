<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>

<?php
    // 0. HITUNG STATISTIK KPI SECARA REAL-TIME DARI DATA AGEN
    $kpi_leads = 0;
    $kpi_lulus = 0;
    $kpi_komisi = 0;
    
    foreach($agents as $ag) {
        $kpi_leads  += $ag['total_leads'] ?? 0;
        $kpi_lulus  += $ag['total_referral'] ?? 0;
        $kpi_komisi += $ag['total_income'] ?? 0;
    }
?>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HEADER HERO -->
    <div class="bg-slate-900 pt-10 pb-28 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="p-1.5 bg-campus-orange rounded-lg">
                        <i class="fas fa-id-badge text-white text-xs"></i>
                    </div>
                    <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">Marketing Team</h2>
                </div>
                <h1 class="text-3xl font-black mb-1">Manajemen Agen</h1>
                <p class="text-slate-400 text-sm">Kelola data agen, performa, dan komisi.</p>
            </div>
            
            <!-- TOMBOL TAMBAH AGEN (AKTIF) -->
            <button onclick="window.location.href='<?= base_url('pmb/admin/agents/new') ?>'" class="px-5 py-2.5 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg hover:bg-campus-orange hover:text-white transition flex items-center gap-2 transform hover:scale-105">
                <i class="fas fa-user-plus"></i> Tambah Agen
            </button>
        </div>
    </div>

    <!-- 2. MAIN CONTENT -->
    <div class="container mx-auto px-6 -mt-16 relative z-10">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('info')): ?>
            <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700 rounded-xl shadow-lg flex items-center gap-2 animate-fade-in-down">
                <i class="fas fa-info-circle"></i> <?= session()->getFlashdata('info') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-fade-in-down">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- KPI CARDS (Vision 2035) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Leads -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Leads</p>
                    <p class="text-3xl font-black text-slate-800"><?= number_format($kpi_leads, 0, ',', '.') ?></p>
                </div>
            </div>
            
            <!-- Konversi Sukses -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 rounded-full bg-campus-orange/10 text-campus-orange flex items-center justify-center text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Mahasiswa Lulus</p>
                    <p class="text-3xl font-black text-slate-800"><?= number_format($kpi_lulus, 0, ',', '.') ?></p>
                </div>
            </div>

            <!-- Estimasi Komisi -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group hover:-translate-y-1 transition duration-300 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-20 h-20 bg-emerald-500/10 rounded-full blur-xl -mr-5 -mt-5"></div>
                <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition z-10">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="z-10">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Est. Total Komisi</p>
                    <p class="text-2xl font-black text-emerald-600">Rp <?= number_format($kpi_komisi, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden min-h-[500px]">
            
            <!-- Toolbar -->
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <form action="" method="get" class="relative w-full md:w-96 group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-campus-orange transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Cari Nama Agen / Kode..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-campus-orange transition shadow-sm">
                </form>
                
                <div class="flex gap-2">
                    <span class="px-4 py-2 bg-slate-100 rounded-lg text-xs font-bold text-slate-500 border border-slate-200">
                        Menampilkan <?= count($agents) ?> Agen
                    </span>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-12 text-center">No</th>
                            <th class="px-6 py-4">Agen & Level</th>
                            <th class="px-6 py-4">Kontak</th>
                            <th class="px-6 py-4 text-center">Performa</th>
                            <th class="px-6 py-4 text-right">Est. Komisi</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($agents)): ?>
                            <tr><td colspan="7" class="p-12 text-center text-slate-400 italic">Data agen tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($agents as $a): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center text-slate-400 font-mono text-xs"><?= $no++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 border border-slate-200 shadow-sm overflow-hidden">
                                            <?= substr($a['name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-sm"><?= esc($a['name']) ?></div>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="text-[10px] font-mono text-slate-400">#<?= esc($a['code']) ?></span>
                                                <!-- Badge Tier -->
                                                <?php if(isset($a['tier'])): ?>
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider <?= $a['badge_color'] ?>">
                                                        <?= $a['tier'] ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1"><?= $a['type'] ?></span>
                                    <div class="text-xs text-slate-600 flex flex-col gap-0.5">
                                        <span><i class="fas fa-phone text-slate-400 w-4"></i> <?= esc($a['phone'] ?: '-') ?></span>
                                        <span><i class="fas fa-university text-slate-400 w-4"></i> <?= esc($a['bank_name'] ?: '-') ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-lg font-black text-slate-800"><?= $a['total_referral'] ?></span>
                                        <span class="text-[10px] text-slate-400 uppercase font-bold">Mhs Lulus</span>
                                    </div>
                                    <div class="text-[9px] text-slate-400 mt-1">
                                        dari <?= $a['total_leads'] ?? 0 ?> Pendaftar
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php if(isset($a['total_income']) && $a['total_income'] > 0): ?>
                                        <div class="font-mono font-bold text-emerald-600 text-sm">
                                            Rp <?= number_format($a['total_income'], 0, ',', '.') ?>
                                        </div>
                                        <?php if(isset($a['commission_bonus']) && $a['commission_bonus'] > 0): ?>
                                            <div class="text-[9px] text-orange-500 font-bold mt-0.5 flex items-center justify-end gap-1">
                                                <i class="fas fa-star text-[8px]"></i> Bonus: <?= number_format($a['commission_bonus'], 0, ',', '.') ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-slate-300 font-mono">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase 
                                        <?= $a['status']=='Active' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200' ?>">
                                        <?= $a['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-1">
                                        <!-- TOMBOL AKSI DIAKTIFKAN -->
                                        <a href="<?= base_url('pmb/admin/agents/detail/' . $a['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('pmb/admin/agents/edit/' . $a['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-orange-600 hover:bg-orange-50 transition" title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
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
<?= $this->endSection(); ?>