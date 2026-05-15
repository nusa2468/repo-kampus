<?= $this->extend('layout/main_layout'); ?>

<?php
// Logika Deteksi Mode (Tambah vs Edit)
$isEdit = !empty($rps['id']);
$formAction = $isEdit ? '/learning/rps/update/' . $rps['id'] : '/learning/rps/create';
$pageTitle = $isEdit ? 'Edit RPS' : 'Buat RPS Baru';
$subtitle = $isEdit ? 'Perbarui rencana pembelajaran semester' : 'Susun rencana pembelajaran baru sesuai SN-Dikti';

// SMART LOGIC: Menentukan ID Mata Kuliah Aktif
$activeSubjectId = old('subject_id', $rps['subject_id'] ?? $selected_subject ?? '');
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24" x-data="{ activeWeek: 0 }">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-green/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/learning/rps" class="hover:text-white transition">RPS</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-green animate-pulse"></span> Perencanaan Akademik
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4"><?= $pageTitle ?></h1>
                <p class="text-slate-400 font-medium text-sm max-w-xl"><?= $subtitle ?></p>
            </div>
        </div>
    </div>

    <!-- MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border border-red-200 text-red-800 px-5 py-4 rounded-2xl mb-6 shadow-sm flex items-center gap-3">
                <div class="w-8 h-8 bg-red-200 rounded-full flex items-center justify-center text-red-700 shrink-0">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <span class="font-bold text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- BAGIAN A: HEADER RPS (Identitas) -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-8 mb-8">
                <div class="flex items-center gap-4 mb-8 border-b border-slate-100 pb-4">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-campus-orange flex items-center justify-center text-xl font-black border border-orange-100">A</div>
                    <div>
                        <h2 class="text-lg font-black text-slate-800 uppercase tracking-tight">Identitas Mata Kuliah</h2>
                        <p class="text-xs text-slate-500">Informasi dasar dan capaian pembelajaran.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Mata Kuliah</label>
                        <!-- AUTOFILL SUBJECT DATA -->
                        <select <?= $activeSubjectId ? 'disabled' : 'name="subject_id"' ?> id="subjectSelect" onchange="autoFillSubjectData()" class="w-full px-5 py-4 rounded-xl border border-slate-200 font-bold text-slate-700 <?= $activeSubjectId ? 'bg-slate-100 cursor-not-allowed opacity-90' : 'bg-white focus:border-campus-orange' ?> focus:ring-0 transition" required>
                            <option value="" data-cpl="" data-desc="" data-theory="0" data-practicum="0" data-field="0">-- Pilih Mata Kuliah --</option>
                            <?php foreach($subjects as $s): ?>
                                <option value="<?= $s['id'] ?>" 
                                        data-cpl="<?= esc($s['cpl_reference'] ?? '') ?>"
                                        data-desc="<?= esc($s['description'] ?? '') ?>"
                                        data-theory="<?= $s['credits_theory'] ?? 0 ?>"
                                        data-practicum="<?= $s['credits_practicum'] ?? 0 ?>"
                                        data-field="<?= $s['credits_field'] ?? 0 ?>"
                                        <?= ($activeSubjectId == $s['id']) ? 'selected' : '' ?>>
                                    <?= $s['code'] ?> - <?= $s['name'] ?> (<?= $s['credits'] ?> SKS)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if($activeSubjectId): ?>
                            <input type="hidden" name="subject_id" value="<?= $activeSubjectId ?>">
                            <p class="text-[10px] text-emerald-600 mt-2 font-bold italic"><i class="fas fa-lock mr-1"></i> Mata Kuliah terkunci ke pilihan Anda.</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Semester Berlaku</label>
                        <input type="text" name="semester_applied" value="<?= old('semester_applied', $rps['semester_applied'] ?? 'Ganjil 2026/2027') ?>" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 transition font-bold text-slate-700" required>
                    </div>
                    
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Deskripsi Mata Kuliah</label>
                        <textarea id="descArea" name="course_description" rows="3" class="w-full px-5 py-4 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 leading-relaxed" required><?= old('course_description', $rps['course_description'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- PERBAIKAN: Pemisahan CPL dan CPMK sesuai struktur Database Controller -->
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Capaian Pembelajaran Lulusan (CPL Prodi)</label>
                        <textarea id="cplProdiArea" name="cpl_prodi" rows="2" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 leading-relaxed" placeholder="Kode CPL yang dibebankan..."><?= old('cpl_prodi', $rps['cpl_prodi'] ?? '') ?></textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Capaian Pembelajaran Mata Kuliah (CPMK)</label>
                        <textarea id="cpmkArea" name="cpmk" rows="3" class="w-full px-5 py-4 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 leading-relaxed" placeholder="Mahasiswa mampu..."><?= old('cpmk', $rps['cpmk'] ?? '') ?></textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Daftar Pustaka (Referensi)</label>
                        <textarea name="references" rows="3" class="w-full px-5 py-4 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 leading-relaxed"><?= old('references', $rps['references'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- BAGIAN B: RENCANA MINGGUAN (1-16) -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden flex flex-col md:flex-row h-[900px]">
                
                <!-- Sidebar Navigasi Minggu -->
                <div class="w-full md:w-72 bg-slate-50 border-r border-slate-200 flex flex-col h-full shrink-0">
                    <div class="p-6 border-b border-slate-200 bg-white">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Timeline Pertemuan</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-1">
                        <?php for($i=0; $i<16; $i++): ?>
                            <button type="button" @click="activeWeek = <?= $i ?>" 
                                    :class="activeWeek === <?= $i ?> ? 'bg-campus-orange text-white shadow-lg transform scale-100' : 'bg-white text-slate-500 hover:bg-slate-100 hover:text-slate-800'"
                                    class="w-full text-left px-4 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex justify-between items-center border border-transparent scale-95 group">
                                <span class="group-hover:translate-x-1 transition-transform">
                                    Minggu Ke-<?= $i+1 ?>
                                    <?php if($i==7) echo '<span class="ml-2 px-1.5 py-0.5 rounded bg-red-100 text-red-600 text-[9px] uppercase tracking-wider">UTS</span>'; ?>
                                    <?php if($i==15) echo '<span class="ml-2 px-1.5 py-0.5 rounded bg-red-100 text-red-600 text-[9px] uppercase tracking-wider">UAS</span>'; ?>
                                </span>
                                <i class="fas fa-chevron-right text-[10px]" x-show="activeWeek === <?= $i ?>"></i>
                            </button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Form Content Area -->
                <div class="flex-1 overflow-y-auto custom-scrollbar bg-slate-50/50">
                    <?php for($i=0; $i<16; $i++): // Index 0-15 ?>
                    <?php 
                        // Persiapan Data AlpineJS JSON yang Lebih Aman
                        $hasTask = !empty($details[$i]['task_description']) ? 'true' : 'false';
                        $hasQuiz = !empty($details[$i]['quizzes']) ? 'true' : 'false';
                        
                        // Validasi Array
                        $quizDataArray = (isset($details[$i]['quizzes']) && is_array($details[$i]['quizzes']) && count($details[$i]['quizzes']) > 0) 
                                        ? $details[$i]['quizzes'] 
                                        : [['q' => '', 'a' => '', 'b' => '', 'c' => '', 'd' => '', 'ans' => 'A']];
                        
                        $escapedQuizzes = htmlspecialchars(json_encode($quizDataArray), ENT_QUOTES, 'UTF-8');
                    ?>
                    <!-- ALPINE SCOPE PER MINGGU -->
                    <div x-show="activeWeek === <?= $i ?>" x-cloak 
                         x-data="weekData(<?= $hasTask ?>, <?= $hasQuiz ?>, <?= $escapedQuizzes ?>)" 
                         class="p-8 md:p-10 space-y-8 animate-fade-in">
                        
                        <!-- Header Detail & Action Buttons -->
                        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-end border-b border-slate-200 pb-5 mb-2 gap-4">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Detail Kegiatan</span>
                                <h3 class="text-2xl font-black text-slate-800">Minggu Ke-<?= $i+1 ?></h3>
                            </div>
                            <div class="flex gap-2 bg-white p-1 rounded-xl shadow-sm border border-slate-200">
                                <button type="button" @click="showTask = !showTask" 
                                        :class="showTask ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                                        class="px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all duration-300">
                                    <i class="fas fa-file-alt mr-1"></i> Tugas Esai
                                </button>
                                <button type="button" @click="showQuiz = !showQuiz" 
                                        :class="showQuiz ? 'bg-blue-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                                        class="px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all duration-300">
                                    <i class="fas fa-list-ol mr-1"></i> Kuis PG
                                </button>
                            </div>
                        </div>

                        <!-- 1. RPS FORM REGULER -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Kemampuan Akhir (Sub-CPMK)</label>
                                <textarea name="details[<?= $i ?>][ability]" rows="2" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition font-medium text-slate-700 placeholder-slate-300" placeholder="Mahasiswa mampu menjelaskan..."><?= old("details.$i.ability", $details[$i]['ability'] ?? '') ?></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Bahan Kajian (Materi)</label>
                                <textarea name="details[<?= $i ?>][material]" rows="4" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 placeholder-slate-300"><?= old("details.$i.material", $details[$i]['material'] ?? '') ?></textarea>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Metode Pembelajaran</label>
                                    <input type="text" name="details[<?= $i ?>][method]" value="<?= old("details.$i.method", $details[$i]['method'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0" placeholder="Ceramah, Praktikum, Studi Kasus...">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center justify-between">
                                        <span>Waktu (Menit)</span>
                                        <span class="text-[8px] text-campus-orange lowercase italic font-normal"><i class="fas fa-magic"></i> Auto-fill</span>
                                    </label>
                                    <!-- CLASS time-input-field UNTUK AUTO-FILL -->
                                    <input type="text" name="details[<?= $i ?>][time]" value="<?= old("details.$i.time", $details[$i]['time'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 focus:border-campus-orange focus:ring-0 time-input-field" placeholder="Teori: 2x50' | Prak: 1x100'">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Indikator Penilaian</label>
                                <textarea name="details[<?= $i ?>][assessment]" rows="2" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 transition text-slate-600 placeholder-slate-300"><?= old("details.$i.assessment", $details[$i]['assessment'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Bobot Nilai (%)</label>
                                <!-- Mengubah input type number agar step desimal dan default 0 aman untuk MySQL Strict Mode -->
                                <input type="number" step="0.01" name="details[<?= $i ?>][bobot]" value="<?= old("details.$i.bobot", $details[$i]['bobot'] ?? '0') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-bold text-center focus:border-campus-orange focus:ring-0">
                            </div>
                        </div>

                        <!-- 2. INTEGRASI BAHAN AJAR -->
                        <div class="bg-slate-100 border border-slate-200 p-6 rounded-2xl relative overflow-hidden group">
                            <h4 class="text-slate-700 font-bold text-xs uppercase mb-4 flex items-center gap-2 relative z-10">
                                <span class="bg-white p-1.5 rounded-lg shadow-sm text-slate-400"><i class="fas fa-paperclip"></i></span>
                                Upload Bahan Ajar Minggu Ini
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">File Materi (PDF/PPT)</label>
                                    <input type="file" name="details[<?= $i ?>][attachment_file]" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:bg-white file:text-slate-700 file:font-bold hover:file:bg-slate-200 cursor-pointer">
                                    <?php if(!empty($details[$i]['existing_file'])): ?>
                                        <div class="mt-2 text-[10px] text-emerald-600 flex items-center gap-1 bg-white px-2 py-1 rounded w-fit border border-emerald-100">
                                            <i class="fas fa-check-circle"></i> File tersimpan: <?= esc($details[$i]['existing_file']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Link Video / Drive</label>
                                    <input type="url" name="details[<?= $i ?>][link]" value="<?= old("details.$i.link", $details[$i]['link'] ?? '') ?>" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-300 focus:ring-0 focus:border-slate-500 bg-white" placeholder="https://...">
                                </div>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 3. TUGAS / ESSAY (AUTO SYNC BANK SOAL) -->
                        <!-- ========================================== -->
                        <div x-show="showTask" x-transition x-cloak class="bg-indigo-50 border border-indigo-100 p-6 rounded-2xl relative overflow-hidden shadow-inner">
                            <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-100 rounded-bl-[4rem] flex justify-center pt-3 pl-3 text-indigo-200"><i class="fas fa-edit text-4xl"></i></div>
                            <h4 class="text-indigo-800 font-black text-sm uppercase mb-1 tracking-tight">Tugas / Esai Mingguan</h4>
                            <p class="text-[10px] text-indigo-500 mb-5 font-bold"><i class="fas fa-sync-alt mr-1"></i>Akan otomatis tersimpan ke Master Bank Soal</p>
                            
                            <div class="grid grid-cols-1 gap-4 relative z-10">
                                <div>
                                    <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1">Deskripsi Soal / Instruksi Tugas</label>
                                    <textarea name="details[<?= $i ?>][task_description]" rows="3" class="w-full px-4 py-3 rounded-xl border border-indigo-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm bg-white" placeholder="Buatlah makalah tentang..."><?= old("details.$i.task_description", $details[$i]['task_description'] ?? '') ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1">Kunci Jawaban / Poin Penilaian (Rubrik)</label>
                                    <textarea name="details[<?= $i ?>][task_answer_key]" rows="2" class="w-full px-4 py-3 rounded-xl border border-indigo-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-sm bg-white" placeholder="Poin 1:..., Poin 2:..."><?= old("details.$i.task_answer_key", $details[$i]['task_answer_key'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- 4. KUIS / PILIHAN GANDA DENGAN FITUR IMPORT -->
                        <!-- ========================================== -->
                        <div x-show="showQuiz" x-transition x-cloak class="bg-blue-50 border border-blue-200 p-6 rounded-2xl relative shadow-inner">
                            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-100 rounded-bl-[4rem] flex justify-center pt-3 pl-3 text-blue-200"><i class="fas fa-list-ul text-4xl"></i></div>
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center relative z-10 mb-4 gap-4">
                                <div>
                                    <h4 class="text-blue-800 font-black text-sm uppercase mb-1 tracking-tight">Kuis Pilihan Ganda (Maks 10)</h4>
                                    <p class="text-[10px] text-blue-500 font-bold"><i class="fas fa-sync-alt mr-1"></i>Akan tersimpan ke Bank Soal</p>
                                </div>
                                
                                <!-- FITUR IMPORT AIKEN (MOODLE FORMAT) -->
                                <div class="bg-white p-2 rounded-xl shadow-sm border border-blue-100 flex items-center gap-3">
                                    <div class="text-[10px] font-bold text-blue-800 px-2 border-r border-blue-100">
                                        Format Moodle: <br><span class="text-slate-400 font-normal">A) Opsi... ANSWER: A</span>
                                    </div>
                                    <input type="file" accept=".txt" x-ref="fileImport" class="hidden" @change="importAikenQuiz($event)">
                                    <button type="button" @click="$refs.fileImport.click()" class="bg-blue-100 hover:bg-blue-600 hover:text-white text-blue-700 text-xs font-bold px-3 py-2 rounded-lg transition-colors flex items-center gap-2 shadow-sm">
                                        <i class="fas fa-file-import"></i> Import .TXT
                                    </button>
                                </div>
                            </div>

                            <!-- Loop Daftar Soal AlpineJS -->
                            <div class="space-y-4 relative z-10">
                                <template x-for="(quiz, idx) in quizzes" :key="idx">
                                    <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm relative group">
                                        <!-- Nomor Soal -->
                                        <div class="absolute -left-3 -top-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-black border-4 border-white shadow-md" x-text="idx + 1"></div>
                                        
                                        <!-- Tombol Hapus -->
                                        <button type="button" @click="quizzes.splice(idx, 1)" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:text-white hover:bg-red-500 transition flex items-center justify-center">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>

                                        <!-- Pertanyaan -->
                                        <div class="mb-4 pt-2 pr-8">
                                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Pertanyaan</label>
                                            <textarea :name="'details[<?= $i ?>][quizzes]['+idx+'][q]'" x-model="quiz.q" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 bg-slate-50" placeholder="Ketik pertanyaan kuis di sini..."></textarea>
                                        </div>
                                        
                                        <!-- Opsi A & B -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 font-black flex items-center justify-center shrink-0">A</div>
                                                <input type="text" :name="'details[<?= $i ?>][quizzes]['+idx+'][a]'" x-model="quiz.a" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-xs focus:border-blue-500" placeholder="Pilihan A">
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 font-black flex items-center justify-center shrink-0">B</div>
                                                <input type="text" :name="'details[<?= $i ?>][quizzes]['+idx+'][b]'" x-model="quiz.b" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-xs focus:border-blue-500" placeholder="Pilihan B">
                                            </div>
                                        </div>
                                        
                                        <!-- Opsi C & D -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 font-black flex items-center justify-center shrink-0">C</div>
                                                <input type="text" :name="'details[<?= $i ?>][quizzes]['+idx+'][c]'" x-model="quiz.c" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-xs focus:border-blue-500" placeholder="Pilihan C">
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 font-black flex items-center justify-center shrink-0">D</div>
                                                <input type="text" :name="'details[<?= $i ?>][quizzes]['+idx+'][d]'" x-model="quiz.d" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-xs focus:border-blue-500" placeholder="Pilihan D">
                                            </div>
                                        </div>

                                        <!-- Kunci Jawaban -->
                                        <div class="bg-emerald-50 p-3 rounded-xl border border-emerald-100 flex items-center gap-3 w-fit">
                                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center"><i class="fas fa-check"></i></div>
                                            <label class="text-xs font-bold text-emerald-700 uppercase">Kunci Jawaban</label>
                                            <select :name="'details[<?= $i ?>][quizzes]['+idx+'][ans]'" x-model="quiz.ans" class="pl-4 pr-8 py-1.5 rounded-lg border border-emerald-200 text-sm font-black bg-white text-emerald-700 focus:ring-0 cursor-pointer">
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                            </select>
                                        </div>
                                    </div>
                                </template>

                                <!-- Tombol Tambah Soal Manual (Max 10) -->
                                <button type="button" @click="if(quizzes.length < 10) quizzes.push({q:'', a:'', b:'', c:'', d:'', ans:'A'})" class="w-full py-4 border-2 border-dashed border-blue-300 text-blue-600 rounded-2xl text-sm font-bold hover:bg-blue-100 transition flex items-center justify-center gap-2">
                                    <i class="fas fa-plus-circle text-lg"></i> Tambah Soal Kuis (Manual)
                                </button>
                            </div>
                        </div>

                        <!-- Navigasi Prev/Next -->
                        <div class="flex justify-between mt-8 pt-6 border-t border-slate-200">
                            <button type="button" @click="activeWeek = Math.max(0, activeWeek - 1)" class="text-xs font-bold text-slate-400 hover:text-slate-800 transition flex items-center gap-2 disabled:opacity-50" :disabled="activeWeek === 0">
                                <i class="fas fa-arrow-left"></i> Minggu Sebelumnya
                            </button>
                            <button type="button" @click="activeWeek = Math.min(15, activeWeek + 1)" class="px-5 py-2.5 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-campus-orange transition flex items-center gap-2 disabled:opacity-50" :disabled="activeWeek === 15">
                                Minggu Selanjutnya <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="mt-8 flex justify-end gap-4 pb-12">
                <a href="/learning/rps" class="px-8 py-4 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold hover:bg-slate-50 transition text-sm uppercase tracking-wider shadow-sm">
                    Batal
                </a>
                <button type="submit" class="px-10 py-4 rounded-xl bg-slate-900 text-white font-bold hover:bg-emerald-600 transition shadow-xl hover:shadow-emerald-500/30 flex items-center justify-center gap-2 text-sm uppercase tracking-wider">
                    <i class="fas fa-save"></i> Simpan RPS & Sinkron Bank Soal
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT: ALPINE DATA, AIKEN PARSER, DAN AUTO-FILL WAKTU & CPL          -->
<!-- ========================================================================= -->
<script>
// 1. Mendaftarkan state komponen sesuai standar Alpine v3
document.addEventListener('alpine:init', () => {
    Alpine.data('weekData', (initialTask, initialQuiz, initialQuizzes) => ({
        showTask: initialTask,
        showQuiz: initialQuiz,
        quizzes: initialQuizzes,

        // Fungsi Parser Format Aiken (TXT)
        importAikenQuiz(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const text = e.target.result;
                // Bersihkan enter dan carriage return
                const lines = text.split(/\r?\n/).map(line => line.trim()).filter(line => line.length > 0);
                
                let currentQ = null;
                let newQuizzes = [];

                for (let line of lines) {
                    // Deteksi opsi: Mulai dengan A., B), C., dll (Case Insensitive)
                    if (line.match(/^[A-E][\.\)]/i)) {
                        if (currentQ) {
                            let optLetter = line.charAt(0).toLowerCase();
                            // Ambil teks setelah "A." atau "A)"
                            let optText = line.substring(2).trim();
                            if (optLetter === 'a') currentQ.a = optText;
                            if (optLetter === 'b') currentQ.b = optText;
                            if (optLetter === 'c') currentQ.c = optText;
                            if (optLetter === 'd') currentQ.d = optText;
                        }
                    } 
                    // Deteksi Kunci Jawaban: Mulai dengan "ANSWER:"
                    else if (line.toUpperCase().startsWith('ANSWER:')) {
                        if (currentQ) {
                            currentQ.ans = line.split(':')[1].trim().toUpperCase().charAt(0);
                            newQuizzes.push({ ...currentQ });
                            currentQ = null; // Reset untuk soal berikutnya
                        }
                    } 
                    // Deteksi Baris Pertanyaan
                    else {
                        // Jika ada currentQ yang menggantung (tanpa ANSWER), simpan dulu
                        if (currentQ && currentQ.q !== '') {
                            newQuizzes.push({ ...currentQ });
                        }
                        currentQ = { q: line, a: '', b: '', c: '', d: '', ans: 'A' };
                    }
                }

                // Hapus form kosong default (jika ada) sebelum menggabungkan hasil import
                if (this.quizzes.length === 1 && this.quizzes[0].q === '') {
                    this.quizzes = [];
                }

                // Gabungkan
                this.quizzes.push(...newQuizzes);

                // Batasi Maksimal 10 Soal
                if (this.quizzes.length > 10) {
                    this.quizzes = this.quizzes.slice(0, 10);
                    alert('Impor Berhasil! Namun dibatasi 10 soal pertama (Batas maksimum kuis mingguan RPS).');
                } else if (newQuizzes.length > 0) {
                    alert('Berhasil mengimpor ' + newQuizzes.length + ' soal berformat Aiken.');
                } else {
                    alert('Gagal! Pastikan format file TXT Anda sesuai dengan format Moodle Aiken.\nContoh:\nApa warna bendera Indonesia?\nA) Merah\nB) Putih\nC) Merah Putih\nD) Biru\nANSWER: C');
                }

                // Kosongkan input file agar bisa import file yang sama dua kali berturut-turut
                event.target.value = '';
            };
            reader.readAsText(file);
        }
    }));
});

// 2. SCRIPT AUTO-FILL CPL, DESKRIPSI, DAN HITUNGAN WAKTU MENIT
function autoFillSubjectData() {
    const select = document.getElementById('subjectSelect');
    if (!select) return;
    
    const selected = select.options[select.selectedIndex];
    const cplProdiArea = document.getElementById('cplProdiArea');
    const cpmkArea = document.getElementById('cpmkArea');
    const descTextarea = document.getElementById('descArea');
    
    if (selected && selected.value !== '') {
        const cplData = selected.getAttribute('data-cpl');
        const descData = selected.getAttribute('data-desc');
        
        // Ambil Data SKS (Teori, Praktikum, Praktek Lapangan)
        const tData = parseInt(selected.getAttribute('data-theory')) || 0;
        const pData = parseInt(selected.getAttribute('data-practicum')) || 0;
        const lData = parseInt(selected.getAttribute('data-field')) || 0;

        // Auto-fill CPL & Deskripsi
        if (cplProdiArea && cplProdiArea.value.trim() === '' && cplData) {
            cplProdiArea.value = cplData;
        }
        if (cpmkArea && cpmkArea.value.trim() === '') {
            // Biarkan kosong agar dosen mengisi sendiri CPMK-nya
        }
        if (descTextarea && descTextarea.value.trim() === '' && descData) {
            descTextarea.value = descData;
        }

        // ========================================================
        // KALKULASI STANDAR WAKTU (SN-DIKTI)
        // 1 SKS Teori = 50 Menit
        // 1 SKS Praktikum = 100 Menit (2x50)
        // 1 SKS Praktek Lapangan = 200 Menit (4x50)
        // ========================================================
        let timeArr = [];
        if (tData > 0) timeArr.push(`Teori: ${tData}x50'`);
        if (pData > 0) timeArr.push(`Praktikum: ${pData}x100'`);
        if (lData > 0) timeArr.push(`Praktek Lapangan: ${lData}x200'`);
        
        let timeStr = timeArr.join(' | ');

        // Auto-fill Form Waktu untuk 16 Pertemuan
        if (timeStr) {
            const timeFields = document.querySelectorAll('.time-input-field');
            timeFields.forEach(field => {
                if (field.value.trim() === '') {
                    field.value = timeStr;
                }
            });
        }
    }
}

// Eksekusi auto-fill saat halaman pertama kali dimuat (berguna untuk mode Edit atau lemparan Parameter)
window.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('subjectSelect');
    if (select && select.value !== '') {
        autoFillSubjectData();
    }
});
</script>

<?= $this->endSection(); ?>