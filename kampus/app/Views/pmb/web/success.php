<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden text-center border border-slate-200">
        <div class="bg-emerald-500 p-8">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto text-emerald-500 text-4xl shadow-lg animate-bounce">
                <i class="fas fa-check"></i>
            </div>
        </div>
        <div class="p-8">
            <h1 class="text-2xl font-black text-slate-800 mb-2">Pendaftaran Berhasil!</h1>
            <p class="text-slate-500 text-sm mb-6">Data Anda telah kami terima. Silakan simpan nomor registrasi di bawah ini untuk mengecek status kelulusan.</p>
            
            <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 mb-8">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nomor Registrasi</p>
                <p class="text-3xl font-mono font-black text-slate-800 tracking-wider"><?= $applicant['registration_no'] ?></p>
            </div>
            
            <a href="<?= base_url('pmb') ?>" class="block w-full py-3 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>