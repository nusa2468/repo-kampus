<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-6 max-w-3xl">
        
        <!-- Header & Nav -->
        <div class="mb-8 flex items-center justify-between">
            <a href="<?= site_url('institution/organization') ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Struktur
            </a>
            <div class="flex gap-2">
                <a href="<?= site_url('institution/position/edit/'.$pos['id']) ?>" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm font-bold hover:bg-blue-600 hover:text-white transition flex items-center gap-2 border border-blue-100">
                    <i class="fas fa-edit"></i> Edit Jabatan
                </a>
            </div>
        </div>

        <!-- Profil Jabatan Card -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden relative">
            <!-- Background Header -->
            <div class="h-32 bg-gradient-to-r from-slate-900 to-slate-800 relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16"></div>
            </div>

            <!-- Avatar & Info Utama -->
            <div class="px-8 pb-8 relative">
                <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-end -mt-12 mb-6">
                    <div class="w-24 h-24 rounded-2xl bg-white p-2 shadow-lg border border-slate-100 shrink-0">
                        <div class="w-full h-full rounded-xl bg-slate-100 flex items-center justify-center text-4xl <?= $pos['level'] <= 2 ? 'text-campus-orange' : 'text-slate-400' ?>">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <div class="flex-1 pb-1">
                        <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tight leading-tight"><?= $pos['name'] ?></h1>
                        <p class="text-sm font-bold text-emerald-600 italic mt-1"><i class="fas fa-user-circle mr-1"></i> <?= $pos['official_name'] ?: 'Belum Ada Pejabat Tetap' ?></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 border-t border-slate-100 pt-8">
                    <!-- Status Jabatan -->
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Jabatan</p>
                        <div class="flex gap-2">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-lg uppercase"><?= $pos['type'] ?></span>
                            <span class="px-2.5 py-1 bg-orange-50 text-orange-600 border border-orange-100 text-xs font-bold rounded-lg uppercase">Level <?= $pos['level'] ?></span>
                        </div>
                    </div>

                    <!-- Penempatan -->
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Unit Penempatan</p>
                        <p class="text-sm font-bold text-slate-700">
                            <?php 
                                if ($pos['unit_name']) echo '<i class="fas fa-building text-slate-400 mr-1"></i> ' . $pos['unit_name'] . ' (' . $pos['unit_type'] . ')';
                                elseif ($pos['program_name']) echo '<i class="fas fa-graduation-cap text-slate-400 mr-1"></i> Prodi ' . $pos['program_name'];
                                elseif ($pos['faculty_name']) echo '<i class="fas fa-sitemap text-slate-400 mr-1"></i> ' . $pos['faculty_name'];
                                elseif ($pos['level'] == 0) echo '<i class="fas fa-landmark text-orange-500 mr-1"></i> Organ Yayasan';
                                else echo '<i class="fas fa-university text-slate-400 mr-1"></i> Perguruan Tinggi (Pusat)';
                            ?>
                        </p>
                    </div>

                    <!-- Atasan -->
                    <div class="md:col-span-2 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Melapor Kepada (Atasan Langsung)</p>
                        <?php if($pos['parent_name']): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500"><i class="fas fa-level-up-alt rotate-90"></i></div>
                                <div>
                                    <p class="text-sm font-bold text-slate-700"><?= $pos['parent_name'] ?></p>
                                    <?php if($pos['parent_official_name']): ?>
                                        <p class="text-xs text-slate-500 italic"><?= $pos['parent_official_name'] ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-bold text-emerald-600 uppercase">Posisi Puncak / Otoritas Tertinggi</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>