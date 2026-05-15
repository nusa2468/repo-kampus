<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE KHUSUS UNTUK PAGINATION CI4 BAWAAN -->
<style>
    .ci-pagination ul { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.5rem; list-style: none; padding: 0; margin: 0; }
    @media (max-width: 640px) { .ci-pagination ul { justify-content: center; } }
    .ci-pagination li a, .ci-pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #ffffff; color: #64748b; font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
    .ci-pagination li a:hover { background-color: #f1f5f9; border-color: #cbd5e1; color: #0f172a; }
    .ci-pagination li.active a, .ci-pagination li.active span { background-color: #f97316; border-color: #f97316; color: #ffffff; }
    .ci-pagination li.disabled span { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc; }
    [x-cloak] { display: none !important; }
</style>

<div class="bg-slate-50 min-h-screen pb-24" x-data="{ activeTab: '<?= $activeTab ?? 'list' ?>' }">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-orange-500 shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-orange-500/20 to-transparent rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-emerald-600/20 to-transparent rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-emerald-400 uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Academic Planning
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Rencana <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-yellow-400">Pembelajaran</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Monitoring ketersediaan dan status validasi dokumen RPS untuk menjamin standar mutu perkuliahan (SN-Dikti).
                    </p>
                </div>
                
                <a href="/learning/rps/new" class="group relative px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:shadow-2xl hover:bg-orange-500 hover:text-white transition-all duration-300 overflow-hidden shrink-0">
                    <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative flex items-center gap-2">
                        <i class="fas fa-plus-circle text-lg"></i>
                        <span>Buat RPS Baru</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-20 relative z-20 space-y-6">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3 animate-fade-in-down">
                <div class="w-8 h-8 bg-emerald-200 rounded-full flex items-center justify-center text-emerald-700"><i class="fas fa-check"></i></div>
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- NAVIGASI TABULASI -->
        <div class="bg-white p-2 rounded-2xl shadow-md inline-flex items-center gap-2 border border-slate-200 overflow-x-auto no-scrollbar max-w-full">
            <button @click="activeTab = 'dashboard'" 
                    :class="activeTab === 'dashboard' ? 'bg-orange-500 text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-chart-pie"></i> Analitik Visual
            </button>
            <button @click="activeTab = 'list'" 
                    :class="activeTab === 'list' ? 'bg-orange-500 text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" 
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-list-ul"></i> Daftar & Monitoring RPS
            </button>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: DASHBOARD (ANALITIK & GRAFIK)                      -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'dashboard'" x-cloak x-transition.opacity.duration.300ms class="space-y-6 mt-4">
            <!-- KPI Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Ketersediaan</p>
                        <h3 class="text-3xl font-black text-slate-800"><?= $coverage ?? 0 ?>%</h3>
                        <p class="text-[10px] text-emerald-600 font-bold mt-1">Target 100%</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner"><i class="fas fa-chart-pie"></i></div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">RPS Terbit</p>
                        <h3 class="text-3xl font-black text-emerald-600"><?= $published ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-1">Siap Ajar</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner"><i class="fas fa-check-double"></i></div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Draft / Review</p>
                        <h3 class="text-3xl font-black text-orange-500"><?= $draft ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-1">Perlu Revisi</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl shadow-inner"><i class="fas fa-edit"></i></div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Belum Ada</p>
                        <h3 class="text-3xl font-black text-red-500"><?= $missing ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-1">Mata Kuliah</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center text-xl shadow-inner"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
            </div>

            <!-- Simple Chart -->
            <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-sm border border-slate-200 flex flex-col justify-center">
                <h4 class="font-black text-slate-800 text-sm mb-4 flex items-center gap-2"><div class="p-1.5 bg-orange-100 text-orange-500 rounded-lg"><i class="fas fa-chart-pie"></i></div> Distribusi Status Ketersediaan</h4>
                <div class="relative h-64"><canvas id="rpsChart"></canvas></div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 2: DAFTAR & MONITORING RPS                            -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'list'" x-cloak x-transition.opacity.duration.300ms>
            
            <!-- FILTER BAR & ACTION PRINT -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-6">
                <form action="<?= base_url('learning/rps') ?>" method="get" class="space-y-4">
                    <input type="hidden" name="tab" value="list">
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama / Kode MK</label>
                            <div class="relative">
                                <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Cari..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400"></i>
                            </div>
                        </div>

                        <!-- Filter Prodi -->
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Program Studi</label>
                            <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 focus:ring-0 transition truncate">
                                <option value="">-- Semua Prodi --</option>
                                <?php if(isset($prodis)): foreach($prodis as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= (($f_prodi ?? '') == $p['id']) ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Semester</label>
                            <select name="semester" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <option value="">Semua Semester</option>
                                <optgroup label="Berdasarkan Periode">
                                    <option value="ganjil" <?= (($f_semester ?? '') == 'ganjil') ? 'selected' : '' ?>>Ganjil (1, 3, 5, 7)</option>
                                    <option value="genap" <?= (($f_semester ?? '') == 'genap') ? 'selected' : '' ?>>Genap (2, 4, 6, 8)</option>
                                </optgroup>
                                <optgroup label="Berdasarkan Angka">
                                    <?php for($i=1; $i<=8; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((string)($f_semester ?? '') === (string)$i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                                    <?php endfor; ?>
                                </optgroup>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Status RPS</label>
                            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <option value="">Semua Status</option>
                                <option value="published" <?= (($f_status ?? '') == 'published') ? 'selected' : '' ?>>Published (Selesai)</option>
                                <option value="draft" <?= (($f_status ?? '') == 'draft') ? 'selected' : '' ?>>Draft (Review)</option>
                                <option value="empty" <?= (($f_status ?? '') == 'empty') ? 'selected' : '' ?>>Belum Ada</option>
                            </select>
                        </div>
                    </div>

                    <!-- ACTION BUTTONS DENGAN FORMACTION UNTUK CETAK -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-slate-100 mt-2">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-orange-500 transition shadow-md flex items-center gap-2">
                                <i class="fas fa-filter"></i> Terapkan Filter
                            </button>
                            <?php if(!empty($f_search) || !empty($f_prodi) || !empty($f_semester) || !empty($f_status)): ?>
                                <a href="<?= base_url('learning/rps?tab=list') ?>" class="bg-red-50 text-red-500 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 flex items-center gap-2" title="Reset Filter">
                                    <i class="fas fa-undo"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" formaction="<?= base_url('learning/rps/printList') ?>" formtarget="_blank" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-md border border-indigo-700 flex items-center gap-2 transition w-full sm:w-auto justify-center">
                                <i class="fas fa-print"></i> Cetak Daftar
                            </button>
                            <button type="submit" formaction="<?= base_url('learning/rps/printRecap') ?>" formtarget="_blank" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-md border border-emerald-700 flex items-center gap-2 transition w-full sm:w-auto justify-center">
                                <i class="fas fa-file-invoice"></i> Cetak Rekap
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden flex flex-col min-h-[400px]">
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                            <tr>
                                <th class="px-6 py-5 text-center w-12">No</th>
                                <th class="px-6 py-5">Mata Kuliah & Prodi</th>
                                <th class="px-6 py-5 text-center">Status RPS</th>
                                <!-- PERBAIKAN: Mengubah "Smt Berlaku" menjadi "Semester MK" -->
                                <th class="px-6 py-5 text-center">Semester MK</th>
                                <th class="px-6 py-5">Dosen Pengembang</th>
                                <th class="px-6 py-5 text-center w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php 
                                $pageName = isset($_GET['page_rps']) ? 'page_rps' : 'page';
                                $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1;
                                $perPage = 10; 
                                $no = ($currentPage - 1) * $perPage + 1;
                            ?>

                            <?php foreach($rps_list as $r): ?>
                            <?php $hasRps = !empty($r['rps_id']); ?>
                            <tr class="hover:bg-slate-50 transition duration-200 group">
                                
                                <td class="px-6 py-5 text-center font-bold text-slate-400 text-xs">
                                    <?= $no++ ?>
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center font-bold border shadow-sm <?= $hasRps ? 'bg-orange-50 text-orange-500 border-orange-100' : 'bg-slate-100 text-slate-400 border-slate-200' ?>">
                                            <?= substr($r['mk_name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-sm <?= $hasRps ? 'text-slate-800' : 'text-slate-500' ?> leading-tight mb-1"><?= $r['mk_name'] ?></div>
                                            
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <span class="text-[10px] font-mono text-slate-500 font-bold bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                                    <?= $r['mk_code'] ?>
                                                </span>
                                                <span class="text-[10px] font-bold text-slate-400 tracking-wide whitespace-nowrap">
                                                    • <?= $r['sks'] ?> SKS (<?= $r['credits_theory'] ?? 0 ?>T-<?= $r['credits_practicum'] ?? 0 ?>P-<?= $r['credits_field'] ?? 0 ?>L)
                                                </span>
                                            </div>
                                            <div class="text-[9px] text-slate-400 uppercase tracking-widest font-bold">
                                                <?= $r['prodi_name'] ?? 'MK UMUM' ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 text-center">
                                    <?php if($hasRps): ?>
                                        <?php if(($r['rps_status'] ?? '') == 'published'): ?>
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wide border border-emerald-100 whitespace-nowrap shadow-sm">
                                                <i class="fas fa-check-circle"></i> Published
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wide border border-blue-100 whitespace-nowrap shadow-sm">
                                                <i class="fas fa-pen-nib"></i> Draft
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-500 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wide border border-red-100 whitespace-nowrap shadow-sm">
                                            <i class="fas fa-times-circle"></i> Kosong
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- PERBAIKAN: Selalu tampilkan Semester Mata Kuliah -->
                                <td class="px-6 py-5 text-center">
                                    <div class="inline-flex flex-col items-center justify-center gap-1">
                                        <span class="text-xs font-bold text-slate-700 bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg shadow-sm">
                                            Smt <?= $r['default_semester'] ?>
                                        </span>
                                        <?php if($hasRps && !empty($r['semester_applied'])): ?>
                                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest" title="RPS diaplikasikan pada tahun akademik">
                                                Thn: <?= $r['semester_applied'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <?php if(!empty($r['dosen_name'])): ?>
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 shrink-0 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500 border border-slate-200">
                                                <?= substr($r['dosen_name'], 0, 1) ?>
                                            </div>
                                            <span class="text-xs font-bold text-slate-700 whitespace-nowrap"><?= $r['dosen_name'] ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-slate-300 text-xs italic font-medium">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-6 py-5 text-center">
                                    <?php if($hasRps): ?>
                                        <div class="flex items-center justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="/learning/rps/detail/<?= $r['rps_id'] ?>" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Lihat Detail RPS">
                                                <i class="fas fa-eye text-[10px]"></i>
                                            </a>
                                            <a href="/learning/rps/edit/<?= $r['rps_id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit RPS">
                                                <i class="fas fa-edit text-[10px]"></i>
                                            </a>
                                            <a href="/learning/rps/delete/<?= $r['rps_id'] ?>" onclick="return confirm('Hapus RPS ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Hapus RPS">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-center">
                                            <a href="/learning/rps/new?subject_id=<?= $r['subject_id'] ?>" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-orange-500 text-white text-[10px] font-bold uppercase tracking-wider hover:bg-orange-600 transition shadow-sm whitespace-nowrap">
                                                <i class="fas fa-plus"></i> Buat
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if(empty($rps_list)): ?>
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                                            <i class="fas fa-search text-slate-300 text-2xl"></i>
                                        </div>
                                        <p class="text-slate-600 font-bold text-base">Tidak ada mata kuliah / RPS ditemukan.</p>
                                        <p class="text-xs text-slate-400 mt-1">Silakan sesuaikan filter pencarian Anda.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Sesuai Filter: <?= count($rps_list) ?> / Keseluruhan: <?= $total_mk ?? 0 ?> MK</span>
                    <?php if (isset($pager)): ?>
                        <div class="ci-pagination">
                            <?= $pager->links('rps', 'default_full') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(document.getElementById('rpsChart')) {
            const ctx = document.getElementById('rpsChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Published', 'Draft', 'Belum Ada'],
                    datasets: [{
                        data: [<?= $published ?? 0 ?>, <?= $draft ?? 0 ?>, <?= $missing ?? 0 ?>],
                        backgroundColor: ['#10b981', '#f97316', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10, family: 'Inter', weight: 'bold' } } }
                    },
                    cutout: '75%'
                }
            });
        }
    });
</script>

<style>
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fadeInDown 0.3s ease-out forwards;
    }
</style>
<?= $this->endSection(); ?>