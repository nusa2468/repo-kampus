<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- STYLE KHUSUS UNTUK PAGINATION CI4 BAWAAN -->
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
</style>

<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-8 mb-10">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-green uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-green animate-pulse"></span>
                        Academic Operations
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Jadwal <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Perkuliahan</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Tahun Akademik: <span class="text-white font-bold"><?= esc($activeYear['name'] ?? 'Belum Diatur') ?></span> (<?= esc($activeYear['semester'] ?? '-') ?>)
                    </p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <div class="bg-white/5 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[100px]">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-1">Total Kelas</p>
                        <p class="text-2xl font-black text-white"><?= count($schedules) ?></p>
                    </div>
                    
                    <!-- TOMBOL AUTO GENERATE BARU -->
                    <form action="<?= base_url('academic/schedules/autoGenerate') ?>" method="post" onsubmit="return confirm('Sistem akan menarik semua Mata Kuliah (berdasarkan semester ganjil/genap saat ini) dan meratakan beban tugas mengajar Dosen. Lanjutkan?')" class="m-0 flex items-stretch">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-6 py-4 bg-emerald-600 text-white rounded-2xl font-bold text-sm shadow-xl hover:bg-emerald-700 transition-all flex items-center gap-2">
                            <i class="fas fa-magic"></i> Auto-Generate
                        </button>
                    </form>

                    <a href="/academic/schedules/new" class="px-6 py-4 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:shadow-2xl hover:bg-campus-orange hover:text-white transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        <span>Terbitkan Manual</span>
                    </a>
                </div>
            </div>
            
            <!-- Flash Message Success -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="bg-emerald-500/20 border border-emerald-500/50 backdrop-blur-md text-emerald-100 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-400"></i>
                    <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>
            <!-- Flash Message Error -->
            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-500/20 border border-red-500/50 backdrop-blur-md text-red-100 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3 mt-3">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                    <span class="font-bold text-sm"><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. STATISTICS & FILTERS -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Filter Card (3 Cols) -->
            <div class="lg:col-span-3 bg-white rounded-3xl shadow-xl border border-slate-200 p-6 flex flex-col justify-center">
                <form action="" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Cari Mata Kuliah</label>
                        <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Nama/Kode MK/Dosen..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-0 focus:border-campus-orange font-bold text-slate-600 transition">
                        <i class="fas fa-search absolute left-4 top-8 text-slate-300 text-xs"></i>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Program Studi</label>
                        <select name="prodi_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 transition">
                            <option value="">Semua Prodi</option>
                            <?php foreach($prodi_list as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= ($f_prodi ?? '') == $p['id'] ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Hari</label>
                        <select name="day" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 transition">
                            <option value="">Semua Hari</option>
                            <?php $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; foreach($days as $d): ?>
                                <option value="<?= $d ?>" <?= ($f_day ?? '') == $d ? 'selected' : '' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-campus-orange transition shadow-lg h-[42px] flex items-center justify-center gap-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <?php if(!empty($f_search) || !empty($f_prodi) || !empty($f_day)): ?>
                            <a href="/academic/schedules" class="bg-red-50 text-red-500 p-2.5 rounded-xl hover:bg-red-100 hover:text-red-600 transition h-[42px] w-[42px] flex items-center justify-center shrink-0" title="Reset Filter">
                                <i class="fas fa-undo"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Mini Chart (1 Col) -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6 flex flex-col items-center justify-center">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Distribusi Hari</h4>
                <div class="h-24 w-full">
                    <canvas id="dayDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 3. MAIN DATA TABLE -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden flex flex-col min-h-[400px]">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="px-6 py-5 text-center w-12">No</th>
                            <th class="px-6 py-5">Prodi</th>
                            <th class="px-6 py-5">Hari & Waktu</th>
                            <th class="px-6 py-5">Mata Kuliah</th>
                            <th class="px-6 py-5">Dosen Pengampu</th>
                            <th class="px-6 py-5 text-center">Ruang / Kelas</th>
                            <th class="px-6 py-5 text-center">Kuota</th>
                            <th class="px-6 py-5 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($schedules)): ?>
                            <tr>
                                <td colspan="8" class="p-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300 border-2 border-dashed border-slate-200">
                                            <i class="fas fa-calendar-times text-3xl"></i>
                                        </div>
                                        <p class="text-slate-500 font-bold text-base">Belum ada jadwal yang ditemukan.</p>
                                        <p class="text-slate-400 text-xs mt-1">Gunakan tombol <strong>Auto-Generate</strong> di atas untuk memplot kelas otomatis.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                                $pageName = isset($_GET['page_schedules']) ? 'page_schedules' : 'page';
                                $currentPage = isset($_GET[$pageName]) ? (int)$_GET[$pageName] : 1;
                                $perPage = 15; // Sesuai Controller
                                $no = ($currentPage - 1) * $perPage + 1;
                                foreach($schedules as $s): 
                            ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400"><?= $no++ ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded bg-slate-100 text-slate-500 font-bold text-[9px] uppercase border border-slate-200 whitespace-nowrap">
                                        <?= esc($s['prodi_code'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-black text-slate-800 text-base"><?= esc($s['day']) ?></div>
                                    <div class="text-xs text-campus-orange font-bold font-mono bg-orange-50 px-1.5 py-0.5 rounded inline-block mt-0.5"><?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 group-hover:text-campus-orange transition"><?= esc($s['subject_name']) ?></div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5"><?= esc($s['subject_code']) ?> • Smt <?= $s['mk_semester'] ?? '-' ?> • <?= $s['sks'] ?> SKS</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500 border border-slate-200 shrink-0">
                                            <?= substr($s['lecturer_name'] ?? 'T', 0, 1) ?>
                                        </div>
                                        <span class="font-medium text-slate-700 text-xs"><?= esc($s['lecturer_name'] ?? 'TBA (Belum Diplot)') ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded font-bold text-[10px] border border-blue-100 mb-1">
                                            <?= esc($s['room_code'] ?? 'TBA') ?>
                                        </span>
                                        <span class="text-[9px] text-slate-400 uppercase font-black tracking-tighter bg-slate-100 px-2 rounded">Kelas <?= esc($s['class_name']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-slate-600">
                                    <?= $s['quota'] ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="/academic/schedules/edit/<?= $s['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition shadow-sm flex items-center justify-center border border-blue-100" title="Edit Jadwal">
                                            <i class="fas fa-edit text-[10px]"></i>
                                        </a>
                                        <a href="/academic/schedules/delete/<?= $s['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini? Hal ini dapat mempengaruhi KRS Mahasiswa.')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition shadow-sm flex items-center justify-center border border-red-100" title="Hapus Jadwal">
                                            <i class="fas fa-trash-alt text-[10px]"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- 4. PAGINATION FOOTER -->
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    Menampilkan Total Kelas: <?= count($schedules) ?>
                </p>
                <div class="ci-pagination">
                    <?php if(isset($pager)): ?>
                        <?= $pager->links('schedules', 'default_full') ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('dayDistributionChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                datasets: [{
                    label: 'Kelas',
                    data: [<?= implode(',', $day_stats ?? [0,0,0,0,0,0]) ?>],
                    backgroundColor: '#f97316',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, display: false },
                    x: { grid: { display: false }, ticks: { font: { size: 9, weight: 'bold', family: 'Inter' } } }
                }
            }
        });
    });
</script>
<?= $this->endSection(); ?>