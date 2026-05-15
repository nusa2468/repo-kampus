<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-3xl">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight"><?= $title ?></h1>
                <p class="text-sm text-slate-500">Kelola data Unit Kerja, Biro, Lembaga, atau UPT.</p>
            </div>
            <a href="<?= site_url('institution/organization') ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            <div class="bg-emerald-600 p-6 border-b-4 border-emerald-800 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white text-2xl shadow-inner">
                    <i class="fas fa-building"></i>
                </div>
                <div class="text-white">
                    <h2 class="text-lg font-bold uppercase tracking-tight">Detail Unit</h2>
                    <p class="text-xs text-emerald-100">Informasi resmi unit kerja.</p>
                </div>
            </div>

            <form action="<?= empty($unit) ? site_url('institution/unit/create') : site_url('institution/unit/update/'.$unit['id']) ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Unit -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Nama Lengkap Unit</label>
                        <input type="text" name="name" value="<?= old('name', $unit['name'] ?? '') ?>" placeholder="Contoh: Bagian Administrasi Akademik" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none font-bold text-lg text-slate-700 transition" required>
                    </div>

                    <!-- Kode Unit -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Singkatan / Kode</label>
                        <input type="text" name="code" value="<?= old('code', $unit['code'] ?? '') ?>" placeholder="Contoh: BAAK" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none font-mono uppercase transition" required>
                    </div>

                    <!-- Jenis Unit -->
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Jenis Operasional</label>
                        <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white outline-none focus:border-emerald-500 transition">
                            <option value="Biro" <?= (old('type', $unit['type'] ?? '') == 'Biro') ? 'selected' : '' ?>>Biro</option>
                            <option value="Bagian" <?= (old('type', $unit['type'] ?? '') == 'Bagian') ? 'selected' : '' ?>>Bagian</option>
                            <option value="Lembaga" <?= (old('type', $unit['type'] ?? '') == 'Lembaga') ? 'selected' : '' ?>>Lembaga (Misal: P3M)</option>
                            <option value="UPT" <?= (old('type', $unit['type'] ?? '') == 'UPT') ? 'selected' : '' ?>>UPT (Unit Pelaksana Teknis)</option>
                            <option value="Seksi" <?= (old('type', $unit['type'] ?? '') == 'Seksi') ? 'selected' : '' ?>>Seksi</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="<?= site_url('institution/organization') ?>" class="px-6 py-3 rounded-xl font-bold text-slate-400 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" class="px-10 py-3 bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-500/30 hover:bg-emerald-700 transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Unit Kerja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>