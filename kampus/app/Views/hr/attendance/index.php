<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header Hero -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-blue-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -ml-16 -mb-16 pointer-events-none"></div>

        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="p-1.5 bg-blue-600 rounded-lg">
                        <i class="fas fa-fingerprint text-white text-xs"></i>
                    </div>
                    <h2 class="text-xs font-bold text-blue-400 uppercase tracking-widest">HR Management</h2>
                </div>
                <h1 class="text-3xl font-black mb-1">Absensi Realtime</h1>
                <p class="text-slate-400 text-sm">Monitoring kehadiran mesin dan input manual.</p>
            </div>
            
            <div class="flex flex-col items-end gap-2">
                <?php if($activeYear): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2 rounded-2xl text-right shadow-lg">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Periode Aktif</div>
                    <div class="text-lg font-black text-white"><?= $activeYear['name'] ?></div>
                    <div class="text-xs font-bold text-campus-orange uppercase"><?= $activeYear['semester'] ?></div>
                </div>
                <?php endif; ?>
                
                <div class="text-xs text-slate-500 font-mono bg-black/20 px-3 py-1 rounded-lg">
                    <i class="far fa-clock mr-1"></i> Today: <?= date('d M Y') ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Hadir</p>
                    <p class="text-3xl font-black text-emerald-600"><?= $stats['hadir'] ?></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:scale-110 transition">
                    <i class="fas fa-check"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Terlambat</p>
                    <p class="text-3xl font-black text-orange-500"><?= $stats['telat'] ?></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 group-hover:scale-110 transition">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Izin/Sakit</p>
                    <p class="text-3xl font-black text-blue-600"><?= $stats['izin'] ?></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:scale-110 transition">
                    <i class="fas fa-file-medical"></i>
                </div>
            </div>
             <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center justify-between group hover:-translate-y-1 transition">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Alpha</p>
                    <p class="text-3xl font-black text-red-600"><?= $stats['alpha'] ?></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 group-hover:scale-110 transition">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
            
            <!-- Toolbar & Filter -->
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
                
                <form action="" method="get" class="flex flex-col sm:flex-row gap-3 w-full xl:w-auto items-center">
                    <!-- Tab Switcher -->
                    <div class="flex bg-white p-1 rounded-xl border border-slate-200 shadow-sm w-full sm:w-auto">
                        <button type="submit" name="type" value="Pegawai" class="flex-1 sm:flex-none px-5 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition <?= $f_type == 'Pegawai' ? 'bg-slate-800 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50' ?>">
                            Pegawai
                        </button>
                        <button type="submit" name="type" value="Mahasiswa" class="flex-1 sm:flex-none px-5 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition <?= $f_type == 'Mahasiswa' ? 'bg-slate-800 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50' ?>">
                            Mahasiswa
                        </button>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <input type="date" name="date" value="<?= $f_date ?>" class="w-full sm:w-36 pl-9 pr-3 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:ring-blue-500 bg-white shadow-sm" onchange="this.form.submit()">
                        <i class="far fa-calendar-alt absolute left-3 top-3 text-slate-400"></i>
                    </div>

                    <!-- FILTER PRODI / UNIT -->
                    <div class="relative w-full sm:w-auto">
                        <select name="prodi" onchange="this.form.submit()" class="w-full sm:w-48 pl-4 pr-8 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:ring-blue-500 bg-white shadow-sm appearance-none cursor-pointer">
                            <option value="">Semua Prodi / Unit</option>
                            <?php foreach($prodis as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $f_prodi == $p['id'] ? 'selected' : '' ?>>
                                    <?= $p['level'] ?> - <?= $p['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-slate-400 pointer-events-none text-xs"></i>
                    </div>

                    <div class="relative w-full sm:w-56">
                         <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="search" value="<?= esc($f_search) ?>" placeholder="Cari Nama / ID..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-blue-500 bg-white shadow-sm">
                    </div>
                </form>

                <!-- Actions -->
                <div class="flex gap-2 w-full xl:w-auto justify-end mt-4 xl:mt-0">
                    <button type="button" onclick="document.getElementById('manualModal').classList.remove('hidden')" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition flex items-center gap-2 shadow-sm">
                        <i class="fas fa-edit"></i> Input
                    </button>
                    
                    <!-- TOMBOL REKAP BULANAN (NEW) -->
                    <button type="button" onclick="document.getElementById('recapModal').classList.remove('hidden')" class="px-4 py-2.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl text-xs font-bold hover:bg-emerald-100 transition flex items-center gap-2 shadow-sm">
                        <i class="far fa-calendar-alt"></i> Rekap Bulan
                    </button>
                    
                    <!-- TOMBOL LAPORAN HARIAN -->
                    <button onclick="window.print()" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-campus-orange transition shadow-lg flex items-center gap-2">
                        <i class="fas fa-file-pdf"></i> Laporan Harian
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-12 text-center">No</th>
                            <th class="px-6 py-4">Nama & ID</th>
                            <th class="px-6 py-4">Unit / Prodi</th>
                            <th class="px-6 py-4 text-center">Jam Masuk</th>
                            <th class="px-6 py-4 text-center">Jam Pulang</th>
                            <th class="px-6 py-4 text-center">Kehadiran</th>
                            <th class="px-6 py-4 text-center">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($attendance)): ?>
                            <tr><td colspan="7" class="p-12 text-center text-slate-400 italic">Tidak ada data absensi untuk filter ini.</td></tr>
                        <?php else: ?>
                            <?php 
                                $i = $startRow;
                                foreach($attendance as $a): 
                            ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4 text-center text-slate-400 font-mono text-xs"><?= $i++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800"><?= $a['emp_name'] ?? $a['std_name'] ?? $a['fullname'] ?></div>
                                    <div class="text-[10px] text-slate-400 font-mono flex items-center gap-1">
                                        <i class="fas fa-id-badge"></i> <?= $a['emp_code'] ?? $a['std_code'] ?? 'ID: '.$a['user_id'] ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="bg-slate-100 px-2 py-1 rounded text-slate-600 font-bold border border-slate-200">
                                        <?= $a['emp_prodi'] ?? $a['std_prodi'] ?? '-' ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-emerald-600">
                                    <?= $a['check_in'] ? substr($a['check_in'], 0, 5) : '-' ?>
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-slate-600">
                                    <?= $a['check_out'] ? substr($a['check_out'], 0, 5) : '-' ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                        $badges = [
                                            'Hadir' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'Telat' => 'bg-orange-100 text-orange-700 border-orange-200',
                                            'Sakit' => 'bg-blue-100 text-blue-700 border-blue-200',
                                            'Izin'  => 'bg-purple-100 text-purple-700 border-purple-200',
                                            'Alpha' => 'bg-red-100 text-red-700 border-red-200'
                                        ];
                                        $class = $badges[$a['status']] ?? 'bg-slate-100 text-slate-500 border-slate-200';
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border <?= $class ?>">
                                        <?= $a['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-xs">
                                    <?php if($a['late_minutes'] > 0): ?>
                                        <span class="text-red-500 font-bold bg-red-50 px-2 py-0.5 rounded">+<?= $a['late_minutes'] ?> mnt</span>
                                    <?php elseif($a['notes']): ?>
                                        <span class="text-slate-400 italic"><?= $a['notes'] ?></span>
                                    <?php else: ?>
                                        <span class="text-emerald-500"><i class="fas fa-check"></i> OK</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500">
                <div>
                    Menampilkan <span class="font-bold text-slate-700"><?= count($attendance) ?></span> dari <span class="font-bold text-slate-700"><?= $totalRows ?></span> data
                </div>
                <div>
                    <?= $pager_links ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Manual Input -->
<div id="manualModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-in-up">
        <form action="<?= base_url('hr/attendance/manual_entry') ?>" method="post">
            <?= csrf_field() ?>
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Input Absensi Manual</h3>
                <button type="button" onclick="document.getElementById('manualModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 text-xs text-blue-700 mb-2">
                    Digunakan untuk input Izin, Sakit, atau koreksi jika mesin error.
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Nama Pegawai/Siswa</label>
                    <select name="user_id" class="w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach($usersList as $u): ?>
                            <option value="<?= $u['user_id'] ?>"><?= $u['name'] ?> (<?= $u['code'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Tanggal</label>
                        <input type="date" name="date" value="<?= $f_date ?>" class="w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Jam (HH:mm)</label>
                        <input type="time" name="time" value="08:00" class="w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500" required>
                        <option value="Hadir">Hadir (Manual)</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Alpha">Alpha</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Catatan</label>
                    <input type="text" name="notes" placeholder="Alasan..." class="w-full rounded-xl border-slate-200 text-sm focus:ring-blue-500">
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('manualModal').classList.add('hidden')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-slate-900 text-white font-bold rounded-lg text-sm hover:bg-blue-600 shadow-lg">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Rekap Bulanan -->
<div id="recapModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden animate-fade-in-up">
        <form action="<?= base_url('hr/attendance/recap') ?>" method="get" target="_blank">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Cetak Rekap Bulanan</h3>
                <button type="button" onclick="document.getElementById('recapModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Bulan</label>
                    <input type="month" name="month" value="<?= date('Y-m') ?>" class="w-full rounded-xl border-slate-200 text-sm focus:ring-emerald-500" required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Tipe User</label>
                    <select name="type" class="w-full rounded-xl border-slate-200 text-sm focus:ring-emerald-500">
                        <option value="Pegawai">Pegawai (Dosen/Tendik)</option>
                        <option value="Mahasiswa">Mahasiswa</option>
                    </select>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('recapModal').classList.add('hidden')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white font-bold rounded-lg text-sm hover:bg-emerald-700 shadow-lg">Download PDF</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>