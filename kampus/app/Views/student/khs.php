<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    <!-- Header Hero -->
    <div class="bg-slate-900 pt-10 pb-28 rounded-b-[3rem] shadow-xl border-b-8 border-campus-green text-center relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -ml-16 -mt-16 pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl -mr-16 -mb-16 pointer-events-none"></div>
        
        <div class="relative z-10 container mx-auto px-6">
            <h1 class="text-3xl font-black text-white mb-2 tracking-tight">Kartu Hasil Studi</h1>
            
            <!-- Identitas Mahasiswa -->
            <div class="flex flex-col items-center justify-center space-y-1 mb-6">
                <p class="text-white text-xl font-bold"><?= $student['name'] ?></p>
                <p class="text-slate-400 text-sm font-mono bg-white/10 px-3 py-1 rounded-full border border-white/5"><?= $student['nim'] ?></p>
            </div>

            <!-- Detail Akademik Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 max-w-4xl mx-auto text-left">
                <!-- Program Studi -->
                <div class="bg-white/5 border border-white/10 p-3 rounded-xl backdrop-blur-sm flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 uppercase tracking-widest font-bold">Program Studi</span>
                        <span class="text-white font-bold text-sm truncate block"><?= $student['prodi_name'] ?? '-' ?></span>
                    </div>
                </div>

                <!-- Fakultas -->
                <div class="bg-white/5 border border-white/10 p-3 rounded-xl backdrop-blur-sm flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 uppercase tracking-widest font-bold">Fakultas</span>
                        <span class="text-white font-bold text-sm truncate block"><?= $student['faculty_name'] ?? '-' ?></span>
                    </div>
                </div>

                <!-- Dosen PA -->
                <div class="bg-white/5 border border-white/10 p-3 rounded-xl backdrop-blur-sm flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-500/20 flex items-center justify-center text-campus-orange">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 uppercase tracking-widest font-bold">Dosen Pembimbing</span>
                        <!-- UPDATE: Menggunakan advisor_formatted hasil olahan Controller -->
                        <span class="text-white font-bold text-sm truncate block"><?= $student['advisor_formatted'] ?? '-' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-16 relative z-10 space-y-6">
        
        <!-- Filter & Stats Bar -->
        <div class="bg-white p-4 rounded-2xl shadow-lg border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6">
            <!-- Filter Tahun -->
            <form action="" method="get" class="w-full md:w-auto flex items-center gap-3 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                <?php if(isset($isOwnData) && !$isOwnData): ?>
                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                <?php endif; ?>
                <div class="pl-3">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <select name="year_id" onchange="this.form.submit()" class="bg-transparent border-none text-slate-700 text-sm font-bold py-2 pl-2 pr-8 cursor-pointer focus:ring-0 w-full md:w-64">
                    <?php if(empty($historyYears)): ?>
                        <option value="">-- Pilih Periode --</option>
                        <?php if(isset($activeYearId)): ?>
                             <option value="<?= $activeYearId ?>" selected>Tahun Aktif</option>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php foreach($historyYears as $hist): ?>
                            <option value="<?= $hist['id'] ?>" <?= ($selectedYear['id'] ?? 0) == $hist['id'] ? 'selected' : '' ?>>
                                <?= $hist['name'] ?> - <?= $hist['semester'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>

            <!-- Statistik IPS & IPK -->
            <div class="flex items-center gap-6 md:gap-8 w-full md:w-auto justify-center md:justify-end">
                <div class="text-center">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">IPS Semester</div>
                    <div class="text-3xl font-black text-campus-green"><?= number_format($ips ?? 0, 2) ?></div>
                </div>
                <div class="w-px h-10 bg-slate-200"></div>
                <div class="text-center">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">IPK Kumulatif</div>
                    <div class="text-3xl font-black text-slate-700"><?= number_format($ipk ?? 0, 2) ?></div>
                </div>
            </div>
        </div>

        <?php if(empty($khs)): ?>
            <div class="bg-white rounded-3xl p-12 text-center shadow-xl border border-slate-100">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Belum ada data studi pada periode ini.</p>
            </div>
        <?php else: ?>
            <?php foreach($khs as $semester => $rows): ?>
                <?php 
                    $semSks = 0; 
                    $semBobot = 0;
                    foreach($rows as $r) {
                        // Hitung IPS hanya jika nilai sudah publish dan ada
                        if ($r['is_published'] && isset($r['grade_point'])) {
                            $semSks += $r['sks'];
                            $semBobot += ($r['sks'] * $r['grade_point']);
                        }
                    }
                    $ipsCalc = $semSks > 0 ? number_format($semBobot / $semSks, 2) : '0.00';
                ?>
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-200 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-wrap justify-between items-center gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-8 bg-campus-orange rounded-r-full"></span>
                            <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest"><?= $semester ?></h3>
                        </div>
                        <div class="flex gap-2">
                            <span class="bg-white border border-slate-200 text-slate-500 px-3 py-1 rounded-lg text-xs font-bold shadow-sm">Total SKS: <?= $semSks ?></span>
                            <span class="bg-campus-green text-white px-3 py-1 rounded-lg text-xs font-bold shadow-sm">IPS: <?= $ipsCalc ?></span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-white text-[10px] uppercase font-bold text-slate-400 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-3 w-16 text-center">No</th>
                                    <th class="px-6 py-3">Mata Kuliah</th>
                                    <th class="px-6 py-3 text-center w-24">SKS</th>
                                    <th class="px-6 py-3 text-center w-24">Nilai</th>
                                    <th class="px-6 py-3 text-center w-24">Bobot</th>
                                    <th class="px-6 py-3 text-center w-24 bg-slate-50 border-l border-slate-100">Mutu (KxN)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php $no = 1; foreach($rows as $r): ?>
                                <?php 
                                    $isPub = $r['is_published'];
                                    $grade = $isPub ? ($r['grade_letter'] ?? '-') : 'Tunda';
                                    $point = $isPub ? number_format($r['grade_point'], 2) : '-';
                                    $mutu  = ($isPub && isset($r['grade_point'])) ? number_format($r['sks'] * $r['grade_point'], 2) : '-';
                                    
                                    // Warna badge nilai
                                    $badgeClass = match($grade) {
                                        'A' => 'bg-emerald-100 text-emerald-700 border border-emerald-200',
                                        'A-','B+','B' => 'bg-blue-50 text-blue-600 border border-blue-100',
                                        'B-','C+','C' => 'bg-yellow-50 text-yellow-600 border border-yellow-100',
                                        'D','E' => 'bg-red-50 text-red-600 border border-red-100',
                                        default => 'bg-slate-100 text-slate-400 border border-slate-200'
                                    };
                                ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-3 text-center font-mono text-xs text-slate-400"><?= $no++ ?></td>
                                    <td class="px-6 py-3">
                                        <div class="font-bold text-slate-800"><?= $r['subject_name'] ?></div>
                                        <div class="text-[10px] font-mono font-normal text-slate-400 mt-0.5 flex items-center gap-2">
                                            <span class="bg-slate-100 px-1.5 rounded"><?= $r['subject_code'] ?></span>
                                            <?php if(!empty($r['lecturer_name'])): ?>
                                                <span class="text-slate-300">•</span>
                                                <span class="truncate max-w-[200px]"><?= $r['lecturer_name'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-center font-mono font-bold"><?= $r['sks'] ?></td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-md text-xs font-black <?= $badgeClass ?>">
                                            <?= $grade ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-center font-mono text-slate-500"><?= $point ?></td>
                                    <td class="px-6 py-3 text-center font-mono font-bold text-slate-700 bg-slate-50 border-l border-slate-100"><?= $mutu ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>