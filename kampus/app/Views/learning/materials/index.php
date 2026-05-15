<?= $this->extend('layout/main_layout'); ?>
<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6 flex justify-between items-center text-white">
            <div>
                <h1 class="text-3xl font-black">Bank Bahan Ajar</h1>
                <p class="text-slate-400 text-sm">Pusat Materi, RPS, dan Tugas Perkuliahan.</p>
            </div>
            <a href="/learning/materials/new" class="bg-campus-orange px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg hover:bg-orange-600 transition flex items-center gap-2 border border-white/10">
                <i class="fas fa-cloud-upload-alt"></i> Upload Baru
            </a>
        </div>
    </div>
    
    <div class="container mx-auto px-6 pb-20 relative z-10">
        
        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-2">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER & SEARCH CARD -->
        <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200 mb-6">
            <form action="" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                
                <!-- Search Keyword -->
                <div class="relative md:col-span-1">
                    <input type="text" name="keyword" value="<?= esc($f_keyword) ?>" placeholder="Cari Judul / Kode MK..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-0 font-medium">
                    <i class="fas fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                </div>

                <!-- Filter Mata Kuliah -->
                <div>
                    <select name="subject" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange text-slate-600 font-bold bg-white">
                        <option value="">-- Semua Mata Kuliah --</option>
                        <?php foreach($subjects as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($f_subject == $s['id']) ? 'selected' : '' ?>>
                                <?= $s['code'] ?> - <?= $s['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter Tipe & Sort -->
                <div class="grid grid-cols-2 gap-2">
                    <select name="type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-campus-orange text-slate-600 font-bold">
                        <option value="">- Semua Tipe -</option>
                        <?php foreach($types as $t): ?>
                            <option value="<?= $t ?>" <?= ($f_type == $t) ? 'selected' : '' ?>><?= strtoupper($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="sort" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-campus-orange text-slate-600 font-bold">
                        <option value="newest" <?= ($f_sort == 'newest') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="oldest" <?= ($f_sort == 'oldest') ? 'selected' : '' ?>>Terlama</option>
                        <option value="meeting" <?= ($f_sort == 'meeting') ? 'selected' : '' ?>>Pertemuan</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-800 text-white rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-lg">
                        Terapkan
                    </button>
                    <?php if($f_keyword || $f_subject || $f_type || $f_sort): ?>
                    <a href="/learning/materials" class="px-3 py-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 transition border border-red-100 flex items-center justify-center">
                        <i class="fas fa-undo text-xs"></i>
                    </a>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <!-- TABLE DATA -->
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-12 text-center">No</th>
                            <th class="px-6 py-4">Mata Kuliah</th>
                            <th class="px-6 py-4">Judul Dokumen</th>
                            <th class="px-6 py-4 text-center">Tipe & Pertemuan</th>
                            <th class="px-6 py-4">Bahan Ajar (Link/File)</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $no = $start_no; foreach($materials as $m): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <!-- No Urut -->
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-400"><?= $no++ ?></td>

                            <!-- Mata Kuliah -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800"><?= $m['matkul'] ?? '-' ?></div>
                                <div class="text-[10px] text-campus-orange font-mono mt-0.5"><?= $m['kode_mk'] ?? '' ?></div>
                            </td>
                            
                            <!-- Judul & Uploader -->
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-700"><?= $m['title'] ?></div>
                                <div class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1">
                                    <i class="fas fa-user-circle"></i> <?= $m['uploader'] ?? 'System' ?>
                                    <span class="mx-1">•</span>
                                    <?= date('d/m/Y', strtotime($m['created_at'])) ?>
                                </div>
                            </td>

                            <!-- Tipe & Pertemuan -->
                            <td class="px-6 py-4 text-center">
                                <?php 
                                    $badgeColor = 'bg-slate-100 text-slate-500';
                                    if($m['type'] == 'rps') $badgeColor = 'bg-purple-100 text-purple-700 border-purple-200';
                                    elseif($m['type'] == 'material') $badgeColor = 'bg-blue-50 text-blue-600 border-blue-100';
                                    elseif($m['type'] == 'tugas') $badgeColor = 'bg-orange-50 text-orange-600 border-orange-100';
                                ?>
                                <span class="<?= $badgeColor ?> px-2 py-1 rounded text-[10px] font-black uppercase border block w-fit mx-auto mb-1">
                                    <?= $m['type'] ?>
                                </span>
                                <?php if($m['meeting_sequence']): ?>
                                    <span class="text-[10px] text-slate-400">Minggu ke-<?= $m['meeting_sequence'] ?></span>
                                <?php endif; ?>
                            </td>

                            <!-- Kolom Bahan Ajar -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-2">
                                    <?php if(!empty($m['file_path'])): ?>
                                        <a href="/uploads/materials/<?= $m['file_path'] ?>" target="_blank" class="flex items-center gap-2 text-xs font-bold text-emerald-600 hover:text-emerald-800 transition group/link">
                                            <div class="w-6 h-6 rounded bg-emerald-50 flex items-center justify-center group-hover/link:bg-emerald-100"><i class="fas fa-file-pdf"></i></div>
                                            <span>Unduh File</span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if(!empty($m['link_url'])): ?>
                                        <a href="<?= $m['link_url'] ?>" target="_blank" class="flex items-center gap-2 text-xs font-bold text-blue-600 hover:text-blue-800 transition group/link">
                                            <div class="w-6 h-6 rounded bg-blue-50 flex items-center justify-center group-hover/link:bg-blue-100"><i class="fas fa-link"></i></div>
                                            <span>Buka Link</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if(empty($m['file_path']) && empty($m['link_url'])): ?>
                                        <span class="text-[10px] text-slate-300 italic">Tidak ada lampiran</span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <?php if($m['source'] == 'manual'): ?>
                                    <a href="/learning/materials/delete/<?= $m['id'] ?>" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 inline-flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" onclick="return confirm('Hapus materi ini?')" title="Hapus">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-[9px] text-slate-300 italic cursor-help" title="Data dari RPS tidak bisa dihapus di sini">Auto RPS</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($materials)): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4">
                                    <i class="fas fa-folder-open text-2xl text-slate-300"></i>
                                </div>
                                <p>Belum ada bahan ajar yang diunggah.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Links -->
            <div class="p-4 border-t border-slate-200">
                <?= $pager_links ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>