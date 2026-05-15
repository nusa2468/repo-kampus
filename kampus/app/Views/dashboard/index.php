<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8 pb-20">
    <!-- 1. HERO SECTION (Welcome Banner) -->
    <div class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 text-white shadow-2xl border border-slate-800">
        <!-- Abstract Background -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-campus-orange rounded-full blur-[120px] opacity-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-emerald-600 rounded-full blur-[100px] opacity-20 pointer-events-none"></div>
        
        <div class="relative z-10 p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-4 text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-[10px] font-bold uppercase tracking-widest text-orange-400">
                    <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
                    Sistem Akademik Terpadu
                </div>
                <h1 class="text-3xl md:text-5xl font-black tracking-tight">
                    Halo, <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400"><?= explode(' ', session()->get('fullname'))[0] ?>!</span> 👋
                </h1>
                <p class="text-slate-400 text-lg max-w-lg leading-relaxed">
                    Selamat datang kembali di Dashboard <span class="text-white font-bold">ERP POLMET SUMATRA</span>.
                    Anda login sebagai <span class="text-emerald-400 font-bold uppercase tracking-wider bg-emerald-400/10 px-2 py-0.5 rounded"><?= session()->get('role') ?></span>.
                </p>
            </div>
            
            <!-- Time Widget -->
            <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-3xl text-center min-w-[160px] shadow-lg transform hover:scale-105 transition duration-300">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2"><?= date('l') ?></p>
                <p class="text-5xl font-black text-white tracking-tighter"><?= date('d') ?></p>
                <div class="h-1 w-8 bg-campus-orange mx-auto my-3 rounded-full"></div>
                <p class="text-xs font-bold text-slate-300 uppercase tracking-widest"><?= date('F Y') ?></p>
            </div>
        </div>
    </div>

    <!-- 2. STATISTICS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Card 1: Repository (All Roles) -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="h-14 w-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                    <i class="fas fa-book"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg uppercase tracking-wide">Public</span>
            </div>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Dokumen Digital</p>
            <h3 class="text-3xl font-black text-slate-800 mt-1"><?= number_format($stats['total_docs']) ?></h3>
        </div>

        <?php if ($role == 'dosen' || $role == 'admin'): ?>
        <!-- Card 2: My Uploads (Dosen/Admin) -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="h-14 w-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl group-hover:bg-orange-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
            </div>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Kontribusi Saya</p>
            <h3 class="text-3xl font-black text-slate-800 mt-1"><?= number_format($stats['my_docs']) ?></h3>
        </div>
        <?php endif; ?>

        <?php if (in_array($role, ['admin', 'karyawan', 'dosen'])): ?>
        <!-- Card 3: Mahasiswa Aktif (Admin/Staff/Dosen) -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="h-14 w-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Mahasiswa Aktif</p>
            <h3 class="text-3xl font-black text-slate-800 mt-1"><?= number_format($stats['total_mhs']) ?></h3>
        </div>
        <?php endif; ?>

        <?php if ($role == 'admin'): ?>
        <!-- Card 4: Total Dosen (Admin Only) -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-start mb-4">
                <div class="h-14 w-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300 shadow-sm">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Dosen</p>
            <h3 class="text-3xl font-black text-slate-800 mt-1"><?= number_format($stats['total_dosen']) ?></h3>
        </div>
        <?php endif; ?>
    </div>

    <!-- 3. MAIN CONTENT GRID (Charts & Quick Actions) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- CHART SECTION (2/3 Width) -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-200">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="font-black text-slate-800 text-lg flex items-center gap-2">
                        <i class="fas fa-chart-pie text-campus-orange"></i> Analitik Aktivitas
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">Ringkasan aktivitas akademik semester ini.</p>
                </div>
                <select class="text-xs font-bold border-slate-200 rounded-xl text-slate-500 bg-slate-50 py-2 px-4 focus:ring-campus-orange">
                    <option>Bulan Ini</option>
                    <option>Semester Ini</option>
                    <option>Tahun Ini</option>
                </select>
            </div>
            <div class="h-72 w-full">
                <canvas id="dashboardChart"></canvas>
            </div>
        </div>

        <!-- QUICK ACTIONS (1/3 Width) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-slate-800 text-lg uppercase tracking-tighter">Menu Cepat</h3>
            </div>

            <div class="space-y-4">
                <?php if ($role == 'mahasiswa'): ?>
                    <a href="/academic/schedules" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-orange-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mr-4 group-hover:bg-orange-600 group-hover:text-white transition shadow-sm">
                            <i class="far fa-calendar-alt text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-orange-600 transition">Jadwal Kuliah</h4>
                            <p class="text-[10px] text-slate-400">Cek jadwal & ruang kelas</p>
                        </div>
                        <div class="ml-auto text-slate-300 group-hover:text-orange-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                    <a href="/student/khs" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-emerald-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mr-4 group-hover:bg-emerald-600 group-hover:text-white transition shadow-sm">
                            <i class="fas fa-file-invoice text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-emerald-600 transition">Kartu Hasil Studi</h4>
                            <p class="text-[10px] text-slate-400">Lihat nilai semester</p>
                        </div>
                        <div class="ml-auto text-slate-300 group-hover:text-emerald-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                <?php endif; ?>

                <?php if ($role == 'dosen'): ?>
                    <a href="/academic/schedules" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-blue-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mr-4 group-hover:bg-blue-600 group-hover:text-white transition shadow-sm">
                            <i class="fas fa-chalkboard text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-blue-600 transition">Jadwal Mengajar</h4>
                            <p class="text-[10px] text-slate-400">Kelas & waktu mengajar</p>
                        </div>
                         <div class="ml-auto text-slate-300 group-hover:text-blue-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                    <a href="/lecturer/bimbingan" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-purple-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mr-4 group-hover:bg-purple-600 group-hover:text-white transition shadow-sm">
                            <i class="fas fa-comments text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-purple-600 transition">Bimbingan Skripsi</h4>
                            <p class="text-[10px] text-slate-400">Monitoring mahasiswa</p>
                        </div>
                         <div class="ml-auto text-slate-300 group-hover:text-purple-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                <?php endif; ?>

                <?php if ($role == 'admin' || $role == 'karyawan'): ?>
                    <a href="/pmb/admin" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-orange-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mr-4 group-hover:bg-orange-600 group-hover:text-white transition shadow-sm">
                            <i class="fas fa-user-plus text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-orange-600 transition">PMB</h4>
                            <p class="text-[10px] text-slate-400">Penerimaan Mahasiswa</p>
                        </div>
                         <div class="ml-auto text-slate-300 group-hover:text-orange-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                    <a href="/finance" class="group flex items-center p-4 bg-white border border-slate-200 rounded-2xl hover:border-emerald-500 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mr-4 group-hover:bg-emerald-600 group-hover:text-white transition shadow-sm">
                            <i class="fas fa-wallet text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700 group-hover:text-emerald-600 transition">Keuangan</h4>
                            <p class="text-[10px] text-slate-400">Tagihan & Pembayaran</p>
                        </div>
                         <div class="ml-auto text-slate-300 group-hover:text-emerald-500 transition"><i class="fas fa-chevron-right"></i></div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Grafik Chart.js
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    
    // Data Dummy untuk Demo (Nanti bisa diganti data real dari controller)
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(14, 165, 233, 0.2)');
    gradient.addColorStop(1, 'rgba(14, 165, 233, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Aktivitas Akademik',
                data: [12, 19, 15, 25, 22, 30],
                borderColor: '#0ea5e9', // Sky Blue
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0ea5e9',
                pointRadius: 6,
                pointHoverRadius: 8,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Inter', size: 13 },
                    bodyFont: { family: 'Inter', size: 13 },
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [4, 4], color: '#f1f5f9' },
                    ticks: { font: { family: 'Inter', size: 10 }, color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 10 }, color: '#94a3b8' }
                }
            }
        }
    });
</script>

<?= $this->endSection(); ?>