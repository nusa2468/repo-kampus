<?= $this->extend('layout/main_layout'); ?>

<?php 
    $isEdit = isset($emp['id']); 
    $formAction = $isEdit ? '/employee/staff/update/' . $emp['id'] : '/employee/staff/create';
    // Data default untuk Alpine.js
    $defaultType = old('type', $emp['type'] ?? 'Dosen');
?>

<?= $this->section('content'); ?>
<!-- Load Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

<div class="bg-slate-50 min-h-screen pb-24" x-data="{ empType: '<?= $defaultType ?>' }">
    
    <!-- 1. Header -->
    <div class="bg-slate-900 pt-10 pb-28 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="<?= base_url('employee/staff') ?>" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-campus-orange transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-black text-white"><?= $isEdit ? 'Edit Pegawai' : 'Tambah Pegawai' ?></h1>
                    <p class="text-slate-400 text-sm">Data PDDikti & Profil Profesional</p>
                </div>
            </div>
            
            <!-- Type Selector Toggle (Dosen / Tendik) -->
            <div class="flex bg-white/10 p-1 rounded-xl backdrop-blur-md border border-white/10">
                <button @click="empType = 'Dosen'" type="button" 
                        :class="empType === 'Dosen' ? 'bg-campus-orange text-white shadow-lg' : 'text-slate-400 hover:text-white'"
                        class="px-6 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-300">
                    Dosen
                </button>
                <button @click="empType = 'Tendik'" type="button" 
                        :class="empType === 'Tendik' ? 'bg-blue-500 text-white shadow-lg' : 'text-slate-400 hover:text-white'"
                        class="px-6 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-300">
                    Tendik
                </button>
            </div>
        </div>
    </div>

    <!-- 2. Form Content -->
    <div class="container mx-auto px-6 -mt-16 relative z-20 max-w-4xl">
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-2 animate-bounce">
                <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>
            
            <!-- Hidden input agar empType yang dipilih di tombol tab ikut terkirim -->
            <input type="hidden" name="type" :value="empType">

            <!-- SECTION A: AKUN LOGIN (KUNCI DIBUKA BEBAS) -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="px-8 py-4 bg-blue-50/50 border-b border-blue-100 flex items-center gap-3">
                    <i class="fas fa-lock text-blue-500"></i>
                    <h3 class="font-bold text-blue-800 text-xs uppercase tracking-widest">Akun Login Sistem</h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Username (Email)</label>
                        <!-- KUNCI DIBUKA: Tidak ada atribut disabled/readonly agar HRD bisa membuatkan akun untuk pegawai lama -->
                        <input type="text" name="username" value="<?= old('username', $user['username'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 bg-slate-50 focus:bg-white transition" placeholder="Minimal 5 karakter (Opsional)">
                        <p class="text-[10px] text-slate-400 mt-1 italic">Isi kolom ini jika ingin membuatkan/mengubah akun login pegawai.</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 bg-slate-50 focus:bg-white transition" placeholder="<?= $isEdit && $user ? 'Isi HANYA jika ingin mengubah password' : 'Minimal 6 karakter' ?>">
                    </div>
                </div>
            </div>

            <!-- SECTION B: IDENTITAS DIRI -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="px-8 py-4 bg-slate-50 border-b border-slate-100">
                    <h3 class="font-bold text-slate-700 text-xs uppercase tracking-widest">1. Identitas Diri (Sesuai KTP)</h3>
                </div>
                <div class="p-8">
                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Upload Foto -->
                        <div class="w-full md:w-1/4 flex flex-col items-center">
                            <div class="w-32 h-32 rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden relative group cursor-pointer mb-3">
                                <?php if($isEdit && $emp['photo']): ?>
                                    <img src="<?= base_url('uploads/photos/'.$emp['photo']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fas fa-camera text-3xl text-slate-300"></i>
                                <?php endif; ?>
                                <!-- Overlay Ganti Foto -->
                                <div class="absolute inset-0 bg-black/50 hidden group-hover:flex items-center justify-center text-white text-xs font-bold transition-all">
                                    Upload Foto
                                </div>
                                <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            </div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Format: JPG/PNG (Max 2MB)</span>
                        </div>

                        <!-- Data Diri -->
                        <div class="w-full md:w-3/4 space-y-5">
                            <div class="flex gap-4">
                                <div class="w-24">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Gelar Dpn</label>
                                    <input type="text" name="name_prefix" value="<?= old('name_prefix', $emp['name_prefix'] ?? '') ?>" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="Dr.">
                                </div>
                                <div class="flex-grow">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" value="<?= old('name', $emp['name'] ?? '') ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-800 focus:border-campus-orange" placeholder="Nama Sesuai KTP">
                                </div>
                                <div class="w-32">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Gelar Blk</label>
                                    <input type="text" name="name_suffix" value="<?= old('name_suffix', $emp['name_suffix'] ?? '') ?>" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="S.E., M.M.">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">NIK (KTP)</label>
                                    <input type="text" name="nik" value="<?= old('nik', $emp['nik'] ?? '') ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono font-bold focus:border-campus-orange" maxlength="16" placeholder="16 Digit NIK">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Jenis Kelamin</label>
                                    <select name="gender" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 bg-white focus:border-campus-orange">
                                        <option value="L" <?= old('gender', $emp['gender'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-Laki</option>
                                        <option value="P" <?= old('gender', $emp['gender'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="<?= old('birth_place', $emp['birth_place'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" value="<?= old('birth_date', $emp['birth_date'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Email Kampus</label>
                                    <input type="email" name="email_campus" value="<?= old('email_campus', $emp['email_campus'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="email@stietn.ac.id">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">No. HP (WhatsApp)</label>
                                    <input type="text" name="phone_number" value="<?= old('phone_number', $emp['phone_number'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:border-campus-orange" placeholder="0812...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION C: KARIR & JABATAN -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="px-8 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700 text-xs uppercase tracking-widest">2. Karir & Jabatan</h3>
                    <span class="px-3 py-1 rounded bg-slate-200 text-[10px] font-bold uppercase" x-text="empType"></span>
                </div>
                <div class="p-8 space-y-5">
                    
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Status Aktif</label>
                            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold bg-white focus:border-campus-orange">
                                <option value="Aktif" <?= old('status', $emp['status'] ?? '') == 'Aktif' ? 'selected' : '' ?>>Aktif Bekerja</option>
                                <option value="Cuti" <?= old('status', $emp['status'] ?? '') == 'Cuti' ? 'selected' : '' ?>>Cuti / Tugas Belajar</option>
                                <option value="Resign" <?= old('status', $emp['status'] ?? '') == 'Resign' ? 'selected' : '' ?>>Berhenti / Resign</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Ikatan Kerja</label>
                            <select name="employment_status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold bg-white focus:border-campus-orange">
                                <option value="Dosen Tetap Yayasan" <?= old('employment_status', $emp['employment_status'] ?? '') == 'Dosen Tetap Yayasan' ? 'selected' : '' ?>>Pegawai Tetap Yayasan</option>
                                <option value="Dosen Tidak Tetap" <?= old('employment_status', $emp['employment_status'] ?? '') == 'Dosen Tidak Tetap' ? 'selected' : '' ?>>Pegawai Tidak Tetap / Honorer</option>
                                <option value="DPK" <?= old('employment_status', $emp['employment_status'] ?? '') == 'DPK' ? 'selected' : '' ?>>Dosen DPK (PNS Dipekerjakan)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Khusus DOSEN -->
                    <div x-show="empType === 'Dosen'" class="space-y-5 p-5 bg-orange-50 border border-orange-100 rounded-2xl animate-fade-in">
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[10px] font-bold text-orange-700 uppercase tracking-widest mb-2">NIDN / NIDK</label>
                                <input type="text" name="nidn" value="<?= old('nidn', $emp['nidn'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 text-sm font-mono font-bold focus:ring-orange-500 focus:border-orange-500" placeholder="Nomor Induk Dosen">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-orange-700 uppercase tracking-widest mb-2">Homebase Prodi</label>
                                <select name="homebase_id" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 text-sm bg-white focus:ring-orange-500 focus:border-orange-500">
                                    <option value="">-- Pilih Homebase --</option>
                                    <?php foreach($prodis as $p): ?>
                                        <option value="<?= $p['id'] ?>" <?= old('homebase_id', $emp['homebase_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-[10px] font-bold text-orange-700 uppercase tracking-widest mb-2">Jabatan Fungsional</label>
                                <select name="functional_position" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 text-sm bg-white focus:ring-orange-500 focus:border-orange-500">
                                    <?php $func = old('functional_position', $emp['functional_position'] ?? 'Tenaga Pengajar'); ?>
                                    <option value="Tenaga Pengajar" <?= $func=='Tenaga Pengajar'?'selected':'' ?>>Tenaga Pengajar (Belum Jafung)</option>
                                    <option value="Asisten Ahli" <?= $func=='Asisten Ahli'?'selected':'' ?>>Asisten Ahli</option>
                                    <option value="Lektor" <?= $func=='Lektor'?'selected':'' ?>>Lektor</option>
                                    <option value="Lektor Kepala" <?= $func=='Lektor Kepala'?'selected':'' ?>>Lektor Kepala</option>
                                    <option value="Guru Besar" <?= $func=='Guru Besar'?'selected':'' ?>>Guru Besar</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-orange-700 uppercase tracking-widest mb-2">Golongan Kepangkatan</label>
                                <select name="rank_group" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 text-sm bg-white focus:ring-orange-500 focus:border-orange-500">
                                    <?php $rank = old('rank_group', $emp['rank_group'] ?? ''); ?>
                                    <option value="">-- Kosongkan Jika Belum --</option>
                                    <option value="Penata Muda (III/a)" <?= $rank=='Penata Muda (III/a)'?'selected':'' ?>>III/a - Penata Muda</option>
                                    <option value="Penata Muda Tk. I (III/b)" <?= $rank=='Penata Muda Tk. I (III/b)'?'selected':'' ?>>III/b - Penata Muda Tk. I</option>
                                    <option value="Penata (III/c)" <?= $rank=='Penata (III/c)'?'selected':'' ?>>III/c - Penata</option>
                                    <option value="Penata Tk. I (III/d)" <?= $rank=='Penata Tk. I (III/d)'?'selected':'' ?>>III/d - Penata Tk. I</option>
                                    <option value="Pembina (IV/a)" <?= $rank=='Pembina (IV/a)'?'selected':'' ?>>IV/a - Pembina</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-orange-700 uppercase tracking-widest mb-2">Tugas Tambahan (Struktural)</label>
                            <input type="text" name="structural_position" value="<?= old('structural_position', $emp['structural_position'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-orange-200 text-sm focus:ring-orange-500 focus:border-orange-500" placeholder="Contoh: Ketua LPPM, Kaprodi, dll (Kosongkan jika tidak ada)">
                        </div>
                    </div>

                    <!-- Khusus TENDIK -->
                    <div x-show="empType === 'Tendik'" class="space-y-5 p-5 bg-blue-50 border border-blue-100 rounded-2xl animate-fade-in" style="display: none;">
                        <div>
                            <label class="block text-[10px] font-bold text-blue-700 uppercase tracking-widest mb-2">Posisi / Bagian Pekerjaan</label>
                            <input type="text" name="job_position" value="<?= old('job_position', $emp['job_position'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-blue-200 text-sm font-bold focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Staff Keuangan, Laboran, dll">
                        </div>
                    </div>

                </div>
            </div>

            <!-- SECTION D: PENDIDIKAN TERAKHIR -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden mb-10">
                <div class="px-8 py-4 bg-slate-50 border-b border-slate-100">
                    <h3 class="font-bold text-slate-700 text-xs uppercase tracking-widest">3. Latar Belakang Pendidikan</h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Pendidikan Terakhir</label>
                        <select name="last_degree" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-campus-orange">
                            <?php $deg = old('last_degree', $emp['last_degree'] ?? ''); ?>
                            <option value="">-- Pilih --</option>
                            <option value="SMA/SMK" <?= $deg=='SMA/SMK'?'selected':'' ?>>SMA / SMK</option>
                            <option value="D3" <?= $deg=='D3'?'selected':'' ?>>Diploma 3 (D3)</option>
                            <option value="D4" <?= $deg=='D4'?'selected':'' ?>>Diploma 4 (D4)</option>
                            <option value="S1" <?= $deg=='S1'?'selected':'' ?>>Strata 1 (S1)</option>
                            <option value="S2" <?= $deg=='S2'?'selected':'' ?>>Strata 2 (S2 / Magister)</option>
                            <option value="S3" <?= $deg=='S3'?'selected':'' ?>>Strata 3 (S3 / Doktor)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Tahun Lulus</label>
                        <input type="number" name="last_grad_year" value="<?= old('last_grad_year', $emp['last_grad_year'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="YYYY">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Asal Perguruan Tinggi</label>
                        <input type="text" name="last_institution" value="<?= old('last_institution', $emp['last_institution'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="Contoh: Universitas Indonesia">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Bidang Keahlian (Kepakaran)</label>
                        <input type="text" name="expertise" value="<?= old('expertise', $emp['expertise'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange" placeholder="Contoh: Manajemen Keuangan, Akuntansi Syariah, dll">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col md:flex-row justify-end gap-4 pb-20">
                <a href="<?= base_url('employee/staff') ?>" class="px-8 py-4 bg-white border-2 border-slate-200 text-slate-500 rounded-xl font-bold text-sm hover:bg-slate-50 transition text-center">
                    Batal
                </a>
                <button type="submit" class="px-10 py-4 bg-slate-900 text-white rounded-xl font-bold text-sm uppercase tracking-widest shadow-xl hover:shadow-orange-500/20 hover:bg-campus-orange transition transform hover:-translate-y-1 flex justify-center items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Data Pegawai
                </button>
            </div>
            
        </form>
    </div>
</div>

<style>
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
</style>
<?= $this->endSection(); ?>