<?= $this->extend('layout/main_layout'); ?>

<?php
// Helper untuk cek izin akses edit/hapus
$canManage = in_array('manage_repo', session()->get('permissions') ?? []);
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen">
    
    <!-- 1. HERO SECTION (Solid Dark with Orange-Green Accent) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-orange-500">
        <!-- Accent Line -->
        <div class="absolute bottom-0 left-0 w-1/2 h-2 bg-emerald-500 z-20"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-[11px] font-bold uppercase tracking-widest mb-4">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        Perpustakaan Digital
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tight leading-tight mb-4">
                        Repository <span class="text-emerald-500">Institusi</span>
                    </h2>
                    <p class="text-slate-400 font-medium text-lg max-w-xl leading-relaxed border-l-4 border-orange-500 pl-4">
                        Akses koleksi karya ilmiah civitas akademika STIE Tunas Nusantara.
                    </p>
                </div>
                
                <!-- Tombol Upload (Hanya untuk yang punya izin) -->
                <?php if($canManage): ?>
                <a href="/repository/new" class="group flex items-center gap-3 bg-orange-600 text-white px-6 py-3 rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-orange-700 transition-all shadow-lg hover:shadow-orange-500/30">
                    <div class="w-8 h-8 rounded-lg bg-orange-700 flex items-center justify-center text-white">
                        <i class="fas fa-plus text-xs"></i>
                    </div>
                    <span>Upload Karya</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20 pb-24">
        
        <!-- 2. SEARCH CARD (Solid White Box) -->
        <div class="bg-white p-1 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200 mb-10">
            <form action="/repository" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-0 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                
                <!-- Input Search -->
                <div class="md:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari judul, penulis, atau kata kunci..." 
                           class="w-full pl-12 pr-4 py-5 bg-transparent border-none focus:ring-0 text-slate-700 font-semibold placeholder-slate-400 h-full">
                </div>
                
                <!-- Select Category -->
                <div class="md:col-span-4 relative bg-slate-50 md:bg-white">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <i class="fas fa-filter text-slate-400"></i>
                    </div>
                    <select name="category" class="w-full pl-12 pr-8 py-5 bg-transparent border-none focus:ring-0 text-slate-700 font-bold appearance-none cursor-pointer h-full">
                        <option value="">Semua Kategori</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['slug'] ?>" <?= (isset($selected_cat) && $selected_cat == $c['slug']) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                        <i class="fas fa-chevron-down text-xs text-slate-400"></i>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="md:col-span-2 p-2">
                    <button type="submit" class="w-full h-full bg-slate-900 text-white font-bold uppercase tracking-wider text-xs py-3 rounded-xl hover:bg-emerald-600 transition-colors flex items-center justify-center gap-2">
                        Cari Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Stats -->
        <div class="flex flex-wrap gap-4 mb-8 items-center">
            <div class="px-4 py-2 bg-white border-l-4 border-emerald-500 shadow-sm flex items-center gap-3 rounded-r-lg">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Data</span>
                <span class="text-lg font-black text-slate-800"><?= count($documents) ?></span>
            </div>
            <?php if(!empty($search) || !empty($selected_cat)): ?>
            <div class="px-4 py-2 bg-orange-100 border border-orange-200 rounded-lg flex items-center gap-2">
                <span class="text-xs font-bold text-orange-700">Filter Aktif</span>
                <a href="/repository" class="w-5 h-5 rounded-full bg-orange-600 text-white flex items-center justify-center hover:bg-slate-900 transition text-[10px]">✕</a>
            </div>
            <?php endif; ?>
        </div>

        <!-- 3. DOCUMENT GRID (Solid Cards) -->
        <div class="grid grid-cols-1 gap-4">
            <?php foreach($documents as $doc): ?>
            <div class="group bg-white rounded-xl border border-slate-200 hover:border-emerald-500 transition-all duration-200 hover:shadow-lg overflow-hidden flex flex-col md:flex-row">
                
                <!-- Left Accent Strip -->
                <div class="hidden md:block w-2 bg-slate-100 group-hover:bg-emerald-500 transition-colors"></div>

                <div class="p-6 flex-1 flex flex-col md:flex-row gap-6 items-start">
                    <!-- Icon Box -->
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-2xl font-bold border border-orange-200 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="flex-grow min-w-0">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider rounded border border-slate-200 group-hover:border-emerald-200 group-hover:bg-emerald-50 group-hover:text-emerald-700 transition-colors">
                                <?= $doc['category_name'] ?>
                            </span>
                            <span class="flex items-center text-xs font-bold text-orange-600">
                                <i class="fas fa-calendar-alt mr-1.5"></i> <?= $doc['year'] ?>
                            </span>
                            
                            <!-- Status Badge (Only for Managers) -->
                            <?php if($canManage): ?>
                                <?php if($doc['status'] == 'active'): ?>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase rounded border border-emerald-200">Active</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-bold uppercase rounded border border-slate-200">Inactive</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <h3 class="text-lg md:text-xl font-bold text-slate-800 mb-2 leading-snug group-hover:text-emerald-700 transition-colors">
                            <a href="/repository/detail/<?= $doc['id'] ?>" class="hover:underline decoration-2 underline-offset-4 decoration-orange-400">
                                <?= $doc['title'] ?>
                            </a>
                        </h3>
                        
                        <!-- Metadata Row (Author & Published Date) -->
                        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 border-t border-slate-100 pt-3 mt-3">
                            <!-- Author -->
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                    <?= substr($doc['author'], 0, 1) ?>
                                </div>
                                <span class="font-semibold"><?= $doc['author'] ?></span>
                            </div>
                            
                            <!-- Divider -->
                            <div class="hidden sm:block w-px h-3 bg-slate-300"></div>

                            <!-- Published Date -->
                            <div class="flex items-center gap-1.5 text-xs font-medium text-slate-400">
                                <i class="fas fa-clock"></i>
                                <span><?= date('d M Y', strtotime($doc['published_at'] ?? $doc['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Action Area -->
                    <div class="flex-shrink-0 self-center flex flex-col md:items-end gap-3 w-full md:w-auto">
                        
                        <div class="flex items-center gap-2 justify-end w-full">
                            <!-- Edit & Delete Buttons (Hanya untuk Admin/Dosen) -->
                            <?php if($canManage): ?>
                                <a href="/repository/edit/<?= $doc['id'] ?>" class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit Dokumen">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <a href="/repository/delete/<?= $doc['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')" class="w-9 h-9 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Hapus Dokumen">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </a>
                            <?php endif; ?>

                            <!-- Detail Button (Desktop) -->
                            <a href="/repository/detail/<?= $doc['id'] ?>" class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-lg border-2 border-slate-100 font-bold text-xs text-slate-500 uppercase tracking-wider hover:border-orange-500 hover:text-orange-600 hover:bg-orange-50 transition-all">
                                Detail
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                        <!-- Mobile Button (Full Width) -->
                        <a href="/repository/detail/<?= $doc['id'] ?>" class="md:hidden w-full block bg-slate-100 text-slate-600 font-bold py-3 rounded-lg text-center text-xs uppercase tracking-widest hover:bg-slate-800 hover:text-white transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($documents)): ?>
                <div class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl border-2 border-dashed border-slate-300">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                        <i class="fas fa-search text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-700 mb-1">Data Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500">Coba kata kunci lain atau reset filter.</p>
                    <a href="/repository" class="mt-6 text-white bg-slate-800 px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-orange-600 transition">Reset Filter</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination (Solid Style) -->
        <div class="mt-16 flex justify-center">
            <div class="bg-white p-2 rounded-xl shadow-sm border border-slate-200">
                <?= $pager->links('repo', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>