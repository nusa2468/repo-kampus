<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-24 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <!-- Top Nav -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <a href="<?= base_url('portal/repository') ?>" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition group text-sm font-bold">
                    <i class="fas fa-arrow-left"></i> Kembali ke Koleksi
                </a>
                
                <!-- Search Bar Mini -->
                <form action="<?= base_url('portal/repository') ?>" method="get" class="flex gap-2">
                    <div class="relative">
                        <select name="category" class="pl-3 pr-8 py-2 rounded-lg bg-white/10 border border-white/20 text-white text-xs font-bold focus:ring-1 focus:ring-campus-orange appearance-none cursor-pointer hover:bg-white/20 transition">
                            <option value="" class="text-slate-800">Semua Kategori</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" class="text-slate-800"><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-2.5 text-[10px] text-slate-400 pointer-events-none"></i>
                    </div>
                    <button type="submit" class="p-2 bg-campus-orange text-white rounded-lg hover:bg-orange-600 transition shadow-lg">
                        <i class="fas fa-search text-xs"></i>
                    </button>
                </form>
            </div>
            
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <!-- Cover -->
                <div class="w-full md:w-48 bg-white rounded-xl shadow-2xl overflow-hidden border-4 border-white shrink-0 transform hover:scale-105 transition duration-300">
                    <?php if($doc['cover_image']): ?>
                        <img src="<?= base_url('uploads/repository/covers/'.$doc['cover_image']) ?>" class="w-full h-auto">
                    <?php else: ?>
                        <div class="h-64 bg-slate-100 flex items-center justify-center text-slate-300 flex-col gap-2">
                            <i class="fas fa-book text-5xl"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">No Cover</span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Info -->
                <div class="text-white flex-1">
                    <span class="bg-campus-orange text-white text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-wider mb-3 inline-block shadow-lg">
                        <?= $doc['category_name'] ?>
                    </span>
                    <h1 class="text-3xl md:text-4xl font-black mb-4 leading-tight"><?= $doc['title'] ?></h1>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm text-slate-300 mb-8 border-t border-white/10 pt-6">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-500 mb-1">Penulis</p>
                            <p class="font-bold text-white text-base"><?= $doc['author'] ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-500 mb-1">Tahun Terbit</p>
                            <p class="font-bold text-white text-base"><?= $doc['year'] ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-500 mb-1">Kata Kunci</p>
                            <p class="font-bold text-white text-xs leading-snug"><?= $doc['keywords'] ?? '-' ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-500 mb-1">Diupload Oleh</p>
                            <p class="font-bold text-white text-xs"><?= $doc['uploader'] ?></p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <?php if($doc['file_path']): ?>
                            <a href="<?= base_url('uploads/repository/files/'.$doc['file_path']) ?>" target="_blank" class="px-6 py-3 bg-emerald-500 text-white rounded-xl font-bold text-sm shadow-lg hover:bg-emerald-600 transition inline-flex items-center gap-2 transform hover:-translate-y-1 hover:shadow-emerald-500/30">
                                <i class="fas fa-file-pdf text-lg"></i> Download Dokumen
                            </a>
                        <?php else: ?>
                            <button disabled class="px-6 py-3 bg-slate-700 text-slate-400 rounded-xl font-bold text-sm cursor-not-allowed flex items-center gap-2">
                                <i class="fas fa-ban"></i> File Tidak Tersedia
                            </button>
                        <?php endif; ?>
                        
                        <?php if($doc['document_link']): ?>
                            <a href="<?= $doc['document_link'] ?>" target="_blank" class="px-6 py-3 bg-white/10 text-white border border-white/20 rounded-xl font-bold text-sm shadow-lg hover:bg-white/20 transition inline-flex items-center gap-2">
                                <i class="fas fa-external-link-alt"></i> Link Eksternal
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Abstrak Lengkap -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 p-8 md:p-10">
            <h3 class="font-black text-slate-800 text-lg mb-6 border-b border-slate-100 pb-4 flex items-center gap-2">
                <i class="fas fa-align-left text-campus-orange"></i> Abstrak / Deskripsi
            </h3>
            
            <!-- Kontainer Abstrak Tanpa Batasan Tinggi -->
            <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-justify font-medium">
                <?php if(!empty($doc['abstract'])): ?>
                    <?= nl2br(esc($doc['abstract'])) ?>
                <?php elseif(!empty($doc['description'])): ?>
                    <?= nl2br(esc($doc['description'])) ?>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                        <i class="far fa-file-alt text-4xl mb-2 opacity-50"></i>
                        <span class="italic">Tidak ada abstrak atau deskripsi tersedia untuk dokumen ini.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>