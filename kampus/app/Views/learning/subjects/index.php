<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE KHUSUS UNTUK MERAPIHKAN PAGINATION CI4 BAWAAN -->
<style>
    .ci-pagination ul {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    @media (max-width: 640px) {
        .ci-pagination ul { justify-content: center; }
    }
    .ci-pagination li a,
    .ci-pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0; 
        background-color: #ffffff;
        color: #64748b; 
        font-size: 0.75rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .ci-pagination li a:hover {
        background-color: #f1f5f9; 
        border-color: #cbd5e1; 
        color: #0f172a; 
    }
    .ci-pagination li.active a,
    .ci-pagination li.active span {
        background-color: #f97316; 
        border-color: #f97316;
        color: #ffffff;
    }
    .ci-pagination li.disabled span {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #f8fafc;
    }
    [x-cloak] { display: none !important; }
</style>

<!-- STATE MANAJEMEN TAB DENGAN ALPINE.JS -->
<div class="bg-slate-50 min-h-screen pb-20" x-data="{ activeTab: '<?= $activeTab ?? 'list' ?>' }">
    
    <!-- 1. HEADER HERO & KPI -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-orange-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-orange-500 rounded-lg"><i class="fas fa-book-open text-white text-xs"></i></div>
                        <h2 class="text-xs font-bold text-orange-400 uppercase tracking-widest">Academic System</h2>
                    </div>
                    <h1 class="text-3xl font-black mb-1">Master Mata Kuliah</h1>
                    <p class="text-slate-400 text-sm">Klasifikasi Akademik, Vokasi & Persebaran SKS Kurikulum.</p>
                </div>
                <a href="<?= base_url('learning/subjects/new') ?>" class="px-5 py-2.5 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-lg hover:bg-orange-500 hover:text-white transition flex items-center gap-2 shrink-0">
                    <i class="fas fa-plus-circle"></i> Tambah Matkul
                </a>
            </div>
            
            <!-- KPI CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8 mb-4">
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-orange-300 tracking-widest mb-1">Total Mata Kuliah</p>
                        <p class="text-3xl font-black text-white tracking-tight"><?= number_format($stats['total_mk'] ?? 0) ?> <span class="text-sm text-slate-400 font-normal">MK</span></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-orange-500/20 flex items-center justify-center text-orange-300 border border-orange-500/30">
                        <i class="fas fa-layer-group text-2xl"></i>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-emerald-300 tracking-widest mb-1">Total Beban SKS Keseluruhan</p>
                        <p class="text-3xl font-black text-emerald-400 tracking-tight"><?= number_format($stats['total_sks'] ?? 0) ?> <span class="text-sm text-emerald-600 font-normal">SKS</span></p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 border border-emerald-500/30">
                        <i class="fas fa-weight-hanging text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-10 space-y-6">
        
        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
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
                <i class="fas fa-list-ul"></i> Daftar & Manajemen MK
            </button>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: DASHBOARD (ANALITIK & GRAFIK)                      -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'dashboard'" x-cloak x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <div class="p-1.5 bg-orange-100 text-orange-500 rounded-lg"><i class="fas fa-chart-bar"></i></div> Sebaran SKS per Semester
                </h3>
                <div class="h-72 relative"><canvas id="chartSemester"></canvas></div>
            </div>
            <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200 flex flex-col justify-center">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <div class="p-1.5 bg-indigo-100 text-indigo-500 rounded-lg"><i class="fas fa-chart-pie"></i></div> Kategori Matakuliah
                </h3>
                <div class="h-64 relative"><canvas id="chartCategory"></canvas></div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 2: DAFTAR MATA KULIAH (FILTER & TABEL)                -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'list'" x-cloak x-transition.opacity.duration.300ms>
            
            <!-- FILTER BAR SUPER LENGKAP -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-6">
                <form action="<?= base_url('learning/subjects') ?>" method="get" class="space-y-4">
                    <input type="hidden" name="tab" value="list">
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <!-- Pencarian Nama/Kode -->
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Pencarian</label>
                            <div class="relative">
                                <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Kode / Nama MK..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400"></i>
                            </div>
                        </div>

                        <!-- Filter Prodi -->
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Program Studi</label>
                            <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 transition truncate">
                                <option value="">-- Semua Prodi --</option>
                                <?php if(isset($prodis)): foreach($prodis as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= (($f_prodi ?? $filter_prodi ?? '') == $p['id']) ? 'selected' : '' ?>>
                                        <?= $p['level'] ?> - <?= $p['name'] ?>
                                    </option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        
                        <!-- Filter Jenjang -->
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Jenjang</label>
                            <select name="level" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 transition">
                                <option value="">-- Semua --</option>
                                <optgroup label="Vokasi">
                                    <option value="D3" <?= (($f_level ?? $filter_level ?? '') == 'D3') ? 'selected' : '' ?>>D3</option>
                                    <option value="D4" <?= (($f_level ?? $filter_level ?? '') == 'D4') ? 'selected' : '' ?>>D4</option>
                                </optgroup>
                                <optgroup label="Akademik">
                                    <option value="S1" <?= (($f_level ?? $filter_level ?? '') == 'S1') ? 'selected' : '' ?>>S1</option>
                                    <option value="S2" <?= (($f_level ?? $filter_level ?? '') == 'S2') ? 'selected' : '' ?>>S2</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Filter Semester -->
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Semester</label>
                            <select name="semester" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 transition">
                                <option value="">-- Semua --</option>
                                <optgroup label="Berdasarkan Periode">
                                    <option value="ganjil" <?= (($f_semester ?? $filter_semester ?? '') === 'ganjil') ? 'selected' : '' ?>>Ganjil</option>
                                    <option value="genap" <?= (($f_semester ?? $filter_semester ?? '') === 'genap') ? 'selected' : '' ?>>Genap</option>
                                </optgroup>
                                <optgroup label="Per Angka">
                                    <?php for($i=1; $i<=8; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((string)($f_semester ?? $filter_semester ?? '') === (string)$i) ? 'selected' : '' ?>>Smt <?= $i ?></option>
                                    <?php endfor; ?>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Filter Kategori -->
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Kategori</label>
                            <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-orange-500 bg-slate-50 font-bold text-slate-600 transition truncate">
                                <option value="">-- Semua --</option>
                                <?php if(isset($categories)): foreach($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= (($f_category ?? '') == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- ACTION BUTTONS: CARI, RESET, & CETAK (Terintegrasi dgn Filter) -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-slate-100 mt-2">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-orange-500 transition shadow-md flex items-center gap-2">
                                <i class="fas fa-filter"></i> Terapkan Filter
                            </button>
                            <?php if(!empty($f_search) || !empty($f_prodi) || !empty($filter_prodi) || !empty($f_level) || !empty($filter_level) || !empty($f_semester) || !empty($f_category)): ?>
                                <a href="<?= base_url('learning/subjects?tab=list') ?>" class="bg-red-50 text-red-500 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 flex items-center gap-2" title="Reset Filter">
                                    <i class="fas fa-undo"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <!-- TOMBOL CETAK MENGGUNAKAN FORMACTION AGAR MEMBAWA PARAMETER FILTER -->
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" formaction="<?= base_url('learning/subjects/printList') ?>" formtarget="_blank" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-md border border-indigo-700 flex items-center gap-2 transition w-full sm:w-auto justify-center">
                                <i class="fas fa-print"></i> Cetak Daftar
                            </button>
                            <button type="submit" formaction="<?= base_url('learning/subjects/printRecap') ?>" formtarget="_blank" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-md border border-emerald-700 flex items-center gap-2 transition w-full sm:w-auto justify-center">
                                <i class="fas fa-file-invoice"></i> Cetak Rekap SKS
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TABLE LIST MK DENGAN KLASIFIKASI VOKASI/AKADEMIK/PROFESI -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col min-h-[400px]">
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider font-black text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-5 text-center w-12">No</th>
                                <th class="px-6 py-5">Program Studi & Jenjang</th>
                                <th class="px-6 py-5">Kode</th>
                                <th class="px-6 py-5">Mata Kuliah</th>
                                <!-- PERBAIKAN: Header SKS dengan info tambahan T-P-L -->
                                <th class="px-6 py-5 text-center">SKS (T-P-L)</th>
                                <th class="px-6 py-5 text-center">Smt</th>
                                <th class="px-6 py-5">Kategori</th>
                                <th class="px-6 py-5 text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php 
                                // LOGIKA PAGINATION NUMBERING (Otomatis menyesuaikan page active)
                                $pageName = isset($_GET['page_subjects']) ? 'page_subjects' : 'page';
                                $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1;
                                $perPage = 10; // Sesuai limit di controller ($builder->paginate(10))
                                $no = ($currentPage - 1) * $perPage + 1;
                            ?>

                            <?php foreach($subjects as $sub): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center font-bold text-slate-400 text-xs"><?= $no++ ?></td>

                                <!-- Prodi & Klasifikasi Jenjang -->
                                <td class="px-6 py-4">
                                    <?php if(isset($sub['prodi_name']) && $sub['prodi_name']): ?>
                                        <div class="flex flex-col items-start gap-1.5">
                                            <span class="font-bold text-slate-700 leading-tight"><?= $sub['prodi_name'] ?></span>
                                            <?php 
                                                // Identifikasi Tipe Pendidikan untuk Badge
                                                $level = $sub['prodi_level'] ?? '-';
                                                $eduType = 'Akademik';
                                                if(in_array($level, ['D3', 'D4'])) $eduType = 'Vokasi';
                                                elseif(in_array($level, ['Profesi', 'Sp-1', 'Sp-2'])) $eduType = 'Profesi';
                                                elseif($level == '-') $eduType = '-';

                                                // Penentuan Warna Badge
                                                $lvlColor = 'bg-blue-50 text-blue-700 border-blue-200'; // Akademik
                                                if($eduType == 'Vokasi') $lvlColor = 'bg-purple-50 text-purple-700 border-purple-200';
                                                elseif($eduType == 'Profesi') $lvlColor = 'bg-orange-50 text-orange-700 border-orange-200';
                                            ?>
                                            <span class="<?= $lvlColor ?> px-2 py-0.5 rounded font-bold text-[9px] border uppercase tracking-wider whitespace-nowrap">
                                                Program <?= $level ?> (<?= $eduType ?>)
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <span class="bg-slate-100 text-slate-500 px-2 py-1 rounded font-bold text-[10px] border border-slate-200 whitespace-nowrap">MK UMUM / INSTITUSI</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Kode -->
                                <td class="px-6 py-4 font-mono font-bold text-orange-500 whitespace-nowrap text-xs">
                                    <?= $sub['code'] ?>
                                </td>

                                <!-- Nama Mata Kuliah -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-sm group-hover:text-orange-600 transition-colors"><?= $sub['name'] ?></div>
                                    <?php if(!empty($sub['description'])): ?>
                                        <div class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[200px]" title="<?= esc($sub['description']) ?>">
                                            <?= $sub['description'] ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- PERBAIKAN: Kolom SKS dengan rincian (T-P-L) -->
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded font-black text-xs border border-slate-200 mb-1 leading-none shadow-sm">
                                            <?= $sub['credits'] ?>
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-400 whitespace-nowrap tracking-widest">
                                            (<?= $sub['credits_theory'] ?? 0 ?>T - <?= $sub['credits_practicum'] ?? 0 ?>P - <?= $sub['credits_field'] ?? 0 ?>L)
                                        </span>
                                    </div>
                                </td>

                                <!-- Semester -->
                                <td class="px-6 py-4 text-center">
                                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-1 rounded-lg">
                                        <?= $sub['semester'] ?>
                                    </span>
                                </td>

                                <!-- Kategori -->
                                <td class="px-6 py-4">
                                    <span class="text-[10px] font-bold text-slate-500 uppercase whitespace-nowrap">
                                        <?= $sub['category'] ?>
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="/learning/subjects/edit/<?= $sub['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit Data">
                                            <i class="fas fa-edit text-[10px]"></i>
                                        </a>
                                        <a href="/learning/subjects/delete/<?= $sub['id'] ?>" onclick="return confirm('Hapus mata kuliah ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Data">
                                            <i class="fas fa-trash-alt text-[10px]"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(empty($subjects)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-20">
                                    <div class="flex flex-col items-center">
                                        <div class="h-20 w-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100 text-slate-300">
                                            <i class="fas fa-book-open text-3xl"></i>
                                        </div>
                                        <p class="text-slate-600 font-bold text-lg">Tidak ada mata kuliah ditemukan.</p>
                                        <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto leading-relaxed">Coba ubah filter pencarian Anda atau tambahkan mata kuliah baru.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION WRAPPER -->
                <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Mata Kuliah Ditampilkan: <?= count($subjects) ?></span>
                    <?php if (isset($pager)): ?>
                        <div class="ci-pagination">
                            <?= $pager->links('subjects', 'default_full') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- INISIALISASI CHART.JS -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart Beban SKS per Semester (Bar)
        <?php $lS=[]; $vS=[]; if(isset($chartSemester)) { foreach($chartSemester as $s){$lS[]='Smt '.$s['semester']; $vS[]=$s['total_sks'];} } ?>
        if(document.getElementById('chartSemester')) {
            new Chart(document.getElementById('chartSemester').getContext('2d'), { 
                type: 'bar', 
                data: { 
                    labels: <?= json_encode($lS) ?>, 
                    datasets: [{ 
                        label: 'Beban SKS', 
                        data: <?= json_encode($vS) ?>, 
                        backgroundColor: '#f97316', 
                        borderRadius: 4 
                    }] 
                }, 
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } } 
            });
        }
        
        // Chart Kategori Matakuliah (Doughnut)
        <?php $lC=[]; $vC=[]; if(isset($chartCategory)) { foreach($chartCategory as $c){$lC[]=$c['category']; $vC[]=$c['total'];} } ?>
        if(document.getElementById('chartCategory')) {
            new Chart(document.getElementById('chartCategory').getContext('2d'), { 
                type: 'doughnut', 
                data: { 
                    labels: <?= json_encode($lC) ?>, 
                    datasets: [{ 
                        data: <?= json_encode($vC) ?>, 
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#6366f1', '#ec4899'], 
                        borderWidth: 0 
                    }] 
                }, 
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    cutout: '70%', 
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: {size: 9, family:'Inter'} } } } 
                } 
            });
        }
    });
</script>

<?= $this->endSection(); ?>