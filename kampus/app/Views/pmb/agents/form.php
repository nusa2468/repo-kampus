<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange">
        <div class="container mx-auto px-6 text-white">
            <div class="flex items-center gap-4 mb-4">
                <a href="<?= base_url('pmb/admin/agents') ?>" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-slate-900 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl md:text-3xl font-black"><?= empty($agent) ? 'Tambah Agen Baru' : 'Edit Data Agen' ?></h1>
            </div>
            <p class="text-slate-400 text-sm ml-14">Lengkapi data agen marketing atau mitra sekolah.</p>
        </div>
    </div>

    <!-- Form Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10 max-w-4xl">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
            
            <form action="<?= empty($agent) ? base_url('pmb/admin/agents/create') : base_url('pmb/admin/agents/update/'.$agent['id']) ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="p-8 md:p-10 space-y-8">
                    
                    <!-- Section 1: Identitas -->
                    <div>
                        <h3 class="text-lg font-black text-slate-800 border-b border-slate-100 pb-2 mb-6 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs">1</span>
                            Identitas Agen
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="<?= esc($agent['name'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-campus-orange focus:border-campus-orange transition bg-slate-50 focus:bg-white" required placeholder="Contoh: Budi Santoso">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Tipe Agen</label>
                                <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-campus-orange focus:border-campus-orange transition bg-slate-50 focus:bg-white">
                                    <option value="Eksternal" <?= ($agent['type'] ?? '') == 'Eksternal' ? 'selected' : '' ?>>Eksternal (Guru/Umum)</option>
                                    <option value="Internal" <?= ($agent['type'] ?? '') == 'Internal' ? 'selected' : '' ?>>Internal (Staf/Dosen)</option>
                                    <option value="Mahasiswa" <?= ($agent['type'] ?? '') == 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email</label>
                                <input type="email" name="email" value="<?= esc($agent['email'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-campus-orange focus:border-campus-orange transition bg-slate-50 focus:bg-white">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">No. HP / WhatsApp</label>
                                <input type="text" name="phone" value="<?= esc($agent['phone'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 focus:ring-2 focus:ring-campus-orange focus:border-campus-orange transition bg-slate-50 focus:bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Sistem & Keuangan -->
                    <div>
                        <h3 class="text-lg font-black text-slate-800 border-b border-slate-100 pb-2 mb-6 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs">2</span>
                            Sistem & Keuangan
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kode Agen (Unik)</label>
                                <div class="relative">
                                    <input type="text" name="code" value="<?= esc($agent['code'] ?? '') ?>" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-mono font-bold focus:ring-2 focus:ring-campus-orange transition bg-slate-50 focus:bg-white uppercase" placeholder="MKT..." required>
                                    <i class="fas fa-hashtag absolute left-4 top-4 text-slate-400"></i>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 italic">*Kode ini digunakan pendaftar saat registrasi.</p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Status Akun</label>
                                <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-campus-orange transition bg-slate-50 focus:bg-white">
                                    <option value="Active" <?= ($agent['status'] ?? '') == 'Active' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Inactive" <?= ($agent['status'] ?? '') == 'Inactive' ? 'selected' : '' ?>>Non-Aktif (Suspend)</option>
                                </select>
                            </div>

                            <div class="md:col-span-2 grid grid-cols-2 gap-6 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                                <div>
                                    <label class="block text-xs font-bold text-emerald-700 uppercase tracking-widest mb-2">Nama Bank</label>
                                    <input type="text" name="bank_name" value="<?= esc($agent['bank_name'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-emerald-200 text-slate-700 focus:ring-2 focus:ring-emerald-500 bg-white" placeholder="BCA, Mandiri, dll">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-700 uppercase tracking-widest mb-2">Nomor Rekening</label>
                                    <input type="text" name="bank_account" value="<?= esc($agent['bank_account'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg border border-emerald-200 text-slate-700 font-mono font-bold focus:ring-2 focus:ring-emerald-500 bg-white">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Action -->
                <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                    <a href="<?= base_url('pmb/admin/agents') ?>" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-100 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-campus-orange text-white rounded-xl font-bold text-sm shadow-lg hover:bg-orange-600 transition transform hover:-translate-y-1">
                        <i class="fas fa-save mr-2"></i> Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>