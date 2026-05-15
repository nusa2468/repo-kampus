<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl">
        <div class="container mx-auto px-6 text-white">
            <h1 class="text-3xl font-black mb-2">Persetujuan KRS</h1>
            <p class="text-slate-400">Mahasiswa: <span class="text-white font-bold"><?= $student['name'] ?></span> (<?= $student['nim'] ?>)</p>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden p-6">
            <form action="/academic/advising/approve_krs" method="post">
                <?= csrf_field() ?>
                
                <table class="w-full text-left text-sm text-slate-600 mb-6">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-400 uppercase">
                        <tr>
                            <th class="px-4 py-3 w-10"><input type="checkbox" checked onclick="toggleAll(this)"></th>
                            <th class="px-4 py-3">Mata Kuliah</th>
                            <th class="px-4 py-3">SKS</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach($krs as $k): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <input type="checkbox" name="krs_ids[]" value="<?= $k['id'] ?>" class="item-chk" <?= $k['approval_status'] == 'Disetujui' ? 'disabled checked' : 'checked' ?>>
                            </td>
                            <td class="px-4 py-3 font-bold"><?= $k['mk_name'] ?></td>
                            <td class="px-4 py-3"><?= $k['sks'] ?></td>
                            <td class="px-4 py-3">
                                <?php if(in_array($k['category'], ['Skripsi', 'Tugas Akhir', 'PKL', 'Magang'])): ?>
                                    <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-[10px] font-black uppercase">AUTO TA</span>
                                <?php else: ?>
                                    <?= $k['category'] ?>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3"><?= $k['approval_status'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="flex justify-end gap-3">
                    <a href="/academic/advising" class="px-6 py-3 rounded-xl bg-slate-100 font-bold text-slate-500">Kembali</a>
                    <button type="submit" class="px-8 py-3 rounded-xl bg-emerald-600 text-white font-bold shadow-lg hover:bg-emerald-700">
                        Setujui KRS Terpilih
                    </button>
                </div>
                <p class="text-[10px] text-slate-400 mt-4 text-right italic">* Menyetujui MK Skripsi/PKL akan otomatis membuka portal pengajuan judul bagi mahasiswa.</p>
            </form>
        </div>
    </div>
</div>
<script>
function toggleAll(source) {
    checkboxes = document.getElementsByClassName('item-chk');
    for(var i=0, n=checkboxes.length;i<n;i++) {
        if(!checkboxes[i].disabled) checkboxes[i].checked = source.checked;
    }
}
</script>
<?= $this->endSection(); ?>