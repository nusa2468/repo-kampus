<?= $this->extend('layout/main_layout'); ?>
<?php
$isEdit = !empty($item['id']);
$formAction = $isEdit ? '/asset/assets/update_item/' . $item['id'] : '/asset/assets/create_item';
$pageTitle = $isEdit ? 'Edit Inventaris' : 'Input Inventaris Baru';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-blue-500 shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-cyan-400/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/asset/assets?tab=item" class="hover:text-white transition">Inventaris</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-blue-400"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                    Barang & Peralatan
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Pencatatan aset bergerak (peralatan kantor, elektronik, mebel) beserta kondisi dan lokasinya.
                </p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="max-w-3xl mx-auto bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" class="p-8 md:p-12 space-y-8">
                <?= csrf_field() ?>

                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kode Barang</label>
                            <input type="text" name="code" value="<?= old('code', $item['code'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono font-bold text-blue-600 focus:border-blue-500" placeholder="PC-001" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Barang</label>
                            <input type="text" name="name" value="<?= old('name', $item['name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-800 focus:border-blue-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kategori</label>
                            <input type="text" name="category" value="<?= old('category', $item['category'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm" placeholder="Elektronik">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Merk / Brand</label>
                            <input type="text" name="brand" value="<?= old('brand', $item['brand'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lokasi Penempatan</label>
                        <select name="room_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700">
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach($rooms as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= (old('room_id', $item['room_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                                    <?= $r['code'] ?> - <?= $r['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kondisi</label>
                            <select name="condition" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600">
                                <?php 
                                $conds = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'];
                                foreach($conds as $c) echo "<option value='$c' ".((old('condition', $item['condition'] ?? '') == $c) ? 'selected' : '').">$c</option>";
                                ?>
                            </select>
                        </div>
                         <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Harga Perolehan</label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-xs font-bold text-slate-400">Rp</span>
                                <input type="number" name="price" value="<?= old('price', $item['price'] ?? 0) ?>" class="w-full pl-10 pr-5 py-3 rounded-xl border border-slate-200 font-mono font-bold text-slate-700">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="/asset/assets?tab=item" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-slate-900 text-white font-bold text-xs uppercase tracking-wider hover:bg-blue-600 transition shadow-xl hover:shadow-blue-500/30 flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>