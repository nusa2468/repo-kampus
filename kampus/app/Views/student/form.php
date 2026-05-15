<?= $this->extend('layout/main_layout'); ?>
<?php 
$isEdit = !empty($std['id']); 
$formAction = $isEdit ? '/student/mahasiswa/update/'.$std['id'] : '/student/mahasiswa/create';
$pageTitle = $isEdit ? 'Edit Data Mahasiswa' : 'Registrasi Mahasiswa Baru';
$pageSubtitle = $isEdit ? 'Perbarui data pokok mahasiswa (PDDikti)' : 'Input data awal mahasiswa baru';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION (Solid Dark Style - Vision 2035) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-green/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Breadcrumb Navigation -->
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1">
                    <i class="fas fa-home"></i> Home
                </a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/student/mahasiswa" class="hover:text-white transition">Mahasiswa</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-4xl">
                <!-- Badge Identifier -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-green animate-pulse"></span>
                    Data PDDikti & Akademik
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm max-w-xl">
                    <?= $pageSubtitle ?>
                </p>
                <?php if($isEdit): ?>
                    <div class="mt-4 inline-block bg-campus-orange/20 border border-campus-orange/30 px-3 py-1 rounded text-campus-orange text-xs font-mono font-bold">
                        NIM: <?= $std['nim'] ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- Error Alert -->
        <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl shadow-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-bold">
                        <?= session()->getFlashdata('error') ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
                
                <div class="p-8 md:p-12 space-y-10">
                    
                    <!-- SECTION 0: AKUN LOGIN SISTEM (SSO) -->
                    <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100">
                        <h3 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-blue-100 pb-4 mb-6 flex items-center gap-2">
                            <i class="fas fa-lock"></i> Akun Login Sistem (SSO)
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Username (Email / NIM)</label>
                                <input type="text" name="username" value="<?= old('username', $user['username'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-white focus:border-blue-500 focus:ring-blue-500 transition" placeholder="Minimal 5 karakter (Opsional)">
                                <p class="text-[10px] text-slate-400 mt-1 italic">Isi kolom ini jika ingin membuatkan/mengubah akun login mahasiswa.</p>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Password</label>
                                <input type="password" name="password" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-white focus:border-blue-500 focus:ring-blue-500 transition" placeholder="<?= $isEdit && $user ? 'Isi HANYA jika ingin mengubah password' : 'Minimal 6 karakter (Default: 123456)' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 1: IDENTITAS PRIBADI -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">1</span>
                            Identitas Pribadi
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Foto Profil -->
                            <div class="flex flex-col items-center justify-center p-6 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                <div class="w-32 h-32 rounded-full overflow-hidden bg-white border-4 border-white shadow-md mb-4 relative group">
                                    <?php if(!empty($std['photo'])): ?>
                                        <img src="<?= base_url('uploads/students/' . $std['photo']) ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                                            <i class="fas fa-user text-4xl"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="absolute inset-0 bg-black/50 hidden group-hover:flex items-center justify-center text-white text-[10px] font-bold uppercase tracking-wider">Ganti Foto</div>
                                </div>
                                <input type="file" name="photo" class="text-xs text-slate-500 file:mr-2 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-campus-orange file:text-white hover:file:bg-orange-600 transition cursor-pointer">
                                <p class="text-[9px] text-slate-400 mt-2">Format: JPG/PNG, Max 2MB</p>
                            </div>

                            <!-- Data Teks -->
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">NIM (Nomor Induk Mahasiswa)</label>
                                    <input type="text" name="nim" value="<?= old('nim', $std['nim'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono font-bold text-campus-orange focus:border-campus-orange focus:ring-0 transition" placeholder="2024..." required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
                                    <input type="text" name="name" value="<?= old('name', $std['name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-bold text-slate-800 focus:border-campus-green focus:ring-0 transition" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">NIK (KTP)</label>
                                    <input type="text" name="nik" value="<?= old('nik', $std['nik'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-mono text-slate-600 focus:border-blue-500 focus:ring-0 transition" maxlength="16" required>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Kelamin</label>
                                    <select name="gender" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold focus:border-campus-orange">
                                        <option value="L" <?= (old('gender', $std['gender'] ?? '') == 'L') ? 'selected' : '' ?>>Laki-Laki</option>
                                        <option value="P" <?= (old('gender', $std['gender'] ?? '') == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Agama</label>
                                    <select name="religion" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold focus:border-campus-orange">
                                        <?php 
                                        $religions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
                                        foreach($religions as $r) echo "<option value='$r' ".((old('religion', $std['religion'] ?? '') == $r) ? 'selected' : '').">$r</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="<?= old('birth_place', $std['birth_place'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-semibold">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tgl Lahir</label>
                                    <input type="date" name="birth_date" value="<?= old('birth_date', $std['birth_date'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-semibold">
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Ibu Kandung</label>
                            <input type="text" name="mother_name" value="<?= old('mother_name', $std['mother_name'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 font-semibold text-slate-700 bg-slate-50/50" required>
                        </div>
                    </div>

                    <!-- SECTION 2: AKADEMIK -->
                    <div>
                        <h3 class="text-xs font-black text-campus-green uppercase tracking-widest border-b border-green-100 pb-4 mb-6 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-campus-green">2</span>
                            Data Akademik
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Program Studi</label>
                                <select name="prodi_id" class="w-full px-5 py-3 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-green cursor-pointer">
                                    <?php foreach($prodis as $p): ?>
                                        <option value="<?= $p['id'] ?>" <?= (old('prodi_id', $std['prodi_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                            <?= $p['level'] ?> - <?= $p['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Angkatan</label>
                                    <input type="number" name="entry_year" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold" value="<?= old('entry_year', $std['entry_year'] ?? date('Y')) ?>">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Periode Masuk</label>
                                    <input type="text" name="entry_period" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm" value="<?= old('entry_period', $std['entry_period'] ?? date('Y') . '/'. (date('Y')+1) . ' Ganjil') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Pendaftaran</label>
                                <select name="registration_type" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm">
                                    <?php 
                                    $regTypes = ['Peserta Didik Baru', 'Pindahan', 'Alih Jenjang'];
                                    foreach($regTypes as $rt) echo "<option value='$rt' ".((old('registration_type', $std['registration_type'] ?? '') == $rt) ? 'selected' : '').">$rt</option>";
                                    ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Mahasiswa</label>
                                <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white font-bold text-emerald-600 focus:border-campus-green">
                                    <?php 
                                    $statuses = ['Aktif', 'Cuti', 'Non-Aktif', 'Lulus', 'Keluar', 'Drop Out'];
                                    foreach($statuses as $s) echo "<option value='$s' ".(old('status', $std['status'] ?? 'Aktif') == $s ? 'selected' : '').">$s</option>";
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: KONTAK -->
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">3</span>
                            Kontak & Lainnya
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Email</label>
                                <input type="email" name="email" value="<?= old('email', $std['email'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">No HP / WhatsApp</label>
                                <input type="text" name="phone" value="<?= old('phone', $std['phone'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl border border-slate-200 text-sm focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- FOOTER ACTIONS -->
                <div class="p-8 bg-slate-50 border-t border-slate-200 flex justify-end gap-4">
                    <a href="/student/mahasiswa" class="px-8 py-4 rounded-xl bg-white border border-slate-300 text-slate-500 font-bold hover:bg-slate-100 transition uppercase text-xs tracking-wider">
                        Batal
                    </a>
                    <button type="submit" class="px-10 py-4 rounded-xl bg-campus-dark text-white font-bold hover:bg-emerald-600 transition shadow-xl hover:shadow-emerald-500/30 uppercase text-xs tracking-wider flex items-center gap-2 transform active:scale-95">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>