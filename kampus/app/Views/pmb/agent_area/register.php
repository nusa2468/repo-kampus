<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Agen | STIE Tunas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap'); body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Background Decoration -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-orange-500/20 rounded-full blur-[120px] -ml-20 -mt-20 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[100px] -mr-20 -mb-20 pointer-events-none"></div>

    <div class="w-full max-w-5xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden relative z-10 flex flex-col md:flex-row">
        
        <!-- Left Side: Banner -->
        <div class="md:w-5/12 bg-slate-100 relative hidden md:flex flex-col justify-between p-10 overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80')] bg-cover bg-center opacity-40 grayscale"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/0 to-slate-900/80"></div>
            
            <div class="relative z-10">
                <a href="<?= base_url('pmb/mitra') ?>" class="inline-flex items-center gap-2 text-slate-600 font-bold hover:text-orange-600 transition">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="relative z-10 text-slate-800">
                <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-lg mb-6">
                    <i class="fas fa-handshake"></i>
                </div>
                <h2 class="text-3xl font-black mb-4 leading-tight">Partner Tumbuh Bersama</h2>
                <p class="text-sm font-medium text-slate-600 leading-relaxed">
                    Bergabung dengan ekosistem pendidikan STIE Tunas Nusantara. Dapatkan penghasilan tambahan sambil mencerdaskan bangsa.
                </p>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="md:w-7/12 p-8 md:p-12">
            <div class="text-center md:text-left mb-8">
                <h1 class="text-2xl font-black text-slate-800">Daftar Akun Mitra</h1>
                <p class="text-slate-500 text-sm mt-1">Lengkapi data diri Anda untuk mendapatkan Kode Referal.</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('pmb/agent/register') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-slate-50 focus:bg-white placeholder-slate-400" placeholder="Sesuai KTP">
                </div>

                <!-- KOLOM BARU: Tipe Kemitraan -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Tipe Kemitraan</label>
                    <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-slate-50 focus:bg-white cursor-pointer">
                        <option value="Eksternal">Umum / Guru BK (Eksternal)</option>
                        <option value="Mahasiswa">Mahasiswa Aktif</option>
                        <option value="Internal">Staf / Dosen (Internal)</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">No. WhatsApp</label>
                        <input type="number" name="phone" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-slate-50 focus:bg-white placeholder-slate-400" placeholder="0812...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Email (Username)</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-slate-50 focus:bg-white placeholder-slate-400" placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-slate-50 focus:bg-white placeholder-slate-400" placeholder="Minimal 6 karakter">
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-400 mb-4 flex items-center gap-2">
                        <i class="fas fa-university"></i> Rekening Pencairan Komisi (Opsional)
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <input type="text" name="bank_name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-orange-500 bg-slate-50" placeholder="Nama Bank (BCA/Mandiri/dll)">
                        <input type="text" name="bank_account" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-orange-500 bg-slate-50 font-mono" placeholder="Nomor Rekening">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-orange-600 transition shadow-lg transform hover:-translate-y-1 mt-6">
                    Daftar Sekarang
                </button>

                <p class="text-center text-xs text-slate-400 mt-6">
                    Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-orange-600 font-bold hover:underline">Login di sini</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>