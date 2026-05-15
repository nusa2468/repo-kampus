<?= $this->extend('layout/main_layout'); ?>

<?php
// SMART LOGIC: Tentukan Label berdasarkan Bentuk PT
$ptType = $university['type'] ?? 'Politeknik';
$isUniversity = in_array($ptType, ['Universitas', 'Institut']);

// Di Politeknik, "Fakultas" menjadi Direktorat, dan "Departemen" menjadi Jurusan
$labelUnitInduk = $isUniversity ? 'Fakultas' : 'Direktorat / Bidang';
$labelSubUnit   = $isUniversity ? 'Jurusan / Departemen' : 'Jurusan';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen">
    
    <!-- HEADER SECTION -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-white gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-orange uppercase tracking-widest mb-2">
                        <span class="w-2 h-2 rounded-full bg-campus-orange animate-pulse"></span>
                        Kelembagaan
                    </div>
                    <h1 class="text-3xl font-black">Struktur Organisasi</h1>
                    <p class="text-slate-400 text-sm">Manajemen identitas, unit akademik, dan hierarki pimpinan.</p>
                </div>
                <a href="<?= site_url('institution/organization/edit') ?>" class="bg-white/10 hover:bg-white/20 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition flex items-center gap-2 border border-white/10">
                    <i class="fas fa-edit"></i> Edit Identitas PT
                </a>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="container mx-auto px-6 pb-20 relative z-10">
        
        <!-- CARD: IDENTITAS PT & YAYASAN -->
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden mb-10">
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                        <div>
                            <h2 class="text-3xl font-black mb-1"><?= $university['name'] ?? 'Nama Perguruan Tinggi' ?></h2>
                            <div class="flex items-center gap-4 text-sm text-slate-300">
                                <span class="bg-white/10 px-2 py-0.5 rounded text-xs font-mono font-bold">Kode: <?= $university['code'] ?? '-' ?></span>
                                <span class="w-1 h-1 bg-slate-500 rounded-full"></span>
                                <span class="font-bold uppercase tracking-wider"><?= $ptType ?></span>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                             <div class="inline-flex flex-col items-end">
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-widest text-emerald-400">Akreditasi</span>
                                <div class="flex items-center gap-2 bg-white/10 px-3 py-1 rounded-lg border border-white/10 text-emerald-400">
                                    <span class="text-lg font-black"><?= $university['accreditation'] ?? '-' ?></span>
                                    <i class="fas fa-check-circle"></i>
                                </div>
                             </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-white/10 pt-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 shrink-0">
                                <i class="fas fa-file-contract text-lg"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">SK Pendirian</p>
                                <p class="text-sm font-bold text-white"><?= $university['establishment_sk_number'] ?? '-' ?></p>
                                <p class="text-[10px] text-slate-500">Tgl: <?= $university['establishment_date'] ?? '-' ?></p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-400 shrink-0">
                                <i class="fas fa-landmark text-lg"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Badan Penyelenggara</p>
                                <p class="text-sm font-bold text-white"><?= $foundation['name'] ?? '-' ?></p>
                                <p class="text-[10px] text-slate-500">SK: <?= $foundation['sk_number'] ?? '-' ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LIST: STRUKTUR AKADEMIK -->
        <div class="grid grid-cols-1 gap-6 mb-12">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-campus-dark text-white flex items-center justify-center shadow-sm">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight"><?= $labelUnitInduk ?></h3>
                </div>
                <a href="<?= site_url('institution/program') ?>" class="text-xs font-bold text-campus-orange hover:underline">Kelola Prodi & Kurikulum <i class="fas fa-external-link-alt ml-1"></i></a>
            </div>
            
            <?php if(!empty($faculties)): ?>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <?php foreach($faculties as $f): ?>
                    <div class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full">
                        <div class="p-6 bg-slate-50 border-b border-slate-100">
                            <div class="flex justify-between items-start mb-2">
                                <div class="w-12 h-12 rounded-xl bg-white text-campus-orange flex items-center justify-center text-xl font-bold shadow-sm border border-slate-100">
                                    <i class="fas fa-sitemap"></i>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-400 bg-white px-2 py-1 rounded border border-slate-200 uppercase"><?= $f['code'] ?></span>
                            </div>
                            <h4 class="text-lg font-bold text-slate-800 mb-1 leading-tight"><?= $f['name'] ?></h4>
                        </div>

                        <div class="p-6 flex-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3"><?= $labelSubUnit ?></p>
                            <?php if(!empty($f['departments'])): ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <?php foreach($f['departments'] as $dept): ?>
                                    <div class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50 hover:bg-white hover:border-campus-orange hover:shadow-sm transition group/item">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-campus-green"></div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-700 leading-tight"><?= $dept['name'] ?></p>
                                            <p class="text-[10px] font-mono text-slate-400 mt-1 uppercase"><?= $dept['code'] ?></p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4 border border-dashed border-slate-200 rounded-xl">
                                    <p class="text-xs text-slate-400 italic">Belum ada data <?= strtolower($labelSubUnit) ?>.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                            <a href="<?= site_url('institution/program') ?>" class="flex items-center justify-between w-full text-xs font-bold text-slate-500 hover:text-campus-orange transition group/link">
                                <span>Manajemen Program Studi</span>
                                <i class="fas fa-arrow-right transform group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- LIST: UNIT KERJA NON-AKADEMIK -->
        <div class="mb-12">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center shadow-sm">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Unit Kerja (Non-Akademik)</h3>
                </div>
                <!-- LINK DIPERBAIKI -->
                <a href="<?= site_url('institution/unit/new') ?>" class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold hover:bg-emerald-600 hover:text-white transition flex items-center gap-2 border border-emerald-200">
                    <i class="fas fa-plus"></i> Tambah Unit
                </a>
            </div>

            <?php if(!empty($units)): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach($units as $u): ?>
                        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between hover:shadow-md transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                    <?php if($u['type'] == 'UPT'): ?> <i class="fas fa-tools text-sm"></i>
                                    <?php elseif($u['type'] == 'Lembaga'): ?> <i class="fas fa-landmark text-sm"></i>
                                    <?php else: ?> <i class="fas fa-briefcase text-sm"></i> <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 leading-tight truncate"><?= $u['name'] ?></h4>
                                    <div class="flex gap-2 items-center mt-1">
                                        <span class="text-[8px] font-bold uppercase text-emerald-600 bg-emerald-50 px-1 rounded"><?= $u['type'] ?></span>
                                        <span class="text-[8px] font-mono text-slate-400 uppercase"><?= $u['code'] ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity flex gap-1 shrink-0">
                                <!-- LINK EDIT & HAPUS DIPERBAIKI -->
                                <a href="<?= site_url('institution/unit/edit/'.$u['id']) ?>" class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition"><i class="fas fa-edit text-[10px]"></i></a>
                                <a href="<?= site_url('institution/unit/delete/'.$u['id']) ?>" onclick="return confirm('Hapus unit ini?')" class="w-6 h-6 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fas fa-trash text-[10px]"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- TABLE: JABATAN STRUKTURAL (OPTIMIZED & SIMPLIFIED) -->
        <div>
            <div class="flex items-center justify-between border-b border-slate-200 pb-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-orange-500 text-white flex items-center justify-center shadow-sm">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Struktur Pimpinan & Jabatan</h3>
                </div>
                <a href="<?= site_url('institution/position/new') ?>" class="px-4 py-2 bg-orange-50 text-orange-600 rounded-lg text-xs font-bold hover:bg-orange-600 hover:text-white transition flex items-center gap-2 border border-orange-200">
                    <i class="fas fa-plus"></i> Tambah Jabatan
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                            <tr>
                                <!-- Kolom dipersempit untuk memberikan ruang lega -->
                                <th class="px-6 py-4 font-bold uppercase tracking-wider text-[10px]">Jabatan & Pejabat</th>
                                <th class="px-6 py-4 font-bold uppercase tracking-wider text-[10px]">Melapor Kepada (Atasan)</th>
                                <th class="px-6 py-4 font-bold uppercase tracking-wider text-[10px] text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            <?php if(!empty($positions)): ?>
                                <?php foreach($positions as $pos): ?>
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-start gap-3">
                                                <div class="mt-1.5 w-1.5 h-1.5 rounded-full shrink-0 <?= $pos['level'] <= 2 ? 'bg-orange-500 shadow-sm shadow-orange-500/50' : 'bg-slate-300' ?>"></div>
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-slate-700 text-sm leading-tight"><?= $pos['name'] ?></span>
                                                    <!-- NAMA PEJABAT -->
                                                    <?php if($pos['official_name']): ?>
                                                        <span class="text-xs text-emerald-600 font-bold italic mt-1"><i class="fas fa-user-circle mr-1"></i> <?= $pos['official_name'] ?></span>
                                                    <?php else: ?>
                                                        <span class="text-[10px] text-slate-400 italic mt-1">- Belum ada pejabat -</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="px-6 py-4">
                                            <?php if($pos['parent_name']): ?>
                                                <div class="text-slate-500 text-xs font-medium leading-tight">
                                                    <?= $pos['parent_name'] ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded uppercase tracking-wider border border-emerald-100">Otoritas Tertinggi</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <!-- TOMBOL DETAIL BARU (SUDAH DIUBAH KE LINK) -->
                                                <a href="<?= site_url('institution/position/detail/'.$pos['id']) ?>" title="Detail Jabatan" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition shadow-sm border border-emerald-100">
                                                    <i class="fas fa-eye text-xs"></i>
                                                </a>
                                                <!-- TOMBOL EDIT JABATAN -->
                                                <a href="<?= site_url('institution/position/edit/'.$pos['id']) ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm border border-blue-100" title="Edit Jabatan">
                                                    <i class="fas fa-edit text-xs"></i>
                                                </a>
                                                <!-- TOMBOL HAPUS JABATAN -->
                                                <a href="<?= site_url('institution/position/delete/'.$pos['id']) ?>" onclick="return confirm('Hapus jabatan ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm border border-red-100" title="Hapus Jabatan">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic bg-slate-50/30">Belum ada data jabatan yang ditambahkan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>