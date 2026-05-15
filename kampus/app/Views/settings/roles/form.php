<?= $this->extend('layout/main_layout'); ?>
<?php 
$isEdit = isset($role['id']); 
$pageTitle = $isEdit ? 'Edit Role' : 'Buat Role Baru';
?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-3xl">
        
        <!-- BREADCRUMB -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-slate-500">
                <li class="inline-flex items-center">
                    <a href="/dashboard" class="inline-flex items-center text-xs font-bold hover:text-campus-orange transition-colors">
                        <i class="fas fa-home mr-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right mx-2 text-[10px] opacity-50"></i>
                        <a href="/settings/roles" class="text-xs font-bold hover:text-campus-orange transition-colors">Role & Izin</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right mx-2 text-[10px] opacity-50"></i>
                        <span class="text-xs font-bold text-campus-dark bg-white px-2 py-0.5 rounded shadow-sm border border-slate-200"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <form action="<?= $isEdit ? '/settings/roles/update/'.$role['id'] : '/settings/roles/create' ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden mb-6">
                
                <!-- HEADER (Solid Dark) -->
                <div class="bg-slate-900 p-6 text-white border-b-4 border-campus-orange flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold"><?= $pageTitle ?></h2>
                        <p class="text-xs text-slate-400">Konfigurasi Hak Akses Pengguna</p>
                    </div>
                    <?php if($isEdit): ?>
                        <span class="bg-white/10 text-white text-[10px] font-bold px-2 py-1 rounded">ID: <?= $role['id'] ?></span>
                    <?php endif; ?>
                </div>

                <!-- ROLE NAME INPUT -->
                <div class="p-8 border-b border-slate-100">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Role</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user-tag text-slate-400"></i>
                        </div>
                        <input type="text" name="name" value="<?= old('name', $role['name'] ?? '') ?>" 
                               class="w-full pl-10 pr-5 py-4 rounded-xl border border-slate-200 focus:border-campus-orange focus:ring-0 text-xl font-black text-slate-800 placeholder-slate-300 transition-colors" 
                               placeholder="Contoh: staff_keuangan" required>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-2 ml-1">* Gunakan huruf kecil dan underscore (cth: admin_prodi)</p>
                </div>
                
                <!-- PERMISSIONS GRID -->
                <div class="p-8 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fas fa-key text-campus-orange"></i> Pilih Hak Akses (Permissions)
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach($perms as $p): ?>
                        <?php 
                            // Visual Logic: Bedakan icon berdasarkan tipe permission
                            $isView = str_contains($p['name'], 'view');
                            $icon = $isView ? 'fa-eye' : 'fa-cogs';
                            $iconColor = $isView ? 'text-blue-500' : 'text-orange-500';
                            $bgColor = $isView ? 'bg-blue-50' : 'bg-orange-50';
                        ?>
                        <label class="group flex items-start p-3 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-campus-orange hover:shadow-md transition-all relative overflow-hidden">
                            <!-- Accent Line on Hover -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-campus-orange opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            
                            <div class="flex items-center h-5 mt-1">
                                <input type="checkbox" name="permissions[]" value="<?= $p['id'] ?>" 
                                       class="w-5 h-5 text-campus-orange rounded focus:ring-campus-orange border-gray-300 transition cursor-pointer" 
                                       <?= in_array($p['id'], $rolePerms) ? 'checked' : '' ?>>
                            </div>
                            
                            <div class="ml-3 select-none flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-6 h-6 rounded-md <?= $bgColor ?> flex items-center justify-center">
                                        <i class="fas <?= $icon ?> <?= $iconColor ?> text-[10px]"></i>
                                    </div>
                                    <span class="block text-sm font-bold text-slate-800 group-hover:text-campus-orange transition-colors">
                                        <?= $p['name'] ?>
                                    </span>
                                </div>
                                <span class="block text-xs text-slate-400 leading-snug ml-8">
                                    <?= $p['description'] ?>
                                </span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="p-6 bg-white border-t border-slate-100 flex justify-end gap-4">
                    <a href="/settings/roles" class="px-6 py-3 rounded-xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition text-sm">Batal</a>
                    <button type="submit" class="px-8 py-3 rounded-xl bg-campus-dark text-white font-bold hover:bg-emerald-600 transition shadow-lg text-sm flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Role
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>