<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-orange uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-orange animate-pulse"></span>
                        System Configuration
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Tahun & <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-green to-emerald-400">Kalender</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Pengaturan siklus waktu akademik, periode perkuliahan, dan agenda penting institusi.
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <!-- Tombol Buka Tahun Baru -->
                    <button onclick="document.getElementById('modalYear').classList.remove('hidden')" class="group relative px-6 py-3 bg-white text-slate-900 rounded-2xl font-bold text-sm shadow-xl hover:shadow-2xl hover:bg-campus-orange hover:text-white transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        <span>Buka Tahun Baru</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- LEFT: DAFTAR TAHUN AKADEMIK (8 Cols) -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-black text-slate-800 uppercase tracking-tight flex items-center gap-2">
                            <i class="fas fa-history text-campus-orange"></i> Riwayat Tahun Akademik
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4 w-12 text-center">No</th>
                                    <th class="px-6 py-4">Tahun Akademik</th>
                                    <th class="px-6 py-4">Semester</th>
                                    <th class="px-6 py-4 text-center">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $no = 1; foreach($years as $y): ?>
                                <tr class="hover:bg-slate-50 transition group">
                                    <td class="px-6 py-4 text-center font-mono text-xs text-slate-400">
                                        <?= $no++ ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-black text-slate-800 text-base"><?= $y['name'] ?></div>
                                        <div class="text-[10px] text-slate-400 font-mono italic">ID: #<?= $y['id'] ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-lg font-bold text-xs <?= $y['semester'] == 'Ganjil' ? 'bg-orange-50 text-orange-600 border border-orange-100' : 'bg-blue-50 text-blue-600 border border-blue-100' ?>">
                                            <?= $y['semester'] ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if($y['is_active']): ?>
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-full text-[10px] font-black uppercase border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="text-[10px] font-bold text-slate-300 uppercase italic"><?= $y['status'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center gap-2">
                                            
                                            <!-- Tombol Setup E-Learning (SAFE MODE) -->
                                            <!-- Hanya muncul jika status Berjalan atau Perencanaan -->
                                            <form action="<?= base_url('academic/config/setup_elearning/'.$y['id']) ?>" method="post" onsubmit="return confirm('KONFIRMASI SETUP E-LEARNING:\n\nSistem akan menginisialisasi ruang kelas untuk Tahun Akademik <?= $y['name'] ?> Semester <?= $y['semester'] ?>.\n\nData E-Learning semester sebelumnya TIDAK AKAN DIHAPUS dan tetap tersimpan sebagai arsip.\n\nLanjutkan proses ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm group/btn" title="Setup LMS untuk Periode Ini">
                                                    <i class="fas fa-magic text-xs"></i>
                                                </button>
                                            </form>

                                            <!-- Tombol Aktivasi -->
                                            <?php if(!$y['is_active']): ?>
                                                <form action="/academic/config/set_active/<?= $y['id'] ?>" method="post" class="inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="px-4 py-1.5 bg-slate-900 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-campus-green transition shadow-md" title="Aktifkan Tahun Ini">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <!-- Tombol Edit (Dummy) -->
                                            <button class="w-8 h-8 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center hover:bg-slate-200 transition shadow-sm">
                                                <i class="fas fa-edit text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RIGHT: AGENDA AKADEMIK -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">
                    <div class="p-6 bg-slate-900 text-white border-b-4 border-campus-orange flex justify-between items-center">
                        <h3 class="font-black text-sm uppercase tracking-widest italic">Agenda Mendatang</h3>
                        <i class="fas fa-calendar-check text-campus-orange opacity-50"></i>
                    </div>
                    <div class="p-6 space-y-4">
                        <?php if(empty($calendars)): ?>
                            <p class="text-center text-slate-400 text-xs py-10 italic">Belum ada agenda diatur.</p>
                        <?php else: ?>
                            <?php foreach($calendars as $cal): ?>
                            <div class="flex items-start gap-4 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="text-center min-w-[50px] bg-white rounded-xl p-2 border border-slate-200 shadow-sm">
                                    <p class="text-[9px] font-black text-slate-400 uppercase"><?= date('M', strtotime($cal['start_date'])) ?></p>
                                    <p class="text-lg font-black text-slate-800 leading-none"><?= date('d', strtotime($cal['start_date'])) ?></p>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-700"><?= $cal['event_name'] ?></p>
                                    <p class="text-[10px] text-slate-400 mt-1"><?= date('d M', strtotime($cal['start_date'])) ?> - <?= date('d M Y', strtotime($cal['end_date'])) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <a href="/academic/config/calendar" class="block w-full py-3 bg-slate-100 text-slate-500 rounded-2xl font-bold text-[10px] uppercase tracking-widest text-center hover:bg-slate-200 hover:text-slate-700 transition">
                            <i class="fas fa-calendar-alt mr-1"></i> Kelola Kalender Lengkap
                        </a>
                    </div>
                </div>

                <!-- Info Integritas Data -->
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-[2rem] p-6 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute right-0 bottom-0 opacity-10 -mr-4 -mb-4">
                        <i class="fas fa-shield-alt text-8xl"></i>
                    </div>
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">Keamanan Data</p>
                    <h4 class="text-lg font-bold mb-4">Sistem Isolasi Semester</h4>
                    <p class="text-xs opacity-90 leading-relaxed">
                        Fitur "Setup LMS" dirancang aman. Data kelas semester sebelumnya tetap tersimpan sebagai arsip dan tidak akan tertimpa saat Anda membuka semester baru.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Tambah Tahun -->
<div id="modalYear" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-in-up">
        <form action="<?= base_url('academic/config/create_year') ?>" method="post">
            <?= csrf_field() ?>
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Buka Tahun Ajaran</h3>
                <button type="button" onclick="document.getElementById('modalYear').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nama Tahun (Contoh: 2026/2027)</label>
                    <input type="text" name="name" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-campus-orange">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Semester</label>
                    <select name="semester" class="w-full rounded-xl border-slate-300 text-sm focus:ring-campus-orange">
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                        <option value="Pendek">Pendek (Antara)</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalYear').classList.add('hidden')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-campus-orange text-white font-bold rounded-lg text-sm hover:bg-orange-600 shadow-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>