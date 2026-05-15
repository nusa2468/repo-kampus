<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-5xl">
        
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Edit Identitas Institusi</h1>
                <p class="text-sm text-slate-500">Perbarui data legalitas Yayasan dan Politeknik Metalurgi Sumatra.</p>
            </div>
            <a href="<?= site_url('institution/organization') ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="<?= site_url('institution/organization/update') ?>" method="post" class="space-y-8">
            <?= csrf_field() ?>
            <input type="hidden" name="foundation_id" value="<?= $foundation['id'] ?>">
            <input type="hidden" name="university_id" value="<?= $university['id'] ?>">

            <!-- SECTION 1: PERGURUAN TINGGI -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 p-6 border-b-4 border-campus-orange flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-campus-orange text-2xl shadow-inner">
                        <i class="fas fa-university"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white uppercase tracking-tight">Profil Politeknik</h2>
                        <p class="text-xs text-slate-400">Identitas resmi perguruan tinggi di PDDIKTI.</p>
                    </div>
                </div>
                
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Kode PT</label>
                        <input type="text" name="univ_code" value="<?= old('univ_code', $university['code']) ?>" placeholder="Contoh: 055001" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange font-mono outline-none transition" required>
                    </div>
                    
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Bentuk PT</label>
                        <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange bg-white outline-none transition">
                            <?php 
                            $types = ['Politeknik', 'Universitas', 'Institut', 'Sekolah Tinggi', 'Akademi'];
                            foreach($types as $t) {
                                $selected = (old('type', $university['type']) == $t) ? 'selected' : '';
                                echo "<option value='$t' $selected>$t</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Nama Lengkap Institusi</label>
                        <input type="text" name="univ_name" value="<?= old('univ_name', $university['name']) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-campus-orange/20 focus:border-campus-orange font-bold text-lg outline-none transition" required>
                    </div>

                    <!-- Legalitas Pendirian -->
                    <div class="col-span-2 mt-4 pt-6 border-t border-slate-100">
                        <h3 class="text-[10px] font-black text-campus-orange uppercase mb-4 tracking-[0.2em] flex items-center gap-2">
                            <i class="fas fa-certificate"></i> Legalitas Pendirian
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nomor SK Pendirian</label>
                                <input type="text" name="establishment_sk_number" value="<?= old('establishment_sk_number', $university['establishment_sk_number']) ?>" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm outline-none focus:border-campus-orange transition">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal SK Berdiri</label>
                                <input type="date" name="establishment_date" value="<?= old('establishment_date', $university['establishment_date']) ?>" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm outline-none focus:border-campus-orange transition">
                            </div>
                        </div>
                    </div>

                    <!-- Akreditasi -->
                    <div class="col-span-2 mt-2 pt-6 border-t border-slate-100">
                        <h3 class="text-[10px] font-black text-campus-green uppercase mb-4 tracking-[0.2em] flex items-center gap-2">
                            <i class="fas fa-award"></i> Akreditasi Institusi
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="lg:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Peringkat</label>
                                <select name="accreditation" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white outline-none focus:border-campus-green transition">
                                    <?php 
                                    $accs = ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C', 'Belum Terakreditasi'];
                                    foreach($accs as $a) {
                                        $selected = (old('accreditation', $university['accreditation']) == $a) ? 'selected' : '';
                                        echo "<option value='$a' $selected>$a</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="lg:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nomor SK Akred</label>
                                <input type="text" name="accreditation_sk_number" value="<?= old('accreditation_sk_number', $university['accreditation_sk_number']) ?>" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm outline-none focus:border-campus-green transition">
                            </div>
                            <div class="lg:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tanggal SK</label>
                                <input type="date" name="accreditation_date" value="<?= old('accreditation_date', $university['accreditation_date']) ?>" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm outline-none focus:border-campus-green transition">
                            </div>
                            <div class="lg:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Daluwarsa</label>
                                <input type="date" name="accreditation_expiry_date" value="<?= old('accreditation_expiry_date', $university['accreditation_expiry_date']) ?>" class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm outline-none focus:border-campus-green transition">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: YAYASAN -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
                <div class="bg-slate-800 p-6 border-b-4 border-slate-600 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-slate-300 text-2xl shadow-inner">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white uppercase tracking-tight">Badan Penyelenggara</h2>
                        <p class="text-xs text-slate-400">Data legalitas Yayasan pengelola kampus.</p>
                    </div>
                </div>

                <div class="p-8 grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Nama Yayasan</label>
                        <input type="text" name="foundation_name" value="<?= old('foundation_name', $foundation['name']) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-slate-500 font-bold outline-none transition" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Nomor SK Kemenkumham</label>
                            <input type="text" name="foundation_sk" value="<?= old('foundation_sk', $foundation['sk_number']) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-slate-500 font-mono outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2 tracking-widest">Alamat Lengkap Kantor</label>
                            <input type="text" name="address" value="<?= old('address', $foundation['address']) ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-slate-500 outline-none transition">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row justify-end gap-4 pb-20">
                <a href="<?= site_url('institution/organization') ?>" class="px-8 py-4 rounded-2xl font-bold text-slate-500 bg-white border border-slate-200 hover:bg-slate-50 transition text-center shadow-sm">Batal</a>
                <button type="submit" class="px-12 py-4 rounded-2xl font-bold text-white bg-campus-dark hover:bg-emerald-600 transition shadow-xl hover:shadow-emerald-500/30 flex items-center justify-center gap-3 group">
                    <i class="fas fa-save group-hover:scale-110 transition"></i> Simpan Seluruh Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>