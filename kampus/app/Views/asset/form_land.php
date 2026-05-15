<?= $this->extend('layout/main_layout'); ?>
<?php
// Logika Deteksi Mode (Tambah vs Edit)
$isEdit = !empty($land['id']);
$formAction = $isEdit ? '/asset/assets/update_land/' . $land['id'] : '/asset/assets/create_land';
$pageTitle = $isEdit ? 'Edit Data Tanah' : 'Input Data Tanah';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION (Solid Vision 2035) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <!-- Abstract Graphics -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/asset/assets?tab=land" class="hover:text-white transition">Aset</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                    Inventarisasi Lahan
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Manajemen aset tidak bergerak (tanah/lahan) milik institusi untuk keperluan akademik dan operasional.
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
                    
                    <!-- SECTION 1: IDENTITAS -->
                    <div class="border-b border-slate-100 pb-6">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-campus-orange"></i> Identitas Lahan
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Lahan / Kampus</label>
                                <input type="text" name="name" value="<?= old('name', $land['name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-700 focus:border-campus-orange focus:ring-0 transition" placeholder="Contoh: Kampus Pusat (Gedung A)" required>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lokasi / Alamat Lengkap</label>
                                <textarea name="location" rows="3" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm text-slate-600 focus:border-campus-orange focus:ring-0 transition" placeholder="Jl. ..."><?= old('location', $land['location'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: SPESIFIKASI & LEGALITAS -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-file-contract text-campus-green"></i> Spesifikasi & Legalitas
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Luas Area (m²)</label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="surface_area" value="<?= old('surface_area', $land['surface_area'] ?? '') ?>" class="w-full pl-5 pr-12 py-3 rounded-xl border border-slate-200 font-mono font-bold text-slate-700 focus:border-campus-green focus:ring-0 transition" required>
                                    <span class="absolute right-4 top-3.5 text-xs font-bold text-slate-400">m²</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Kepemilikan</label>
                                <select name="ownership_status" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600 focus:border-campus-green focus:ring-0 transition cursor-pointer">
                                    <?php 
                                    $statuses = ['Milik Sendiri', 'Sewa', 'Pinjam Pakai', 'Kerjasama'];
                                    foreach($statuses as $s) echo "<option value='$s' ".((old('ownership_status', $land['ownership_status'] ?? '') == $s) ? 'selected' : '').">$s</option>";
                                    ?>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nomor Sertifikat / Bukti Hak</label>
                                <input type="text" name="certificate_no" value="<?= old('certificate_no', $land['certificate_no'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono text-xs text-slate-600 focus:border-blue-500 focus:ring-0 transition" placeholder="SHM No...">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal Perolehan</label>
                                <input type="date" name="acquisition_date" value="<?= old('acquisition_date', $land['acquisition_date'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-blue-500 focus:ring-0 transition">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="pt-8 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="/asset/assets?tab=land" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition">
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