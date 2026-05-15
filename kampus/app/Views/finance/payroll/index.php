<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE PAGINATION CI4 -->
<style>
    .ci-pagination nav ul, .ci-pagination .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.5rem; list-style: none; padding: 0; margin: 0; }
    @media (max-width: 640px) { .ci-pagination nav ul, .ci-pagination .pagination { justify-content: center; } }
    .ci-pagination li { list-style: none; }
    .ci-pagination li a, .ci-pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #ffffff; color: #64748b; font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
    .ci-pagination li a:hover { background-color: #f1f5f9; border-color: #cbd5e1; color: #0f172a; }
    .ci-pagination li.active a, .ci-pagination li.active span { background-color: #4f46e5; border-color: #4f46e5; color: #ffffff; }
    .ci-pagination li.disabled span { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc; }
    [x-cloak] { display: none !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="bg-slate-50 min-h-screen pb-20" x-data="{ activeTab: '<?= $activeTab ?? 'dashboard' ?>', showModal: false }">
    
    <!-- 1. Header Hero & KPI -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-indigo-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl -ml-20 translate-y-1/2 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-indigo-500 rounded-lg"><i class="fas fa-money-check-alt text-white text-xs"></i></div>
                        <h2 class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Payroll System</h2>
                    </div>
                    <h1 class="text-3xl font-black mb-1">Manajemen Penggajian</h1>
                    <p class="text-slate-400 text-sm">Monitoring rincian gaji, tunjangan, dan pengeluaran SDM.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <button @click="showModal = true" class="px-5 py-2.5 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg hover:bg-indigo-600 hover:text-white transition flex items-center gap-2 transform hover:scale-105">
                        <i class="fas fa-plus-circle"></i> Generate Gaji Bulanan
                    </button>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg hidden md:block">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode Laporan</div>
                        <div class="text-lg font-black text-white"><?= date('F Y', strtotime($f_year.'-'.$f_month.'-01')) ?></div>
                    </div>
                </div>
            </div>
            
            <!-- NOMINAL KPI -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8 mb-4">
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between relative overflow-hidden group hover:bg-white/20 transition">
                    <div class="absolute right-0 top-0 bottom-0 w-2 bg-indigo-500"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-indigo-300 tracking-widest mb-1">Total Pengeluaran Gaji Bersih</p>
                        <p class="text-3xl font-black text-white tracking-tight">Rp <?= number_format($stats['total_net'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-300 border border-indigo-500/30 shadow-inner">
                        <i class="fas fa-hand-holding-usd text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between relative overflow-hidden group hover:bg-white/20 transition">
                    <div class="absolute right-0 top-0 bottom-0 w-2 bg-emerald-500"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-emerald-300 tracking-widest mb-1">Total Tunjangan Diberikan</p>
                        <p class="text-3xl font-black text-emerald-400 tracking-tight">Rp <?= number_format($stats['total_allowance'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 border border-emerald-500/30 shadow-inner">
                        <i class="fas fa-gift text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Main Content Container -->
    <div class="container mx-auto px-6 -mt-16 relative z-10 space-y-6">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i> 
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- NAVIGASI TABULASI -->
        <div class="bg-white p-2 rounded-2xl shadow-md inline-flex items-center gap-2 border border-slate-200 overflow-x-auto no-scrollbar max-w-full">
            <button @click="activeTab = 'dashboard'" 
                    :class="activeTab === 'dashboard' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-chart-pie"></i> Analitik Visual
            </button>
            <button @click="activeTab = 'list'" 
                    :class="activeTab === 'list' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-list-ul"></i> Daftar Gaji Pegawai
            </button>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: DASHBOARD (ANALITIK & GRAFIK)                      -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between hover:border-slate-300 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Total Pegawai Digaji</p>
                        <p class="text-2xl font-black text-slate-800 mt-1"><?= $stats['total_staff'] ?? 0 ?> Orang</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-500 text-xl border border-slate-100"><i class="fas fa-users"></i></div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between hover:border-orange-300 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-orange-400 tracking-wider">Total Potongan (Pajak/BPJS)</p>
                        <p class="text-2xl font-black text-slate-800 mt-1">Rp <?= number_format($stats['total_deduction'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-500 text-xl"><i class="fas fa-file-invoice-dollar"></i></div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between hover:border-blue-300 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-blue-400 tracking-wider">Status Pembayaran</p>
                        <p class="text-2xl font-black text-slate-800 mt-1">Selesai</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-xl"><i class="fas fa-check-double"></i></div>
                </div>
            </div>

            <!-- GRAFIK TREN & DISTRIBUSI -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-10">
                <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2 mb-6">
                        <div class="p-1.5 bg-blue-100 text-blue-600 rounded-lg"><i class="fas fa-chart-line"></i></div> Tren Pengeluaran Gaji (6 Bulan)
                    </h3>
                    <div class="h-80 w-full relative"><canvas id="chartTrend"></canvas></div>
                </div>
                <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200 flex flex-col justify-center">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2 mb-6">
                        <div class="p-1.5 bg-indigo-100 text-indigo-600 rounded-lg"><i class="fas fa-chart-pie"></i></div> Proporsi Dosen vs Tendik
                    </h3>
                    <div class="h-64 relative"><canvas id="chartType"></canvas></div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 2: DAFTAR GAJI (LIST & CETAK LAPORAN)                 -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'list'" x-cloak x-transition.opacity.duration.300ms>
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
                
                <!-- TOOLBAR FILTER CANGGIH -->
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <form action="<?= base_url('finance/payroll') ?>" method="get" id="filterForm">
                        <input type="hidden" name="tab" value="list">
                        
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">
                            <div class="md:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Cari Pegawai</label>
                                <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Cari Nama/NIK..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white font-bold transition-colors">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tipe</label>
                                <select name="type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white transition-colors cursor-pointer">
                                    <option value="">Semua Tipe</option>
                                    <option value="Dosen" <?= (($f_type ?? '') == 'Dosen') ? 'selected' : '' ?>>Dosen</option>
                                    <option value="Tendik" <?= (($f_type ?? '') == 'Tendik') ? 'selected' : '' ?>>Tendik</option>
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Unit / Prodi</label>
                                <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white truncate transition-colors cursor-pointer">
                                    <option value="">-- Semua Prodi & Unit --</option>
                                    <?php if(isset($prodis)): foreach($prodis as $pr): ?>
                                        <option value="<?= $pr['id'] ?>" <?= (($f_prodi ?? '') == $pr['id']) ? 'selected' : '' ?>>[Prodi] <?= $pr['name'] ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status</label>
                                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white transition-colors cursor-pointer">
                                    <option value="">Semua Status</option>
                                    <option value="Paid" <?= (($f_status ?? '') == 'Paid') ? 'selected' : '' ?>>Terbayar (Paid)</option>
                                    <option value="Draft" <?= (($f_status ?? '') == 'Draft') ? 'selected' : '' ?>>Draft</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-3 flex gap-2">
                                <div class="w-1/2">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Bulan</label>
                                    <select name="month" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white cursor-pointer">
                                        <?php for($m=1; $m<=12; $m++): ?>
                                            <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" <?= ($f_month == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : '' ?>><?= date('M', mktime(0, 0, 0, $m, 1)) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="w-1/2">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tahun</label>
                                    <select name="year" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-indigo-500 bg-white cursor-pointer">
                                        <?php for($y=date('Y'); $y>=2024; $y--) echo "<option value='$y' ".($f_year==$y?'selected':'').">$y</option>"; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- BARIS TOMBOL AKSI CETAK & FILTER -->
                            <div class="md:col-span-9 flex justify-end items-end gap-2">
                                <button type="submit" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-600 shadow-md transition-colors flex items-center gap-2">
                                    <i class="fas fa-search"></i> Terapkan Filter
                                </button>
                                
                                <div class="h-8 w-px bg-slate-200 mx-2 self-center hidden md:block"></div>

                                <!-- Tombol Cetak Laporan menggunakan FormAction -->
                                <button type="submit" formaction="<?= base_url('finance/payroll/printList') ?>" formtarget="_blank" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-md border border-emerald-700 flex items-center gap-2 transition">
                                    <i class="fas fa-print"></i> Cetak Daftar Gaji
                                </button>
                                <button type="submit" formaction="<?= base_url('finance/payroll/printRecap') ?>" formtarget="_blank" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 shadow-md border border-blue-700 flex items-center gap-2 transition">
                                    <i class="fas fa-file-invoice"></i> Cetak Rekapitulasi
                                </button>

                                <?php if(!empty($f_search) || !empty($f_type) || !empty($f_prodi) || !empty($f_unit) || !empty($f_status)): ?>
                                    <a href="<?= base_url('finance/payroll?tab=list') ?>" class="bg-red-50 text-red-500 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition shadow-sm border border-red-100 flex items-center justify-center" title="Reset Filter"><i class="fas fa-undo"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto flex-grow">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                            <tr>
                                <th class="px-6 py-5 w-16 text-center">No</th>
                                <th class="px-6 py-5">Nama Pegawai</th>
                                <th class="px-6 py-5">Jabatan / Tipe</th>
                                <th class="px-6 py-5 text-right">Gaji Pokok</th>
                                <th class="px-6 py-5 text-right">Tunjangan</th>
                                <th class="px-6 py-5 text-right">Gaji Bersih</th>
                                <th class="px-6 py-5 text-center">Status</th>
                                <th class="px-6 py-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(empty($payrolls)): ?>
                                <tr><td colspan="8" class="p-16 text-center text-slate-400 italic bg-slate-50/30">Belum ada data penggajian untuk periode ini.</td></tr>
                            <?php else: ?>
                                <?php 
                                    // Set Pagination Numbering to 10 Rows
                                    $pageName = isset($_GET['page_payrolls']) ? 'page_payrolls' : 'page';
                                    $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1;
                                    $perPage = 10; 
                                    $no = ($currentPage - 1) * $perPage + 1;
                                ?>
                                <?php foreach($payrolls as $p): ?>
                                <tr class="hover:bg-slate-50 transition group">
                                    <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400"><?= $no++ ?></td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800"><?= $p['employee_name'] ?></div>
                                        <div class="text-[10px] text-indigo-500 font-mono font-bold bg-indigo-50 inline-block px-1.5 py-0.5 rounded mt-1 border border-indigo-100"><?= $p['nik'] ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-700 text-xs"><?= $p['structural_position'] ?? ($p['job_position'] ?? '-') ?></div>
                                        <div class="text-[10px] text-slate-400 uppercase tracking-widest mt-0.5"><?= $p['type'] ?></div>
                                    </td>
                                    <td class="px-6 py-4 font-mono text-xs text-slate-600 text-right">Rp <?= number_format($p['basic_salary'], 0, ',', '.') ?></td>
                                    <td class="px-6 py-4 font-mono text-xs text-emerald-600 text-right">+ Rp <?= number_format($p['total_allowance'], 0, ',', '.') ?></td>
                                    <td class="px-6 py-4 font-mono font-black text-slate-800 text-right">Rp <?= number_format($p['net_salary'], 0, ',', '.') ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-wider 
                                            <?= $p['status'] == 'Paid' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 
                                               ($p['status'] == 'Draft' ? 'bg-orange-100 text-orange-700 border border-orange-200' : 'bg-slate-100 text-slate-500') ?>">
                                            <?= $p['status'] == 'Paid' ? 'TERBAYAR' : 'DRAFT' ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <!-- LINK CETAK SLIP GAJI PERORANGAN -->
                                        <a href="<?= base_url('finance/payroll/print/'.$p['id']) ?>" target="_blank" class="inline-flex items-center justify-center gap-1.5 bg-white text-indigo-600 hover:text-white hover:bg-indigo-600 text-[10px] font-bold px-3 py-2 rounded-lg border border-indigo-200 transition shadow-sm whitespace-nowrap">
                                            <i class="fas fa-file-invoice"></i> Cetak Slip
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- PAGINATION WRAPPER -->
                <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Manajemen Payroll Pegawai</p>
                    <div class="ci-pagination">
                        <?php if (isset($pager)) echo $pager->links('payrolls', 'default_full'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL GENERATE GAJI -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div x-show="showModal" x-transition.opacity @click="showModal = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8" class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <form action="<?= base_url('finance/payroll/generate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-black text-slate-800">Generate Slip Gaji</h3>
                    <button type="button" @click="showModal = false" class="text-slate-400 hover:text-red-500 transition"><i class="fas fa-times"></i></button>
                </div>
                <div class="p-8 space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Bulan Penggajian</label>
                        <select name="month" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-700 focus:ring-indigo-500">
                            <?php for($m=1; $m<=12; $m++) echo "<option value='$m' ".($m==date('m')?'selected':'').">".date('F', mktime(0,0,0,$m,1))."</option>"; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Tahun</label>
                        <select name="year" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-700 focus:ring-indigo-500">
                            <?php for($y=date('Y'); $y>=2024; $y--) echo "<option value='$y'>$y</option>"; ?>
                        </select>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 flex gap-3 text-xs text-blue-700 leading-relaxed shadow-sm">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <p>Sistem akan otomatis menghitung Gaji Pokok, Tunjangan Jabatan, dan Honor Mengajar berdasarkan data kepegawaian yang aktif.</p>
                    </div>
                </div>
                <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-6 py-2.5 text-slate-500 font-bold hover:bg-slate-200 rounded-xl text-sm transition">Batal</button>
                    <button type="submit" class="px-8 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-sm hover:bg-indigo-700 shadow-lg transition transform hover:scale-105">Mulai Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart Tren Pengeluaran (Line Area)
        <?php $lT=[]; $vT=[]; foreach($chartTrend as $t){$lT[]=date('M y', strtotime($t['period'].'-01'));$vT[]=$t['total'];} ?>
        const ctxTrend = document.getElementById('chartTrend').getContext('2d');
        const gradTrend = ctxTrend.createLinearGradient(0, 0, 0, 300);
        gradTrend.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
        gradTrend.addColorStop(1, 'rgba(79, 70, 229, 0)');
        
        new Chart(ctxTrend, {
            type: 'line',
            data: { 
                labels: <?= json_encode($lT) ?>, 
                datasets: [{ 
                    label: 'Total Gaji', 
                    data: <?= json_encode($vT) ?>, 
                    borderColor: '#4f46e5', 
                    backgroundColor: gradTrend, 
                    fill: true, tension: 0.4, borderWidth: 3, pointRadius: 5, pointBackgroundColor: '#fff' 
                }] 
            },
            options: { 
                responsive: true, maintainAspectRatio: false, 
                plugins: { legend: { display: false } }, 
                scales: { 
                    y: { ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(1) + ' Jt' }, grid: { borderDash: [4, 4] }, beginAtZero: true }, 
                    x: { grid: { display: false } } 
                } 
            }
        });

        // Chart Per Tipe Pegawai (Doughnut)
        <?php $lY=[]; $vY=[]; foreach($chartType as $ty){$lY[]=$ty['type'];$vY[]=$ty['total'];} ?>
        new Chart(document.getElementById('chartType').getContext('2d'), {
            type: 'doughnut',
            data: { 
                labels: <?= json_encode($lY) ?>, 
                datasets: [{ 
                    data: <?= json_encode($vY) ?>, 
                    backgroundColor: ['#4f46e5', '#10b981'], 
                    borderWidth: 0, hoverOffset: 4 
                }] 
            },
            options: { 
                responsive: true, maintainAspectRatio: false, cutout: '75%', 
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font: { family: 'Inter', weight: 'bold', size: 11 } } } } 
            }
        });
    });
</script>
<?= $this->endSection(); ?>