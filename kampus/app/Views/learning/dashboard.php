<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js -->
<script src="[https://cdn.jsdelivr.net/npm/chart.js](https://cdn.jsdelivr.net/npm/chart.js)"></script>

<div class="bg-gray-50 min-h-screen pb-12">
    
    <!-- HEADER SECTION -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl relative overflow-hidden border-b-4 border-campus-orange">
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-orange uppercase tracking-widest mb-3 backdrop-blur-md">
                        LMS & Academic System
                    </span>
                    <h1 class="text-3xl font-black text-white tracking-tight">Dashboard <span class="text-emerald-500">Pembelajaran</span></h1>
                    <p class="text-slate-400 text-sm mt-1">Overview statistik kurikulum dan aktivitas akademik.</p>
                </div>
                <!-- Active Curriculum Card -->
                <div class="bg-white/10 backdrop-blur-md border border-white/10 p-4 rounded-xl flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Kurikulum Aktif</p>
                        <p class="text-lg font-black text-white leading-none"><?= $stats['curr_name'] ?></p>
                        <p class="text-xs text-campus-green font-bold mt-1">Tahun <?= $stats['curr_year'] ?></p>
                    </div>
                    <div class="h-10 w-10 bg-campus-green rounded-lg flex items-center justify-center text-white shadow-lg shadow-green-500/30">
                        <i class="fas fa-check-circle text-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-campus-green/10 rounded-full blur-3xl -ml-10 -mb-10 pointer-events-none"></div>
    </div>

    <div class="container mx-auto px-6 -mt-12 relative z-20">
        
        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card 1: Total MK -->
            <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 flex items-center justify-between hover:-translate-y-1 transition duration-300 group">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Mata Kuliah</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= $stats['total_subjects'] ?></h3>
                </div>
                <div class="h-12 w-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors shadow-sm">
                    <i class="fas fa-book"></i>
                </div>
            </div>

            <!-- Card 2: Total SKS -->
            <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 flex items-center justify-between hover:-translate-y-1 transition duration-300 group">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Bobot SKS</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= $stats['total_sks'] ?></h3>
                </div>
                <div class="h-12 w-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-purple-600 group-hover:text-white transition-colors shadow-sm">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>

            <!-- Card 3: Bahan Ajar -->
            <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 flex items-center justify-between hover:-translate-y-1 transition duration-300 group">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Bahan Ajar</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= $stats['total_materials'] ?></h3>
                </div>
                <div class="h-12 w-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl group-hover:bg-orange-600 group-hover:text-white transition-colors shadow-sm">
                    <i class="fas fa-file-powerpoint"></i>
                </div>
            </div>
        </div>

        <!-- CHARTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Left: Doughnut Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wide">Komposisi MK</h4>
                    <button class="text-slate-400 hover:text-campus-orange"><i class="fas fa-ellipsis-h"></i></button>
                </div>
                <div class="relative h-64 w-full flex justify-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <!-- Right: Bar Chart -->
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wide">Sebaran Mata Kuliah per Semester</h4>
                    <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded font-bold">Live Data</span>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="semesterChart"></canvas>
                </div>
            </div>
        </div>

        <!-- NAVIGATION SHORTCUTS -->
        <h3 class="text-lg font-black text-slate-800 mb-4 px-2">Menu Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/learning/subjects" class="group p-4 bg-white border border-slate-200 rounded-2xl hover:border-campus-orange hover:shadow-lg transition-all flex items-center gap-4">
                <div class="h-10 w-10 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-campus-orange group-hover:text-white transition-colors">
                    <i class="fas fa-list"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-700 text-sm">Daftar Mata Kuliah</h5>
                    <p class="text-[10px] text-slate-400">Kelola data mata kuliah & SKS</p>
                </div>
            </a>

            <a href="/learning/curriculum" class="group p-4 bg-white border border-slate-200 rounded-2xl hover:border-campus-green hover:shadow-lg transition-all flex items-center gap-4">
                <div class="h-10 w-10 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-campus-green group-hover:text-white transition-colors">
                    <i class="fas fa-scroll"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-700 text-sm">Kurikulum</h5>
                    <p class="text-[10px] text-slate-400">Atur tahun ajaran & standar</p>
                </div>
            </a>

            <a href="/learning/materials" class="group p-4 bg-white border border-slate-200 rounded-2xl hover:border-blue-500 hover:shadow-lg transition-all flex items-center gap-4">
                <div class="h-10 w-10 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <i class="fas fa-folder-open"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-700 text-sm">Bank Materi</h5>
                    <p class="text-[10px] text-slate-400">Upload RPP, Silabus & Modul</p>
                </div>
            </a>
        </div>

    </div>
</div>

<script>
    // Configuration for Charts
    const chartConfig = {
        categoryLabels: <?= $charts['category_labels'] ?>,
        categoryData: <?= $charts['category_data'] ?>,
        semesterLabels: <?= $charts['semester_labels'] ?>,
        semesterData: <?= $charts['semester_data'] ?>,
    };

    // 1. Doughnut Chart (Categories)
    const ctxCat = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: chartConfig.categoryLabels,
            datasets: [{
                data: chartConfig.categoryData,
                backgroundColor: ['#f97316', '#15803d', '#3b82f6', '#8b5cf6', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 10, weight: 'bold' } } }
            },
            cutout: '70%'
        }
    });

    // 2. Bar Chart (Semester Distribution)
    const ctxSem = document.getElementById('semesterChart').getContext('2d');
    new Chart(ctxSem, {
        type: 'bar',
        data: {
            labels: chartConfig.semesterLabels,
            datasets: [{
                label: 'Jumlah Mata Kuliah',
                data: chartConfig.semesterData,
                backgroundColor: '#1e293b',
                borderRadius: 4,
                barThickness: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { display: true, borderDash: [2, 2] } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
<?= $this->endSection(); ?>