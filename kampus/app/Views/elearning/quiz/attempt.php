<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24 select-none" oncontextmenu="return false;">
    
    <!-- 1. STICKY HEADER (Vision 2035 Style) -->
    <div class="sticky top-20 z-40 bg-slate-900 text-white rounded-b-[2.5rem] shadow-2xl border-b-4 border-campus-orange transition-all duration-300">
        <div class="container mx-auto px-6 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                
                <!-- Info Kuis -->
                <div class="flex items-center gap-4 w-full md:w-auto overflow-hidden">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-campus-orange border border-white/10 flex-shrink-0">
                        <i class="fas fa-stopwatch text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-black text-lg md:text-xl truncate leading-tight"><?= esc($quiz['title']) ?></h2>
                        <p class="text-xs text-slate-400 font-medium">Ujian Online • Durasi <?= $quiz['duration'] ?> Menit</p>
                    </div>
                </div>

                <!-- Timer & Actions -->
                <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-end">
                    <div class="bg-white/5 px-5 py-2 rounded-xl border border-white/10 backdrop-blur-sm text-center">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-0.5">Sisa Waktu</p>
                        <div id="timer" class="text-2xl font-mono font-black text-campus-green tracking-tight">00:00:00</div>
                    </div>
                    
                    <form action="<?= base_url('elearning/quiz/finish/' . $attempt['id']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan ujian ini sekarang?');">
                        <button type="submit" class="group relative px-6 py-3 bg-red-600 text-white rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg hover:bg-red-500 hover:shadow-red-500/30 transition-all active:scale-95 overflow-hidden">
                            <span class="relative z-10 flex items-center gap-2">
                                <i class="fas fa-flag-checkered"></i> Selesai
                            </span>
                            <div class="absolute inset-0 bg-white/20 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-300"></div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. QUESTION LIST -->
    <div class="container mx-auto px-6 mt-8 max-w-4xl relative z-10">
        <div class="space-y-8">
            <?php $no = 1; foreach($questions as $q): ?>
                <?php $userAns = $answers[$q['id']] ?? null; ?>
                
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 relative group hover:border-blue-100 transition-all duration-300" id="q-<?= $q['id'] ?>">
                    
                    <!-- Dekorasi Nomor -->
                    <div class="absolute -left-3 -top-3 w-12 h-12 bg-gradient-to-br from-slate-800 to-slate-900 text-white rounded-2xl flex items-center justify-center font-black text-lg shadow-lg border-2 border-white z-20">
                        <?= $no++ ?>
                    </div>

                    <div class="pl-4 pt-2">
                        <!-- Teks Soal -->
                        <div class="text-lg font-bold text-slate-800 mb-6 leading-relaxed">
                            <?= nl2br(esc($q['question_text'])) ?>
                        </div>
                        
                        <!-- Opsi Jawaban -->
                        <div class="space-y-3">
                            <?php 
                                $options = ['A', 'B', 'C', 'D', 'E'];
                                // Logic Acak Opsi (Sesuai setting database)
                                if ($quiz['is_random_option']) {
                                    shuffle($options);
                                }
                            ?>
                            <?php foreach($options as $opt): ?>
                                <?php 
                                    // Ambil teks opsi dari kolom option_a, option_b, dst
                                    $optText = $q['option_' . strtolower($opt)]; 
                                    if(!$optText) continue;
                                ?>
                                <label class="relative block cursor-pointer group/label">
                                    <input type="radio" name="ans_<?= $q['id'] ?>" value="<?= $opt ?>" 
                                        onclick="saveAnswer(<?= $attempt['id'] ?>, <?= $q['id'] ?>, '<?= $opt ?>')"
                                        class="peer sr-only"
                                        <?= $userAns == $opt ? 'checked' : '' ?>>
                                    
                                    <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-slate-100 bg-slate-50/50 hover:bg-blue-50/50 hover:border-blue-200 transition-all duration-200 peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-blue-500/30">
                                        <!-- Huruf Opsi (A/B/C..) -->
                                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center font-black text-slate-500 text-sm peer-checked:group-[]:bg-white/20 peer-checked:group-[]:text-white peer-checked:group-[]:border-white/20 transition-colors">
                                            <?php if(!$quiz['is_random_option']): ?>
                                                <?= $opt ?>
                                            <?php else: ?>
                                                <i class="fas fa-check opacity-0 peer-checked:group-[]:opacity-100"></i>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Teks Opsi -->
                                        <div class="flex-grow text-sm font-medium">
                                            <?= esc($optText) ?>
                                        </div>

                                        <!-- Indikator Check -->
                                        <div class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center opacity-0 scale-50 peer-checked:opacity-100 peer-checked:scale-100 peer-checked:bg-white peer-checked:border-white transition-all">
                                            <i class="fas fa-check text-blue-600 text-xs"></i>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Footer Info -->
        <div class="mt-10 text-center pb-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-slate-200 text-xs text-slate-500 font-bold">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                Jawaban tersimpan otomatis secara real-time
            </div>
        </div>
    </div>
</div>

<script>
    // Timer Logic
    let timeLeft = <?= $remaining ?>;
    
    function updateTimer() {
        if (timeLeft <= 0) {
            alert('Waktu habis! Jawaban akan dikirim otomatis.');
            document.querySelector('form').submit();
            return;
        }
        
        let h = Math.floor(timeLeft / 3600);
        let m = Math.floor((timeLeft % 3600) / 60);
        let s = timeLeft % 60;
        
        document.getElementById('timer').innerText = 
            (h < 10 ? "0" + h : h) + ":" + 
            (m < 10 ? "0" + m : m) + ":" + 
            (s < 10 ? "0" + s : s);
            
        // Visual Warning
        if (timeLeft < 300) { // Kurang dari 5 menit
            document.getElementById('timer').classList.remove('text-campus-green');
            document.getElementById('timer').classList.add('text-red-500', 'animate-pulse');
        }

        timeLeft--;
    }
    
    setInterval(updateTimer, 1000);
    updateTimer();

    // Ajax Save Answer
    function saveAnswer(attemptId, questionId, answer) {
        fetch('<?= base_url("elearning/quiz/submitAnswer") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `attempt_id=${attemptId}&question_id=${questionId}&answer=${answer}`
        }).then(res => res.json()).then(data => {
            // Optional: Show subtle saved indicator
            console.log('Jawaban tersimpan');
        }).catch(err => console.error('Gagal menyimpan jawaban', err));
    }
</script>
<?= $this->endSection(); ?>