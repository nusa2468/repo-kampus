<?= $this->extend('layout/main_layout') ?>

<?= $this->section('title') ?>
    <?= isset($mapel['id']) ? 'Edit' : 'Tambah' ?> Mata Pelajaran
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php 
    $is_edit = isset($mapel['id']);
    $url = $is_edit 
        ? base_url('app/masterdata/matapelajaran/update/' . $mapel['id']) 
        : base_url('app/masterdata/matapelajaran/create');
    
    // Inisialisasi Data
    $currentKurikulumId = old('kurikulum_id', $mapel['kurikulum_id'] ?? '');
    $currentJenjang     = old('kode_jenjang', $mapel['kode_jenjang'] ?? '');
?>

<div class="max-w-4xl mx-auto space-y-6 pb-10" 
     x-data="{ 
        tugas: <?= old('bobot_tugas', $mapel['bobot_tugas'] ?? 0.40) ?>,
        uts: <?= old('bobot_uts', $mapel['bobot_uts'] ?? 0.20) ?>,
        uas: <?= old('bobot_uas', $mapel['bobot_uas'] ?? 0.30) ?>,
        absen: <?= old('bobot_absensi', $mapel['bobot_absensi'] ?? 0.10) ?>,
        get total() { 
            return (parseFloat(this.tugas || 0) + parseFloat(this.uts || 0) + parseFloat(this.uas || 0) + parseFloat(this.absen || 0)).toFixed(2) 
        }
     }">
    
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                <?= $is_edit ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' ?>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Konfigurasi kurikulum, tingkat kelas, dan bobot penilaian.</p>
        </div>
        <a href="<?= base_url('app/masterdata/matapelajaran') ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-sm font-bold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
            <i class="fas fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>

    <!-- Alert Errors -->
    <?php if (session()->get('errors') || session()->get('error')) : ?>
        <div class="p-4 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 rounded-2xl animate-fade-in">
            <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-2">
                <i class="fas fa-exclamation-circle text-lg"></i>
                <span class="font-bold text-sm">Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside text-xs text-rose-500 space-y-1 ml-7">
                <?php if (session()->get('error')) : ?>
                    <li><?= session()->get('error') ?></li>
                <?php endif; ?>
                <?php if (session()->get('errors')) : foreach (session()->get('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="<?= $url ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>
        <?php if ($is_edit) : ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Informasi Kurikulum & Identitas -->
            <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-white/5 shadow-sm space-y-4">
                <h5 class="text-[10px] font-black uppercase tracking-widest text-sky-600 mb-4 flex items-center gap-2">
                    <i class="fas fa-university"></i> Afiliasi & Identitas
                </h5>

                <!-- Layout Baris 1: Unit (4) - Tingkat (3) - Kurikulum (5) -->
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 md:col-span-4">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Unit Jenjang</label>
                        <select name="kode_jenjang" required <?= ($is_restricted) ? 'disabled' : '' ?>
                                class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs appearance-none <?= ($is_restricted) ? 'opacity-60 cursor-not-allowed' : '' ?>">
                            <option value="">Pilih Unit</option>
                            <?php foreach ($jenjang_list as $j) : 
                                $j_kode = is_object($j) ? $j->kode_jenjang : $j['kode_jenjang'];
                            ?>
                                <option value="<?= $j_kode ?>" <?= ($currentJenjang == $j_kode || $user_unit == $j_kode) ? 'selected' : '' ?>>
                                    UNIT <?= strtoupper($j_kode) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if($is_restricted): ?>
                            <input type="hidden" name="kode_jenjang" value="<?= $user_unit ?>">
                        <?php endif; ?>
                    </div>

                    <div class="col-span-12 md:col-span-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tingkat Kelas</label>
                        <input type="number" name="tingkat" value="<?= old('tingkat', $mapel['tingkat'] ?? '') ?>" required min="0" max="13" placeholder="1-12"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs text-center">
                    </div>

                    <div class="col-span-12 md:col-span-5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Kurikulum</label>
                        <select name="kurikulum_id" required
                                class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs appearance-none">
                            <option value="">Pilih Kurikulum</option>
                            <?php if (isset($kurikulum)) : foreach ($kurikulum as $k) : ?>
                                <option value="<?= $k['id'] ?>" <?= ($currentKurikulumId == $k['id']) ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kurikulum']) ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Kode Mapel</label>
                        <input type="text" name="kode_mapel" value="<?= old('kode_mapel', $mapel['kode_mapel'] ?? '') ?>" required placeholder="CONTOH: SD.MAT.01"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs uppercase">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Kelompok</label>
                        <select name="kelompok" required
                                class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs">
                            <option value="A" <?= (old('kelompok', $mapel['kelompok'] ?? '') == 'A') ? 'selected' : '' ?>>Kelompok A (Wajib)</option>
                            <option value="B" <?= (old('kelompok', $mapel['kelompok'] ?? '') == 'B') ? 'selected' : '' ?>>Kelompok B (Umum)</option>
                            <option value="C" <?= (old('kelompok', $mapel['kelompok'] ?? '') == 'C') ? 'selected' : '' ?>>Kelompok C (Peminatan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" value="<?= old('nama_mapel', $mapel['nama_mapel'] ?? '') ?>" required placeholder="Contoh: Matematika"
                           class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Beban JP / Minggu</label>
                        <input type="number" name="jumlah_jp" value="<?= old('jumlah_jp', $mapel['jumlah_jp'] ?? '') ?>" required min="1" max="10"
                               class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs text-center">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Status Aktif</label>
                        <select name="status" required
                                class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-sky-500 dark:text-white font-bold text-xs">
                            <option value="aktif" <?= (old('status', $mapel['status'] ?? 'aktif') == 'aktif') ? 'selected' : '' ?>>AKTIF</option>
                            <option value="tidak aktif" <?= (old('status', $mapel['status'] ?? '') == 'tidak aktif') ? 'selected' : '' ?>>NON-AKTIF</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Konfigurasi Bobot Penilaian -->
            <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-white/5 shadow-sm space-y-4 flex flex-col">
                <h5 class="text-[10px] font-black uppercase tracking-widest text-emerald-600 mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i> Parameter Penilaian (Total 100%)
                </h5>

                <div class="p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-white/10 relative overflow-hidden">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-[9px] font-black uppercase tracking-widest text-slate-400">Akumulasi Bobot</span>
                        <span :class="total == 1.00 ? 'text-emerald-500' : 'text-rose-500'" class="text-xl font-black transition-colors" x-text="(total * 100).toFixed(0) + '%'"></span>
                    </div>
                    <!-- Progres Bar Solid -->
                    <div class="w-full bg-slate-200 dark:bg-slate-700 h-2.5 rounded-full overflow-hidden shadow-inner">
                        <div class="h-full transition-all duration-700 ease-out" 
                             :style="`width: ${Math.min(total * 100, 100)}%;`" 
                             :class="total == 1.00 ? 'bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]' : 'bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.5)]'"></div>
                    </div>
                    <p class="text-[9px] text-slate-400 mt-3 italic flex items-start gap-1">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <span>Jumlah persentase (Tugas + UTS + UAS + Absensi) wajib bernilai tepat 1.00 (100%) agar data dapat disimpan.</span>
                    </p>
                </div>

                <div class="flex-1 space-y-4 pt-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-[9px] font-bold text-slate-500 uppercase ml-1">Bobot Tugas (0.xx)</label>
                            <input type="number" step="0.01" name="bobot_tugas" x-model="tugas" required
                                   class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-emerald-500 dark:text-white font-black text-center text-sm shadow-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[9px] font-bold text-slate-500 uppercase ml-1">Bobot UTS (0.xx)</label>
                            <input type="number" step="0.01" name="bobot_uts" x-model="uts" required
                                   class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-emerald-500 dark:text-white font-black text-center text-sm shadow-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-[9px] font-bold text-slate-500 uppercase ml-1">Bobot UAS (0.xx)</label>
                            <input type="number" step="0.01" name="bobot_uas" x-model="uas" required
                                   class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-emerald-500 dark:text-white font-black text-center text-sm shadow-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[9px] font-bold text-slate-500 uppercase ml-1">Bobot Absensi (0.xx)</label>
                            <input type="number" step="0.01" name="bobot_absensi" x-model="absen" required
                                   class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl focus:ring-2 focus:ring-emerald-500 dark:text-white font-black text-center text-sm shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Section -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100 dark:border-white/5">
            <div x-show="total != 1.00" class="flex items-center gap-2 text-rose-500 font-bold text-[10px] animate-pulse">
                <i class="fas fa-exclamation-triangle"></i> TOTAL BOBOT SAAT INI BELUM 100%
            </div>
            <div x-show="total == 1.00" class="flex items-center gap-2 text-emerald-500 font-bold text-[10px]">
                <i class="fas fa-check-double"></i> BOBOT PENILAIAN SUDAH VALID
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button type="reset" class="flex-1 sm:flex-none px-6 py-2.5 text-xs font-bold text-slate-400 hover:text-slate-600 transition-all uppercase">Reset</button>
                <button type="submit" 
                        :disabled="total != 1.00"
                        class="flex-1 sm:flex-none px-10 py-3 bg-sky-600 hover:bg-sky-700 disabled:opacity-30 disabled:cursor-not-allowed text-white text-xs font-black rounded-xl shadow-lg shadow-sky-600/30 transition-all active:scale-95 flex items-center justify-center gap-2 uppercase tracking-wide">
                    <i class="fas fa-save"></i> 
                    <span><?= $is_edit ? 'Perbarui Data' : 'Simpan Mapel' ?></span>
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.3s ease-out forwards; }
</style>

<?= $this->endSection() ?>