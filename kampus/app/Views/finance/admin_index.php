<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE PAGINATION -->
<style>
    .ci-pagination nav ul, .ci-pagination .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.5rem; list-style: none; padding: 0; margin: 0; }
    @media (max-width: 640px) { .ci-pagination nav ul, .ci-pagination .pagination { justify-content: center; } }
    .ci-pagination li { list-style: none; }
    .ci-pagination li a, .ci-pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #ffffff; color: #64748b; font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
    .ci-pagination li a:hover { background-color: #f1f5f9; border-color: #cbd5e1; color: #0f172a; }
    .ci-pagination li.active a, .ci-pagination li.active span { background-color: #f97316; border-color: #f97316; color: #ffffff; }
    .ci-pagination li.disabled span { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc; }
    [x-cloak] { display: none !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<!-- STATE MANAJEMEN TAB DENGAN ALPINE.JS -->
<div class="bg-slate-50 min-h-screen pb-20" x-data="{ activeTab: '<?= $activeTab ?? 'dashboard' ?>', showModal: false }">
    
    <!-- 1. Header Hero -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-campus-orange rounded-lg"><i class="fas fa-coins text-white text-xs"></i></div>
                        <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">Finance System</h2>
                    </div>
                    <h1 class="text-3xl font-black mb-1">Manajemen Keuangan</h1>
                    <p class="text-slate-400 text-sm">Monitoring tagihan, pendapatan, dan transaksi mahasiswa.</p>
                </div>
                <div class="flex items-center gap-4">
                    <button @click="showModal = true" class="px-5 py-2.5 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg hover:bg-campus-orange hover:text-white transition flex items-center gap-2 transform hover:scale-105">
                        <i class="fas fa-plus-circle"></i> Generate Tagihan
                    </button>
                    <?php if(isset($activeYear)): ?>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg hidden md:block">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode</div>
                        <div class="text-lg font-black text-white"><?= $activeYear['name'] ?></div>
                        <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8 mb-4">
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between relative overflow-hidden group hover:bg-white/20 transition">
                    <div class="absolute right-0 top-0 bottom-0 w-2 bg-indigo-500"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-indigo-300 tracking-widest mb-1">Total Potensi Tagihan</p>
                        <p class="text-3xl font-black text-white tracking-tight">Rp <?= number_format($stats['total_billed'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-300 border border-indigo-500/30">
                        <i class="fas fa-file-invoice-dollar text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between relative overflow-hidden group hover:bg-white/20 transition">
                    <div class="absolute right-0 top-0 bottom-0 w-2 bg-emerald-500"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-emerald-300 tracking-widest mb-1">Total Realisasi Terbayar</p>
                        <p class="text-3xl font-black text-emerald-400 tracking-tight">Rp <?= number_format($stats['total_paid'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 border border-emerald-500/30">
                        <i class="fas fa-wallet text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-10 space-y-6">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i> 
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-xl"></i> 
                <span class="font-bold text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- NAVIGASI TABULASI -->
        <div class="bg-white p-2 rounded-2xl shadow-md inline-flex items-center gap-2 border border-slate-200 overflow-x-auto no-scrollbar max-w-full">
            <button @click="activeTab = 'dashboard'" 
                    :class="activeTab === 'dashboard' ? 'bg-campus-orange text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-chart-pie"></i> Analitik Visual
            </button>
            <button @click="activeTab = 'list'" 
                    :class="activeTab === 'list' ? 'bg-campus-orange text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-list-ul"></i> Daftar Tagihan Mahasiswa
            </button>
        </div>

        <!-- TAB 1: DASHBOARD -->
        <div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div><p class="text-[10px] uppercase font-bold text-orange-400 tracking-wider">Belum Lunas</p><p class="text-2xl font-black text-slate-800 mt-1"><?= $stats['unpaid'] ?> Tagihan</p></div>
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-500 text-xl"><i class="fas fa-exclamation-circle"></i></div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div><p class="text-[10px] uppercase font-bold text-blue-500 tracking-wider">Perlu Verifikasi</p><p class="text-2xl font-black text-slate-800 mt-1"><?= $stats['pending'] ?> Tagihan</p></div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl"><i class="fas fa-clock"></i></div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div><p class="text-[10px] uppercase font-bold text-emerald-500 tracking-wider">Lunas</p><p class="text-2xl font-black text-slate-800 mt-1"><?= $stats['paid'] ?> Tagihan</p></div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200"><div class="h-80 w-full relative"><canvas id="chartMonthly"></canvas></div></div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-10">
                <div class="bg-white p-6 rounded-[2rem] shadow-xl border border-slate-200 h-56 relative"><canvas id="chartFaculty"></canvas></div>
                <div class="bg-white p-6 rounded-[2rem] shadow-xl border border-slate-200 h-56 relative"><canvas id="chartProdi"></canvas></div>
                <div class="bg-white p-6 rounded-[2rem] shadow-xl border border-slate-200 h-56 relative"><canvas id="chartEntry"></canvas></div>
            </div>
        </div>

        <!-- TAB 2: LIST -->
        <div x-show="activeTab === 'list'" x-cloak x-transition.opacity.duration.300ms>
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row justify-between items-center gap-4">
                    <!-- SEARCH FORM DENGAN HIDDEN TAB -->
                    <form action="" method="get" class="relative w-full xl:w-80 group">
                        <input type="hidden" name="tab" value="list"> 
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-campus-orange"><i class="fas fa-search text-sm"></i></span>
                        <input type="text" name="search" value="<?= esc($f_keyword ?? '') ?>" placeholder="Cari Nama / NIM..." class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-campus-orange">
                    </form>
                    <!-- FILTER FORM DENGAN HIDDEN TAB -->
                    <form action="" method="get" class="w-full xl:w-auto flex flex-wrap items-center gap-3">
                        <input type="hidden" name="tab" value="list">
                        <?php if(isset($f_keyword)): ?><input type="hidden" name="search" value="<?= esc($f_keyword) ?>"><?php endif; ?>
                        <select name="prodi" onchange="this.form.submit()" class="bg-white border border-slate-200 text-slate-600 text-sm rounded-xl p-2.5 min-w-[140px]">
                            <option value="">Semua Prodi</option>
                            <?php foreach($prodis as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (($f_prodi ?? '') == $p['id']) ? 'selected' : '' ?>><?= $p['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status" onchange="this.form.submit()" class="bg-white border border-slate-200 text-slate-600 text-sm rounded-xl p-2.5 min-w-[120px]">
                            <option value="">Status</option>
                            <option value="Unpaid" <?= (($f_status ?? '') == 'Unpaid') ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="Pending" <?= (($f_status ?? '') == 'Pending') ? 'selected' : '' ?>>Verifikasi</option>
                            <option value="Paid" <?= (($f_status ?? '') == 'Paid') ? 'selected' : '' ?>>Lunas</option>
                        </select>
                        <?php if(!empty($f_keyword) || !empty($f_prodi) || !empty($f_status)): ?>
                            <a href="<?= base_url('finance') ?>?tab=list" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition"><i class="fas fa-undo"></i></a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="overflow-x-auto flex-grow">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                            <tr><th class="px-6 py-5 w-16 text-center">No</th><th class="px-6 py-5">Mahasiswa</th><th class="px-6 py-5">Prodi</th><th class="px-6 py-5">Tagihan</th><th class="px-6 py-5">Jumlah</th><th class="px-6 py-5 text-center">Status</th><th class="px-6 py-5 text-center">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(empty($bills)): ?><tr><td colspan="7" class="p-16 text-center text-slate-400 italic bg-slate-50/30">Tidak ada data tagihan ditemukan.</td></tr><?php else: ?>
                            <?php $pageName = isset($_GET['page_bills']) ? 'page_bills' : 'page'; $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1; $perPage = 15; $no = ($currentPage - 1) * $perPage + 1; ?>
                            <?php foreach($bills as $b): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400"><?= $no++ ?></td>
                                <td class="px-6 py-4"><div class="font-bold text-slate-800"><?= $b['student_name'] ?></div><div class="text-[10px] text-campus-orange font-mono font-bold bg-orange-50 inline-block px-1.5 py-0.5 rounded mt-1 border border-orange-100"><?= $b['nim'] ?></div></td>
                                <td class="px-6 py-4"><div class="font-bold text-slate-700 text-xs"><?= $b['prodi_name'] ?? '-' ?></div></td>
                                <td class="px-6 py-4"><div class="font-bold text-slate-700"><?= $b['type_name'] ?></div><div class="text-[10px] text-slate-400 font-mono mt-0.5"><?= $b['invoice_number'] ?></div></td>
                                <td class="px-6 py-4 font-mono font-bold text-slate-700">Rp <?= number_format($b['amount'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4 text-center"><span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider <?= $b['status']=='Paid' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : ($b['status']=='Pending' ? 'bg-blue-100 text-blue-700 border border-blue-200 animate-pulse' : 'bg-orange-100 text-orange-700 border border-orange-200') ?>"><?= $b['status'] == 'Unpaid' ? 'Belum Bayar' : $b['status'] ?></span></td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($b['status'] == 'Pending'): ?>
                                        <form action="<?= base_url('finance/verify/'.$b['id']) ?>" method="post" onsubmit="return confirm('Verifikasi pembayaran ini?')">
                                            <?= csrf_field() ?><input type="hidden" name="status" value="Verified">
                                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 shadow-md transition whitespace-nowrap"><i class="fas fa-check-double"></i> Verifikasi</button>
                                        </form>
                                    <?php elseif($b['status'] == 'Unpaid'): ?><span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider bg-slate-100 px-2 py-1 rounded">Menunggu</span>
                                    <?php else: ?><a href="<?= base_url('finance/print/'.$b['id']) ?>" target="_blank" class="inline-flex items-center justify-center gap-1.5 bg-emerald-50 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-100 text-xs font-bold px-3 py-1.5 rounded border border-emerald-200 transition shadow-sm whitespace-nowrap"><i class="fas fa-receipt"></i> Kwitansi</a><?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-4"><p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Manajemen Tagihan Mahasiswa</p><div class="ci-pagination"><?= $pager->links('bills', 'default_full') ?></div></div>
            </div>
        </div>
    </div>

    <!-- MODAL GENERATE TAGIHAN -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
        <div x-show="showModal" x-transition.opacity.duration.300ms class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
            <form action="<?= base_url('finance/generate') ?>" method="post" class="flex flex-col h-full"><?= csrf_field() ?>
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center shrink-0"><h3 class="font-black text-slate-800 text-lg flex items-center gap-2"><i class="fas fa-file-invoice text-campus-orange"></i> Generate Tagihan</h3><button type="button" @click="showModal = false" class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center"><i class="fas fa-times"></i></button></div>
                <div class="p-6 space-y-5 overflow-y-auto">
                    <div><label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Tahun Akademik</label><select name="acad_year_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white"><?php foreach($years as $y): ?><option value="<?= $y['id'] ?>" <?= ($y['is_active']) ? 'selected' : '' ?>><?= $y['name'] ?> (<?= $y['semester'] ?>) <?= $y['is_active'] ? '[Aktif]' : '' ?></option><?php endforeach; ?></select></div>
                    <div><label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Jenis Tagihan</label><select name="payment_type_id" id="paymentType" onchange="updateAmount()" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white"><option value="">-- Pilih Jenis --</option><?php foreach($payTypes as $pt): ?><option value="<?= $pt['id'] ?>" data-amount="<?= $pt['amount'] ?>"><?= $pt['name'] ?></option><?php endforeach; ?></select></div>
                    <div><label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Nominal (Rp)</label><input type="number" name="amount" id="amountInput" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-campus-orange text-sm font-mono font-bold text-slate-800"></div>
                    <div><label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Cakupan Target</label><select name="target_scope" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white"><option value="all">Semua Mahasiswa Aktif</option><optgroup label="Berdasarkan Prodi"><?php foreach($prodis as $p): ?><option value="prodi_<?= $p['id'] ?>">Prodi: <?= $p['name'] ?></option><?php endforeach; ?></optgroup></select></div>
                    <div><label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Jatuh Tempo</label><input type="date" name="due_date" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white"></div>
                </div>
                <div class="px-6 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0"><button type="button" @click="showModal = false" class="px-6 py-2.5 text-slate-500 font-bold hover:bg-slate-200 rounded-xl text-sm transition">Batal</button><button type="submit" class="px-8 py-2.5 bg-campus-dark text-white font-bold rounded-xl text-sm hover:bg-campus-orange shadow-lg transition flex items-center gap-2"><i class="fas fa-bolt"></i> Proses Generate</button></div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateAmount() { const select = document.getElementById('paymentType'); const amountInput = document.getElementById('amountInput'); const selectedOption = select.options[select.selectedIndex]; if (selectedOption.dataset.amount) { amountInput.value = parseInt(selectedOption.dataset.amount); } }
    document.addEventListener('DOMContentLoaded', function() {
        const createChart = (id, type, labels, datasets, opts = {}) => new Chart(document.getElementById(id).getContext('2d'), { type, data: { labels, datasets }, options: { responsive: true, maintainAspectRatio: false, ...opts } });
        <?php $lF=[]; $pF=[]; $tF=[]; foreach($chartFaculty as $c){$lF[]=$c['name'];$pF[]=$c['total_paid'];$tF[]=$c['total_bill'];} ?>
        createChart('chartFaculty', 'bar', <?= json_encode($lF) ?>, [{ label: 'Paid', data: <?= json_encode($pF) ?>, backgroundColor: '#10b981', borderRadius: 4 }, { label: 'Total', data: <?= json_encode($tF) ?>, backgroundColor: '#e2e8f0', borderRadius: 4 }], { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } });
        <?php $lP=[]; $pP=[]; $tP=[]; foreach($chartProdi as $c){$lP[]=$c['name'];$pP[]=$c['total_paid'];$tP[]=$c['total_bill'];} ?>
        createChart('chartProdi', 'bar', <?= json_encode($lP) ?>, [{ label: 'Paid', data: <?= json_encode($pP) ?>, backgroundColor: '#3b82f6', borderRadius: 4 }, { label: 'Total', data: <?= json_encode($tP) ?>, backgroundColor: '#e2e8f0', borderRadius: 4 }], { indexAxis: 'y', plugins: { legend: { display: false } } });
        <?php $lE=[]; $pE=[]; $tE=[]; foreach($chartEntry as $c){$lE[]=$c['entry_year'];$pE[]=$c['total_paid'];$tE[]=$c['total_bill'];} ?>
        createChart('chartEntry', 'bar', <?= json_encode($lE) ?>, [{ label: 'Paid', data: <?= json_encode($pE) ?>, backgroundColor: '#f97316', borderRadius: 4 }, { label: 'Total', data: <?= json_encode($tE) ?>, backgroundColor: '#ffedd5', borderRadius: 4 }], { plugins: { legend: { display: false } } });
        <?php $lM=[]; $bM=[]; $pM=[]; foreach($chartMonthly as $m){$lM[]=date('M Y',strtotime($m['period']));$bM[]=$m['total_bill'];$pM[]=$m['total_paid'];} ?>
        createChart('chartMonthly', 'line', <?= json_encode($lM) ?>, [{ label: 'Tagihan', data: <?= json_encode($bM) ?>, borderColor: '#94a3b8', backgroundColor: 'rgba(148,163,184,0.1)', fill: true, tension: 0.4 }, { label: 'Pembayaran', data: <?= json_encode($pM) ?>, borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4 }], { plugins: { legend: { position: 'top' } }, scales: { y: { ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(1) + ' Jt' } } } });
    });
</script>
<?= $this->endSection(); ?>