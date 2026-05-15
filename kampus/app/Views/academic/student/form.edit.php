<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    <div class="container mx-auto px-6 py-12 max-w-2xl">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-8 text-white border-b-4 border-blue-500">
                <h2 class="text-2xl font-black mb-1">Edit Pengajuan</h2>
                <p class="text-xs text-slate-400">Perbaiki judul atau data sebelum disetujui.</p>
            </div>
            <form action="/academic/student/project/update/<?= $project['id'] ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>
                
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2 ml-1">Judul / Topik</label>
                    <textarea name="title" rows="3" class="w-full px-5 py-4 rounded-xl border border-slate-200 font-bold text-slate-700 focus:border-blue-500 focus:ring-0"><?= $project['title'] ?></textarea>
                </div>

                <?php if($type == 'PKL' || $type == 'Magang'): ?>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2 ml-1">Nama Instansi</label>
                    <input type="text" name="company_name" value="<?= $project['company_name'] ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                </div>
                <?php endif; ?>

                <div class="pt-4 flex justify-end gap-4">
                    <a href="/academic/student/project" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider">Batal</a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-blue-600 text-white font-bold text-xs uppercase tracking-wider hover:bg-blue-700 shadow-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>