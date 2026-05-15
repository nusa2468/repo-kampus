<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-campus-orange/20 to-transparent rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-campus-green/20 to-transparent rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-green uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-green animate-pulse"></span>
                        Student Database
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Data <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Mahasiswa</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Pangkalan data pokok mahasiswa, aktivitas akademik, dan status kelulusan terintegrasi PDDikti.
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <a href="https://pddikti.kemdiktisaintek.go.id" target="_blank" class="px-5 py-3 rounded-2xl bg-white/5 border border-white/10 text-slate-300 font-bold text-xs hover:bg-white/10 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-globe"></i> Cek PDDikti
                    </a>
                    <a href="/student/mahasiswa/new" class="group relative px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:shadow-2xl hover:bg-campus-orange hover:text-white transition-all duration-300 overflow-hidden flex items-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        <span>Mahasiswa Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-24 relative z-20">

        <!-- KPI Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Mahasiswa</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= number_format($stats['total'] ?? 0) ?></h3>
                    <p class="text-[10px] text-campus-orange font-bold mt-1">Terdaftar</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-campus-orange flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Aktif</p>
                    <h3 class="text-3xl font-black text-emerald-600"><?= number_format($stats['aktif'] ?? 0) ?></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Sistem Akademik</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Lulusan</p>
                    <h3 class="text-3xl font-black text-blue-600"><?= number_format($stats['lulus'] ?? 0) ?></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Alumni</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition duration-300">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">DO / Keluar</p>
                    <h3 class="text-3xl font-black text-red-500"><?= number_format($stats['keluar'] ?? 0) ?></h3>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Non-Aktif</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-user-times"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Filter Section -->
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-filter text-campus-orange"></i> Filter Pencarian
                    </h3>
                </div>
                
                <form action="" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2 relative">
                        <input type="text" name="search" value="<?= esc($f_search ?? '') ?>" placeholder="Cari Nama atau NIM..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 font-bold text-slate-600">
                        <i class="fas fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                    </div>

                    <!-- Prodi -->
                    <div>
                        <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0">
                            <option value="">-- Semua Prodi --</option>
                            <?php foreach($prodis as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (isset($f_prodi) && $f_prodi == $p['id']) ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Angkatan -->
                    <div>
                        <select name="angkatan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0">
                            <option value="">-- Angkatan --</option>
                            <?php 
                            $currentYear = date('Y');
                            for($y = $currentYear; $y >= $currentYear - 7; $y--): ?>
                                <option value="<?= $y ?>" <?= (isset($f_angkatan) && $f_angkatan == $y) ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="md:col-span-2">
                         <div class="flex gap-2">
                            <select name="status" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600 focus:ring-0">
                                <option value="">-- Status --</option>
                                <?php
                                    $allStatus = ['Aktif', 'Lulus', 'Cuti', 'Drop Out', 'Keluar'];
                                    foreach($allStatus as $s) {
                                        $selected = (isset($f_status) && $f_status == $s) ? 'selected' : '';
                                        echo "<option value=\"$s\" $selected>$s</option>";
                                    }
                                ?>
                            </select>
                            
                            <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-md flex items-center justify-center gap-2">
                                <i class="fas fa-filter"></i>
                            </button>
                            <?php if((isset($f_search) && $f_search) || (isset($f_prodi) && $f_prodi) || (isset($f_status) && $f_status) || (isset($f_angkatan) && $f_angkatan)): ?>
                                <a href="/student/mahasiswa" class="bg-red-50 text-red-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 flex items-center justify-center" title="Reset">
                                    <i class="fas fa-undo"></i>
                                </a>
                            <?php endif; ?>
                         </div>
                    </div>
                </form>
            </div>

            <!-- Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 flex flex-col justify-center">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center">Sebaran Status Mahasiswa</h4>
                <div class="relative h-40">
                    <canvas id="studentStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 3. DATA TABLE CARD -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3 animate-fade-in-down">
                <div class="w-8 h-8 bg-emerald-200 rounded-full flex items-center justify-center text-emerald-700">
                    <i class="fas fa-check"></i>
                </div>
                <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200 tracking-wider">
                        <tr>
                            <!-- TAMBAHAN: Kolom No -->
                            <th class="px-6 py-5 w-16 text-center">No</th>
                            <th class="px-6 py-5">Identitas Mahasiswa</th>
                            <th class="px-6 py-5">Program Studi</th>
                            <th class="px-6 py-5 text-center">Angkatan</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($students)): ?>
                        <tr>
                            <!-- UBAH: Colspan dari 5 menjadi 6 karena ketambahan Kolom No -->
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 border-2 border-dashed border-slate-200 text-slate-300">
                                        <i class="fas fa-user-graduate text-3xl"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-700">Belum ada Data Mahasiswa</h3>
                                    <p class="text-sm text-slate-400 mt-1 max-w-xs mx-auto">Silakan input data mahasiswa baru atau sesuaikan filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <!-- KALKULASI PENOMORAN CERDAS -->
                            <?php 
                                $page = isset($pager) ? ($pager->getCurrentPage('students') ?? 1) : 1;
                                $perPage = isset($pager) ? ($pager->getPerPage('students') ?? 10) : 10;
                                $no = 1 + ($perPage * ($page - 1));
                            ?>
                            <?php foreach($students as $s): ?>
                            <tr class="hover:bg-slate-50 transition duration-200 group">
                                
                                <!-- TAMBAHAN: Cell Nomor Urut -->
                                <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-400 group-hover:text-campus-orange transition-colors">
                                    <?= $no++ ?>
                                </td>

                                <!-- Identitas -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full overflow-hidden border border-slate-200 shadow-sm flex-shrink-0 bg-slate-100">
                                            <?php if(!empty($s['photo'])): ?>
                                                <img src="/uploads/students/<?= $s['photo'] ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($s['name']) ?>&background=f8fafc&color=475569&bold=true" class="w-full h-full object-cover">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-sm md:text-base"><?= $s['name'] ?></div>
                                            <div class="text-[10px] text-campus-orange font-mono font-bold flex items-center gap-1 mt-0.5">
                                                <?= $s['nim'] ?>
                                                <span class="text-slate-300">|</span>
                                                <span class="text-slate-400 font-normal"><?= $s['gender'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Prodi -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700"><?= $s['prodi_name'] ?></div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        <span class="bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                            <?= $s['prodi_level'] ?? '-' ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- Angkatan -->
                                <td class="px-6 py-4 text-center">
                                    <span class="font-mono font-bold text-slate-600 bg-slate-50 px-2 py-1 rounded border border-slate-100">
                                        <?= $s['entry_year'] ?>
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                        $statusColor = 'bg-slate-100 text-slate-500 border-slate-200';
                                        if($s['status'] == 'Aktif') $statusColor = 'bg-emerald-50 text-emerald-600 border-emerald-100';
                                        elseif($s['status'] == 'Lulus') $statusColor = 'bg-blue-50 text-blue-600 border-blue-100';
                                        elseif($s['status'] == 'Cuti') $statusColor = 'bg-orange-50 text-orange-600 border-orange-100';
                                        elseif(in_array($s['status'], ['Drop Out', 'Keluar'])) $statusColor = 'bg-red-50 text-red-600 border-red-100';
                                    ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border shadow-sm <?= $statusColor ?>">
                                        <?php if($s['status'] == 'Aktif'): ?>
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <?php endif; ?>
                                        <?= $s['status'] ?>
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-100 xl:opacity-0 xl:group-hover:opacity-100 transition-opacity duration-300">
                                        <a href="/student/mahasiswa/detail/<?= $s['id'] ?>" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 border border-slate-200 flex items-center justify-center hover:bg-slate-800 hover:text-white transition-all shadow-sm" title="Lihat Detail">
                                            <i class="fas fa-id-card text-xs"></i>
                                        </a>
                                        <a href="https://pddikti.kemdiktisaintek.go.id/search?q=<?= urlencode($s['name']) ?>" target="_blank" class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 border border-orange-100 flex items-center justify-center hover:bg-orange-600 hover:text-white transition-all shadow-sm" title="Cari di PDDikti">
                                            <i class="fas fa-search-location text-xs"></i>
                                        </a>
                                        <a href="/student/mahasiswa/edit/<?= $s['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit Data">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Info & Links -->
            <div class="p-6 border-t border-slate-100 bg-slate-50 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-xs text-slate-500 font-medium">
                    <?php if(isset($pager)): ?>
                        Total Data: <span class="font-bold text-slate-800 text-sm"><?= number_format($stats['total'] ?? 0) ?></span> Mahasiswa
                    <?php endif; ?>
                </div>
                
                <!-- Pagination UI Fix -->
                <div class="ci4-pagination-wrapper">
                    <?= isset($pager) ? $pager->links('students', 'default_full') : '' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styling Khusus untuk memperbaiki tampilan Pagination bawaan CodeIgniter 4 -->
<style>
    .ci4-pagination-wrapper nav ul {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 0;
        padding: 0;
    }
    .ci4-pagination-wrapper nav ul li {
        list-style: none;
    }
    .ci4-pagination-wrapper nav ul li a, 
    .ci4-pagination-wrapper nav ul li span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
    }
    .ci4-pagination-wrapper nav ul li a:hover {
        background-color: #fff7ed; /* orange-50 */
        border-color: #fed7aa; /* orange-200 */
        color: #ea580c; /* orange-600 */
    }
    .ci4-pagination-wrapper nav ul li.active span {
        background-color: #f97316; /* campus-orange */
        border-color: #f97316;
        color: #ffffff;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fadeInDown 0.3s ease-out forwards;
    }
</style>

<!-- Chart Script -->
<script>
    const ctx = document.getElementById('studentStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Lulus', 'Cuti', 'DO/Keluar'],
            datasets: [{
                data: [<?= $stats['aktif'] ?? 0 ?>, <?= $stats['lulus'] ?? 0 ?>, <?= $stats['cuti'] ?? 0 ?>, <?= $stats['keluar'] ?? 0 ?>],
                backgroundColor: ['#10b981', '#3b82f6', '#f97316', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10 } } }
            },
            cutout: '70%'
        }
    });
</script>

<?= $this->endSection(); ?>