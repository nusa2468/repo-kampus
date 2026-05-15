<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center text-white">
                <div>
                    <h1 class="text-3xl font-black">Manajemen User</h1>
                    <p class="text-slate-400 text-sm">Kelola akun pengguna ERP.</p>
                </div>
                <a href="/settings/users/new" class="bg-campus-orange hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah User
                </a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 pb-20 relative z-10">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Username</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($users as $user): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-bold text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-xs font-bold">
                                    <?= substr($user['fullname'], 0, 1) ?>
                                </div>
                                <?= $user['fullname'] ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs"><?= $user['username'] ?></td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-1 rounded border border-blue-200 uppercase">
                                <?= $user['role_name'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/settings/users/edit/<?= $user['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition"><i class="fas fa-edit"></i></a>
                                <a href="/settings/users/delete/<?= $user['id'] ?>" onclick="return confirm('Hapus user ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>