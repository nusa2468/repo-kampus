<?= $this->extend('pages/landing_page'); ?>

<?= $this->section('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-slate-900 relative">
    <div class="absolute inset-0 bg-campus-dark opacity-90"></div>
    
    <div class="w-full max-w-md p-8 relative z-10">
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-black text-white uppercase">Login <span class="text-campus-orange">System</span></h2>
                <p class="text-slate-400 text-sm">Masuk menggunakan akun akademik Anda.</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="bg-red-500/20 text-red-200 p-3 rounded-lg mb-4 text-xs font-bold text-center border border-red-500/50">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="post" class="space-y-4">
                <?= csrf_field(); ?>
                <input type="text" name="username" placeholder="Username" required class="w-full bg-slate-800/50 border border-slate-600 px-5 py-3 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-campus-orange transition">
                <input type="password" name="password" placeholder="Password" required class="w-full bg-slate-800/50 border border-slate-600 px-5 py-3 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-campus-orange transition">
                <button type="submit" class="w-full bg-campus-orange text-white font-bold py-3 rounded-xl hover:bg-orange-600 transition shadow-lg shadow-orange-500/30">MASUK</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>