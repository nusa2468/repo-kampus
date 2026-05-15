<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">

    <!-- 1. HERO PROFILE SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Navigasi -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <nav class="flex items-center text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                    <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i></a>
                    <span class="mx-2 opacity-30">/</span>
                    <a href="/employee/staff" class="hover:text-white transition">Pegawai</a>
                    <span class="mx-2 opacity-30">/</span>
                    <span class="text-campus-orange">Profil</span>
                </nav>
                
                <div class="flex items-center gap-3">
                    <a href="/employee/staff/edit/<?= $emp['id'] ?>" class="px-4 py-2 rounded-xl bg-blue-600 text-white font-bold text-xs uppercase tracking-wider hover:bg-blue-500 transition shadow-lg flex items-center gap-2 border-b-4 border-blue-800 active:border-b-0 active:translate-y-1">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="/employee/staff/delete/<?= $emp['id'] ?>" onclick="return confirm('Hapus data pegawai ini?')" class="px-4 py-2 rounded-xl bg-red-600 text-white font-bold text-xs uppercase tracking-wider hover:bg-red-500 transition shadow-lg flex items-center gap-2 border-b-4 border-red-800 active:border-b-0 active:translate-y-1">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </a>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-end">
                <!-- Foto Profil -->
                <div class="relative group">
                    <div class="w-40 h-40 rounded-full border-4 border-white/20 shadow-2xl overflow-hidden bg-slate-800 relative z-10">
                        <?php if(!empty($emp['photo'])): ?>
                            <img src="<?= base_url('uploads/photos/' . $emp['photo']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($emp['name']) ?>&size=256&background=random&color=fff" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <!-- Status Badge -->
                    <div class="absolute bottom-2 right-2 z-20">
                        <?php if($emp['status'] == 'Aktif'): ?>
                            <div class="w-8 h-8 bg-emerald-500 rounded-full border-4 border-slate-900 flex items-center justify-center text-white shadow-lg" title="Aktif">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 bg-red-500 rounded-full border-4 border-slate-900 flex items-center justify-center text-white shadow-lg" title="Tidak Aktif">
                                <i class="fas fa-times text-xs"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="text-center md:text-left flex-1 pb-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                        <?= $emp['type'] ?>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-2">
                        <?= $emp['name_prefix'] ?> <?= $emp['name'] ?><?= $emp['name_suffix'] ?>
                    </h1>
                    <p class="text-slate-400 font-medium text-sm mb-6 flex items-center justify-center md:justify-start gap-2">
                        <i class="fas fa-envelope text-campus-green"></i> <?= $emp['email_campus'] ?> 
                        <span class="opacity-30">|</span> 
                        <?= $emp['employment_status'] ?>
                    </p>

                    <!-- Mini Stats Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-left">
                        <div class="bg-white/5 p-3 rounded-xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Identitas</p>
                            <p class="text-white font-mono font-bold text-sm"><?= $emp['nidn'] ?? $emp['nik'] ?></p>
                        </div>
                        <div class="bg-white/5 p-3 rounded-xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Jabatan</p>
                            <p class="text-white font-bold text-sm truncate"><?= $emp['functional_position'] ?? $emp['job_position'] ?></p>
                        </div>
                        <div class="bg-white/5 p-3 rounded-xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Pangkat/Gol</p>
                            <p class="text-white font-bold text-sm"><?= $emp['rank_group'] ?? '-' ?></p>
                        </div>
                        <div class="bg-white/5 p-3 rounded-xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Homebase</p>
                            <p class="text-white font-bold text-sm truncate"><?= $emp['homebase_name'] ?? 'Non-Akademik' ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT DETAILS -->
    <div class="container mx-auto px-6 -mt-20 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT: Detail Informasi -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Kontak & Info Pribadi -->
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fas fa-address-card"></i> Informasi Pribadi
                    </h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">NIK (KTP)</span>
                            <span class="font-mono font-bold text-slate-700 bg-slate-50 px-2 py-0.5 rounded"><?= $emp['nik'] ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">Gender</span>
                            <span class="font-bold text-slate-700"><?= $emp['gender'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">Lahir</span>
                            <span class="font-bold text-slate-700"><?= $emp['birth_place'] ?>, <?= date('d M Y', strtotime($emp['birth_date'])) ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">No. HP</span>
                            <span class="font-bold text-slate-700"><?= $emp['phone_number'] ?? '-' ?></span>
                        </li>
                    </ul>
                </div>

                <!-- Pendidikan Terakhir -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-8 border border-blue-100">
                    <h3 class="text-xs font-black text-blue-400 uppercase tracking-widest mb-6 border-b border-blue-200 pb-3 flex items-center gap-2">
                        <i class="fas fa-graduation-cap"></i> Kualifikasi Akademik
                    </h3>
                    <div class="text-center">
                        <div class="inline-block px-4 py-2 bg-white rounded-xl text-blue-600 font-black text-2xl shadow-sm mb-3 border border-blue-100">
                            <?= $emp['last_degree'] ?? '-' ?>
                        </div>
                        <p class="text-slate-800 font-bold text-lg leading-tight mb-1"><?= $emp['last_institution'] ?? 'Data Belum Lengkap' ?></p>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-wide">Lulus Tahun <?= $emp['last_grad_year'] ?? '-' ?></p>
                        
                        <?php if(!empty($emp['expertise'])): ?>
                        <div class="mt-6 pt-4 border-t border-blue-200/50">
                            <p class="text-[9px] uppercase text-blue-400 font-black tracking-widest mb-1">Bidang Keahlian</p>
                            <p class="text-sm font-bold text-slate-700 bg-white/50 py-2 rounded-lg"><?= $emp['expertise'] ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- RIGHT: Riwayat Mengajar & Aktivitas -->
            <div class="lg:col-span-2 space-y-6">
                
                <?php if($emp['structural_position']): ?>
                <!-- Jabatan Struktural -->
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-3xl p-8 text-white shadow-lg flex items-center justify-between relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-32 bg-white/10 skew-x-12 translate-x-8"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-purple-200 uppercase tracking-widest mb-1 flex items-center gap-2">
                            <i class="fas fa-star"></i> Tugas Tambahan
                        </p>
                        <h3 class="text-2xl font-black"><?= $emp['structural_position'] ?></h3>
                    </div>
                    <div class="h-14 w-14 bg-white/20 rounded-2xl flex items-center justify-center text-3xl backdrop-blur-sm shadow-inner relative z-10">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Riwayat Mengajar (Dosen Only) -->
                <?php if($emp['type'] == 'Dosen'): ?>
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                    <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-black text-slate-800 flex items-center gap-3 text-lg">
                            <span class="w-10 h-10 rounded-xl bg-orange-100 text-campus-orange flex items-center justify-center"><i class="fas fa-chalkboard-teacher"></i></span>
                            Riwayat Mengajar
                        </h3>
                        <span class="text-[10px] font-bold text-slate-400 bg-white border border-slate-200 px-3 py-1.5 rounded-full uppercase tracking-wider">Terbaru</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-400 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4">Semester</th>
                                    <th class="px-6 py-4">Mata Kuliah</th>
                                    <th class="px-6 py-4">Kelas</th>
                                    <th class="px-6 py-4 text-center">SKS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(!empty($teaching)): ?>
                                    <?php foreach($teaching as $t): ?>
                                    <tr class="hover:bg-slate-50 transition duration-150">
                                        <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">
                                            <?= $t['academic_year'] ?> 
                                            <span class="ml-1 px-1.5 py-0.5 rounded <?= $t['semester']=='Ganjil'?'bg-orange-50 text-orange-600':'bg-blue-50 text-blue-600' ?>">
                                                <?= $t['semester'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-800"><?= $t['mk_name'] ?></div>
                                            <div class="text-[10px] text-campus-orange font-mono font-bold mt-0.5"><?= $t['mk_code'] ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-slate-100 px-3 py-1 rounded-lg text-xs font-bold text-slate-600 border border-slate-200"><?= $t['class_name'] ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-black text-slate-800"><?= $t['sks_load'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="p-12 text-center text-slate-400">
                                            <i class="fas fa-inbox text-3xl mb-2 opacity-30"></i>
                                            <p class="text-xs font-medium">Belum ada riwayat mengajar yang tercatat.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>