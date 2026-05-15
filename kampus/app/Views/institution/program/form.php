<?= $this->extend('layout/main_layout'); ?>
<?php $isEdit = isset($program['id']); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-3xl">
        
        <!-- FITUR NAVIGASI (BACK BUTTON) -->
        <div class="mb-6 flex items-center justify-between">
            <a href="/institution/program" class="inline-flex items-center gap-2 text-slate-500 hover:text-campus-orange transition font-bold text-sm group">
                <div class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center shadow-sm group-hover:border-campus-orange group-hover:bg-orange-50">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span>Kembali ke Daftar Program Studi</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden relative">
            
            <!-- Form Header -->
            <div class="bg-slate-900 p-6 text-white border-b-4 border-campus-orange flex justify-between items-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                <div class="relative z-10">
                    <h2 class="text-xl font-black tracking-tight flex items-center gap-2">
                        <?= $isEdit ? '<i class="fas fa-edit text-orange-400"></i> Edit Prodi' : '<i class="fas fa-plus-circle text-emerald-400"></i> Tambah Prodi Baru' ?>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Lengkapi data identitas dan legalitas program studi.</p>
                </div>
                <!-- Icon Decoration -->
                <div class="h-12 w-12 bg-white/10 rounded-xl flex items-center justify-center border border-white/10 shadow-lg">
                    <i class="fas fa-graduation-cap text-xl text-campus-orange"></i>
                </div>
            </div>
            
            <form action="<?= $isEdit ? '/institution/program/update/'.$program['id'] : '/institution/program/create' ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kode Prodi</label>
                        <input type="text" name="code" value="<?= old('code', $program['code'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange font-mono font-bold text-slate-700 bg-slate-50 focus:bg-white transition" placeholder="62201" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Program Studi</label>
                        <input type="text" name="name" value="<?= old('name', $program['name'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange font-bold text-slate-700 bg-slate-50 focus:bg-white transition" required placeholder="Contoh: Akuntansi">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jenjang</label>
                        <div class="relative">
                            <select name="level" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-700 appearance-none focus:ring-2 focus:ring-campus-orange focus:border-campus-orange">
                                <?php 
                                    $lvl = old('level', $program['level'] ?? 'S1');
                                    $levels = ['D3', 'D4', 'S1', 'S2', 'S3', 'Profesi', 'Sp-1', 'Sp-2'];
                                    foreach($levels as $l) echo "<option value='$l' ".($lvl==$l?'selected':'').">$l</option>";
                                ?>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-4 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Rumpun Ilmu</label>
                        <div class="relative">
                            <select name="science_family" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-700 appearance-none focus:ring-2 focus:ring-campus-orange focus:border-campus-orange">
                                <?php 
                                    $sf = old('science_family', $program['science_family'] ?? 'Terapan');
                                    $fams = ['Agama', 'Humaniora', 'Sosial', 'Alam', 'Formal', 'Terapan'];
                                    foreach($fams as $f) echo "<option value='$f' ".($sf==$f?'selected':'').">$f</option>";
                                ?>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-4 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Fakultas / Unit Pengelola</label>
                        <div class="relative">
                            <select name="faculty_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-700 appearance-none focus:ring-2 focus:ring-campus-orange focus:border-campus-orange">
                                <?php foreach($faculties as $f): ?>
                                    <option value="<?= $f['id'] ?>" <?= (old('faculty_id', $program['faculty_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= $f['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-4 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jurusan (Opsional)</label>
                        <div class="relative">
                            <select name="department_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-semibold text-slate-700 appearance-none focus:ring-2 focus:ring-campus-orange focus:border-campus-orange">
                                <option value="">- Tidak Ada -</option>
                                <?php foreach($depts as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= (old('department_id', $program['department_id'] ?? '') == $d['id']) ? 'selected' : '' ?>><?= $d['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-4 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Section: Akreditasi -->
                <div class="p-5 bg-emerald-50/50 rounded-2xl border border-emerald-100 space-y-4">
                    <h3 class="text-sm font-bold text-emerald-800 border-b border-emerald-200 pb-2 flex items-center gap-2">
                        <i class="fas fa-award"></i> Data Akreditasi
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Peringkat</label>
                            <input type="text" name="accreditation" value="<?= old('accreditation', $program['accreditation'] ?? 'Baik') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm font-bold text-slate-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">No. SK Akreditasi</label>
                            <input type="text" name="accreditation_sk_number" value="<?= old('accreditation_sk_number', $program['accreditation_sk_number'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal SK</label>
                            <input type="date" name="accreditation_date" value="<?= old('accreditation_date', $program['accreditation_date'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Berlaku Sampai</label>
                            <input type="date" name="accreditation_expiry_date" value="<?= old('accreditation_expiry_date', $program['accreditation_expiry_date'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>

                <!-- Section: Legalitas -->
                <div class="p-5 bg-blue-50/50 rounded-2xl border border-blue-100 space-y-4">
                    <h3 class="text-sm font-bold text-blue-800 border-b border-blue-200 pb-2 flex items-center gap-2">
                        <i class="fas fa-file-contract"></i> Legalitas Pendirian
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">No. SK Pendirian</label>
                            <input type="text" name="establishment_sk_number" value="<?= old('establishment_sk_number', $program['establishment_sk_number'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal Berdiri</label>
                            <input type="date" name="establishment_date" value="<?= old('establishment_date', $program['establishment_date'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex gap-4 border-t border-slate-100">
                    <a href="/institution/program" class="flex-1 py-3.5 rounded-xl bg-white border-2 border-slate-100 text-slate-500 font-bold text-center hover:bg-slate-50 hover:text-slate-700 transition">Batal</a>
                    <button type="submit" class="flex-1 py-3.5 rounded-xl bg-slate-900 text-white font-bold text-sm uppercase tracking-widest hover:bg-campus-orange transition shadow-lg shadow-orange-500/20 transform hover:-translate-y-1">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>