<?= $this->extend('layout/main_layout') ?>

<?= $this->section('title') ?>
    <?= esc($title) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    /**
     * Manajemen Siswa - Form Entry (Solid Design & Unit Scoped)
     * Robust Handling untuk Array vs Object (stdClass)
     */
    
    // 1. HELPER LOKAL: Normalisasi Data ke Array (Safety First)
    // Mencegah error "Undefined property: stdClass::$id" dengan memaksa konversi ke array
    $normalize = function($data) {
        if (is_object($data)) return (array) $data;
        if (is_array($data)) return $data;
        return [];
    };

    // 2. Inisialisasi Data Utama
    $siswa = $normalize($siswa ?? []);
    $siswa_relasi = $normalize($siswa_relasi ?? []);
    
    // 3. Cek Mode Edit dengan aman
    // Menggunakan array access ['id'] karena sudah dinormalisasi
    $id_siswa = $siswa['id'] ?? $siswa['id_siswa'] ?? $siswa['nisn'] ?? null; 
    $is_edit = !empty($id_siswa);
    
    $url = $is_edit ? base_url('app/masterdata/siswa/update/' . $id_siswa) : base_url('app/masterdata/siswa/create');
    
    // 4. Inisialisasi Sub-Data
    $demografi = $normalize($siswa_relasi['demografi'] ?? $siswa['demografi'] ?? []);
    $keluarga_raw = $siswa_relasi['keluarga'] ?? $siswa['keluarga'] ?? [];
    
    // Handle jika keluarga_raw masih object atau array of objects
    $keluarga_list = [];
    if (!empty($keluarga_raw)) {
        foreach ((array)$keluarga_raw as $k => $v) {
            $keluarga_list[$k] = $normalize($v);
        }
    }
    
    $find_keluarga = function($hubungan) use ($keluarga_list) {
        foreach ($keluarga_list as $item) {
            // $item sudah pasti array karena loop di atas
            if (isset($item['hubungan']) && strtolower($item['hubungan']) == strtolower($hubungan)) {
                return $item;
            }
        }
        return [];
    };

    $ayah = $find_keluarga('ayah');
    $ibu  = $find_keluarga('ibu');
    $wali = $find_keluarga('wali');
?>

