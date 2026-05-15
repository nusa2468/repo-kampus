<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    <div class="container mx-auto px-6 max-w-2xl py-12">
        
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
            <!-- Header -->
            <div class="bg-slate-900 p-8 text-white border-b-4 border-campus-orange flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black mb-1">Formulir Pengajuan</h2>
                    <p class="text-sm text-slate-400">Pendaftaran <?= $type ?></p>
                </div>
                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-2xl">
                    <i class="fas <?= $type == 'PKL' ? 'fa-briefcase' : 'fa-scroll' ?>"></i>
                </div>
            </div>

            <form action="/academic/final-project/create" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="<?= $type ?>">
                
                <!-- Info Mahasiswa -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden">
                        <?php if(!empty($student['photo'])): ?>
                            <img src="/uploads/students/<?= $student['photo'] ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-slate-400"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Pemohon</p>
                        <p class="font-bold text-slate-800"><?= $student['name'] ?> (<?= $student['nim'] ?>)</p>
                    </div>
                </div>

                <!-- Input Judul -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Judul / Topik Penelitian</label>
                    <textarea name="title" rows="3" class="w-full px-5 py-4 rounded-xl border border-slate-200 font-bold text-slate-700 focus:border-campus-orange focus:ring-0 transition" placeholder="Masukkan judul lengkap..." required></textarea>
                </div>

                <!-- Khusus PKL: Nama Perusahaan -->
                <?php if($type == 'PKL' || $type == 'Magang'): ?>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-2">Nama Perusahaan / Instansi</label>
                    <input type="text" name="company_name" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700" placeholder="PT. ..." required>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="pt-6 border-t border-slate-100 flex justify-end gap-4">
                    <a href="/academic/final-project" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50">Batal</a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-campus-orange text-white font-bold text-xs uppercase tracking-wider hover:bg-orange-600 shadow-lg">Ajukan Sekarang</button>
                </div>
            </form>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>