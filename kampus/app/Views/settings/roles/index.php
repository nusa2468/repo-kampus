<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center text-white">
                <div>
                    <h1 class="text-3xl font-black">Role & Izin</h1>
                    <p class="text-slate-400 text-sm">Atur tingkat akses pengguna.</p>
                </div>
                <a href="/settings/roles/new" class="bg-campus-green hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center gap-2">
                    <i class="fas fa-shield-alt"></i> Buat Role
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 pb-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($roles as $role): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 hover:-translate-y-1 transition duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 text-xl">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="flex gap-2">
                        <a href="/settings/roles/edit/<?= $role['id'] ?>" class="text-blue-500 hover:bg-blue-50 p-2 rounded-lg transition"><i class="fas fa-cog"></i></a>
                    </div>
                </div>
                <h3 class="text-xl font-black text-slate-800 uppercase mb-2"><?= $role['name'] ?></h3>
                <p class="text-xs text-slate-400 mb-4">ID Role: #<?= $role['id'] ?></p>
                <div class="border-t border-slate-100 pt-4">
                    <a href="/settings/roles/edit/<?= $role['id'] ?>" class="text-xs font-bold text-campus-orange uppercase tracking-wider hover:underline">Kelola Izin →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>