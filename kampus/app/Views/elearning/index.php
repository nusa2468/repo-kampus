<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<?php
// SMART LOGIC: Menentukan Nama Semester Berdasarkan Data Kelas Pertama
$activeSem = 'Belum Ada Kelas';
if (!empty($classes)) {
    // FIX: Karena $classes[0]['semester'] sudah berupa teks 'Ganjil' / 'Genap', 
    // kita tidak perlu menggunakan rumus matematika modulus (% 2) lagi.
    $activeSem = ($classes[0]['semester'] ?? '') . ' ' . ($classes[0]['year_name'] ?? '');
}
?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header Hero (Vision 2035 Style) -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-2xl border-b-8 border-campus-orange relative overflow-hidden">
        <!-- Abstract Background -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl -ml-16 -mb-16 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white shadow-lg">
                            <i class="fas fa-chalkboard-teacher text-lg"></i>
                        </div>
                        <h2 class="text-xs font-bold text-campus-orange uppercase tracking-widest">Digital Classroom</h2>
                    </div>
                    <h1 class="text-4xl font-black text-white tracking-tight">E-Learning System</h1>
                    <p class="text-slate-400 mt-2 text-sm max-w-lg">Akses materi, tugas, kuis, dan diskusi kelas dalam satu platform terintegrasi berbasis standar kurikulum OBE.</p>
                </div>
                
                <!-- Session Info -->
                <div class="flex items-center gap-4 bg-white/5 backdrop-blur-md border border-white/10 p-4 rounded-2xl">
                    <div class="text-right">
                        <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Semester Aktif</div>
                        <div class="text-xl font-bold text-white"><?= $activeSem ?></div>
                    </div>
                    <div class="h-10 w-px bg-white/20"></div>
                    <div class="text-right">
                        <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Status LMS</div>
                        <div class="inline-flex items-center gap-1.5 bg-campus-green/20 text-campus-green px-2 py-0.5 rounded-lg text-xs font-bold border border-campus-green/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-campus-green animate-pulse"></span>
                            Online
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 relative z-20 -mt-24">
        
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border border-red-200 text-red-800 px-5 py-4 rounded-2xl mb-6 shadow-sm flex items-center gap-3">
                <i class="fas fa-exclamation-triangle text-xl text-red-600"></i>
                <span class="font-bold text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <!-- 2. KPI Cards & Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card 1: Total Kelas -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Kelas Aktif</p>
                    <h3 class="text-3xl font-black text-slate-800"><?= count($classes) ?></h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-door-open"></i>
                </div>
            </div>

            <!-- Card 2: Total SKS -->
            <?php 
                $totalSks = 0;
                foreach($classes as $c) $totalSks += ($c['credits'] ?? 0);
            ?>
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">
                        <?= $role == 'dosen' ? 'Total SKS Diajar' : 'Total Beban SKS' ?>
                    </p>
                    <h3 class="text-3xl font-black text-slate-800"><?= $totalSks ?> <span class="text-sm text-slate-400 font-normal">SKS</span></h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <i class="fas fa-book-reader"></i>
                </div>
            </div>

            <!-- Card 3: Rata-Rata Kehadiran -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition-all duration-300">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Status Kehadiran</p>
                    <h3 class="text-3xl font-black text-slate-800">Aktif</h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>

        <!-- 3. Toolbar Filter & Search -->
        <div class="bg-white p-2 rounded-2xl shadow-lg border border-slate-200 mb-8 flex flex-col md:flex-row items-center gap-3">
            <!-- Search -->
            <div class="relative w-full md:flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="searchInput" placeholder="Cari Mata Kuliah, Kode, atau Dosen..." class="w-full bg-slate-50 border-none rounded-xl py-3 pl-10 pr-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-campus-orange placeholder-slate-400 transition-all">
            </div>

            <!-- Filter Day -->
            <div class="w-full md:w-48 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <select id="dayFilter" class="w-full bg-slate-50 border-none rounded-xl py-3 pl-10 pr-8 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-campus-orange cursor-pointer appearance-none">
                    <option value="">Semua Hari</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 pointer-events-none">
                    <i class="fas fa-chevron-down text-xs"></i>
                </span>
            </div>
        </div>

        <!-- 4. Class Grid (Google Classroom Style) -->
        <?php if(empty($classes)): ?>
            <div class="bg-white rounded-[2rem] p-16 text-center shadow-xl border border-slate-200">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <i class="fas fa-folder-open text-4xl"></i>
                </div>
                <h3 class="font-bold text-slate-700 text-xl">Tidak Ada Kelas Aktif</h3>
                <p class="text-slate-500 mt-2">
                    <?php if($role == 'mahasiswa'): ?>
                        Anda belum mengambil KRS atau jadwal kelas belum diterbitkan.
                    <?php else: ?>
                        Anda tidak memiliki jadwal mengajar pada semester aktif ini.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="classGrid">
                <?php foreach($classes as $c): ?>
                    <!-- Class Card Item -->
                    <div class="class-card group flex flex-col h-full bg-white rounded-3xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition-all duration-300"
                         data-name="<?= strtolower($c['subject_name']) ?>"
                         data-code="<?= strtolower($c['subject_code'] ?? '') ?>"
                         data-lecturer="<?= strtolower($c['lecturer_name'] ?? session()->get('fullname')) ?>"
                         data-day="<?= $c['day'] ?>">
                        
                        <!-- Banner (Random Gradient based on ID) -->
                        <?php 
                            $colors = ['from-blue-600 to-indigo-700', 'from-emerald-600 to-teal-700', 'from-orange-500 to-red-600', 'from-purple-600 to-violet-700', 'from-pink-600 to-rose-700'];
                            $bgClass = $colors[$c['schedule_id'] % count($colors)];
                        ?>
                        <div class="h-32 bg-gradient-to-r <?= $bgClass ?> p-5 relative flex flex-col justify-between">
                            <div class="absolute top-4 right-4 z-10">
                                <span class="bg-black/20 text-white text-[10px] px-2.5 py-1 rounded-full backdrop-blur-sm font-bold border border-white/10 shadow-sm">
                                    <?= $c['credits'] ?? 3 ?> SKS
                                </span>
                            </div>
                            <div class="relative z-10">
                                <a href="<?= base_url('elearning/class/' . $c['schedule_id']) ?>" class="hover:underline">
                                    <h2 class="text-white font-bold text-xl leading-tight truncate drop-shadow-md" title="<?= $c['subject_name'] ?>">
                                        <?= $c['subject_name'] ?>
                                    </h2>
                                </a>
                                <p class="text-white/80 text-xs font-mono mt-1 drop-shadow-sm flex items-center gap-1">
                                    <span class="opacity-75"><?= $c['subject_code'] ?? 'KODE' ?></span>
                                    <span>•</span>
                                    <span class="font-bold bg-white/20 px-1 rounded"><?= $c['class_name'] ?></span>
                                </p>
                            </div>
                            
                            <!-- Vector Decoration -->
                            <svg class="absolute bottom-0 right-0 text-white/10 w-24 h-24 -mb-4 -mr-4 transform rotate-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </div>

                        <!-- Card Body (Dosen / Siswa Info) -->
                        <div class="p-5 flex-grow relative">
                            <!-- Lecturer/Class Photo Overlay -->
                            <div class="absolute -top-6 right-5">
                                <div class="w-12 h-12 rounded-full bg-white p-1 shadow-md">
                                    <div class="w-full h-full rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-lg overflow-hidden">
                                        <?php if($role == 'dosen'): ?>
                                            <i class="fas fa-users text-sm"></i>
                                        <?php else: ?>
                                            <?= substr($c['lecturer_name'] ?? 'D', 0, 1) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <?php if($role == 'dosen'): ?>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Peserta Didik</p>
                                    <div class="text-sm font-bold text-slate-700 truncate flex items-center gap-2">
                                        <span class="text-2xl font-black text-campus-orange"><?= $c['student_count'] ?? 0 ?></span>
                                        <span class="text-slate-400 font-normal">Mahasiswa</span>
                                    </div>
                                <?php else: ?>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Dosen Pengampu</p>
                                    <div class="text-sm font-bold text-slate-700 truncate">
                                        <?= $c['lecturer_name'] ?? 'Belum Ditentukan' ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Card Footer (Schedule & Action) -->
                        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-between items-center mt-auto">
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                <i class="fas fa-clock text-slate-400"></i>
                                <span><?= $c['day'] ?>, <?= isset($c['start_time']) ? substr($c['start_time'],0,5) : '-' ?></span>
                            </div>
                            
                            <a href="<?= base_url('elearning/class/' . $c['schedule_id']) ?>" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all shadow-sm" title="Masuk ke Kelas">
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Empty State for Filter -->
            <div id="noClassFound" class="hidden text-center py-20">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                    <i class="fas fa-search text-2xl"></i>
                </div>
                <p class="text-slate-500 font-bold">Tidak ada kelas yang sesuai dengan pencarian Anda.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- JavaScript for Filtering -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const dayFilter = document.getElementById('dayFilter');
    const classCards = document.querySelectorAll('.class-card');
    const noClassFound = document.getElementById('noClassFound');

    function filterClasses() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedDay = dayFilter.value;
        let visibleCount = 0;

        classCards.forEach(card => {
            const name = card.dataset.name;
            const code = card.dataset.code;
            const lecturer = card.dataset.lecturer;
            const day = card.dataset.day;

            const matchesSearch = name.includes(searchTerm) || code.includes(searchTerm) || lecturer.includes(searchTerm);
            const matchesDay = selectedDay === '' || day === selectedDay;

            if (matchesSearch && matchesDay) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noClassFound.classList.remove('hidden');
        } else {
            noClassFound.classList.add('hidden');
        }
    }

    if(searchInput) searchInput.addEventListener('input', filterClasses);
    if(dayFilter) dayFilter.addEventListener('change', filterClasses);
});
</script>

<?= $this->endSection(); ?>