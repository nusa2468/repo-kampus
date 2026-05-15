<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Tambahkan state showDistributeModal untuk modal distribusi ala Moodle -->
<div class="bg-slate-50 min-h-screen pb-20" x-data="{ showDistributeModal: false }">
    
    <!-- Sticky Header Info -->
    <div class="bg-white border-b border-slate-200 px-6 py-4 sticky top-16 z-30 shadow-sm transition-all">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">
                    <span class="bg-slate-100 border border-slate-200 px-2 py-0.5 rounded text-campus-orange"><?= $bank['subject_code'] ?></span>
                    <span><i class="fas fa-layer-group"></i> Paket: <?= $bank['type'] ?></span>
                </div>
                <h1 class="font-black text-slate-800 text-2xl tracking-tight"><?= $bank['title'] ?></h1>
            </div>
            <div class="flex gap-3">
                <a href="<?= base_url('learning/bank_soal') ?>" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-slate-50 transition shadow-sm flex items-center gap-2 hidden sm:flex">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                
                <!-- TOMBOL DISTRIBUSI KE LMS (MOODLE SETTINGS) -->
                <button @click="showDistributeModal = true" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 shadow-lg hover:shadow-blue-500/30 transition flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Distribusi ke LMS
                </button>

                <!-- Scroll ke Form Tambah -->
                <button onclick="document.getElementById('questionText').focus()" class="px-5 py-2.5 rounded-xl bg-campus-dark text-white font-bold text-sm hover:bg-emerald-600 shadow-lg hover:shadow-emerald-500/30 transition flex items-center gap-2 transform hover:scale-105">
                    <i class="fas fa-plus"></i> Tambah Soal
                </button>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-8 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- FORM INPUT SOAL (Kiri - 4 Kolom) -->
            <div class="lg:col-span-4">
                
                <!-- ========================================================= -->
                <!-- FITUR AUTO-PULL KHUSUS UTS / UAS (SEPERTI MOODLE)         -->
                <!-- ========================================================= -->
                <?php if(in_array($bank['type'], ['UTS', 'UAS'])): ?>
                <div class="bg-gradient-to-br from-indigo-500 to-blue-600 p-6 rounded-[2rem] shadow-xl shadow-blue-500/20 mb-6 text-white relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-white/10 rounded-full blur-xl -mr-10 -mt-10 pointer-events-none"></div>
                    <h3 class="font-black text-white text-sm mb-2 flex items-center gap-2">
                        <i class="fas fa-magic text-yellow-300"></i> Auto-Generate <?= $bank['type'] ?>
                    </h3>
                    <p class="text-xs text-blue-100 mb-4 leading-relaxed">
                        Sistem Moodle: Tarik otomatis (acak) dari soal Kuis pertemuan <?= $bank['type'] == 'UTS' ? '1 s.d 7' : '9 s.d 15' ?>.
                    </p>
                    <form action="<?= base_url('learning/bank_soal/pullQuestions/'.$bank['id']) ?>" method="post" class="flex gap-2 relative z-10" onsubmit="return confirm('Sistem akan menarik soal secara acak. Lanjutkan?')">
                        <?= csrf_field() ?>
                        <div class="relative w-20 shrink-0">
                            <input type="number" name="limit" value="50" min="1" max="100" class="w-full rounded-xl border-none text-slate-800 text-sm text-center font-black py-2.5 focus:ring-2 focus:ring-yellow-300" title="Jumlah Soal Ditarik">
                            <span class="absolute -top-2 -right-2 bg-yellow-400 text-slate-900 text-[8px] font-black px-1.5 py-0.5 rounded shadow-sm">SOAL</span>
                        </div>
                        <button type="submit" class="flex-1 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-yellow-400 hover:text-slate-900 transition-colors shadow-md">
                            Tarik Acak
                        </button>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Gunakan Alpine.js untuk mendeteksi Tipe Soal bawaan dari Paket -->
                <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 sticky top-40" 
                     x-data="{ qType: '<?= $bank['type'] == 'Tugas' ? 'Essay' : 'PG' ?>' }">
                    
                    <h3 class="font-black text-slate-800 mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-campus-orange flex items-center justify-center">
                            <i class="fas fa-pen-nib"></i>
                        </div>
                        Input Butir Soal Manual
                    </h3>
                    
                    <form action="<?= base_url('learning/bank_soal/saveQuestion/' . $bank['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="question_type" :value="qType">
                        
                        <div class="space-y-4">
                            <!-- Toggle Manual Tipe Soal -->
                            <div class="bg-slate-50 p-1.5 rounded-xl border border-slate-200 flex mb-4">
                                <button type="button" @click="qType = 'PG'" :class="qType === 'PG' ? 'bg-white shadow-sm text-blue-600 font-bold' : 'text-slate-500 hover:text-slate-700'" class="flex-1 py-2 rounded-lg text-xs transition-all flex items-center justify-center gap-1.5">
                                    <i class="fas fa-list-ol"></i> Pilihan Ganda
                                </button>
                                <button type="button" @click="qType = 'Essay'" :class="qType === 'Essay' ? 'bg-white shadow-sm text-indigo-600 font-bold' : 'text-slate-500 hover:text-slate-700'" class="flex-1 py-2 rounded-lg text-xs transition-all flex items-center justify-center gap-1.5">
                                    <i class="fas fa-align-left"></i> Esai / Tugas
                                </button>
                            </div>

                            <!-- Input Pertanyaan (Universal) -->
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Pertanyaan / Instruksi</label>
                                <textarea name="question_text" id="questionText" rows="4" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-campus-orange focus:border-campus-orange bg-slate-50 focus:bg-white transition" placeholder="Tulis pertanyaan atau instruksi di sini..."></textarea>
                            </div>
                            
                            <!-- BLOK PILIHAN GANDA (Muncul Jika qType == 'PG') -->
                            <div x-show="qType === 'PG'" x-collapse class="space-y-3 pt-2 border-t border-slate-100">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Opsi Jawaban</label>
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-xs font-black shrink-0">A</span>
                                    <input type="text" name="option_a" :required="qType === 'PG'" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500/20" placeholder="Pilihan A">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-xs font-black shrink-0">B</span>
                                    <input type="text" name="option_b" :required="qType === 'PG'" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500/20" placeholder="Pilihan B">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-xs font-black shrink-0">C</span>
                                    <input type="text" name="option_c" :required="qType === 'PG'" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500/20" placeholder="Pilihan C">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-xs font-black shrink-0">D</span>
                                    <input type="text" name="option_d" :required="qType === 'PG'" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500/20" placeholder="Pilihan D">
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 border border-slate-200 flex items-center justify-center text-xs font-black shrink-0">E</span>
                                    <input type="text" name="option_e" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500/20 bg-slate-50 focus:bg-white" placeholder="Pilihan E (Opsional)">
                                </div>

                                <div class="pt-4 mt-2 border-t border-slate-100">
                                    <label class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mb-2 flex items-center gap-1"><i class="fas fa-check-circle"></i> Kunci Jawaban PG</label>
                                    <select name="correct_answer" :required="qType === 'PG'" class="w-full rounded-xl border-emerald-200 text-sm font-black bg-emerald-50 text-emerald-700 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer">
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>
                            </div>

                            <!-- BLOK ESAI / TUGAS (Muncul Jika qType == 'Essay')-->
                            <div x-show="qType === 'Essay'" x-collapse class="space-y-3 pt-2 border-t border-slate-100" x-cloak>
                                <div>
                                    <label class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mb-2 flex items-center gap-1"><i class="fas fa-key"></i> Kunci Jawaban / Rubrik Esai</label>
                                    <textarea name="essay_answer" rows="5" class="w-full rounded-xl border-indigo-200 bg-indigo-50/30 text-sm focus:ring-indigo-500/20 focus:border-indigo-500 transition placeholder-indigo-300 text-indigo-900" placeholder="Tuliskan kata kunci yang diharapkan dari jawaban mahasiswa, atau panduan poin penilaian (rubrik)..."></textarea>
                                </div>
                            </div>

                            <!-- Pengaturan Umum Lanjutan -->
                            <div class="pt-4 border-t border-slate-100">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block">Tingkat Kesulitan</label>
                                <select name="difficulty" class="w-full rounded-xl border-slate-200 text-sm bg-white focus:border-campus-orange focus:ring-campus-orange/20 cursor-pointer font-bold text-slate-600">
                                    <option value="Easy">⭐ Mudah</option>
                                    <option value="Medium" selected>⭐⭐ Sedang</option>
                                    <option value="Hard">⭐⭐⭐ Sulit</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full py-3.5 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-campus-orange transition shadow-xl hover:shadow-orange-500/30 mt-6 flex items-center justify-center gap-2 group">
                                <i class="fas fa-save group-hover:scale-110 transition"></i> Simpan ke Bank Soal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- LIST SOAL (Kanan - 8 Kolom) -->
            <div class="lg:col-span-8 space-y-4">
                
                <!-- Header Daftar Soal -->
                <div class="flex justify-between items-end border-b-2 border-slate-200 pb-3 mb-6 mt-4 lg:mt-0">
                    <div>
                        <h3 class="font-black text-slate-800 text-lg uppercase tracking-tight">Daftar Soal Tersimpan</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Total: <?= count($questions) ?> Butir Soal</p>
                    </div>
                    <?php if(count($questions) > 0): ?>
                    <a href="<?= base_url('learning/bank_soal/deleteAllQuestions/'.$bank['id']) ?>" onclick="return confirm('Yakin ingin MENGOSONGKAN SELURUH SOAL di paket ini?')" class="text-[10px] font-bold text-red-500 hover:bg-red-50 px-2 py-1 rounded transition">
                        <i class="fas fa-trash-alt"></i> Kosongkan
                    </a>
                    <?php endif; ?>
                </div>

                <?php if(empty($questions)): ?>
                    <div class="text-center py-20 bg-white rounded-[2rem] border border-dashed border-slate-300 shadow-sm">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 border border-slate-200">
                            <i class="fas fa-list-ol text-3xl"></i>
                        </div>
                        <p class="text-slate-600 font-black text-lg">Belum ada soal.</p>
                        <p class="text-sm text-slate-400 mt-2 max-w-sm mx-auto">Paket evaluasi ini masih kosong. Silakan gunakan fitur Auto-Generate (untuk UTS/UAS) atau input soal baru di sebelah kiri.</p>
                    </div>
                <?php else: ?>
                    <?php $no=1; foreach($questions as $q): ?>
                        <div class="bg-white p-6 md:p-8 rounded-[2rem] border border-slate-200 shadow-sm relative group hover:shadow-xl hover:-translate-y-1 hover:border-campus-orange/50 transition-all duration-300">
                            
                            <!-- Difficulty & Type Badges -->
                            <div class="absolute top-6 right-14 flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-widest shadow-sm border
                                    <?= $q['question_type'] == 'Essay' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-blue-50 text-blue-600 border-blue-100' ?>">
                                    <?= $q['question_type'] == 'Essay' ? 'ESAI / TUGAS' : 'PILIHAN GANDA' ?>
                                </span>
                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-widest bg-slate-100 text-slate-500 border border-slate-200 shadow-sm">
                                    <?= $q['difficulty'] ?>
                                </span>
                            </div>

                            <!-- Delete Btn -->
                            <a href="<?= base_url('learning/bank_soal/deleteQuestion/'.$q['id']) ?>" onclick="return confirm('Hapus butir soal ini?')" class="absolute top-6 right-6 w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:text-white hover:bg-red-500 border border-slate-200 hover:border-red-500 flex items-center justify-center transition shadow-sm" title="Hapus Soal">
                                <i class="fas fa-trash-alt text-[10px]"></i>
                            </a>

                            <div class="flex flex-col sm:flex-row gap-5">
                                <!-- Nomor Soal -->
                                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-sm flex-shrink-0 shadow-md">
                                    <?= $no++ ?>
                                </div>
                                
                                <div class="flex-grow min-w-0 pt-1">
                                    <!-- Pertanyaan Utama -->
                                    <div class="font-bold text-slate-800 mb-5 text-sm md:text-base leading-relaxed pr-32">
                                        <?= nl2br(esc($q['question_text'])) ?>
                                    </div>
                                    
                                    <!-- RENDER BERDASARKAN TIPE SOAL -->
                                    <?php if($q['question_type'] == 'Essay'): ?>
                                        <!-- Tampilan Kunci Jawaban ESAI -->
                                        <div class="mt-4 p-5 bg-indigo-50/50 border border-indigo-100 rounded-2xl relative overflow-hidden">
                                            <div class="absolute right-0 bottom-0 w-16 h-16 bg-indigo-500/5 rounded-tl-full pointer-events-none"></div>
                                            <h4 class="text-[10px] font-black text-indigo-500 uppercase tracking-widest mb-2 flex items-center gap-1.5"><i class="fas fa-key"></i> Kunci Jawaban / Rubrik Penilaian:</h4>
                                            <div class="text-sm text-indigo-900 leading-relaxed font-medium">
                                                <?= nl2br(esc($q['essay_answer'] ?: '- Belum ada kunci jawaban didefinisikan -')) ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <!-- Tampilan Opsi PILIHAN GANDA -->
                                        <div class="grid grid-cols-1 gap-2.5">
                                            <?php foreach(['A','B','C','D','E'] as $opt): ?>
                                                <?php if(!empty($q['option_'.strtolower($opt)])): ?>
                                                    <div class="flex items-start gap-3 p-3 rounded-xl border transition-colors
                                                        <?= $q['correct_answer'] == $opt ? 'border-emerald-300 bg-emerald-50/80 shadow-sm' : 'border-slate-100 bg-white hover:bg-slate-50' ?>">
                                                        
                                                        <span class="w-7 h-7 shrink-0 rounded-lg flex items-center justify-center text-xs font-black border mt-0.5
                                                            <?= $q['correct_answer'] == $opt ? 'bg-emerald-500 text-white border-emerald-600 shadow-md' : 'bg-slate-50 text-slate-400 border-slate-200' ?>">
                                                            <?= $opt ?>
                                                        </span>
                                                        
                                                        <span class="text-sm pt-1 leading-relaxed <?= $q['correct_answer'] == $opt ? 'font-bold text-emerald-800' : 'text-slate-600 font-medium' ?>">
                                                            <?= esc($q['option_'.strtolower($opt)]) ?>
                                                        </span>
                                                        
                                                        <?php if($q['correct_answer'] == $opt): ?>
                                                            <div class="ml-auto pl-2 pt-1">
                                                                <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- ========================================================= -->
    <!-- MODAL DISTRIBUSI KE LMS (PENGATURAN MOODLE)               -->
    <!-- ========================================================= -->
    <div x-show="showDistributeModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div x-show="showDistributeModal" 
             x-transition.opacity.duration.300ms 
             class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" 
             @click="showDistributeModal = false"></div>
        
        <!-- Modal Content -->
        <div x-show="showDistributeModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col">
            
            <form action="<?= base_url('learning/bank_soal/distribute/'.$bank['id']) ?>" method="post" class="flex flex-col h-full">
                <?= csrf_field() ?>
                
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center shrink-0">
                    <h3 class="font-black text-slate-800 text-lg flex items-center gap-2">
                        <i class="fas fa-cog text-blue-600"></i> Pengaturan Ujian Moodle
                    </h3>
                    <button type="button" @click="showDistributeModal = false" class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center"><i class="fas fa-times"></i></button>
                </div>
                
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <p class="text-xs text-blue-700 leading-relaxed font-medium">
                            <i class="fas fa-info-circle mr-1"></i> Soal-soal ini akan dikirimkan ke seluruh kelas <strong>E-Learning</strong> yang sedang aktif pada semester ini untuk matakuliah <strong><?= $bank['subject_code'] ?></strong>.
                        </p>
                    </div>

                    <?php if($bank['type'] !== 'Tugas'): ?>
                        <!-- Pengaturan Waktu Khusus Kuis/UTS/UAS -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Waktu Buka Ujian</label>
                                <input type="datetime-local" name="start_time" required value="<?= date('Y-m-d\T08:00') ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Waktu Tutup Ujian</label>
                                <input type="datetime-local" name="end_time" required value="<?= date('Y-m-d\T23:59') ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Durasi Mengerjakan (Menit)</label>
                            <input type="number" name="duration" value="<?= $bank['type'] == 'UAS' ? 90 : ($bank['type'] == 'UTS' ? 60 : 30) ?>" required class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-black text-slate-800 text-center">
                        </div>

                        <!-- Fitur Acak Standar Moodle -->
                        <div class="grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 mt-2">
                            <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                                <input type="checkbox" name="is_random_question" value="1" class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500 border-slate-300" checked>
                                <span class="text-xs font-bold text-slate-700">Acak Urutan Soal (Shuffle)</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition">
                                <input type="checkbox" name="is_random_option" value="1" class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500 border-slate-300" checked>
                                <span class="text-xs font-bold text-slate-700">Acak Jawaban A-E</span>
                            </label>
                        </div>
                    <?php else: ?>
                        <!-- Khusus Tugas / Esai -->
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tenggat Waktu (Due Date) Pengumpulan</label>
                            <input type="datetime-local" name="end_time" required value="<?= date('Y-m-d\T23:59', strtotime('+7 days')) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-bold text-slate-700">
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="px-6 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0">
                    <button type="button" @click="showDistributeModal = false" class="px-6 py-2.5 text-slate-500 font-bold hover:bg-slate-200 rounded-xl text-sm transition">Batal</button>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-sm hover:bg-blue-700 shadow-lg transition flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i> Kirim ke Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>