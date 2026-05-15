<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE PAGINATION (Sinkron dengan RPS) -->
<style>
    .ci-pagination ul { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0.5rem; list-style: none; padding: 0; margin: 0; }
    @media (max-width: 640px) { .ci-pagination ul { justify-content: center; } }
    .ci-pagination li a, .ci-pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: #ffffff; color: #64748b; font-size: 0.75rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
    .ci-pagination li a:hover { background-color: #f1f5f9; border-color: #cbd5e1; color: #0f172a; }
    .ci-pagination li.active a, .ci-pagination li.active span { background-color: #f97316; border-color: #f97316; color: #ffffff; }
    .ci-pagination li.disabled span { opacity: 0.5; cursor: not-allowed; background-color: #f8fafc; }
    [x-cloak] { display: none !important; }
</style>

<!-- ALPINE.JS STATE TERMASUK MODAL DISTRIBUSI -->
<div class="bg-slate-50 min-h-screen pb-20" x-data="{ 
        activeTab: '<?= $activeTab ?? 'list' ?>', 
        expandedId: null,
        showDistributeModal: false,
        distBankId: '',
        distBankType: '',
        distSubjectCode: ''
    }">
    
    <!-- 1. Header Hero -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 text-white relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <div class="p-1.5 bg-campus-orange rounded-lg">
                            <i class="fas fa-database text-white text-xs"></i>
                        </div>
                        <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">Master Data</h2>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">Bank <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Soal</span></h1>
                    <p class="text-slate-400 text-sm max-w-lg">Gudang soal terstandarisasi untuk ujian dan kuis. Tersinkronisasi dengan Mata Kuliah.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <button onclick="openCreateModal()" class="px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:bg-campus-orange hover:text-white transition flex items-center gap-2 transform hover:scale-105 shrink-0">
                        <i class="fas fa-plus-circle text-lg"></i> Buat Paket Cepat
                    </button>
                    <?php if(isset($activeYear) && $activeYear): ?>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg hidden md:block">
                        <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode</div>
                        <div class="text-lg font-black text-white"><?= $activeYear['name'] ?></div>
                        <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8 max-w-4xl">
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 flex items-center justify-between group hover:bg-white/20 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-orange-300 tracking-wider">Total Paket Dibuat</p>
                        <p class="text-2xl font-black mt-1"><?= $stats['total_banks'] ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-400">
                        <i class="fas fa-folder-open"></i>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 flex items-center justify-between group hover:bg-white/20 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-blue-300 tracking-wider">Total Butir Soal</p>
                        <p class="text-2xl font-black mt-1"><?= $stats['total_questions'] ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <i class="fas fa-list-ol"></i>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 flex items-center justify-between group hover:bg-white/20 transition">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-emerald-300 tracking-wider">Cakupan Mata Kuliah</p>
                        <p class="text-2xl font-black mt-1"><?= $stats['total_mk'] ?></p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Main Content Container -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- NAVIGASI TABULASI -->
        <div class="bg-white p-2 rounded-2xl shadow-md inline-flex items-center gap-2 border border-slate-200 mb-6 overflow-x-auto no-scrollbar max-w-full">
            <button @click="activeTab = 'dashboard'" :class="activeTab === 'dashboard' ? 'bg-campus-orange text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-chart-pie"></i> Analitik Visual
            </button>
            <button @click="activeTab = 'list'" :class="activeTab === 'list' ? 'bg-campus-orange text-white shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-100'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 outline-none whitespace-nowrap">
                <i class="fas fa-list-ul"></i> Daftar Bank Soal
            </button>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: DASHBOARD (ANALITIK & GRAFIK)                      -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'dashboard'" x-cloak x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <div class="p-1.5 bg-orange-100 text-orange-500 rounded-lg"><i class="fas fa-chart-bar"></i></div> Sebaran Paket Soal per Semester
                </h3>
                <div class="h-72 relative"><canvas id="chartSemester"></canvas></div>
            </div>
            <div class="bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-slate-200 flex flex-col justify-center">
                <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                    <div class="p-1.5 bg-blue-100 text-blue-500 rounded-lg"><i class="fas fa-chart-pie"></i></div> Tipe Evaluasi
                </h3>
                <div class="h-64 relative"><canvas id="chartType"></canvas></div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 2: DAFTAR BANK SOAL (FILTER & TABEL)                  -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'list'" x-cloak x-transition.opacity.duration.300ms>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-6">
                <form action="<?= base_url('learning/bank_soal') ?>" method="get">
                    <input type="hidden" name="tab" value="list">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-4">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama / Kode MK</label>
                            <div class="relative">
                                <input type="text" name="search" value="<?= esc($f_keyword ?? '') ?>" placeholder="Cari Mata Kuliah..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400"></i>
                            </div>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Program Studi</label>
                            <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <option value="">-- Semua Prodi --</option>
                                <?php if(!empty($prodis)): foreach($prodis as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= (($f_prodi ?? '') == $p['id']) ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Semester</label>
                            <select name="semester" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0 transition">
                                <option value="">Semua Semester</option>
                                <optgroup label="Berdasarkan Periode">
                                    <option value="ganjil" <?= (($f_semester ?? '') == 'ganjil') ? 'selected' : '' ?>>Ganjil</option>
                                    <option value="genap" <?= (($f_semester ?? '') == 'genap') ? 'selected' : '' ?>>Genap</option>
                                </optgroup>
                                <optgroup label="Berdasarkan Angka">
                                    <?php for($i=1; $i<=8; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((string)($f_semester ?? '') === (string)$i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                                    <?php endfor; ?>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="md:col-span-2 flex flex-col justify-end">
                            <button type="submit" class="w-full bg-slate-800 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-md flex items-center justify-center gap-2 h-[42px]">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </div>
                    <!-- ACTION CETAK -->
                    <div class="flex flex-wrap items-center justify-end gap-2 pt-4 border-t border-slate-100 mt-4">
                        <?php if(!empty($f_keyword) || !empty($f_semester) || !empty($f_prodi)): ?>
                            <a href="/learning/bank_soal?tab=list" class="bg-red-50 text-red-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 flex items-center gap-2">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        <?php endif; ?>
                        <button type="submit" formaction="<?= base_url('learning/bank_soal/printList') ?>" formtarget="_blank" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-md border border-indigo-700 flex items-center gap-2 transition">
                            <i class="fas fa-print"></i> Cetak Daftar
                        </button>
                        <button type="submit" formaction="<?= base_url('learning/bank_soal/printRecap') ?>" formtarget="_blank" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-md border border-emerald-700 flex items-center gap-2 transition">
                            <i class="fas fa-file-invoice"></i> Cetak Rekap
                        </button>
                    </div>
                </form>
            </div>

            <!-- Data Grid -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden flex flex-col min-h-[400px]">
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                            <tr>
                                <th class="px-6 py-5 text-center w-12">No</th>
                                <th class="px-6 py-5">Mata Kuliah</th>
                                <th class="px-6 py-5 text-center">Semester</th>
                                <th class="px-6 py-5 text-center">Ketersediaan Bank Soal</th>
                                <th class="px-6 py-5 text-center w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php 
                                $pageName = isset($_GET['page_bank_soal']) ? 'page_bank_soal' : 'page';
                                $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1;
                                $perPage = 10; 
                                $no = ($currentPage - 1) * $perPage + 1;
                            ?>

                            <?php foreach($subjects_list as $sub): ?>
                            <?php $mkBanks = $banks_map[$sub['id']] ?? []; ?>
                            <tr class="hover:bg-slate-50 transition duration-200 group">
                                <td class="px-6 py-5 text-center font-bold text-slate-400 text-xs"><?= $no++ ?></td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center font-bold border shadow-sm <?= !empty($mkBanks) ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-100 text-slate-400 border-slate-200' ?>">
                                            <?= substr($sub['name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-sm <?= !empty($mkBanks) ? 'text-slate-800' : 'text-slate-500' ?>"><?= $sub['name'] ?></div>
                                            <div class="text-[10px] font-mono text-slate-400 mt-1 bg-slate-100 inline-block px-1.5 py-0.5 rounded border border-slate-200">
                                                <?= $sub['code'] ?> • <?= $sub['credits'] ?> SKS
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1.5 border border-slate-200 rounded-lg shadow-sm">Smt <?= $sub['semester'] ?></span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <?php if(!empty($mkBanks)): ?>
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wide border border-emerald-100 whitespace-nowrap shadow-sm">
                                            <i class="fas fa-layer-group"></i> <?= count($mkBanks) ?> Paket
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-500 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wide border border-red-100 whitespace-nowrap shadow-sm">
                                            <i class="fas fa-times-circle"></i> KOSONG
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <?php if(!empty($mkBanks)): ?>
                                        <div class="flex justify-center gap-2">
                                            <button @click="expandedId = expandedId === <?= $sub['id'] ?> ? null : <?= $sub['id'] ?>" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider hover:bg-blue-600 hover:text-white transition shadow-sm border border-blue-100 whitespace-nowrap">
                                                <i class="fas" :class="expandedId === <?= $sub['id'] ?> ? 'fa-chevron-up' : 'fa-eye'"></i> Lihat
                                            </button>
                                            <button onclick="openCreateModal(<?= $sub['id'] ?>)" class="w-8 h-8 rounded-lg bg-campus-orange text-white border border-orange-500 flex items-center justify-center hover:bg-orange-600 transition-all shadow-sm" title="Tambah Paket Baru">
                                                <i class="fas fa-plus text-[10px]"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="flex justify-center">
                                            <button onclick="openCreateModal(<?= $sub['id'] ?>)" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-campus-orange text-white text-[10px] font-bold uppercase tracking-wider hover:bg-orange-600 transition shadow-sm whitespace-nowrap">
                                                <i class="fas fa-plus"></i> Buat Paket
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- ACCORDION ROW: Menampilkan Paket Soal -->
                            <?php if(!empty($mkBanks)): ?>
                            <tr x-show="expandedId === <?= $sub['id'] ?>" x-cloak class="bg-slate-50/80 border-b-2 border-campus-orange">
                                <td colspan="5" class="px-8 py-6">
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">
                                        Daftar Paket Soal: <?= $sub['name'] ?>
                                    </div>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-4">
                                        <?php foreach($mkBanks as $b): ?>
                                            <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-200 hover:-translate-y-1 transition-transform relative">
                                                <div class="absolute top-0 right-0 px-3 py-1 rounded-bl-xl text-[9px] font-black uppercase tracking-wider shadow-sm z-10 <?= $b['type'] == 'UTS' || $b['type'] == 'UAS' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' ?>">
                                                    <?= $b['type'] ?>
                                                </div>
                                                
                                                <h4 class="font-bold text-slate-800 line-clamp-1 mb-1 mt-1 pr-12 text-sm" title="<?= $b['title'] ?>"><?= $b['title'] ?></h4>
                                                <p class="text-[11px] text-slate-500 line-clamp-2 mb-4 leading-relaxed h-8"><?= $b['description'] ?: 'Tidak ada deskripsi.' ?></p>
                                                
                                                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                                                    <div class="text-[9px] text-slate-400">
                                                        <div class="flex items-center gap-1 mb-1"><i class="fas fa-user"></i> <?= substr($b['creator_name'] ?? 'System',0,12) ?></div>
                                                        <div class="flex items-center gap-1"><i class="far fa-clock"></i> <?= date('d M Y', strtotime($b['created_at'])) ?></div>
                                                    </div>
                                                    <div class="flex gap-1.5">
                                                        <!-- Tombol Hapus -->
                                                        <a href="<?= base_url('learning/bank_soal/delete/'.$b['id']) ?>" onclick="return confirm('Hapus paket soal ini?')" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition" title="Hapus">
                                                            <i class="fas fa-trash text-[10px]"></i>
                                                        </a>
                                                        
                                                        <!-- TOMBOL DISTRIBUSI BARU (MEMANGGIL MODAL ALPINE.JS) -->
                                                        <button type="button" @click="distBankId = '<?= $b['id'] ?>'; distBankType = '<?= $b['type'] ?>'; distSubjectCode = '<?= $sub['code'] ?>'; showDistributeModal = true" class="w-7 h-7 rounded-lg flex items-center justify-center text-blue-500 bg-blue-50 hover:bg-blue-600 hover:text-white transition border border-blue-100" title="Distribusikan ke LMS (Moodle Mode)">
                                                            <i class="fas fa-paper-plane text-[10px]"></i>
                                                        </button>

                                                        <!-- Tombol Kelola -->
                                                        <a href="<?= base_url('learning/bank_soal/manage/'.$b['id']) ?>" class="px-3 py-1.5 bg-slate-900 text-white rounded-lg text-[10px] font-bold hover:bg-campus-orange transition flex items-center gap-1 shadow-sm">
                                                            <i class="fas fa-edit"></i> Kelola
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php endforeach; ?>

                            <?php if(empty($subjects_list)): ?>
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100">
                                            <i class="fas fa-search text-slate-300 text-2xl"></i>
                                        </div>
                                        <p class="text-slate-600 font-bold text-base">Tidak ada mata kuliah ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Seluruh Mata Kuliah: <?= $stats['total_mk'] ?></span>
                    <?php if (isset($pager)): ?>
                        <div class="ci-pagination">
                            <?= $pager->links('bank_soal', 'default_full') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========================================================= -->
    <!-- MODAL DISTRIBUSI KE LMS (PENGATURAN MOODLE)               -->
    <!-- ========================================================= -->
    <div x-show="showDistributeModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0">
        <!-- Backdrop -->
        <div x-show="showDistributeModal" 
             x-transition.opacity.duration.300ms 
             class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" 
             @click="showDistributeModal = false"></div>
        
        <!-- Modal Content -->
        <div x-show="showDistributeModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
            
            <!-- Gunakan :action binding Vue/Alpine untuk URL dinamis -->
            <form :action="'<?= base_url('learning/bank_soal/distribute') ?>/' + distBankId" method="post" class="flex flex-col h-full">
                <?= csrf_field() ?>
                
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center shrink-0">
                    <h3 class="font-black text-slate-800 text-lg flex items-center gap-2">
                        <i class="fas fa-cog text-blue-600"></i> Pengaturan Ujian Moodle
                    </h3>
                    <button type="button" @click="showDistributeModal = false" class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center"><i class="fas fa-times"></i></button>
                </div>
                
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <p class="text-xs text-blue-700 leading-relaxed font-medium">
                            <i class="fas fa-info-circle mr-1"></i> Soal-soal ini akan dikirimkan ke seluruh kelas <strong>E-Learning</strong> yang sedang aktif pada semester ini untuk matakuliah <strong x-text="distSubjectCode"></strong>.
                        </p>
                    </div>

                    <!-- Gunakan template x-if untuk form dinamis (Tugas vs Ujian) -->
                    <template x-if="distBankType !== 'Tugas'">
                        <div>
                            <!-- Pengaturan Waktu Khusus Kuis/UTS/UAS -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Waktu Buka Ujian</label>
                                    <input type="datetime-local" name="start_time" required value="<?= date('Y-m-d\T08:00') ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Waktu Tutup Ujian</label>
                                    <input type="datetime-local" name="end_time" required value="<?= date('Y-m-d\T23:59') ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Durasi Mengerjakan (Menit)</label>
                                <!-- Auto set durasi berdasarkan tipe ujian yang dipilih -->
                                <input type="number" name="duration" :value="distBankType === 'UAS' ? 90 : (distBankType === 'UTS' ? 60 : 30)" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-black text-slate-800 text-center">
                            </div>

                            <!-- Fitur Acak Standar Moodle -->
                            <div class="grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 mt-2">
                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                                    <input type="checkbox" name="is_random_question" value="1" class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500 border-slate-300" checked>
                                    <span class="text-xs font-bold text-slate-700">Acak Urutan Soal</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                                    <input type="checkbox" name="is_random_option" value="1" class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500 border-slate-300" checked>
                                    <span class="text-xs font-bold text-slate-700">Acak Jawaban A-E</span>
                                </label>
                            </div>
                        </div>
                    </template>

                    <template x-if="distBankType === 'Tugas'">
                        <div>
                            <!-- Khusus Tugas / Esai -->
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tenggat Waktu (Due Date) Pengumpulan</label>
                            <input type="datetime-local" name="end_time" required value="<?= date('Y-m-d\T23:59', strtotime('+7 days')) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                        </div>
                    </template>
                </div>
                
                <div class="px-6 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0">
                    <button type="button" @click="showDistributeModal = false" class="px-6 py-2.5 text-slate-500 font-bold hover:bg-slate-200 rounded-xl text-sm transition">Batal</button>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-sm hover:bg-blue-700 shadow-lg transition flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i> Kirim ke Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- Modal Create -->
<div id="modalCreate" class="fixed inset-0 z-[60] hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
        <form action="<?= base_url('learning/bank_soal/create') ?>" method="post">
            <?= csrf_field() ?>
            <div class="px-8 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-black text-slate-800 text-lg flex items-center gap-2"><i class="fas fa-folder-plus text-campus-orange"></i> Buat Paket Soal</h3>
                <button type="button" onclick="closeCreateModal()" class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-8 space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Mata Kuliah Target</label>
                    <select name="subject_id" id="modalSubjectSelect" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach($all_subjects as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['code'] ?> - <?= $s['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Judul Paket Soal</label>
                    <input type="text" name="title" placeholder="Contoh: Bank Soal UTS Ganjil 2026" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange text-sm font-bold text-slate-700">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tipe Ujian</label>
                        <select name="type" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange text-sm font-bold text-slate-700 bg-white">
                            <option value="Latihan">Latihan / Tugas</option>
                            <option value="Kuis">Kuis</option>
                            <option value="UTS">UTS (Ujian Tengah Smt)</option>
                            <option value="UAS">UAS (Ujian Akhir Smt)</option>
                            <option value="Tugas">Tugas (Esai)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Ringkas (Opsional)</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange text-sm text-slate-600" placeholder="Bab 1 sampai 4..."></textarea>
                </div>
            </div>
            <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" onclick="closeCreateModal()" class="px-6 py-2.5 text-slate-500 font-bold hover:bg-slate-200 rounded-xl text-sm transition">Batal</button>
                <button type="submit" class="px-8 py-2.5 bg-campus-dark text-white font-bold rounded-xl text-sm hover:bg-emerald-600 shadow-lg transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT INISIALISASI CHART -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart Kategori (Doughnut)
        <?php $lC=[]; $vC=[]; if(isset($chartType)) { foreach($chartType as $c){$lC[]=$c['type']; $vC[]=$c['total'];} } ?>
        if(document.getElementById('chartType')) {
            new Chart(document.getElementById('chartType').getContext('2d'), { 
                type: 'doughnut', 
                data: { 
                    labels: <?= json_encode($lC) ?>, 
                    datasets: [{ 
                        data: <?= json_encode($vC) ?>, 
                        backgroundColor: ['#3b82f6', '#10b981', '#ef4444', '#f59e0b', '#8b5cf6'], 
                        borderWidth: 0 
                    }] 
                }, 
                options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: {size: 10, family:'Inter', weight: 'bold'} } } } } 
            });
        }

        // Chart Semester (Bar)
        <?php $lS=[]; $vS=[]; if(isset($chartSemester)) { foreach($chartSemester as $s){$lS[]='Smt '.$s['semester']; $vS[]=$s['total_banks'];} } ?>
        if(document.getElementById('chartSemester')) {
            new Chart(document.getElementById('chartSemester').getContext('2d'), { 
                type: 'bar', 
                data: { 
                    labels: <?= json_encode($lS) ?>, 
                    datasets: [{ 
                        label: 'Total Paket Soal', 
                        data: <?= json_encode($vS) ?>, 
                        backgroundColor: '#f97316', 
                        borderRadius: 4 
                    }] 
                }, 
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { borderDash: [4, 4] } }, x: { grid: { display: false } } } } 
            });
        }
    });

    function openCreateModal(subjectId = null) {
        const modal = document.getElementById('modalCreate');
        const select = document.getElementById('modalSubjectSelect');
        if(subjectId) select.value = subjectId; else select.value = '';
        modal.classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('modalCreate').classList.add('hidden');
    }
</script>

<?= $this->endSection(); ?>