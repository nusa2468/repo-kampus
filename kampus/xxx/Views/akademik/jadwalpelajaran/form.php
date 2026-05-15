<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>
<!-- Load Premium Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="px-4 py-8 sm:px-6 lg:px-8 max-w-5xl mx-auto font-sans antialiased text-slate-900">
    
    <!-- Header Section -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight uppercase italic">
                <?= esc($title) ?>
            </h1>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">
                Manajemen Alokasi Waktu Belajar Mengajar
            </p>
        </div>
        <a href="<?= base_url('app/akademik/jadwalpelajaran') ?>" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border-2 border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-600 transition-all shadow-sm group">
            <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
        </a>
    </div>

    <!-- Alert Error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-6 bg-rose-50 border-l-4 border-rose-600 p-4 rounded-r-xl shadow-sm flex items-start gap-3 animate-in fade-in slide-in-from-top-2">
            <i class="fas fa-exclamation-triangle text-rose-600 mt-0.5"></i>
            <div>
                <h3 class="text-sm font-bold text-rose-800">Terdapat Kesalahan</h3>
                <p class="text-xs text-rose-700 mt-1"><?= session()->getFlashdata('error') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Form Card -->
    <div class="bg-white rounded-2xl border-2 border-slate-100 shadow-xl overflow-hidden">
        <div class="bg-slate-50 px-6 py-4 border-b-2 border-slate-100 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white shadow-md">
                <i class="fas fa-calendar-plus text-xs"></i>
            </div>
            <h2 class="text-sm font-black text-slate-700 uppercase tracking-widest">Formulir Jadwal</h2>
        </div>

        <div class="p-6 sm:p-8">
            <?php
            $isEdit = isset($jadwal) && !empty($jadwal);
            $errors = session()->getFlashdata('errors') ?? [];
            
            $formAction = $isEdit 
                ? base_url('app/akademik/jadwalpelajaran/update/' . $jadwal['id']) 
                : base_url('app/akademik/jadwalpelajaran/create');
            
            $dataToFill = $isEdit ? (array)$jadwal : [];
            
            // Helper local
            if (!function_exists('getVal')) {
                function getVal($field, $data) {
                    return old($field) !== null ? old($field) : ($data[$field] ?? '');
                }
            }
            if (!function_exists('isInvalid')) {
                function isInvalid($field, $errors) {
                    return isset($errors[$field]) ? 'border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:ring-indigo-200';
                }
            }

            // Info Tahun Ajaran
            $currentTaId = getVal('id_tahun_ajaran', $dataToFill) ?: ($active_ta_id ?? null);
            $currentTaInfo = 'Belum Ditentukan';
            if (!empty($tahun_ajaran)) {
                foreach ($tahun_ajaran as $ta) {
                    if ($ta['id'] == $currentTaId) {
                        $currentTaInfo = esc($ta['tahun_ajaran']) . " - " . esc($ta['semester']);
                        break;
                    }
                }
            }
            ?>

            <form action="<?= $formAction ?>" method="post">
                <?= csrf_field() ?>
                <?php if ($isEdit) : ?>
                    <input type="hidden" name="_method" value="PUT">
                <?php endif; ?>

                <!-- Hidden Inputs -->
                <input type="hidden" name="kode_jenjang" value="<?= esc($session_unit ?? '') ?>">
                <input type="hidden" name="id_tahun_ajaran" value="<?= esc($currentTaId) ?>">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <!-- LEFT COLUMN -->
                    <div class="space-y-6">
                        <!-- Info Panel -->
                        <div class="bg-indigo-50/50 p-4 rounded-xl border border-indigo-100">
                            <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Tahun Akademik</label>
                            <div class="font-bold text-indigo-700 text-sm flex items-center gap-2">
                                <i class="fas fa-clock"></i> <?= $currentTaInfo ?>
                            </div>
                        </div>

                        <!-- Kurikulum -->
                        <div>
                            <label for="id_kurikulum" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                Kurikulum <span class="text-rose-500">*</span>
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('id_kurikulum', $errors) ?>" id="id_kurikulum" name="id_kurikulum">
                                <option value="">-- Pilih Kurikulum --</option>
                                <?php $selKur = getVal('id_kurikulum', $dataToFill); ?>
                                <?php foreach ($kurikulum as $kuri) : ?>
                                    <option value="<?= $kuri['id'] ?>" <?= ($selKur == $kuri['id']) ? 'selected' : '' ?>>
                                        <?= esc($kuri['nama_kurikulum']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['id_kurikulum'] ?? '' ?></small>
                        </div>

                        <!-- Rombel / Kelas (FIXED: id_grup_siswa & nama_grup) -->
                        <div>
                            <label for="id_grup_siswa" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                Rombongan Belajar (Kelas) <span class="text-rose-500">*</span>
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('id_grup_siswa', $errors) ?>" id="id_grup_siswa" name="id_grup_siswa">
                                <option value="">-- Pilih Rombel --</option>
                                <?php $selKls = getVal('id_grup_siswa', $dataToFill); ?>
                                <?php foreach ($kelas as $k) : ?>
                                    <option value="<?= $k['id'] ?>" <?= ($selKls == $k['id']) ? 'selected' : '' ?>>
                                        <?= esc($k['nama_grup']) ?> <!-- Gunakan nama_grup -->
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['id_grup_siswa'] ?? '' ?></small>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div>
                            <label for="id_mata_pelajaran" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                Mata Pelajaran <span class="text-rose-500">*</span>
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('id_mata_pelajaran', $errors) ?>" id="id_mata_pelajaran" name="id_mata_pelajaran">
                                <option value="">-- Pilih Mapel --</option>
                                <?php $selMapel = getVal('id_mata_pelajaran', $dataToFill); ?>
                                <?php foreach ($mapel as $m) : ?>
                                    <option value="<?= $m['id'] ?>" <?= ($selMapel == $m['id']) ? 'selected' : '' ?>>
                                        <?= esc($m['nama_mapel']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['id_mata_pelajaran'] ?? '' ?></small>
                        </div>

                        <!-- Guru Pengajar -->
                        <div>
                            <label for="id_guru" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                Guru Pengajar <span class="text-rose-500">*</span>
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('id_guru', $errors) ?>" id="id_guru" name="id_guru">
                                <option value="">-- Pilih Guru --</option>
                                <?php $selGuru = getVal('id_guru', $dataToFill); ?>
                                <?php foreach ($guru as $g) : ?>
                                    <?php 
                                        // Ensure array access or object property based on data
                                        $gId = is_array($g) ? $g['id'] : $g->id;
                                        $gName = is_array($g) ? $g['nama_lengkap'] : $g->nama_lengkap;
                                    ?>
                                    <option value="<?= $gId ?>" <?= ($selGuru == $gId) ? 'selected' : '' ?>>
                                        <?= esc($gName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['id_guru'] ?? '' ?></small>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-6">
                        
                        <!-- Hari -->
                        <div>
                            <label for="hari" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                Hari Pelaksanaan <span class="text-rose-500">*</span>
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('hari', $errors) ?>" id="hari" name="hari">
                                <option value="">-- Pilih Hari --</option>
                                <?php 
                                $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; 
                                $selHari = getVal('hari', $dataToFill);
                                foreach ($hariOptions as $h) : 
                                ?>
                                    <option value="<?= $h ?>" <?= ($selHari == $h) ? 'selected' : '' ?>><?= $h ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['hari'] ?? '' ?></small>
                        </div>

                        <!-- Waktu (Grid) -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="jam_mulai" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                    Jam Mulai <span class="text-rose-500">*</span>
                                </label>
                                <input type="time" class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('jam_mulai', $errors) ?>" id="jam_mulai" name="jam_mulai" value="<?= esc(getVal('jam_mulai', $dataToFill)) ?>">
                                <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['jam_mulai'] ?? '' ?></small>
                            </div>
                            <div>
                                <label for="jam_selesai" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                    Jam Selesai <span class="text-rose-500">*</span>
                                </label>
                                <input type="time" class="w-full text-sm font-semibold rounded-xl bg-slate-50 focus:bg-white transition-all outline-none py-3 px-4 border-2 <?= isInvalid('jam_selesai', $errors) ?>" id="jam_selesai" name="jam_selesai" value="<?= esc(getVal('jam_selesai', $dataToFill)) ?>">
                                <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['jam_selesai'] ?? '' ?></small>
                            </div>
                        </div>

                        <!-- Ruangan (Sapras) -->
                        <div class="pt-4 mt-4 border-t-2 border-slate-100">
                            <label for="id_ruangan" class="block text-xs font-bold text-indigo-600 uppercase tracking-wide mb-2">
                                <i class="fas fa-door-open mr-1"></i> Ruangan (Aset Sapras)
                            </label>
                            <select class="w-full text-sm font-semibold rounded-xl bg-indigo-50/50 focus:bg-white transition-all outline-none py-3 px-4 border-2 border-indigo-100 focus:border-indigo-500 <?= isInvalid('id_ruangan', $errors) ?>" id="id_ruangan" name="id_ruangan">
                                <option value="">-- Pilih Ruangan / Luar Kelas --</option>
                                <?php 
                                $selRuangan = getVal('id_ruangan', $dataToFill); 
                                if (!empty($list_ruangan)) :
                                    foreach ($list_ruangan as $room) : 
                                        // FIXED: Handle object/array access for room
                                        $roomId = is_array($room) ? $room['id'] : $room->id;
                                        $roomNama = is_array($room) ? $room['nama'] : $room->nama;
                                        $roomKapasitas = is_array($room) ? $room['kapasitas'] : $room->kapasitas;
                                ?>
                                    <option value="<?= $roomId ?>" <?= ($selRuangan == $roomId) ? 'selected' : '' ?>>
                                        <?= esc($roomNama) ?> (Kap: <?= esc($roomKapasitas) ?>)
                                    </option>
                                <?php 
                                    endforeach; 
                                endif; 
                                ?>
                            </select>
                            <small class="text-rose-500 text-[10px] font-bold mt-1 block"><?= $errors['id_ruangan'] ?? '' ?></small>
                            
                            <!-- Conflict Alert -->
                            <div class="mt-4 p-3 bg-amber-50 border-l-4 border-amber-400 rounded-r-lg flex gap-3">
                                <i class="fas fa-shield-alt text-amber-500 text-lg mt-0.5"></i>
                                <div>
                                    <p class="text-[10px] font-black text-amber-800 uppercase tracking-wide">Sistem Proteksi Jadwal</p>
                                    <p class="text-xs text-amber-700 leading-tight mt-1">
                                        Sistem akan otomatis menolak jika terdeteksi bentrok pada Guru, Rombel, atau Ruangan di jam yang sama.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Buttons -->
                <div class="mt-8 pt-6 border-t-2 border-slate-100 flex items-center justify-end gap-3">
                    <a href="<?= base_url('app/akademik/jadwalpelajaran') ?>" class="px-6 py-3 rounded-xl border-2 border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-widest hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 rounded-xl bg-indigo-600 text-white font-bold text-xs uppercase tracking-widest shadow-lg shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">
                        <i class="fas fa-save mr-2"></i> Simpan Jadwal
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>