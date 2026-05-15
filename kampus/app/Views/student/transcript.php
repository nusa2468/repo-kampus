<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        <div class="relative z-10 container mx-auto px-6">
            <h1 class="text-3xl font-black text-white mb-2 tracking-tight">
                <?= $type == 'temporary' ? 'Transkrip Nilai Sementara' : 'Transkrip Nilai Akademik' ?>
            </h1>
            <p class="text-slate-400 text-sm">
                <?= $type == 'temporary' ? 'Rekapitulasi Seluruh Mata Kuliah Kurikulum' : 'Rekapitulasi Hasil Studi Kumulatif' ?>
            </p>
            
            <div class="mt-6 inline-flex items-center gap-4 bg-white/10 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/10">
                <div class="text-right border-r border-white/20 pr-4">
                    <div class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">SKS Diambil</div>
                    <div class="text-2xl font-black text-white"><?= $totalSks ?></div>
                </div>
                <div class="text-left pl-2">
                    <div class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">IPK Saat Ini</div>
                    <div class="text-2xl font-black text-campus-green"><?= number_format($ipk, 2) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-20 relative z-10">
        
        <!-- Identitas Card & Controls -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <!-- Data Mhs -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800"><?= $student['name'] ?></h2>
                        <p class="text-sm text-slate-500 font-mono"><?= $student['nim'] ?></p>
                        <p class="text-xs text-campus-orange font-bold uppercase mt-1"><?= $student['prodi_name'] ?></p>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="flex bg-slate-100 p-1 rounded-xl">
                    <a href="?type=official<?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>" 
                       class="px-4 py-2 rounded-lg text-sm font-bold transition-all <?= $type == 'official' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' ?>">
                       Official
                    </a>
                    <a href="?type=temporary<?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>" 
                       class="px-4 py-2 rounded-lg text-sm font-bold transition-all <?= $type == 'temporary' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' ?>">
                       Sementara (Full)
                    </a>
                </div>
            </div>

            <!-- Filter Section (Hanya untuk Transkrip Sementara) -->
            <?php if ($type == 'temporary'): ?>
            <div class="mt-6 pt-6 border-t border-slate-100">
                <form action="" method="get" class="flex flex-col sm:flex-row items-end gap-4">
                    <input type="hidden" name="type" value="temporary">
                    <?php if(isset($_GET['student_id'])): ?>
                        <input type="hidden" name="student_id" value="<?= $_GET['student_id'] ?>">
                    <?php endif; ?>
                    
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs font-bold text-slate-500 mb-1">Mulai Semester</label>
                        <select name="start_sem" class="w-full sm:w-32 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-campus-orange focus:border-campus-orange font-bold">
                            <option value="">Awal</option>
                            <?php for($i=1; $i<=8; $i++): ?>
                                <option value="<?= $i ?>" <?= $startSem == $i ? 'selected' : '' ?>>Sem <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs font-bold text-slate-500 mb-1">Sampai Semester</label>
                        <select name="end_sem" class="w-full sm:w-32 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-campus-orange focus:border-campus-orange font-bold">
                            <option value="">Akhir</option>
                            <?php for($i=1; $i<=8; $i++): ?>
                                <option value="<?= $i ?>" <?= $endSem == $i ? 'selected' : '' ?>>Sem <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <button type="submit" class="px-6 py-2.5 bg-slate-800 text-white rounded-xl font-bold text-sm hover:bg-campus-orange transition shadow-lg w-full sm:w-auto">
                        Terapkan Filter
                    </button>
                    
                    <div class="flex-grow text-right">
                        <a href="?type=<?= $type ?>&print=true<?= $startSem ? '&start_sem='.$startSem : '' ?><?= $endSem ? '&end_sem='.$endSem : '' ?><?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>" target="_blank" class="inline-flex items-center gap-2 bg-white border-2 border-slate-200 text-slate-700 px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-50 hover:border-slate-300 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak
                        </a>
                    </div>
                </form>
            </div>
            <?php else: ?>
                <div class="mt-6 flex justify-end">
                    <a href="?type=official&print=true<?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>" target="_blank" class="inline-flex items-center gap-2 bg-slate-800 text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Transkrip
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tabel Transkrip -->
        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-700">Rincian Mata Kuliah</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-12 text-center">No</th>
                            <th class="px-6 py-4 w-32">Kode</th>
                            <th class="px-6 py-4">Mata Kuliah</th>
                            <th class="px-6 py-4 w-20 text-center">Sem</th>
                            <th class="px-6 py-4 w-20 text-center">SKS</th>
                            <th class="px-6 py-4 w-20 text-center">Nilai</th>
                            <th class="px-6 py-4 w-20 text-center">Bobot</th>
                            <th class="px-6 py-4 w-24 text-center bg-slate-100 border-l border-slate-200">Mutu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($transcripts)): ?>
                            <tr><td colspan="8" class="p-8 text-center text-slate-400">Belum ada data nilai.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($transcripts as $row): ?>
                            <?php 
                                // Logic: Jika grade_point ada, hitung. Jika tidak, 0 atau strip.
                                $hasGrade = isset($row['grade_point']) && is_numeric($row['grade_point']);
                                $mutu = $hasGrade ? ($row['sks'] * $row['grade_point']) : 0;
                                $grade = $row['grade_letter'] ?? '-';
                                
                                $gradeClass = match($grade) {
                                    'A' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                    'A-','B+','B' => 'text-blue-600 bg-blue-50 border-blue-100',
                                    'C+','C' => 'text-yellow-600 bg-yellow-50 border-yellow-100',
                                    'D','E' => 'text-red-600 bg-red-50 border-red-100',
                                    default => 'text-slate-400 bg-slate-100 border-slate-200' // Belum diambil
                                };
                            ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-3 text-center font-mono text-slate-400 text-xs"><?= $no++ ?></td>
                                <td class="px-6 py-3 font-mono font-bold text-campus-orange text-xs"><?= $row['subject_code'] ?></td>
                                <td class="px-6 py-3 font-bold text-slate-700"><?= $row['subject_name'] ?></td>
                                <td class="px-6 py-3 text-center text-xs font-bold text-slate-500">
                                    <?= $row['target_semester'] ?? ($row['term'] ?? '-') ?>
                                </td>
                                <td class="px-6 py-3 text-center font-bold text-slate-600"><?= $row['sks'] ?></td>
                                <td class="px-6 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs font-black border <?= $gradeClass ?>">
                                        <?= $grade ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-center font-mono text-slate-500">
                                    <?= $hasGrade ? number_format($row['grade_point'], 2) : '-' ?>
                                </td>
                                <td class="px-6 py-3 text-center font-bold text-slate-800 bg-slate-50 border-l border-slate-100">
                                    <?= $hasGrade ? number_format($mutu, 2) : '-' ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="bg-slate-900 text-white border-t-4 border-campus-orange">
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-right font-black uppercase text-xs tracking-widest">
                                <?= $type == 'temporary' ? 'Total SKS (Yang Lulus)' : 'Total Kumulatif' ?>
                            </td>
                            <td class="px-6 py-4 text-center font-black text-campus-orange text-lg"><?= $totalSks ?></td>
                            <td colspan="2"></td>
                            <td class="px-6 py-4 text-center font-black text-lg bg-white/10"><?= number_format($totalMutu, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Predikat Note -->
        <div class="mt-6 text-center">
            <span class="inline-block px-4 py-2 rounded-full bg-slate-200 text-slate-600 text-xs font-bold uppercase tracking-widest">
                Predikat Sementara: <span class="text-slate-900"><?= $predikat ?></span>
            </span>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>