<div class="container mx-auto px-4 py-6 mb-20 animate-fade-in">

    <!-- Solid Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-md">
                <i class="fas <?= $is_edit ? 'fa-user-edit' : 'fa-user-plus' ?> text-xl"></i>
            </div>
            <div>
                <nav class="flex text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">
                    <ol class="inline-flex items-center space-x-2">
                        <li><a href="<?= base_url('app/masterdata/siswa') ?>" class="hover:text-blue-600">Database Siswa</a></li>
                        <li><i class="fas fa-chevron-right text-[8px] opacity-50"></i></li>
                        <li class="text-slate-600"><?= $is_edit ? 'Sunting Profil' : 'Registrasi Baru' ?></li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight"><?= esc($title) ?></h1>
            </div>
        </div>
        <a href="<?= base_url('app/masterdata/siswa') ?>" 
           class="inline-flex items-center px-5 py-2.5 bg-slate-100 text-slate-600 text-xs font-black rounded-xl hover:bg-slate-200 transition-colors uppercase tracking-widest">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <!-- Error Alert: Solid Red -->
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="mb-6 rounded-2xl bg-rose-600 text-white p-5 shadow-lg shadow-rose-200">
            <div class="flex items-start gap-4">
                <i class="fas fa-exclamation-circle text-2xl"></i>
                <div>
                    <h4 class="font-black text-sm uppercase tracking-wider mb-2">Terdapat Kesalahan Input:</h4>
                    <ul class="list-disc list-inside text-xs space-y-1 opacity-90 font-medium">
                        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif ?>

    <form action="<?= $url ?>" method="post">
        <?= csrf_field() ?>
        <?php if ($is_edit) : ?>
            <input type="hidden" name="id" value="<?= esc($id_siswa) ?>">
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- LEFT COLUMN: Identity & Demography -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- SECTION: IDENTITAS -->
                <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-id-card-clip text-blue-400"></i>
                            <h3 class="text-xs font-black uppercase tracking-widest">I. Identitas Pokok & Unit</h3>
                        </div>
                        <?php if($is_edit): ?>
                            <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded font-mono">ID: <?= esc($id_siswa) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="p-8 space-y-6">
                        <!-- Nama Lengkap -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap Sesuai Akta <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap', $siswa['nama_lengkap'] ?? '') ?>" 
                                   class="w-full px-5 py-3.5 text-base font-bold bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                                   placeholder="Contoh: Muhammad Akhdan" required>
                        </div>

                        <!-- NIK -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">NIK (Nomor Induk Kependudukan) <span class="text-rose-500">*</span></label>
                            <input type="text" name="nik" value="<?= old('nik', $siswa['nik'] ?? '') ?>" maxlength="16" 
                                   class="w-full px-5 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                                   placeholder="16 Digit NIK Sesuai KK" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NISN -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">NISN (Nasional) <span class="text-rose-500">*</span></label>
                                <input type="text" name="nisn" value="<?= old('nisn', $siswa['nisn'] ?? '') ?>" maxlength="10" 
                                       class="w-full px-5 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                                       placeholder="10 Digit NISN" required>
                            </div>
                            <!-- NIS -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">NIS (Lokal Sekolah) <span class="text-rose-500">*</span></label>
                                <input type="text" name="nis" value="<?= old('nis', $siswa['nis'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                                       placeholder="NIS Lokal" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Unit / Jenjang -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-blue-600 uppercase tracking-widest">Penempatan Unit <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="<?= $is_edit ? 'kode_jenjang_display' : 'kode_jenjang' ?>" 
                                            required 
                                            <?= $is_edit ? 'disabled' : '' ?>
                                            class="w-full pl-5 pr-10 py-3 text-sm font-black bg-blue-50 border border-blue-200 rounded-2xl appearance-none cursor-pointer focus:ring-4 focus:ring-blue-500/10 outline-none <?= $is_edit ? 'bg-slate-100 border-slate-300 text-slate-500 cursor-not-allowed opacity-75' : '' ?>">
                                        <option value="">-- PILIH UNIT --</option>
                                        <?php if (!empty($jenjang_list) && is_iterable($jenjang_list)) : ?>
                                            <?php foreach ($jenjang_list as $j) : 
                                                // FIX: Normalize object to array untuk loop Jenjang
                                                $j = is_object($j) ? (array)$j : $j;
                                                $kode = $j['kode_jenjang'] ?? '';
                                                
                                                $valToCheck = old('kode_jenjang', $siswa['kode_jenjang'] ?? '');
                                                $selected = ($valToCheck == $kode) ? 'selected' : ''; 
                                            ?>
                                                <option value="<?= $kode ?>" <?= $selected ?>>UNIT <?= strtoupper($kode) ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    
                                    <?php if ($is_edit) : ?>
                                        <input type="hidden" name="kode_jenjang" value="<?= esc(old('kode_jenjang', $siswa['kode_jenjang'] ?? '')) ?>">
                                        <i class="fas fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                    <?php else: ?>
                                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-blue-500 pointer-events-none"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if ($is_edit) : ?>
                                    <p class="text-[9px] font-bold text-slate-400 mt-1 italic"><i class="fas fa-info-circle mr-1"></i> Unit tidak dapat diubah setelah terdaftar.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Gender -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select name="jenis_kelamin" required
                                            class="w-full pl-5 pr-10 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl appearance-none cursor-pointer outline-none">
                                        <?php $jk = old('jenis_kelamin', $siswa['jenis_kelamin'] ?? ''); ?>
                                        <option value="L" <?= ($jk == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="P" <?= ($jk == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                </div>
                            </div>
                            <!-- Angkatan -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Angkatan Masuk</label>
                                <input type="number" name="angkatan" value="<?= old('angkatan', $siswa['angkatan'] ?? date('Y')) ?>" required
                                       class="w-full px-5 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Jurusan -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Program / Jurusan</label>
                                <div class="relative">
                                    <select name="id_jurusan"
                                            class="w-full pl-5 pr-10 py-3 text-sm font-black bg-slate-50 border border-slate-200 rounded-2xl appearance-none cursor-pointer outline-none">
                                        <option value="">-- TANPA JURUSAN --</option>
                                        <?php if (!empty($jurusan_list) && is_iterable($jurusan_list)) : ?>
                                            <?php foreach ($jurusan_list as $jur) : 
                                                // FIX ROBUST: Mencegah 'Undefined property: stdClass::$id'
                                                // 1. Konversi Object -> Array
                                                $jur = is_object($jur) ? (array)$jur : $jur;
                                                
                                                // 2. Deteksi Primary Key (id, kode_jurusan, atau id_jurusan)
                                                // Jika kolom 'id' tidak ada, gunakan 'kode_jurusan'
                                                $jur_id = $jur['id'] ?? ($jur['kode_jurusan'] ?? ($jur['id_jurusan'] ?? ''));
                                                $jur_nama = $jur['nama_jurusan'] ?? '';
                                                
                                                // Skip jika ID tidak ditemukan (data corrupt)
                                                if (empty($jur_id)) continue;
                                            ?>
                                                <option value="<?= esc($jur_id) ?>" <?= (old('id_jurusan', $siswa['id_jurusan'] ?? '') == $jur_id) ? 'selected' : '' ?>><?= esc($jur_nama) ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                </div>
                            </div>
                            <!-- Status -->
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-emerald-600 uppercase tracking-widest">Status Akademik</label>
                                <div class="relative">
                                    <select name="status" required
                                            class="w-full pl-5 pr-10 py-3 text-sm font-black bg-emerald-600 text-white rounded-2xl appearance-none cursor-pointer shadow-lg shadow-emerald-500/20 outline-none border-none">
                                        <?php $current_status = old('status', $siswa['status'] ?? 'aktif'); ?>
                                        <?php foreach (['aktif', 'terdaftar', 'lulus', 'pindah', 'mutasi', 'dikeluarkan'] as $st) : ?>
                                            <option value="<?= $st ?>" <?= ($current_status == $st) ? 'selected' : '' ?> class="text-slate-900"><?= strtoupper($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-emerald-200 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION: DEMOGRAFI -->
                <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-100 border-b border-slate-200 flex items-center gap-3">
                        <i class="fas fa-map-location-dot text-indigo-600"></i>
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-700">II. Data Demografi & Alamat</h3>
                    </div>
                    
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Tempat Lahir</label>
                                <input type="text" name="demografi[tempat_lahir]" value="<?= old('demografi[tempat_lahir]', $demografi['tempat_lahir'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal Lahir</label>
                                <input type="date" name="demografi[tanggal_lahir]" value="<?= old('demografi[tanggal_lahir]', $demografi['tanggal_lahir'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Agama</label>
                                <select name="demografi[agama]" class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                                    <option value="">-- PILIH --</option>
                                    <?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $a) : ?>
                                        <option value="<?= $a ?>" <?= (old('demografi[agama]', $demografi['agama'] ?? '') == $a) ? 'selected' : '' ?>><?= $a ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Asal Sekolah</label>
                                <input type="text" name="demografi[asal_sekolah]" value="<?= old('demografi[asal_sekolah]', $demografi['asal_sekolah'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none" placeholder="Nama sekolah asal">
                            </div>
                        </div>

                        <!-- Sync: Detail Alamat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Kelurahan / Desa</label>
                                <input type="text" name="demografi[kelurahan]" value="<?= old('demografi[kelurahan]', $demografi['kelurahan'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none" placeholder="Nama Kelurahan">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Kecamatan</label>
                                <input type="text" name="demografi[kecamatan]" value="<?= old('demografi[kecamatan]', $demografi['kecamatan'] ?? '') ?>" 
                                       class="w-full px-5 py-3 text-sm font-bold bg-slate-50 border border-slate-200 rounded-2xl outline-none" placeholder="Nama Kecamatan">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Alamat Domisili Lengkap</label>
                            <textarea name="demografi[alamat]" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, Dusun..."
                                      class="w-full px-5 py-3 text-sm font-medium bg-slate-50 border border-slate-200 rounded-2xl outline-none"><?= old('demografi[alamat]', $demografi['alamat'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Family Data & Actions -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- SECTION: KELUARGA -->
                <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden border-t-4 border-t-slate-900">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-black uppercase tracking-widest text-slate-900">III. Relasi Keluarga</h3>
                        <i class="fas fa-users-rays text-slate-300"></i>
                    </div>
                    
                    <div class="p-6 space-y-8">
                        <!-- AYAH -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                                <label class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Data Ayah Kandung</label>
                            </div>
                            <input type="hidden" name="keluarga[ayah][id]" value="<?= $ayah['id'] ?? '' ?>">
                            <input type="hidden" name="keluarga[ayah][hubungan]" value="Ayah">
                            
                            <input type="text" name="keluarga[ayah][nama_lengkap]" value="<?= old('keluarga[ayah][nama_lengkap]', $ayah['nama_lengkap'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="Nama Ayah">
                            <input type="text" name="keluarga[ayah][pekerjaan]" value="<?= old('keluarga[ayah][pekerjaan]', $ayah['pekerjaan'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="Pekerjaan Ayah">
                            <input type="text" name="keluarga[ayah][no_telepon]" value="<?= old('keluarga[ayah][no_telepon]', $ayah['no_telepon'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="No. HP Ayah">
                        </div>

                        <!-- IBU -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-2 h-6 bg-rose-500 rounded-full"></span>
                                <label class="text-[10px] font-black text-rose-500 uppercase tracking-widest">Data Ibu Kandung</label>
                            </div>
                            <input type="hidden" name="keluarga[ibu][id]" value="<?= $ibu['id'] ?? '' ?>">
                            <input type="hidden" name="keluarga[ibu][hubungan]" value="Ibu">
                            
                            <input type="text" name="keluarga[ibu][nama_lengkap]" value="<?= old('keluarga[ibu][nama_lengkap]', $ibu['nama_lengkap'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="Nama Ibu">
                            <input type="text" name="keluarga[ibu][pekerjaan]" value="<?= old('keluarga[ibu][pekerjaan]', $ibu['pekerjaan'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="Pekerjaan Ibu">
                            <input type="text" name="keluarga[ibu][no_telepon]" value="<?= old('keluarga[ibu][no_telepon]', $ibu['no_telepon'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl" placeholder="No. HP Ibu">
                        </div>

                        <!-- WALI -->
                        <div class="p-4 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 text-center italic">Opsional: Kontak Wali / Darurat</label>
                            <input type="hidden" name="keluarga[wali][id]" value="<?= $wali['id'] ?? '' ?>">
                            <input type="hidden" name="keluarga[wali][hubungan]" value="Wali">
                            <input type="text" name="keluarga[wali][nama_lengkap]" value="<?= old('keluarga[wali][nama_lengkap]', $wali['nama_lengkap'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-white border border-slate-200 rounded-xl mb-2" placeholder="Nama Wali">
                            <input type="text" name="keluarga[wali][no_telepon]" value="<?= old('keluarga[wali][no_telepon]', $wali['no_telepon'] ?? '') ?>" 
                                   class="w-full px-4 py-2.5 text-xs font-bold bg-white border border-slate-200 rounded-xl" placeholder="No HP Wali">
                        </div>
                    </div>
                </div>

                <!-- STICKY SAVE ACTION -->
                <div class="sticky top-6">
                    <div class="bg-blue-600 rounded-[2rem] p-6 shadow-2xl shadow-blue-500/30 text-center text-white relative overflow-hidden group">
                        <i class="fas fa-shield-halved absolute -right-4 -bottom-4 text-8xl opacity-10 group-hover:scale-110 transition-transform duration-500"></i>
                        
                        <h4 class="text-lg font-black uppercase tracking-widest mb-2 relative z-10">Konfirmasi Data</h4>
                        <p class="text-[10px] text-blue-100 font-medium mb-6 leading-relaxed relative z-10 px-4">
                            Pastikan NIK, NISN, dan Unit sudah benar sebelum melakukan penyimpanan.
                        </p>
                        
                        <button type="submit" 
                                class="w-full py-4 bg-white text-blue-600 font-black rounded-2xl shadow-lg hover:bg-slate-50 transition-all hover:-translate-y-1 active:scale-95 uppercase tracking-[0.2em] text-xs relative z-10">
                            <i class="fas fa-cloud-arrow-up mr-2"></i>
                            <?= $is_edit ? 'Simpan Perubahan' : 'Daftarkan Siswa' ?>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.5s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }
    
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>

<?= $this->endSection() ?>