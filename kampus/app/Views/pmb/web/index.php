<?= $this->extend('layout/public_layout'); ?>

<?= $this->section('content'); ?>
    <!-- 1. HERO SECTION -->
    <header class="pt-16 pb-28 bg-gray-900 text-white relative overflow-hidden -mt-6">
        <!-- Abstract Glow -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-emerald-600/10 rounded-full blur-3xl -ml-20 -mb-20 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block py-1.5 px-4 rounded-full bg-gray-800 border border-gray-700 text-xs font-bold text-blue-400 mb-6 shadow-sm">
                <?php if($activePeriod): ?>
                    <span class="w-2 h-2 rounded-full bg-blue-400 inline-block mr-2 animate-pulse"></span>
                    Gelombang <?= $activePeriod['name'] ?> Sedang Dibuka!
                <?php else: ?>
                    <i class="fas fa-lock mr-1"></i> Pendaftaran Sedang Ditutup
                <?php endif; ?>
            </span>
            <h1 class="text-4xl md:text-6xl font-black mb-6 leading-tight tracking-tight">
                Bergabunglah Menjadi <br class="hidden sm:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">Pionir Industri Metalurgi</span>
            </h1>
            <p class="text-gray-400 text-base md:text-lg max-w-2xl mx-auto mb-10 leading-relaxed">
                Daftarkan diri Anda sekarang untuk menjadi bagian dari Politeknik Metalurgi Sumatra (POLMET SUMATRA). Proses seleksi mudah, transparan, dan terintegrasi secara online.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="#form-register" class="w-full sm:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold transition-all shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2">
                    <i class="fas fa-file-signature"></i> Isi Formulir Pendaftaran
                </a>
                <a href="#check-status" class="w-full sm:w-auto px-8 py-4 bg-white/10 hover:bg-white/20 text-white border border-white/10 rounded-xl font-bold transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> Cek Status Kelulusan
                </a>
            </div>
        </div>
    </header>

    <!-- 2. MAIN CONTENT (Split Form & Cek Status) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20 pb-24">
        
        <!-- HASIL CEK STATUS KELULUSAN -->
        <?php if(session()->get('search_result')): ?>
        <?php $res = session()->get('search_result'); ?>
        <div class="max-w-2xl mx-auto mb-12 bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200 animate-in slide-in-from-top-4 duration-500">
            <div class="bg-gray-900 text-white p-6 text-center border-b-4 <?= $res['status']=='Lulus' ? 'border-emerald-500' : ($res['status']=='Gagal' ? 'border-red-500' : 'border-orange-500') ?>">
                <h3 class="font-bold text-xl tracking-tight">Hasil Seleksi PMB</h3>
                <p class="text-sm text-gray-400 font-mono mt-1">No. Reg: <?= $res['registration_no'] ?></p>
            </div>
            <div class="p-8 text-center">
                <h2 class="text-2xl font-black text-gray-800 mb-4"><?= $res['name'] ?></h2>
                <div class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-black uppercase tracking-widest mb-6 border shadow-sm
                    <?= $res['status']=='Lulus' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : ($res['status']=='Gagal' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-orange-50 text-orange-600 border-orange-200') ?>">
                    <?php if($res['status']=='Lulus'): ?> <i class="fas fa-check-circle text-lg"></i>
                    <?php elseif($res['status']=='Gagal'): ?> <i class="fas fa-times-circle text-lg"></i>
                    <?php else: ?> <i class="fas fa-clock text-lg"></i> <?php endif; ?>
                    <?= $res['status'] ?>
                </div>
                <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl text-left">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Catatan Panitia:</p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        <?= $res['notes'] ?? 'Belum ada catatan khusus dari panitia PMB.' ?>
                    </p>
                </div>
            </div>
        </div>
        <script>
            // Auto scroll ke hasil pencarian
            window.onload = function() { window.scrollTo({ top: 400, behavior: 'smooth' }); }
        </script>
        <?php endif; ?>

        <!-- GRID LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            
            <!-- LEFT: Form Pendaftaran -->
            <div id="form-register" class="lg:col-span-7 xl:col-span-8 bg-white rounded-[2rem] shadow-xl p-6 sm:p-10 border border-gray-200">
                <div class="flex items-center gap-4 mb-8 border-b border-gray-100 pb-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-black border border-blue-100 shrink-0">1</div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-black text-gray-800 tracking-tight">Formulir Pendaftaran</h3>
                        <p class="text-xs text-gray-500 mt-1">Lengkapi biodata dan unggah berkas pendukung Anda.</p>
                    </div>
                </div>
                
                <?php if($activePeriod): ?>
                <form action="<?= base_url('pmb/register') ?>" method="post" class="space-y-6" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <!-- Identitas Diri -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" name="nik" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="16 digit NIK">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Nama Lengkap (Sesuai Ijazah)</label>
                            <input type="text" name="name" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="Nama Lengkap">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Email Aktif</label>
                            <input type="email" name="email" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="email@contoh.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">No. HP (WhatsApp)</label>
                            <input type="text" name="phone" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="0812...">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Asal Sekolah</label>
                            <input type="text" name="school_origin" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="SMA / SMK / MA...">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Thn Lulus</label>
                                <input type="number" name="graduation_year" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition" placeholder="202...">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Gender</label>
                                <select name="gender" class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold transition">
                                    <option value="L">Pria</option>
                                    <option value="P">Wanita</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="border-gray-100">

                    <!-- Pilihan Program Studi -->
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                        <label class="block text-xs font-bold text-gray-800 mb-4 uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-graduation-cap text-blue-500"></i> Pilihan Program Studi
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <select name="prodi1" required class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold bg-white transition">
                                    <option value="">-- Pilihan 1 (Wajib) --</option>
                                    <?php foreach($prodis as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= $p['level'] ?> - <?= $p['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <select name="prodi2" class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm font-semibold bg-white transition">
                                    <option value="">-- Pilihan 2 (Opsional) --</option>
                                    <?php foreach($prodis as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= $p['level'] ?> - <?= $p['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Kode Agen -->
                    <div class="bg-blue-50 border border-blue-100 p-5 rounded-2xl">
                         <label class="block text-xs font-bold text-blue-800 mb-2 uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-ticket-alt"></i> Kode Referal / Agen Pemasaran
                        </label>
                        <input type="text" name="agent_code" value="<?= esc($ref_code ?? '') ?>" placeholder="Masukkan kode jika ada (Contoh: MKT001)" class="w-full rounded-xl border-blue-200 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 uppercase font-bold text-blue-900 placeholder-blue-300 text-sm transition">
                        <p class="text-[10px] text-blue-600 mt-2 font-medium">Kosongkan bagian ini jika Anda mendaftar secara mandiri tanpa agen.</p>
                    </div>

                    <!-- Upload Dokumen -->
                    <div class="p-6 bg-white rounded-2xl border border-gray-200 shadow-sm space-y-5">
                         <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider flex items-center gap-2 mb-2">
                            <i class="fas fa-cloud-upload-alt text-blue-500"></i> Unggah Berkas Pendukung
                         </h4>
                         
                         <div>
                            <label class="block text-[11px] font-bold text-gray-500 mb-2">1. Bukti Setor Biaya Pendaftaran</label>
                            <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:uppercase file:tracking-wider file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-200 rounded-xl bg-gray-50 transition">
                            <p class="text-[10px] text-gray-400 mt-1.5 font-medium leading-relaxed">Transfer ke <strong>Bank Mandiri: 123-456-7890</strong> (a.n. Yayasan Tunas Mineral Sumatra). Format: JPG/PDF (Max 2MB).</p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 mb-2">2. Fotokopi Ijazah / Surat Keterangan Lulus</label>
                            <input type="file" name="academic_document" accept=".jpg,.jpeg,.png,.pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:uppercase file:tracking-wider file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-gray-200 rounded-xl bg-gray-50 transition">
                             <p class="text-[10px] text-gray-400 mt-1.5 font-medium">Format: JPG/PDF (Max 2MB).</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 mt-4 bg-gray-900 text-white rounded-xl font-bold hover:bg-blue-600 transition-all shadow-xl hover:shadow-blue-500/30 flex items-center justify-center gap-2 group">
                        <span>Kirim Pendaftaran Saya</span>
                        <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>
                
                <?php else: ?>
                    <div class="p-12 text-center bg-gray-50 rounded-2xl border border-gray-200">
                        <div class="w-20 h-20 bg-white text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl border border-gray-200 shadow-sm"><i class="fas fa-lock"></i></div>
                        <h4 class="text-xl font-black text-gray-700 mb-2">Pendaftaran Ditutup</h4>
                        <p class="text-gray-500 text-sm max-w-sm mx-auto">Mohon maaf, saat ini tidak ada periode penerimaan mahasiswa baru yang sedang dibuka. Silakan cek kembali nanti.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT: Cek Status -->
            <div class="lg:col-span-5 xl:col-span-4 relative">
                <!-- Sticky Wrapper Container -->
                <div id="check-status" class="sticky top-24">
                    <div class="bg-gray-900 text-white rounded-[2rem] shadow-2xl p-8 relative overflow-hidden border border-gray-800">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
                        
                        <div class="flex items-center gap-4 mb-6 relative z-10 border-b border-gray-800 pb-6">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 text-white flex items-center justify-center text-xl font-black border border-white/10 shrink-0">2</div>
                            <div>
                                <h3 class="text-xl font-black tracking-tight">Cek Kelulusan</h3>
                                <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-widest font-bold">Lacak Status Pendaftaran</p>
                            </div>
                        </div>
                        
                        <p class="text-gray-400 text-sm mb-6 relative z-10 leading-relaxed font-medium">Sudah melakukan pendaftaran? Masukkan nomor registrasi PMB Anda untuk melihat hasil seleksi.</p>

                        <form action="<?= base_url('pmb/check') ?>" method="get" class="relative z-10">
                            <div class="flex flex-col gap-3">
                                <input type="text" name="reg_no" placeholder="Contoh: REG-202601-0001" class="w-full rounded-xl border-none bg-white/5 border border-white/10 text-white placeholder-gray-500 px-5 py-4 focus:ring-2 focus:ring-emerald-500 focus:bg-white/10 font-mono font-bold text-sm transition" required>
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-4 rounded-xl font-bold transition shadow-lg flex items-center justify-center gap-2">
                                    <i class="fas fa-search"></i> Cek Status
                                </button>
                            </div>
                        </form>

                        <div class="mt-10 pt-8 border-t border-gray-800 relative z-10">
                            <h4 class="font-bold mb-5 text-gray-400 uppercase tracking-widest text-[10px]">Pusat Informasi (Helpdesk)</h4>
                            <ul class="space-y-4 text-sm text-gray-300 font-medium">
                                <li class="flex items-center gap-4 group">
                                    <div class="w-10 h-10 rounded-xl bg-white/5 group-hover:bg-blue-500/20 flex items-center justify-center text-blue-400 transition-colors"><i class="fas fa-phone"></i></div> 
                                    0761-123456
                                </li>
                                <li class="flex items-center gap-4 group">
                                    <div class="w-10 h-10 rounded-xl bg-white/5 group-hover:bg-emerald-500/20 flex items-center justify-center text-emerald-400 transition-colors"><i class="fab fa-whatsapp text-lg"></i></div> 
                                    0812-3456-7890
                                </li>
                                <li class="flex items-center gap-4 group">
                                    <div class="w-10 h-10 rounded-xl bg-white/5 group-hover:bg-orange-500/20 flex items-center justify-center text-orange-400 transition-colors"><i class="fas fa-envelope"></i></div> 
                                    <span class="truncate">pmb@polmetsumatra.ac.id</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?= $this->endSection(); ?>