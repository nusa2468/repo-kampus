<?= $this->extend('layout/main_layout'); ?>

<?php
$isEdit = !empty($schedule['id']);
$formAction = $isEdit ? '/academic/schedules/update/' . $schedule['id'] : '/academic/schedules/create';
$pageTitle = $isEdit ? 'Edit Jadwal Kuliah' : 'Penerbitan Jadwal Baru';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24" x-data="scheduleForm()">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/academic/schedules" class="hover:text-white transition">Jadwal</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl text-white">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                    Resource Allocation
                </div>
                <h1 class="text-3xl md:text-5xl font-black leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Penyusunan slot waktu perkuliahan, integrasi mata kuliah, dosen pengampu, dan konfigurasi bobot penilaian.
                </p>
            </div>
        </div>
    </div>

    <!-- 2. MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="max-w-4xl mx-auto bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" class="p-8 md:p-12 space-y-10">
                <?= csrf_field() ?>

                <!-- SECTION 1: DASAR JADWAL (TAHUN & PRODI) -->
                <div>
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                        <i class="fas fa-info-circle text-campus-orange"></i> Informasi Dasar
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Tahun Akademik</label>
                            <select name="acad_year_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-orange transition" required>
                                <?php foreach($years as $y): ?>
                                    <option value="<?= $y['id'] ?>" <?= (old('acad_year_id', $schedule['acad_year_id'] ?? ($activeYear['id'] ?? '')) == $y['id']) ? 'selected' : '' ?>>
                                        <?= $y['name'] ?> (<?= $y['semester'] ?>) <?= $y['is_active'] ? ' - Aktif' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Program Studi</label>
                            
                            <div class="relative">
                                <!-- LOGIKA DROPDOWN: Disabled jika Edit, Required jika Baru -->
                                <select 
                                    x-model="selectedProdi" 
                                    @change="filterSubjects()" 
                                    class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold transition appearance-none 
                                           <?= $isEdit ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-white text-slate-700 focus:border-campus-orange cursor-pointer' ?>"
                                    <?= $isEdit ? 'disabled' : 'name="prodi_id" required' ?>
                                >
                                    <option value="">-- Pilih Program Studi --</option>
                                    <?php if(isset($prodis)): foreach($prodis as $p): ?>
                                        <option value="<?= $p['id'] ?>" <?= (old('prodi_id', $schedule['prodi_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                            <?= $p['level'] ?> - <?= $p['name'] ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                                </select>
                                
                                <!-- Ikon Indikator -->
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas <?= $isEdit ? 'fa-lock' : 'fa-chevron-down' ?> text-xs"></i>
                                </div>
                            </div>
                            
                            <!-- JIKA EDIT: Kirim prodi_id via hidden input karena select disabled tidak terkirim -->
                            <?php if($isEdit): ?>
                                <input type="hidden" name="prodi_id" value="<?= $schedule['prodi_id'] ?? '' ?>">
                                <p class="text-[9px] text-slate-400 mt-1 ml-1 italic">* Program Studi dikunci saat mode edit.</p>
                            <?php else: ?>
                                <p class="text-[9px] text-slate-400 mt-1 ml-1">* Memilih Prodi akan menyaring daftar mata kuliah.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: MATA KULIAH & DOSEN -->
                <div>
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                        <i class="fas fa-user-tie text-campus-green"></i> Akademik & Pengampu
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Pilih Mata Kuliah</label>
                            <select name="subject_id" id="subjectSelect" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-green transition" required>
                                <option value="">-- Cari Mata Kuliah --</option>
                                <?php foreach($subjects as $s): ?>
                                    <option value="<?= $s['id'] ?>" 
                                            data-prodi="<?= $s['prodi_id'] ?? '' ?>"
                                            <?= (old('subject_id', $schedule['subject_id'] ?? '') == $s['id']) ? 'selected' : '' ?>>
                                        [Smt <?= $s['semester'] ?>] <?= $s['code'] ?> - <?= $s['name'] ?> (<?= $s['credits'] ?> SKS)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Dosen Pengampu Utama</label>
                            <select name="lecturer_id" class="w-full px-5 py-3 rounded-xl border border-emerald-200 bg-emerald-50/30 font-bold text-slate-800 focus:border-campus-green focus:ring-2 focus:ring-emerald-500/20 transition" required>
                                <option value="">-- Pilih Dosen --</option>
                                <?php foreach($lecturers as $l): ?>
                                    <option value="<?= $l['id'] ?>" <?= (old('lecturer_id', $schedule['lecturer_id'] ?? '') == $l['id']) ? 'selected' : '' ?>>
                                        <?= $l['name_prefix'] ?> <?= $l['name'] ?>, <?= $l['name_suffix'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Nama Kelas / Grup</label>
                            <input type="text" name="class_name" value="<?= old('class_name', $schedule['class_name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700" placeholder="Contoh: Reguler A, Malam B" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Kuota Mahasiswa</label>
                            <input type="number" name="quota" value="<?= old('quota', $schedule['quota'] ?? 40) ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700" required>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: WAKTU & RUANGAN -->
                <div>
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                        <i class="fas fa-clock text-blue-500"></i> Alokasi Waktu & Tempat
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Hari</label>
                            <select name="day" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700" required>
                                <?php 
                                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                foreach($days as $d) echo "<option value='$d' ".((old('day', $schedule['day'] ?? '') == $d) ? 'selected' : '').">$d</option>";
                                ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Jam Mulai</label>
                            <input type="time" name="start_time" value="<?= old('start_time', isset($schedule['start_time']) ? substr($schedule['start_time'],0,5) : '08:00') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Jam Selesai</label>
                            <input type="time" name="end_time" value="<?= old('end_time', isset($schedule['end_time']) ? substr($schedule['end_time'],0,5) : '10:00') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700" required>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1">Gedung / Ruangan</label>
                            <select name="room_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700">
                                <option value="">-- TBA (To Be Announced) --</option>
                                <?php foreach($rooms as $r): ?>
                                    <option value="<?= $r['id'] ?>" <?= (old('room_id', $schedule['room_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                                        <?= $r['code'] ?> - <?= $r['name'] ?> (Cap: <?= $r['capacity'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: KOMPONEN PENILAIAN (NEW SMART FEATURE) -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-8 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-32 h-32 bg-white/40 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                    <h3 class="text-xs font-black text-indigo-800 uppercase tracking-widest mb-2 flex items-center gap-2 relative z-10">
                        <i class="fas fa-balance-scale"></i> Bobot Penilaian (%)
                    </h3>
                    <p class="text-[10px] text-indigo-600 font-bold mb-6 relative z-10">Total bobot keempat komponen di bawah ini harus tepat berjumlah 100%.</p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 relative z-10">
                        <div>
                            <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1 ml-1">Kehadiran</label>
                            <input type="number" name="weight_presence" x-model.number="weights.presence" min="0" max="100" class="w-full px-4 py-3 rounded-xl border border-indigo-200 bg-white font-bold text-slate-700 text-center focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1 ml-1">Tugas / Kuis</label>
                            <input type="number" name="weight_task" x-model.number="weights.task" min="0" max="100" class="w-full px-4 py-3 rounded-xl border border-indigo-200 bg-white font-bold text-slate-700 text-center focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1 ml-1">UTS</label>
                            <input type="number" name="weight_mid" x-model.number="weights.mid" min="0" max="100" class="w-full px-4 py-3 rounded-xl border border-indigo-200 bg-white font-bold text-slate-700 text-center focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-indigo-500 uppercase mb-1 ml-1">UAS</label>
                            <input type="number" name="weight_final" x-model.number="weights.final" min="0" max="100" class="w-full px-4 py-3 rounded-xl border border-indigo-200 bg-white font-bold text-slate-700 text-center focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500" required>
                        </div>
                    </div>
                    
                    <div class="mt-5 flex items-center justify-between bg-white/60 p-3 rounded-xl border border-white/50 relative z-10">
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Akumulasi:</span>
                            <span class="px-3 py-1 rounded-lg text-sm font-black transition-colors"
                                  :class="totalWeight === 100 ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-red-100 text-red-600 border border-red-200'">
                                <span x-text="totalWeight"></span>%
                            </span>
                        </div>
                        <span x-show="totalWeight !== 100" class="text-[10px] text-red-600 font-bold bg-red-50 px-2 py-1 rounded border border-red-100 flex items-center gap-1" x-cloak>
                            <i class="fas fa-exclamation-triangle"></i> Harus bernilai 100%
                        </span>
                        <span x-show="totalWeight === 100" class="text-[10px] text-emerald-600 font-bold flex items-center gap-1" x-cloak>
                            <i class="fas fa-check-circle"></i> Valid
                        </span>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-end gap-4">
                    <a href="/academic/schedules" class="w-full md:w-auto px-8 py-3.5 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition text-center">
                        Batal
                    </a>
                    
                    <!-- TOMBOL SIMPAN CERDAS: Otomatis disabled jika total != 100 -->
                    <button type="submit" 
                            :disabled="totalWeight !== 100"
                            :class="totalWeight === 100 ? 'bg-slate-900 hover:bg-emerald-600 shadow-xl hover:shadow-emerald-500/30 cursor-pointer' : 'bg-slate-300 text-slate-500 cursor-not-allowed'"
                            class="w-full md:w-auto px-10 py-3.5 rounded-xl text-white font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> <?= empty($schedule) ? 'Buka Kelas Baru' : 'Simpan Jadwal' ?>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('scheduleForm', () => ({
            selectedProdi: '<?= old('prodi_id', $schedule['prodi_id'] ?? '') ?>',
            
            // Inisialisasi Data Bobot (Default 10-20-30-40)
            weights: {
                presence: <?= old('weight_presence', $schedule['weight_presence'] ?? 10) ?>,
                task: <?= old('weight_task', $schedule['weight_task'] ?? 20) ?>,
                mid: <?= old('weight_mid', $schedule['weight_mid'] ?? 30) ?>,
                final: <?= old('weight_final', $schedule['weight_final'] ?? 40) ?>
            },
            
            // Computed Property untuk Total (Otomatis reaktif)
            get totalWeight() {
                return Number(this.weights.presence) + Number(this.weights.task) + Number(this.weights.mid) + Number(this.weights.final);
            },

            init() {
                this.filterSubjects();
            },

            filterSubjects() {
                const select = document.getElementById('subjectSelect');
                const options = select.querySelectorAll('option');
                const currentProdi = this.selectedProdi;

                options.forEach(option => {
                    const mkProdi = option.getAttribute('data-prodi');
                    if (!option.value) return; // Abaikan option placeholder
                    
                    // Filter Logika
                    if (!currentProdi || mkProdi === currentProdi || !mkProdi) {
                        option.style.display = "";
                        option.disabled = false;
                    } else {
                        option.style.display = "none";
                        option.disabled = true;
                    }
                });
                
                // Reset value jika opsi yang terpilih sebelumnya ikut disembunyikan
                if (select.selectedOptions.length > 0 && select.selectedOptions[0].disabled) {
                    select.value = "";
                }
            }
        }))
    })
</script>
<?= $this->endSection(); ?>