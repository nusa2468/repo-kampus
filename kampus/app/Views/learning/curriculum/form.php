<?= $this->extend('layout/main_layout'); ?>
<?php 
$isEdit = !empty($curr['id']); 
$formAction = $isEdit ? '/learning/curriculum/update/' . $curr['id'] : '/learning/curriculum/create';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-3xl">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-6 text-white border-b-4 border-campus-green">
                <h2 class="text-xl font-bold"><?= $isEdit ? 'Edit Kurikulum' : 'Kurikulum Baru' ?></h2>
                <p class="text-xs text-slate-400">Sesuai Permendikbudristek No. 53 Tahun 2023</p>
            </div>
            
            <form action="<?= $formAction ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>

                <!-- Identitas Kurikulum -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Kurikulum</label>
                    <input type="text" name="name" value="<?= old('name', $curr['name'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-green font-bold text-slate-700" placeholder="Contoh: Kurikulum OBE-MBKM 2026" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tahun Berlaku</label>
                        <input type="number" name="year" value="<?= old('year', $curr['year'] ?? date('Y')) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Total Min. SKS</label>
                        <input type="number" name="total_minimum_sks" value="<?= old('total_minimum_sks', $curr['total_minimum_sks'] ?? 144) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200">
                    </div>
                </div>

                <!-- Legalitas -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                    <h3 class="text-sm font-bold text-slate-700 border-b border-slate-200 pb-2">Landasan Hukum & Evaluasi</h3>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Dasar Acuan (Regulasi)</label>
                        <input type="text" name="basis_regulation" value="<?= old('basis_regulation', $curr['basis_regulation'] ?? 'Permendikbudristek No. 53 Tahun 2023') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nomor SK Pengesahan</label>
                            <input type="text" name="sk_number" value="<?= old('sk_number', $curr['sk_number'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal SK</label>
                            <input type="date" name="sk_date" value="<?= old('sk_date', $curr['sk_date'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Siklus Evaluasi (Tahun)</label>
                        <input type="number" name="evaluation_cycle" value="<?= old('evaluation_cycle', $curr['evaluation_cycle'] ?? 5) ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm" max="5">
                        <p class="text-[9px] text-slate-400 mt-1 italic">* Maksimal 5 tahun sesuai regulasi.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Profil Lulusan / CPL</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm"><?= old('description', $curr['description'] ?? '') ?></textarea>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" class="w-5 h-5 text-campus-green rounded border-gray-300" <?= (old('is_active', $curr['is_active'] ?? 0) == 1) ? 'checked' : '' ?>>
                    <label for="is_active" class="ml-2 text-sm font-bold text-slate-700">Set sebagai Kurikulum Aktif</label>
                </div>

                <div class="pt-4 flex gap-4">
                    <a href="/learning/curriculum" class="flex-1 py-3 rounded-xl bg-slate-100 text-slate-500 font-bold text-center">Batal</a>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-campus-dark text-white font-bold hover:bg-emerald-600 transition shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
