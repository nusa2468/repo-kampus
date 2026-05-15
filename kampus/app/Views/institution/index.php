<?= $this->extend('layout/main_layout'); ?>
<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen p-6">
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10"></div>
            <h1 class="text-3xl font-black mb-2"><?= $university['name'] ?></h1>
            <p class="text-slate-400">Kode PT: <?= $university['code'] ?> | Akreditasi: <span class="text-emerald-400 font-bold"><?= $university['accreditation'] ?></span></p>
            
            <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
                <div class="bg-white/10 p-3 rounded-xl">
                    <p class="text-slate-400 text-xs uppercase">SK Pendirian</p>
                    <p class="font-bold"><?= $university['establishment_sk_number'] ?></p>
                    <p class="text-xs"><?= $university['establishment_date'] ?></p>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                    <p class="text-slate-400 text-xs uppercase">Yayasan</p>
                    <p class="font-bold"><?= $foundation['name'] ?></p>
                </div>
            </div>
        </div>

        <!-- Faculties List -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Daftar Fakultas / Unit Pengelola</h3>
            <div class="space-y-3">
                <?php foreach($faculties as $f): ?>
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center font-bold">
                            <?= substr($f['name'], 0, 1) ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700"><?= $f['name'] ?></h4>
                            <p class="text-xs text-slate-500">Kode: <?= $f['code'] ?> | Dekan: <?= $f['dean_name'] ?? '-' ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>