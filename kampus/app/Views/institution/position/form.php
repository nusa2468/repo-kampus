<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<?php
// SMART LOGIC: Menentukan default pilihan Dropdown "Ditempatkan Di"
$isFoundation = (isset($pos['level']) && $pos['level'] == 0);
$isUniversity = (!empty($pos) && !$isFoundation && empty($pos['unit_id']) && empty($pos['faculty_id']) && empty($pos['program_id']));
$isNew        = empty($pos);
?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-4xl">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight"><?= $title ?></h1>
                <p class="text-sm text-slate-500">Tentukan nama jabatan, tingkat hierarki, dan unit kerja terkait.</p>
            </div>
            <a href="<?= site_url('institution/organization') ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-6 border-b-4 border-campus-orange flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-campus-orange text-2xl shadow-inner">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-lg font-bold uppercase tracking-tight">Konfigurasi Jabatan</h2>
                    <p class="text-xs text-slate-400">Atur struktur organisasi mikro.</p>
                </div>
            </div>

            <form action="<?= empty($pos) ? site_url('institution/position/create') : site_url('institution/position/update/'.$pos['id']) ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Jabatan -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Nama Jabatan</label>
                        <input type="text" name="name" value="<?= old('name', $pos['name'] ?? '') ?>" placeholder="Contoh: Direktur / Kaprodi Metalurgi" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange outline-none font-bold text-lg transition" required>
                    </div>

                    <!-- NAMA PEJABAT (NEW) -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-campus-green uppercase mb-2 tracking-widest">Nama Pejabat (Orang)</label>
                        <input type="text" name="official_name" value="<?= old('official_name', $pos['official_name'] ?? '') ?>" placeholder="Contoh: Dr. Eng. Ridwan Hidayat, S.T., M.T." class="w-full px-4 py-3 rounded-xl border border-emerald-200 bg-emerald-50/30 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none font-semibold text-slate-800 transition">
                    </div>

                    <!-- Jenis Jabatan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Jenis</label>
                        <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-campus-orange transition">
                            <option value="Struktural" <?= (old('type', $pos['type'] ?? '') == 'Struktural') ? 'selected' : '' ?>>Struktural</option>
                            <option value="Fungsional" <?= (old('type', $pos['type'] ?? '') == 'Fungsional') ? 'selected' : '' ?>>Fungsional</option>
                            <option value="Tugas Tambahan" <?= (old('type', $pos['type'] ?? '') == 'Tugas Tambahan') ? 'selected' : '' ?>>Tugas Tambahan</option>
                        </select>
                    </div>

                    <!-- Level/Eselon -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Level Hierarki (0-99)</label>
                        <input type="number" name="level" value="<?= old('level', $pos['level'] ?? '99') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-campus-orange transition" required>
                        <p class="text-[10px] text-slate-400 mt-1 italic">* 0: Organ Yayasan, 1: Direktur, 2: Wadir, dst.</p>
                    </div>

                    <!-- Atasan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Melapor Kepada (Atasan)</label>
                        <select name="parent_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-campus-orange transition">
                            <option value="">-- Tanpa Atasan (Top Level) --</option>
                            <?php foreach($positions as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (old('parent_id', $pos['parent_id'] ?? '') == $p['id']) ? 'selected' : '' ?>><?= $p['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Unit Kerja Penempatan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Ditempatkan di Unit</label>
                        <select name="unit_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-campus-orange transition">
                            <option value="university" <?= ($isUniversity || $isNew) ? 'selected' : '' ?>>Perguruan Tinggi (Pusat/Rektorat)</option>
                            <option value="foundation" <?= $isFoundation ? 'selected' : '' ?>>Yayasan</option>
                            
                            <optgroup label="Unit Non-Akademik">
                                <?php foreach($units as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (old('unit_id', $pos['unit_id'] ?? '') == $u['id']) ? 'selected' : '' ?>><?= $u['name'] ?> (<?= $u['code'] ?>)</option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1 italic">* Pilih jika jabatan berada di bawah unit administrasi.</p>
                    </div>

                    <!-- Unit Akademik (Khusus Kajur/Direktorat) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Unit Akademik (Direktorat)</label>
                        <select name="faculty_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-campus-orange transition">
                            <option value="">-- Bukan di Direktorat --</option>
                            <?php foreach($faculties as $f): ?>
                                <option value="<?= $f['id'] ?>" <?= (old('faculty_id', $pos['faculty_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= $f['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Program Studi (Khusus Kaprodi/Sekprodi) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Program Studi</label>
                        <select name="program_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-campus-orange transition">
                            <option value="">-- Bukan di Program Studi --</option>
                            <?php foreach($programs as $pr): ?>
                                <option value="<?= $pr['id'] ?>" <?= (old('program_id', $pos['program_id'] ?? '') == $pr['id']) ? 'selected' : '' ?>><?= $pr['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Urutan Tampilan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Urutan (Sequence)</label>
                        <input type="number" name="sequence" value="<?= old('sequence', $pos['sequence'] ?? '0') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-campus-orange transition">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="<?= site_url('institution/organization') ?>" class="px-6 py-3 rounded-xl font-bold text-slate-400 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" class="px-10 py-3 bg-campus-dark text-white rounded-xl font-bold shadow-lg hover:bg-emerald-600 transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Jabatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>