<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black mb-1">Perpustakaan Digital</h1>
                <p class="text-slate-400 text-sm">Akses ribuan koleksi buku dan jurnal digital.</p>
            </div>
            
            <!-- Search Bar -->
            <form action="" method="get" class="relative w-full md:w-96">
                <input type="text" name="search" value="<?= esc($f_search) ?>" placeholder="Cari Judul, Penulis..." class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-slate-400 focus:bg-white/20 focus:ring-2 focus:ring-campus-orange transition">
                <i class="fas fa-search absolute left-4 top-3.5 text-slate-400"></i>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        
        <!-- Categories -->
        <div class="flex gap-2 overflow-x-auto pb-4 mb-4 no-scrollbar">
            <a href="?" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition <?= !$f_cat ? 'bg-campus-orange text-white shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-100' ?>">
                Semua Koleksi
            </a>
            <?php foreach($categories as $c): ?>
            <a href="?category=<?= $c['id'] ?>" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition <?= $f_cat == $c['id'] ? 'bg-campus-orange text-white shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-100' ?>">
                <?= $c['name'] ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Grid Buku -->
        <?php if(empty($documents)): ?>
            <div class="bg-white rounded-[2.5rem] p-12 text-center shadow-xl border border-slate-200">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 border-2 border-dashed border-slate-200">
                    <i class="fas fa-book-open text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-700">Tidak Ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1">Coba kata kunci lain atau kategori berbeda.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach($documents as $doc): ?>
                <a href="<?= base_url('portal/repository/detail/'.$doc['id']) ?>" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all group flex flex-col h-full">
                    <div class="h-40 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                        <?php if($doc['cover_image']): ?>
                            <img src="<?= base_url('uploads/repository/covers/'.$doc['cover_image']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-book text-4xl text-slate-300"></i>
                        <?php endif; ?>
                        <div class="absolute top-2 right-2 bg-black/50 text-white text-[10px] font-bold px-2 py-1 rounded backdrop-blur-sm uppercase">
                            <?= $doc['category_name'] ?>
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="font-bold text-slate-800 text-sm line-clamp-2 mb-1 group-hover:text-campus-orange transition">
                            <?= $doc['title'] ?>
                        </h3>
                        <p class="text-xs text-slate-500 mb-3 line-clamp-1">Oleh: <?= $doc['author'] ?></p>
                        
                        <div class="mt-auto flex justify-between items-center pt-3 border-t border-slate-50">
                            <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">
                                <?= $doc['year'] ?>
                            </span>
                            <span class="text-xs text-blue-600 font-bold group-hover:underline">Baca <i class="fas fa-arrow-right ml-1"></i></span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-8">
                <?= $pager->links('documents', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>