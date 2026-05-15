<?= $this->extend('layout/main_layout'); ?>
<?php
$isEdit = !empty($building['id']);
$formAction = $isEdit ? '/asset/assets/update_building/' . $building['id'] : '/asset/assets/create_building';
$pageTitle = $isEdit ? 'Edit Data Gedung' : 'Input Data Gedung';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/asset/assets?tab=building" class="hover:text-white transition">Aset Gedung</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-green animate-pulse"></span>
                    Infrastruktur Bangunan
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Manajemen aset bangunan fisik untuk kegiatan akademik, administrasi, dan penunjang lainnya.
                </p>
            </div>
        </div>
    </div>

    <!-- MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="max-w-3xl mx-auto bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" class="p-8 md:p-12 space-y-8">
                <?= csrf_field() ?>

                <div class="space-y-6">
                    
                    <!-- IDENTITAS GEDUNG -->
                    <div class="border-b border-slate-100 pb-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-building text-campus-orange"></i> Identitas Bangunan
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lokasi Tanah</label>
                                <select name="land_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-green focus:ring-0 transition cursor-pointer">
                                    <?php foreach($lands as $l): ?>
                                        <option value="<?= $l['id'] ?>" <?= (old('land_id', $building['land_id'] ?? '') == $l['id']) ? 'selected' : '' ?>>
                                            <?= $l['name'] ?> (<?= $l['ownership_status'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kode Gedung</label>
                                    <input type="text" name="code" value="<?= old('code', $building['code'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono font-bold text-campus-orange focus:border-campus-green focus:ring-0 transition" placeholder="G-A" required>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Gedung</label>
                                    <input type="text" name="name" value="<?= old('name', $building['name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-800 focus:border-campus-green focus:ring-0 transition" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SPESIFIKASI TEKNIS -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-ruler-combined text-campus-green"></i> Spesifikasi Teknis
                        </h3>

                        <div class="grid grid-cols-2 gap-6 mb-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jumlah Lantai</label>
                                <input type="number" name="floor_count" value="<?= old('floor_count', $building['floor_count'] ?? 1) ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Luas Bangunan (m²)</label>
                                <input type="number" step="0.01" name="building_area" value="<?= old('building_area', $building['building_area'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kondisi Bangunan</label>
                                <select name="condition" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600">
                                    <?php 
                                    $conds = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
                                    foreach($conds as $c) echo "<option value='$c' ".((old('condition', $building['condition'] ?? '') == $c) ? 'selected' : '').">$c</option>";
                                    ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tahun Dibangun</label>
                                <input type="number" name="construction_year" value="<?= old('construction_year', $building['construction_year'] ?? date('Y')) ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Kepemilikan</label>
                            <select name="ownership_status" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600">
                                <?php 
                                $statuses = ['Milik Sendiri', 'Sewa', 'Pinjam Pakai'];
                                foreach($statuses as $s) echo "<option value='$s' ".((old('ownership_status', $building['ownership_status'] ?? '') == $s) ? 'selected' : '').">$s</option>";
                                ?>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="pt-8 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="/asset/assets?tab=building" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-slate-900 text-white font-bold text-xs uppercase tracking-wider hover:bg-emerald-600 transition shadow-xl hover:shadow-emerald-500/30 flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>