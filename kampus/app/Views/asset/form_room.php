<?= $this->extend('layout/main_layout'); ?>
<?php
$isEdit = !empty($room['id']);
$formAction = $isEdit ? '/asset/assets/update_room/' . $room['id'] : '/asset/assets/create_room';
$pageTitle = $isEdit ? 'Edit Data Ruangan' : 'Input Data Ruangan';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-green/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/asset/assets?tab=room" class="hover:text-white transition">Ruangan</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                    Fasilitas Ruang
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Manajemen unit ruangan kelas, laboratorium, dan kantor dalam gedung.
                </p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="max-w-3xl mx-auto bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" class="p-8 md:p-12 space-y-8">
                <?= csrf_field() ?>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lokasi Gedung</label>
                        <select name="building_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-orange focus:ring-0 transition">
                            <?php foreach($buildings as $b): ?>
                                <option value="<?= $b['id'] ?>" <?= (old('building_id', $room['building_id'] ?? '') == $b['id']) ? 'selected' : '' ?>>
                                    <?= $b['name'] ?> (<?= $b['code'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kode Ruang</label>
                            <input type="text" name="code" value="<?= old('code', $room['code'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono font-bold text-campus-orange" placeholder="R-101" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Ruangan</label>
                            <input type="text" name="name" value="<?= old('name', $room['name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-800" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lantai Ke-</label>
                            <input type="number" name="floor_number" value="<?= old('floor_number', $room['floor_number'] ?? 1) ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kapasitas (Orang)</label>
                            <input type="number" name="capacity" value="<?= old('capacity', $room['capacity'] ?? 30) ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                         <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Ruangan</label>
                            <select name="type" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600">
                                <?php 
                                $types = ['Kelas', 'Laboratorium', 'Kantor', 'Perpustakaan', 'Aula', 'Gudang', 'Lainnya'];
                                foreach($types as $t) echo "<option value='$t' ".((old('type', $room['type'] ?? '') == $t) ? 'selected' : '').">$t</option>";
                                ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Fasilitas (Opsional)</label>
                            <textarea name="facilities" rows="2" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm text-slate-600" placeholder="AC, Proyektor, Papan Tulis..."><?= old('facilities', $room['facilities'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="/asset/assets?tab=room" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-slate-900 text-white font-bold text-xs uppercase tracking-wider hover:bg-orange-600 transition shadow-xl hover:shadow-orange-500/30 flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>