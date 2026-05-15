<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content'); ?>

<?php 
    // Cek status publikasi dari data mahasiswa pertama (jika ada)
    $isPublished = !empty($students) && $students[0]['is_published']; 
?>

<!-- Konfigurasi Bobot untuk JS -->
<script>
    const WEIGHTS = {
        presence: <?= $schedule['weight_presence'] ?? 10 ?>,
        task: <?= $schedule['weight_task'] ?? 20 ?>,
        mid: <?= $schedule['weight_mid'] ?? 30 ?>,
        final: <?= $schedule['weight_final'] ?? 40 ?>
    };
</script>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Flash Message Handling -->
    <?php if(session()->getFlashdata('error')): ?>
        <div class="fixed top-24 right-6 z-50 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-lg flex items-center gap-3 animate-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="fixed top-24 right-6 z-50 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-lg flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-24 rounded-b-[3rem] shadow-lg mb-[-5rem] border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6 mb-4">
                <div>
                    <a href="<?= base_url('academic/grading') ?>" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 text-sm font-bold uppercase tracking-wider mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali
                    </a>
                    <h1 class="text-3xl font-black text-white"><?= $schedule['subject_name'] ?></h1>
                    <div class="flex flex-wrap gap-2 mt-2">
                         <span class="bg-white/10 px-2 py-1 rounded text-xs text-slate-300 font-mono border border-white/10"><?= $schedule['subject_code'] ?></span>
                         <span class="bg-blue-500/20 px-2 py-1 rounded text-xs text-blue-200 font-bold border border-blue-500/20">Kelas <?= $schedule['class_name'] ?></span>
                         <span class="bg-slate-700 px-2 py-1 rounded text-xs text-slate-300 font-bold border border-slate-600"><?= count($students) ?> Mahasiswa</span>
                    </div>
                </div>

                <!-- Info Bobot & Tombol Edit -->
                <div class="flex flex-col gap-2">
                    <div class="text-xs text-slate-400 font-medium text-right hidden xl:block">
                        Rumus: (Absen × Bobot) + (Rata-rata Tugas × Bobot) + (UTS × Bobot) + (UAS × Bobot)
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <!-- TOMBOL SYNC E-LEARNING (BARU) -->
                        <?php if(!$isPublished): ?>
                            <form action="<?= base_url('academic/grading/syncElearning/'.$schedule['id']) ?>" method="post" onsubmit="return confirm('PERINGATAN SINKRONISASI:\n\nSistem akan menghitung ulang nilai berdasarkan data E-Learning:\n- Tugas 1: Rata-rata Kuis (Week 1-7)\n- Tugas 2: Rata-rata Tugas (Week 1-7)\n- Tugas 3: Rata-rata Kuis (Week 9-15)\n- Tugas 4: Rata-rata Tugas (Week 9-15)\n- UTS: Nilai Week 8\n- UAS: Nilai Week 16\n\nNilai manual pada kolom tersebut akan TERTIMPA. Lanjutkan?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="group relative px-4 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-xl hover:bg-indigo-500 transition-all flex items-center gap-2 overflow-hidden">
                                    <span class="relative z-10 flex items-center gap-2">
                                        <i class="fas fa-sync-alt animate-spin-slow"></i> Tarik Nilai LMS
                                    </span>
                                    <div class="absolute inset-0 bg-white/20 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if(!$isPublished): ?>
                            <!-- Mode Edit Aktif -->
                            <div class="group relative bg-white/5 backdrop-blur-sm border border-white/10 p-3 rounded-2xl transition-all hover:bg-white/10 cursor-pointer shadow-lg" onclick="toggleModal('weightModal')">
                                <div class="absolute -top-2 -right-2 bg-campus-orange text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:scale-110">
                                    EDIT BOBOT
                                </div>
                                <div class="flex gap-4 text-center divide-x divide-white/10">
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-400 uppercase font-bold tracking-wider">Absen</div>
                                        <div class="text-lg font-black text-campus-orange"><?= $schedule['weight_presence'] ?? 10 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-400 uppercase font-bold tracking-wider">Tugas</div>
                                        <div class="text-lg font-black text-campus-orange"><?= $schedule['weight_task'] ?? 20 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-400 uppercase font-bold tracking-wider">UTS</div>
                                        <div class="text-lg font-black text-campus-orange"><?= $schedule['weight_mid'] ?? 30 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-400 uppercase font-bold tracking-wider">UAS</div>
                                        <div class="text-lg font-black text-campus-orange"><?= $schedule['weight_final'] ?? 40 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Mode Terkunci (Published) -->
                            <div class="group relative bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-3 rounded-2xl opacity-75 cursor-not-allowed">
                                <div class="absolute -top-2 -right-2 bg-slate-600 text-slate-300 text-[10px] font-bold px-2 py-0.5 rounded-full shadow-md flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    TERKUNCI
                                </div>
                                <div class="flex gap-4 text-center divide-x divide-slate-700">
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Absen</div>
                                        <div class="text-lg font-black text-slate-400"><?= $schedule['weight_presence'] ?? 10 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">Tugas</div>
                                        <div class="text-lg font-black text-slate-400"><?= $schedule['weight_task'] ?? 20 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">UTS</div>
                                        <div class="text-lg font-black text-slate-400"><?= $schedule['weight_mid'] ?? 30 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                    <div class="px-2">
                                        <div class="text-[9px] text-slate-500 uppercase font-bold tracking-wider">UAS</div>
                                        <div class="text-lg font-black text-slate-400"><?= $schedule['weight_final'] ?? 40 ?><span class="text-[9px] align-top">%</span></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 relative z-10 mt-6">
        <form action="<?= base_url('academic/grading/save/'.$schedule['id']) ?>" method="post" id="gradingForm">
            <?= csrf_field() ?>

            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden flex flex-col min-h-[500px]">
                
                <!-- Toolbar & Search -->
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                    <div class="flex items-center gap-4 w-full sm:w-auto">
                        <h3 class="font-bold text-slate-700 whitespace-nowrap">Input Nilai</h3>
                        <!-- Search Box -->
                        <div class="relative w-full sm:w-64">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" id="searchInput" placeholder="Cari Mahasiswa / NIM..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-campus-orange transition-shadow">
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <?php if($isPublished): ?>
                            <div class="px-4 py-2 bg-emerald-100 text-emerald-800 rounded-xl font-bold text-sm border border-emerald-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                SUDAH DIPUBLIKASI
                            </div>
                        <?php else: ?>
                            <button type="submit" formaction="<?= base_url('academic/grading/publish/'.$schedule['id']) ?>" onclick="return confirm('Yakin publish nilai? Mahasiswa akan langsung bisa melihat KHS.')" class="px-4 py-2 bg-white text-slate-600 border border-slate-300 rounded-xl font-bold text-sm hover:bg-slate-50 transition">
                                Publish
                            </button>
                            <button type="submit" class="px-6 py-2 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-campus-orange shadow-lg transition flex items-center gap-2 transform active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Simpan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto flex-grow">
                    <table class="w-full text-left text-sm whitespace-nowrap" id="gradingTable">
                        <thead class="bg-slate-50 text-xs uppercase font-black text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-4 w-10 text-center sticky left-0 bg-slate-50 z-20">No</th>
                                <th class="px-4 py-4 w-32 sticky left-10 bg-slate-50 z-20">NIM</th>
                                <th class="px-4 py-4 w-48 sticky left-40 bg-slate-50 z-20 shadow-[4px_0_10px_-4px_rgba(0,0,0,0.1)]">Nama Mahasiswa</th>
                                
                                <th class="px-4 py-4 w-20 text-center bg-blue-50/30 text-blue-700 border-l border-blue-100">Absen</th>
                                
                                <!-- HEADER TUGAS MAPPING -->
                                <th class="px-4 py-4 w-20 text-center" title="Rata-rata Kuis Week 1-7">Tgs 1<br><span class="text-[8px] text-slate-400 font-normal">Kuis 1-7</span></th>
                                <th class="px-4 py-4 w-20 text-center" title="Rata-rata Tugas Week 1-7">Tgs 2<br><span class="text-[8px] text-slate-400 font-normal">Tugas 1-7</span></th>
                                <th class="px-4 py-4 w-20 text-center" title="Rata-rata Kuis Week 9-15">Tgs 3<br><span class="text-[8px] text-slate-400 font-normal">Kuis 9-15</span></th>
                                <th class="px-4 py-4 w-20 text-center" title="Rata-rata Tugas Week 9-15">Tgs 4<br><span class="text-[8px] text-slate-400 font-normal">Tugas 9-15</span></th>
                                <th class="px-4 py-4 w-20 text-center bg-yellow-50/30 text-yellow-700 border-l border-yellow-100" title="Manual oleh Dosen">Tgs 5<br><span class="text-[8px] text-yellow-600 font-bold">Manual</span></th>
                                
                                <th class="px-4 py-4 w-20 text-center bg-orange-50/30 text-orange-700 border-l border-orange-100">UTS<br><span class="text-[8px] text-orange-600 font-normal">Week 8</span></th>
                                <th class="px-4 py-4 w-20 text-center bg-red-50/30 text-red-700 border-l border-red-100">UAS<br><span class="text-[8px] text-red-600 font-normal">Week 16</span></th>
                                
                                <th class="px-4 py-4 w-24 text-center font-black bg-slate-100 border-l border-slate-200">Total</th>
                                <th class="px-4 py-4 w-20 text-center font-black bg-slate-100">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php if(empty($students)): ?>
                                <tr><td colspan="14" class="p-12 text-center text-slate-400 font-medium">Belum ada mahasiswa terdaftar di kelas ini.</td></tr>
                            <?php else: ?>
                                <?php $no=1; foreach($students as $s): ?>
                                <?php $isPub = $s['is_published']; ?>
                                <tr class="hover:bg-slate-50 transition group student-row" id="row-<?= $s['krs_id'] ?>">
                                    <!-- Identitas (Sticky) -->
                                    <td class="px-4 py-3 text-center sticky left-0 bg-white group-hover:bg-slate-50 z-10 row-number"><?= $no++ ?></td>
                                    <td class="px-4 py-3 font-mono font-bold text-slate-600 sticky left-10 bg-white group-hover:bg-slate-50 z-10"><?= $s['nim'] ?></td>
                                    <td class="px-4 py-3 font-bold text-slate-800 sticky left-40 bg-white group-hover:bg-slate-50 z-10 shadow-[4px_0_10px_-4px_rgba(0,0,0,0.1)] student-name"><?= $s['name'] ?></td>
                                    
                                    <!-- Input Nilai -->
                                    <td class="p-2 bg-blue-50/10 border-l border-blue-50"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][presence]" value="<?= $s['score_presence'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-blue-500 focus:ring-0 font-mono text-blue-700 font-bold input-score" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    
                                    <td class="p-2"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][task_1]" value="<?= $s['score_task_1'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-campus-orange focus:ring-0 font-mono text-sm input-score bg-gray-50" title="Otomatis dari Kuis 1-7" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    <td class="p-2"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][task_2]" value="<?= $s['score_task_2'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-campus-orange focus:ring-0 font-mono text-sm input-score bg-gray-50" title="Otomatis dari Tugas 1-7" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    <td class="p-2"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][task_3]" value="<?= $s['score_task_3'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-campus-orange focus:ring-0 font-mono text-sm input-score bg-gray-50" title="Otomatis dari Kuis 9-15" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    <td class="p-2"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][task_4]" value="<?= $s['score_task_4'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-campus-orange focus:ring-0 font-mono text-sm input-score bg-gray-50" title="Otomatis dari Tugas 9-15" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    
                                    <!-- Tugas 5 (Manual) -->
                                    <td class="p-2 bg-yellow-50/20 border-l border-yellow-50"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][task_5]" value="<?= $s['score_task_5'] ?? 0 ?>" class="w-full text-center border-yellow-200 bg-yellow-50 rounded-lg focus:border-yellow-500 font-mono text-sm input-score font-bold" title="Input Manual Dosen" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    
                                    <td class="p-2 bg-orange-50/10 border-l border-orange-50"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][mid]" value="<?= $s['score_mid'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-campus-orange focus:ring-0 font-mono text-orange-700 font-bold input-score" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    <td class="p-2 bg-red-50/10 border-l border-red-50"><input type="number" step="0.01" min="0" max="100" name="scores[<?= $s['krs_id'] ?>][final]" value="<?= $s['score_final'] ?? 0 ?>" class="w-full text-center border-slate-200 rounded-lg focus:border-red-500 focus:ring-0 font-mono text-red-700 font-bold input-score" data-krs="<?= $s['krs_id'] ?>" <?= $isPub ? 'disabled' : '' ?>></td>
                                    
                                    <!-- Kalkulasi -->
                                    <td class="px-4 py-3 text-center font-mono font-black text-slate-800 bg-slate-50 border-l border-slate-200" id="total-<?= $s['krs_id'] ?>">
                                        <?= $s['total_score'] ?? 0 ?>
                                    </td>
                                    <td class="px-4 py-3 text-center bg-slate-50">
                                        <span id="grade-<?= $s['krs_id'] ?>" class="px-2 py-1 rounded font-bold text-xs bg-slate-200 text-slate-600">
                                            <?= $s['grade_letter'] ?? '-' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-slate-600">
                    <div class="font-medium">
                        Menampilkan <span id="startRow">0</span> - <span id="endRow">0</span> dari <span id="totalRows"><?= count($students) ?></span> mahasiswa
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="prevPage" class="px-3 py-1 bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <span class="font-bold text-slate-800" id="pageIndicator">1</span>
                        <button type="button" id="nextPage" class="px-3 py-1 bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div class="ml-4 border-l border-slate-200 pl-4 flex items-center gap-2">
                            <span>Baris per hal:</span>
                            <select id="rowsPerPage" class="bg-white border-slate-200 rounded-lg text-xs font-bold focus:border-campus-orange focus:ring-0">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Bobot -->
<div id="weightModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        
        <div class="fixed inset-0 transition-opacity bg-slate-900 bg-opacity-75" aria-hidden="true" onclick="toggleModal('weightModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <form action="<?= base_url('academic/grading/updateWeights/'.$schedule['id']) ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="px-6 py-6 bg-slate-900 border-b border-slate-700">
                    <h3 class="text-xl font-bold text-white" id="modal-title">Ubah Bobot Penilaian</h3>
                    <p class="text-slate-400 text-sm mt-1">Total seluruh bobot harus berjumlah 100%.</p>
                </div>
                
                <div class="px-6 py-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Bobot Absensi (%)</label>
                            <input type="number" id="w_presence" name="weight_presence" value="<?= $schedule['weight_presence'] ?? 10 ?>" class="w-full rounded-xl border-slate-300 focus:border-campus-orange focus:ring-campus-orange font-bold text-center input-weight" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Bobot Tugas (%)</label>
                            <input type="number" id="w_task" name="weight_task" value="<?= $schedule['weight_task'] ?? 20 ?>" class="w-full rounded-xl border-slate-300 focus:border-campus-orange focus:ring-campus-orange font-bold text-center input-weight" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Bobot UTS (%)</label>
                            <input type="number" id="w_mid" name="weight_mid" value="<?= $schedule['weight_mid'] ?? 30 ?>" class="w-full rounded-xl border-slate-300 focus:border-campus-orange focus:ring-campus-orange font-bold text-center input-weight" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Bobot UAS (%)</label>
                            <input type="number" id="w_final" name="weight_final" value="<?= $schedule['weight_final'] ?? 40 ?>" class="w-full rounded-xl border-slate-300 focus:border-campus-orange focus:ring-campus-orange font-bold text-center input-weight" required>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                        <span class="text-sm font-bold text-slate-500">Total Bobot:</span>
                        <span id="weightTotal" class="text-xl font-black text-emerald-600">100%</span>
                    </div>
                    <div id="weightError" class="text-xs text-red-500 font-bold hidden text-right">Total harus 100%!</div>
                </div>

                <div class="px-6 py-4 bg-slate-50 flex justify-end gap-3 border-t border-slate-200">
                    <button type="button" class="px-4 py-2 bg-white border border-slate-300 rounded-xl text-slate-600 font-bold text-sm hover:bg-slate-100" onclick="toggleModal('weightModal')">Batal</button>
                    <button type="submit" id="btnSaveWeight" class="px-6 py-2 bg-campus-orange text-white rounded-xl font-bold text-sm hover:bg-orange-600 shadow-lg">Simpan Bobot</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    // Modal Toggle
    function toggleModal(modalID){
        document.getElementById(modalID).classList.toggle("hidden");
    }

    // Weight Calculation Validation
    document.addEventListener('DOMContentLoaded', () => {
        const weightInputs = document.querySelectorAll('.input-weight');
        const totalDisplay = document.getElementById('weightTotal');
        const errorMsg = document.getElementById('weightError');
        const btnSave = document.getElementById('btnSaveWeight');

        function checkTotal() {
            let total = 0;
            weightInputs.forEach(input => total += parseInt(input.value || 0));
            
            totalDisplay.innerText = total + '%';
            
            if (total !== 100) {
                totalDisplay.classList.remove('text-emerald-600');
                totalDisplay.classList.add('text-red-600');
                errorMsg.classList.remove('hidden');
                btnSave.disabled = true;
                btnSave.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                totalDisplay.classList.remove('text-red-600');
                totalDisplay.classList.add('text-emerald-600');
                errorMsg.classList.add('hidden');
                btnSave.disabled = false;
                btnSave.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        weightInputs.forEach(input => input.addEventListener('input', checkTotal));
    });

    // Pagination & Search Logic
    document.addEventListener('DOMContentLoaded', () => {
        const rows = Array.from(document.querySelectorAll('.student-row'));
        const rowsPerPageSelect = document.getElementById('rowsPerPage');
        const searchInput = document.getElementById('searchInput');
        const prevBtn = document.getElementById('prevPage');
        const nextBtn = document.getElementById('nextPage');
        const pageIndicator = document.getElementById('pageIndicator');
        const startRowEl = document.getElementById('startRow');
        const endRowEl = document.getElementById('endRow');
        const totalRowsEl = document.getElementById('totalRows');
        
        let currentPage = 1;
        let rowsPerPage = parseInt(rowsPerPageSelect.value);
        let filteredRows = rows; // Start with all rows

        function updatePagination() {
            const totalRows = filteredRows.length;
            totalRowsEl.innerText = totalRows;
            const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;
            
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            // Hide all original rows first
            rows.forEach(row => row.style.display = 'none');

            // Show filtered rows for current page
            filteredRows.forEach((row, index) => {
                if (index >= start && index < end) {
                    row.style.display = '';
                }
            });

            // Update Info
            startRowEl.innerText = totalRows > 0 ? start + 1 : 0;
            endRowEl.innerText = Math.min(end, totalRows);
            pageIndicator.innerText = currentPage;

            // Update Buttons
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;
        }

        // Search Filter
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            filteredRows = rows.filter(row => {
                const nim = row.querySelector('td:nth-child(2)').innerText.toLowerCase();
                const name = row.querySelector('.student-name').innerText.toLowerCase();
                return nim.includes(term) || name.includes(term);
            });
            currentPage = 1; // Reset to page 1 on search
            updatePagination();
        });

        // Pagination Controls
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                updatePagination();
            }
        });

        nextBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                updatePagination();
            }
        });

        rowsPerPageSelect.addEventListener('change', (e) => {
            rowsPerPage = parseInt(e.target.value);
            currentPage = 1;
            updatePagination();
        });

        // Initialize
        updatePagination();
    });

    // Auto Calculation Logic (Existing)
    document.addEventListener('DOMContentLoaded', () => {
        const inputs = document.querySelectorAll('.input-score');
        
        inputs.forEach(input => {
            input.addEventListener('input', calculateRow);
        });

        function calculateRow(e) {
            const krsId = e.target.dataset.krs;
            const row = document.getElementById(`row-${krsId}`);
            
            const getVal = (name) => {
                const el = row.querySelector(`input[name="scores[${krsId}][${name}]"]`);
                return el ? parseFloat(el.value || 0) : 0;
            };

            const p = getVal('presence');
            const t1 = getVal('task_1');
            const t2 = getVal('task_2');
            const t3 = getVal('task_3');
            const t4 = getVal('task_4');
            const t5 = getVal('task_5');
            const mid = getVal('mid');
            const final = getVal('final');

            const taskAvg = (t1 + t2 + t3 + t4 + t5) / 5;

            const total = (p * (WEIGHTS.presence/100)) + 
                          (taskAvg * (WEIGHTS.task/100)) + 
                          (mid * (WEIGHTS.mid/100)) + 
                          (final * (WEIGHTS.final/100));

            const totalEl = document.getElementById(`total-${krsId}`);
            if(totalEl) totalEl.innerText = total.toFixed(2);

            const gradeEl = document.getElementById(`grade-${krsId}`);
            if(gradeEl) {
                const [letter, colorClass] = getGrade(total);
                gradeEl.innerText = letter;
                gradeEl.className = `px-2 py-1 rounded font-bold text-xs ${colorClass}`;
            }
        }

        function getGrade(score) {
            if(score >= 85) return ['A', 'bg-emerald-100 text-emerald-700'];
            if(score >= 80) return ['A-', 'bg-emerald-50 text-emerald-600'];
            if(score >= 75) return ['B+', 'bg-blue-100 text-blue-700'];
            if(score >= 70) return ['B', 'bg-blue-50 text-blue-600'];
            if(score >= 65) return ['B-', 'bg-cyan-50 text-cyan-600'];
            if(score >= 60) return ['C+', 'bg-yellow-100 text-yellow-700'];
            if(score >= 55) return ['C', 'bg-yellow-50 text-yellow-600'];
            if(score >= 40) return ['D', 'bg-orange-100 text-orange-700'];
            return ['E', 'bg-red-100 text-red-700'];
        }
    });
</script>

<?= $this->endSection() ?>