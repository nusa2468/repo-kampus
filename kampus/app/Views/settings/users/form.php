<?= $this->extend('layout/main_layout'); ?>
<?php $isEdit = isset($user['id']); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-2xl">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 p-6 text-white border-b-4 border-campus-orange">
                <h2 class="text-xl font-bold"><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?></h2>
                <p class="text-slate-400 text-xs">Informasi login sistem.</p>
            </div>

            <form action="<?= $isEdit ? '/settings/users/update/'.$user['id'] : '/settings/users/create' ?>" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="fullname" value="<?= old('fullname', $user['fullname'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 font-bold text-slate-700" required>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Username</label>
                        <input type="text" name="username" value="<?= old('username', $user['username'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 text-slate-700" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                        <select name="role_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 text-slate-700 font-bold bg-white">
                            <?php foreach($roles as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= (old('role_id', $user['role_id'] ?? '') == $role['id']) ? 'selected' : '' ?>>
                                    <?= strtoupper($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password <?= $isEdit ? '(Isi jika ingin mengubah)' : '' ?></label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 text-slate-700" <?= $isEdit ? '' : 'required' ?>>
                </div>

                <div class="pt-6 flex gap-4">
                    <a href="/settings/users" class="flex-1 py-3 rounded-xl bg-slate-100 text-slate-500 font-bold text-center hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-campus-dark text-white font-bold hover:bg-emerald-600 transition shadow-lg">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>