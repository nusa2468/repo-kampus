<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6 flex justify-between items-center text-white">
            <div>
                <h1 class="text-3xl font-black">Data Kurikulum</h1>
                <p class="text-slate-400 text-sm">Manajemen tahun ajaran dan standar kurikulum.</p>
            </div>
            <a href="/learning/curriculum/new" class="bg-campus-green px-5 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2 hover:bg-emerald-600 transition shadow-lg">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
    </div>
    
    <!-- Content -->
    <div class="container mx-auto px-6 pb-20 relative z-10">
        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nama Kurikulum</th>
                        <th class="px-6 py-4">Tahun</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($curriculums as $c): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-800"><?= $c['name'] ?></td>
                        <td class="px-6 py-4 font-mono"><?= $c['year'] ?></td>
                        <td class="px-6 py-4 text-xs max-w-xs truncate text-slate-500"><?= $c['description'] ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php if($c['is_active']): ?>
                                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-emerald-200">
                                    Aktif
                                </span>
                            <?php else: ?>
                                <span class="bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-slate-200">
                                    Non-Aktif
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="/learning/curriculum/edit/<?= $c['id'] ?>" class="text-blue-600 font-bold text-xs hover:text-blue-800 hover:underline flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="/learning/curriculum/delete/<?= $c['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus kurikulum ini? Data mata kuliah terkait mungkin akan terpengaruh.')" class="text-red-500 font-bold text-xs hover:text-red-700 hover:underline flex items-center gap-1">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($curriculums)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <i class="fas fa-folder-open text-4xl mb-3 opacity-30"></i>
                            <p>Belum ada data kurikulum.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>