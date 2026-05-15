<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Load Chart.js untuk Statistik SKS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="bg-gray-50 min-h-screen pb-24" x-data="{ isRegistered: <?= (isset($student['registration_status']) && $student['registration_status'] === 'Done') ? 'true' : 'false' ?> }">
    
    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="fixed top-24 right-6 z-50 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-lg flex items-center gap-3 animate-fade-in-down">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="fixed top-24 right-6 z-50 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-lg flex items-center gap-3 animate-fade-in-down">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- 1. HERO SECTION (Vision 2035 Style) -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <!-- Abstract Decorations -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                        Student Enrollment System
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-tight mb-4">
                        Portal <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Akademik</span>
                    </h1>
                    <div class="flex items-center gap-4 text-slate-400 text-sm font-medium">
                        <span class="flex items-center gap-2 bg-white/5 px-3 py-1 rounded-lg border border-white/10">
                            <i class="fas fa-calendar-check text-campus-green"></i> <?= esc($activeYear['name'] ?? 'Periode') ?> (<?= esc($activeYear['semester'] ?? '-') ?>)
                        </span>
                        <span>Mhs: <span class="text-white font-bold"><?= esc($student['name'] ?? 'Mahasiswa') ?></span></span>
                    </div>
                </div>

                <!-- 2. KPI STATS CARDS (Glassmorphism) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-2 w-full md:w-auto">
                    <div class="bg-white/5 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[120px]">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-1">Status Reg</p>
                        <span :class="isRegistered ? 'text-emerald-400' : 'text-orange-400'" class="text-sm font-black uppercase tracking-tighter" x-text="isRegistered ? 'TERDAFTAR' : 'BELUM REG'"></span>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[120px]">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-1">Jatah SKS</p>
                        <p class="text-2xl font-black text-white">24</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[120px] hidden sm:block border-l-4 border-l-campus-green">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-1">IPK Terakhir</p>
                        <p class="text-2xl font-black text-campus-green">3.85</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. MAIN CONTENT AREA -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">

        <!-- KONDISI A: BELUM HER-REGISTRASI -->
        <template x-if="!isRegistered">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden animate-fade-in">
                    <div class="p-8 md:p-12 text-center">
                        <div class="w-24 h-24 bg-orange-50 text-campus-orange rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner border border-orange-100">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-black text-slate-800 mb-4 uppercase tracking-tight">Formulir Her-Registrasi</h2>
                        <p class="text-slate-500 text-sm max-w-lg mx-auto leading-relaxed mb-10">
                            Silakan lakukan pendaftaran ulang untuk menyatakan status <strong>AKTIF</strong> pada semester ini sebelum dapat melakukan pengisian Kartu Rencana Studi (KRS).
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left mb-10">
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pengecekan Keuangan</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-700">Tagihan Semester</span>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded uppercase border border-emerald-200">Lunas</span>
                                </div>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pengecekan Perpustakaan</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-700">Tanggungan Buku</span>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded uppercase border border-emerald-200">Clear</span>
                                </div>
                            </div>
                        </div>

                        <form @submit.prevent="isRegistered = true" class="space-y-6">
                            <label class="flex items-start gap-3 text-left cursor-pointer group max-w-xl mx-auto p-4 rounded-xl border border-transparent hover:bg-slate-50 transition">
                                <input type="checkbox" required class="mt-1 w-5 h-5 rounded border-slate-300 text-campus-orange focus:ring-campus-orange">
                                <span class="text-xs text-slate-500 font-medium leading-relaxed group-hover:text-slate-700">
                                    Saya menyatakan secara sadar untuk aktif mengikuti perkuliahan pada semester <strong><?= esc($activeYear['semester'] ?? 'Ganjil') ?> Tahun Akademik <?= esc($activeYear['name'] ?? '2026/2027') ?></strong> dan mematuhi segala peraturan akademik yang berlaku.
                                </span>
                            </label>

                            <button type="submit" class="px-10 py-4 bg-slate-900 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-xl hover:shadow-orange-500/20 transition-all hover:bg-campus-orange active:scale-95 border-b-4 border-slate-700 active:border-0">
                                Konfirmasi & Aktivasi Semester
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>

        <!-- KONDISI B: SUDAH REGISTRASI (PORTAL KRS) -->
        <template x-if="isRegistered">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 animate-fade-in">
                
                <!-- LEFT: DAFTAR MATA KULIAH -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- KPI & Chart Summary -->
                    <?php 
                        $currentSks = 0;
                        if (isset($myKrs) && is_array($myKrs)) {
                            foreach($myKrs as $k) {
                                if (is_array($k)) $currentSks += $k['sks'] ?? 0;
                            }
                        }
                    ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center gap-6">
                            <div class="relative w-20 h-20">
                                <canvas id="sksChart"></canvas>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Progress SKS</p>
                                <h3 class="text-xl font-black text-slate-800">
                                    <?= $currentSks ?> / 24 <span class="text-xs text-slate-400 font-medium">SKS</span>
                                </h3>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 flex items-center justify-between group">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Dosen Wali (PA)</p>
                                <h3 class="text-sm font-bold text-slate-800"><?= esc($student['advisor_name'] ?? 'Belum Ditentukan') ?></h3>
                                <p class="text-[9px] text-campus-green font-bold mt-1 uppercase tracking-wider">Siap Konsultasi</p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:text-campus-orange transition border border-slate-100">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <h3 class="font-black text-slate-800 uppercase tracking-tight flex items-center gap-2 text-sm">
                                <i class="fas fa-list-ul text-campus-orange"></i> Jadwal Kuliah Ditawarkan
                            </h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                                    <tr>
                                        <th class="px-6 py-4">Mata Kuliah / Kelas</th>
                                        <th class="px-6 py-4">Dosen & Waktu</th>
                                        <th class="px-6 py-4 text-center">SKS</th>
                                        <th class="px-6 py-4 text-right">Ambil</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if(empty($schedules) || !is_array($schedules)): ?>
                                        <tr>
                                            <td colspan="4" class="py-20 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-200 border border-slate-100 border-dashed">
                                                        <i class="fas fa-calendar-times text-2xl"></i>
                                                    </div>
                                                    <p class="font-bold text-slate-700 uppercase text-xs tracking-widest">Jadwal Belum Terbit</p>
                                                    <p class="text-xs text-slate-400 mt-1">Silakan hubungi bagian BAAK jika ini kesalahan.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($schedules as $s): ?>
                                        <?php if(!is_array($s)) continue; ?>
                                        <tr class="hover:bg-slate-50 transition group">
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800"><?= esc($s['subject_name'] ?? '-') ?></div>
                                                <div class="flex items-center gap-2 mt-0.5">
                                                    <span class="text-[9px] font-mono bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded border border-slate-200"><?= esc($s['subject_code'] ?? '') ?></span>
                                                    <span class="text-[9px] font-bold text-blue-500 uppercase">Kelas <?= esc($s['class_name'] ?? '-') ?></span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-xs font-medium text-slate-700"><?= esc($s['lecturer_name'] ?? '-') ?></div>
                                                <div class="text-[10px] text-slate-400 mt-0.5 font-bold italic">
                                                    <?= esc($s['day'] ?? '-') ?>, <?= substr($s['start_time'] ?? '00:00', 0, 5) ?> - <?= substr($s['end_time'] ?? '00:00', 0, 5) ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center font-black text-slate-700"><?= esc($s['sks'] ?? 0) ?></td>
                                            <td class="px-6 py-4 text-right">
                                                <form action="/academic/enrollment/krs_save" method="post">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="schedule_id" value="<?= $s['id'] ?>">
                                                    <button type="submit" class="w-9 h-9 rounded-xl bg-orange-50 text-campus-orange border border-orange-100 flex items-center justify-center hover:bg-campus-orange hover:text-white transition shadow-sm group-hover:scale-110">
                                                        <i class="fas fa-plus text-xs"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: KERANJANG KRS SAYA -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden sticky top-24">
                        <div class="p-6 bg-slate-900 text-white flex justify-between items-center border-b-4 border-campus-orange">
                            <div>
                                <h3 class="font-black text-sm uppercase tracking-widest italic">KRS Saya</h3>
                                <p class="text-[9px] text-slate-400 uppercase tracking-widest">Kontrak Semester</p>
                            </div>
                            <i class="fas fa-shopping-basket text-campus-orange opacity-50"></i>
                        </div>

                        <div class="p-6">
                            <?php if(empty($myKrs)): ?>
                                <div class="py-12 text-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200 border-2 border-dashed border-slate-100">
                                        <i class="fas fa-folder-open text-2xl"></i>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em]">Belum Ada Pilihan</p>
                                    <p class="text-[9px] text-slate-300 mt-1 italic">Pilih MK di daftar sebelah kiri.</p>
                                </div>
                            <?php else: ?>
                                <div class="space-y-4 mb-8 max-h-[350px] overflow-y-auto custom-scrollbar pr-2">
                                    <?php foreach($myKrs as $k): ?>
                                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-100 group relative">
                                        <div class="flex-1">
                                            <p class="text-xs font-black text-slate-700 line-clamp-1"><?= esc($k['subject_name'] ?? '-') ?></p>
                                            <p class="text-[9px] text-slate-400 font-bold uppercase"><?= esc($k['sks'] ?? 0) ?> SKS • Kls <?= esc($k['class_name'] ?? '-') ?></p>
                                        </div>
                                        <div class="flex flex-col items-end gap-1">
                                            <span class="text-[8px] font-black text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 uppercase tracking-tighter">
                                                <?= esc($k['approval_status'] ?? 'Draft') ?>
                                            </span>
                                            <!-- Tombol Hapus (Hanya jika masih Draft) -->
                                            <?php if(($k['approval_status'] ?? 'Draft') === 'Draft'): ?>
                                                <a href="#" class="text-red-300 hover:text-red-500 transition opacity-0 group-hover:opacity-100" onclick="return confirm('Hapus MK ini?')">
                                                    <i class="fas fa-times-circle text-xs"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="space-y-3 pt-6 border-t border-dashed border-slate-200">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-slate-400 font-bold uppercase tracking-widest text-[9px]">Total Terpilih</span>
                                        <span class="font-black text-slate-800"><?= $currentSks ?> SKS</span>
                                    </div>
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-slate-400 font-bold uppercase tracking-widest text-[9px]">Sisa Kuota SKS</span>
                                        <span class="font-black text-campus-orange"><?= 24 - $currentSks ?> SKS</span>
                                    </div>
                                </div>
                                
                                <div class="mt-8 grid grid-cols-1 gap-3">
                                    <!-- TOMBOL APPROVAL -->
                                    <form action="<?= base_url('academic/enrollment/submit') ?>" method="post" class="w-full">
                                        <?= csrf_field() ?>
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin? KRS yang sudah diajukan tidak dapat diubah lagi sampai disetujui/ditolak oleh Dosen Wali.')" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:shadow-orange-500/20 transition-all hover:bg-emerald-600 border-b-4 border-slate-700 active:border-0 flex justify-center items-center">
                                            <i class="fas fa-paper-plane mr-2"></i> Ajukan Approval
                                        </button>
                                    </form>

                                    <!-- TOMBOL CETAK DRAFT (UPDATED) -->
                                    <a href="<?= base_url('academic/enrollment/print') ?>" target="_blank" class="w-full py-3 bg-white border-2 border-slate-100 text-slate-400 rounded-2xl font-bold text-[9px] uppercase tracking-widest hover:border-campus-orange hover:text-campus-orange transition-all flex items-center justify-center">
                                        <i class="fas fa-print mr-1"></i> Cetak Draft
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </template>
    </div>
</div>

<style>
    .animate-fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Doughnut Chart untuk Progress SKS
        const ctx = document.getElementById('sksChart')?.getContext('2d');
        if(ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [<?= $currentSks ?>, <?= max(0, 24 - $currentSks) ?>],
                        backgroundColor: ['#f97316', '#f1f5f9'],
                        borderWidth: 0,
                        circumference: 180,
                        rotation: 270,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '80%',
                    plugins: { legend: { display: false }, tooltip: { enabled: false } }
                }
            });
        }
    });
</script>
<?= $this->endSection(); ?>