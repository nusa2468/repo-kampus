<?= $this->extend('layout/main_layout'); ?>
<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-xl">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-6 text-white border-b-4 border-blue-600">
                <h2 class="text-xl font-bold">Upload Bahan Ajar</h2>
                <p class="text-xs text-slate-400">Sesuai Permendikbud No. 3 Tahun 2020</p>
            </div>
            <form action="/learning/materials/create" method="post" enctype="multipart/form-data" class="p-8 space-y-6">
                <?= csrf_field() ?>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Mata Kuliah</label>
                    <select name="subject_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:border-blue-500">
                        <?php if(empty($subjects)): ?>
                            <option value="">-- Belum ada Mata Kuliah --</option>
                        <?php else: ?>
                            <?php foreach($subjects as $s): ?>
                                <?php if(!empty($s)): // Cek keamanan ?>
                                    <option value="<?= $s['id'] ?>">
                                        <?= $s['code'] ?> - <?= $s['name'] ?> 
                                        (<?= $s['prodi_name'] ?? 'Umum' ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jenis Dokumen</label>
                    <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700" onchange="toggleMeeting(this.value)">
                        <?php foreach($types as $key => $val): ?>
                            <option value="<?= $key ?>"><?= $val ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div id="meeting_div" style="display:none;">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Pertemuan Ke-</label>
                        <input type="number" name="meeting_sequence" class="w-full px-4 py-3 rounded-xl border border-slate-200" placeholder="1-16">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Metode Belajar</label>
                        <select name="learning_method" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white">
                            <option value="Luring">Luring (Offline)</option>
                            <option value="Daring">Daring (Online)</option>
                            <option value="Blended">Blended Learning</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Judul Materi / RPS</label>
                    <input type="text" name="title" class="w-full px-4 py-3 rounded-xl border border-slate-200" placeholder="Contoh: RPS Pengantar Akuntansi Sem. Ganjil" required>
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">File Dokumen (PDF)</label>
                    <input type="file" name="file_material" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    
                    <div class="relative flex items-center py-2">
                        <span class="flex-shrink-0 mx-2 text-[10px] font-bold text-slate-400">ATAU LINK</span>
                        <div class="flex-grow border-t border-slate-200"></div>
                    </div>

                    <input type="url" name="link_url" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm" placeholder="https://drive.google.com/...">
                </div>

                <div class="pt-4 flex gap-4">
                    <a href="/learning/materials" class="flex-1 py-3 rounded-xl bg-slate-100 text-slate-500 font-bold text-center">Batal</a>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-blue-600 transition shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleMeeting(val) {
    const div = document.getElementById('meeting_div');
    if (val === 'material' || val === 'tugas') {
        div.style.display = 'block';
    } else {
        div.style.display = 'none';
    }
}
</script>
<?= $this->endSection(); ?>