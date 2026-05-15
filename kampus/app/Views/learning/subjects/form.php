<?= $this->extend('layout/main_layout'); ?>

<?php
$isEdit = !empty($subject['id']);
$formAction = $isEdit ? '/learning/subjects/update/' . $subject['id'] : '/learning/subjects/create';
$pageTitle = $isEdit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah Baru';
?>

<?= $this->section('content'); ?>
<!-- Alpine.js Scope untuk Kalkulasi Real-Time SKS -->
<div class="bg-gray-50 min-h-screen pb-24" 
     x-data="{ 
        t: <?= old('credits_theory', $subject['credits_theory'] ?? 0) ?>, 
        p: <?= old('credits_practicum', $subject['credits_practicum'] ?? 0) ?>, 
        f: <?= old('credits_field', $subject['credits_field'] ?? 0) ?> 
     }">
    
    <div class="bg-slate-900 pt-12 pb-24 rounded-b-[3rem] shadow-2xl border-b-8 border-orange-500">
        <div class="container mx-auto px-6 text-white">
            <h1 class="text-3xl md:text-5xl font-black mb-2"><?= $pageTitle ?></h1>
            <p class="text-slate-400">Atur rincian SKS (Teori, Praktikum, Praktek Lapangan) dan pemetaan CPL sesuai SN-Dikti.</p>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-16">
        <form action="<?= $formAction ?>" method="post" class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-xl border border-slate-200">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Kurikulum & Prodi -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kurikulum Aktif</label>
                        <select name="curriculum_id" class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 focus:border-orange-500 transition" required>
                            <?php foreach($curriculums as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (old('curriculum_id', $subject['curriculum_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                    <?= $c['year'] ?> - <?= $c['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Program Studi <span class="text-slate-400 normal-case font-normal">(Kosongkan utk MKDU)</span></label>
                        <select name="prodi_id" class="w-full p-3 rounded-xl border border-slate-200 focus:border-orange-500 transition">
                            <option value="">-- MK Umum / Universitas --</option>
                            <?php foreach($prodis as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (old('prodi_id', $subject['prodi_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                    <?= $p['level'] ?> - <?= $p['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Kode & Nama MK -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kode MK</label>
                    <input type="text" name="code" value="<?= old('code', $subject['code'] ?? '') ?>" class="w-full p-3 rounded-xl border border-slate-200 font-mono uppercase focus:border-orange-500 transition" placeholder="Contoh: MTR-101" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Mata Kuliah</label>
                    <input type="text" name="name" value="<?= old('name', $subject['name'] ?? '') ?>" class="w-full p-3 rounded-xl border border-slate-200 font-bold focus:border-orange-500 transition" placeholder="Mata kuliah..." required>
                </div>

                <!-- ============================================================== -->
                <!-- RINCIAN SKS (ALPINE JS)                                        -->
                <!-- ============================================================== -->
                <div class="md:col-span-2 bg-orange-50 border border-orange-200 rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-white/40 rounded-full blur-2xl pointer-events-none"></div>
                    <h3 class="text-sm font-black text-orange-800 uppercase tracking-widest mb-4 flex items-center justify-between relative z-10">
                        <span><i class="fas fa-weight-hanging mr-2"></i> Beban SKS Mata Kuliah</span>
                        <span class="bg-orange-600 text-white px-3 py-1 rounded-lg shadow-sm">
                            TOTAL: <span x-text="Number(t) + Number(p) + Number(f)"></span> SKS
                        </span>
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 relative z-10">
                        <!-- Teori -->
                        <div class="bg-white p-3 rounded-xl border border-orange-100 shadow-sm">
                            <label class="block text-[10px] font-bold text-orange-600 uppercase mb-1">Teori (Tatap Muka)</label>
                            <input type="number" name="credits_theory" x-model.number="t" min="0" class="w-full p-2.5 rounded-lg border border-orange-200 text-center font-black text-lg focus:ring-orange-500" required>
                            <p class="text-[9px] text-orange-500 mt-1.5 italic text-center">1 SKS = 50 Menit/Mgg</p>
                        </div>
                        <!-- Praktikum -->
                        <div class="bg-white p-3 rounded-xl border border-emerald-100 shadow-sm">
                            <label class="block text-[10px] font-bold text-emerald-600 uppercase mb-1">Praktikum (Studio/Lab)</label>
                            <input type="number" name="credits_practicum" x-model.number="p" min="0" class="w-full p-2.5 rounded-lg border border-emerald-200 text-center font-black text-lg focus:ring-emerald-500" required>
                            <p class="text-[9px] text-emerald-500 mt-1.5 italic text-center">1 SKS = 100 Menit/Mgg</p>
                        </div>
                        <!-- Praktek Lapangan -->
                        <div class="bg-white p-3 rounded-xl border border-indigo-100 shadow-sm">
                            <label class="block text-[10px] font-bold text-indigo-600 uppercase mb-1">Praktek Lapangan</label>
                            <input type="number" name="credits_field" x-model.number="f" min="0" class="w-full p-2.5 rounded-lg border border-indigo-200 text-center font-black text-lg focus:ring-indigo-500" required>
                            <p class="text-[9px] text-indigo-500 mt-1.5 italic text-center">1 SKS = 170 Menit/Mgg</p>
                        </div>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- ATRIBUT AKADEMIK (SEMESTER, LEVEL, KELOMPOK, CPL)              -->
                <!-- ============================================================== -->
                
                <!-- Baris 1: Semester & Level -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Semester Berlaku</label>
                        <select name="semester" class="w-full p-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:border-orange-500 transition" required>
                            <?php for($i=1; $i<=8; $i++): ?>
                                <option value="<?= $i ?>" <?= (old('semester', $subject['semester'] ?? '') == $i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Tipe Pendidikan</label>
                        <select name="education_type" class="w-full p-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:border-orange-500 transition" required>
                            <option value="Vokasi" <?= (old('education_type', $subject['education_type'] ?? 'Vokasi') == 'Vokasi') ? 'selected' : '' ?>>Vokasi / Terapan</option>
                            <option value="Akademik" <?= (old('education_type', $subject['education_type'] ?? '') == 'Akademik') ? 'selected' : '' ?>>Akademik (S1/S2)</option>
                            <option value="Profesi" <?= (old('education_type', $subject['education_type'] ?? '') == 'Profesi') ? 'selected' : '' ?>>Profesi / Spesialis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Jenjang (Level)</label>
                        <select name="level" class="w-full p-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:border-orange-500 transition" required>
                            <?php $levels = ['D3', 'D4', 'S1', 'S2', 'Profesi']; foreach($levels as $lvl): ?>
                                <option value="<?= $lvl ?>" <?= (old('level', $subject['level'] ?? 'D4') == $lvl) ? 'selected' : '' ?>><?= $lvl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Baris 2: Kelompok SN-Dikti & Kategori Internal -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Kelompok MK (SN-Dikti)</label>
                        <select name="subject_group" class="w-full p-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:border-orange-500 transition" required>
                            <?php if(isset($groups)): foreach($groups as $grp): ?>
                                <option value="<?= $grp ?>" <?= (old('subject_group', $subject['subject_group'] ?? 'Vokasi/Inti') == $grp) ? 'selected' : '' ?>><?= $grp ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Kategori Internal</label>
                        <select name="category" class="w-full p-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 focus:border-orange-500 transition" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat ?>" <?= (old('category', $subject['category'] ?? 'Wajib Prodi') == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Pemetaan CPL -->
                <div class="md:col-span-2 bg-blue-50 border border-blue-100 p-5 rounded-2xl">
                    <label class="block text-xs font-bold text-blue-800 uppercase mb-2 flex items-center gap-2">
                        <i class="fas fa-link"></i> Pemetaan Capaian Pembelajaran Lulusan (CPL)
                    </label>
                    <input type="text" name="cpl_reference" value="<?= old('cpl_reference', $subject['cpl_reference'] ?? '') ?>" class="w-full p-3 rounded-xl border border-blue-200 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition placeholder-blue-300 font-medium text-slate-700" placeholder="Contoh: CPL-01, CPL-04, CPL-05">
                    <p class="text-[10px] text-blue-600 mt-2 font-medium leading-relaxed">
                        Masukkan kode CPL Prodi yang dibebankan pada mata kuliah ini. Pisahkan dengan tanda koma (,) jika lebih dari satu.
                    </p>
                </div>

                <!-- Deskripsi Ringkas -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-wider">Deskripsi Ringkas / Bahan Kajian</label>
                    <textarea name="description" rows="3" class="w-full p-4 rounded-xl border border-slate-200 text-sm focus:border-orange-500 transition placeholder-slate-300 text-slate-700 leading-relaxed" placeholder="Jelaskan secara ringkas materi pokok yang dibahas pada matkul ini..."><?= old('description', $subject['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-slate-100 mt-4">
                <a href="/learning/subjects" class="px-8 py-3.5 bg-slate-100 text-slate-500 font-bold rounded-xl text-center hover:bg-slate-200 transition">Batal</a>
                <button type="submit" class="px-10 py-3.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-orange-500 transition shadow-lg hover:shadow-orange-500/30 flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Simpan Data MK
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>