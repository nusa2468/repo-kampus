<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header Info Kuis -->
    <div class="bg-white border-b border-slate-200 px-6 py-6 sticky top-20 z-30 shadow-sm">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="font-black text-slate-800 text-2xl"><?= $quiz['title'] ?></h1>
                <p class="text-sm text-slate-500 mt-1 flex items-center gap-3">
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?= $quiz['duration'] ?> Menit</span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    <span><?= count($currentQuestions) ?> Soal</span>
                </p>
            </div>
            <div class="flex gap-3">
                <a href="<?= base_url('elearning/class/' . $quiz['schedule_id'] . '?tab=classwork') ?>" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold text-sm hover:bg-slate-50 transition">Kembali ke Kelas</a>
                <button onclick="document.getElementById('modalImport').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-sm hover:bg-campus-orange shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Ambil dari Bank Soal
                </button>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-8 max-w-5xl">
        
        <!-- List Soal -->
        <div class="space-y-6">
            <?php if(empty($currentQuestions)): ?>
                <div class="text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-200">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-slate-500 font-bold text-lg">Belum Ada Soal</h3>
                    <p class="text-slate-400 text-sm mt-1">Gunakan tombol "Ambil dari Bank Soal" untuk mengisi kuis.</p>
                </div>
            <?php else: ?>
                <?php $no=1; foreach($currentQuestions as $q): ?>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative group hover:shadow-md transition">
                        <div class="absolute top-4 right-4 flex items-center gap-2">
                            <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-1 rounded border border-slate-200"><?= $q['points'] ?> Poin</span>
                            <a href="<?= base_url('elearning/quiz/deleteQuestion/'.$q['id']) ?>" onclick="return confirm('Hapus soal ini?')" class="text-slate-300 hover:text-red-500 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </a>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                                <?= $no++ ?>
                            </div>
                            <div class="flex-grow pr-16">
                                <p class="font-bold text-slate-800 text-lg mb-4 leading-relaxed"><?= nl2br(esc($q['question_text'])) ?></p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <?php foreach(['A','B','C','D','E'] as $opt): ?>
                                        <?php if(!empty($q['option_'.strtolower($opt)])): ?>
                                            <div class="flex items-center gap-3 p-3 rounded-xl border <?= $q['correct_answer'] == $opt ? 'border-emerald-200 bg-emerald-50' : 'border-slate-100 bg-slate-50' ?>">
                                                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold border <?= $q['correct_answer'] == $opt ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-white text-slate-500 border-slate-200' ?>">
                                                    <?= $opt ?>
                                                </span>
                                                <span class="text-sm <?= $q['correct_answer'] == $opt ? 'font-bold text-emerald-800' : 'text-slate-600' ?>">
                                                    <?= esc($q['option_'.strtolower($opt)]) ?>
                                                </span>
                                                <?php if($q['correct_answer'] == $opt): ?>
                                                    <svg class="w-4 h-4 text-emerald-500 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Import Bank Soal -->
<div id="modalImport" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in-up">
            <form action="<?= base_url('elearning/quiz/importFromBank') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">

                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Ambil dari Bank Soal</h3>
                    <button type="button" onclick="document.getElementById('modalImport').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <div class="p-6 space-y-4">
                    <?php if(empty($questionBanks)): ?>
                        <div class="text-center p-4 bg-orange-50 rounded-xl border border-orange-100 text-orange-700 text-sm">
                            Belum ada Bank Soal yang tersedia untuk mata kuliah ini di Modul Learning.
                        </div>
                    <?php else: ?>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Paket Soal</label>
                            <select name="bank_id" class="w-full rounded-xl border-slate-300 focus:ring-campus-orange text-sm p-3 font-bold text-slate-700">
                                <?php foreach($questionBanks as $bank): ?>
                                    <option value="<?= $bank['id'] ?>"><?= $bank['title'] ?> (<?= $bank['type'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Soal</label>
                            <select name="limit" class="w-full rounded-xl border-slate-300 focus:ring-campus-orange text-sm p-3">
                                <option value="0">Semua Soal</option>
                                <option value="10">Acak 10 Soal</option>
                                <option value="20">Acak 20 Soal</option>
                                <option value="50">Acak 50 Soal</option>
                            </select>
                            <p class="text-xs text-slate-400 mt-1">Soal akan disalin ke kuis ini dan dapat diedit kemudian.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalImport').classList.add('hidden')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                    <?php if(!empty($questionBanks)): ?>
                        <button type="submit" class="px-6 py-2 bg-campus-orange text-white font-bold rounded-lg text-sm hover:bg-orange-600 shadow-lg">Import Soal</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>