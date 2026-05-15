<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- x-data scope untuk modal sitasi -->
<div class="bg-gray-50 min-h-screen pb-24" x-data="{ showCitation: false, activeTab: 'apa' }">

    <!-- 1. HERO SECTION (Solid Dark Style) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/repository" class="hover:text-white transition flex items-center gap-1">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $doc['category_name'] ?></span>
            </nav>

            <div class="max-w-4xl">
                <!-- Badge Kategori -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-green animate-pulse"></span>
                    <?= $doc['category_name'] ?>
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-6">
                    <?= $doc['title'] ?>
                </h1>

                <!-- Metadata Row -->
                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-300">
                    <div class="flex items-center gap-2 bg-slate-800/50 px-3 py-1.5 rounded-lg border border-white/10">
                        <i class="fas fa-user text-campus-orange"></i>
                        <span class="font-bold uppercase tracking-wide"><?= $doc['author'] ?></span>
                    </div>
                    <div class="flex items-center gap-2 px-2">
                        <i class="fas fa-calendar-alt text-campus-green"></i>
                        <span class="font-mono font-bold text-white"><?= $doc['year'] ?></span>
                    </div>
                    <div class="flex items-center gap-2 px-2 border-l border-white/10 pl-4">
                        <i class="fas fa-clock text-blue-400"></i>
                        <span>Diposting: <?= date('d M Y', strtotime($doc['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT COLUMN: Main Content (Abstract) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 p-8 md:p-10">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-campus-orange flex items-center justify-center text-lg">
                            <i class="fas fa-align-left"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Abstrak</h3>
                    </div>

                    <div class="prose prose-slate max-w-none text-slate-600 leading-loose text-justify">
                        <?= nl2br($doc['abstract']) ?>
                    </div>

                    <!-- Keywords -->
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="fas fa-tags"></i> Kata Kunci
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach(explode(',', $doc['keywords']) as $key): ?>
                                <?php if(trim($key) != ''): ?>
                                <a href="/repository?search=<?= trim($key) ?>" class="px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold rounded-lg hover:bg-campus-dark hover:text-white hover:border-campus-dark transition-all">
                                    #<?= trim($key) ?>
                                </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Sidebar Actions -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Action Card -->
                <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 p-6 sticky top-24">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-100 to-green-100 text-campus-green rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3 border border-slate-100">
                            <i class="fas fa-file-alt text-slate-700"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Akses Dokumen</h3>
                        <p class="text-xs text-slate-400 mt-1">File digital tersedia untuk diunduh.</p>
                    </div>

                    <div class="space-y-3">
                        <!-- Tombol Download (Solid Moderat Oranye-Hijau) -->
                        <?php if(!empty($doc['file_path'])): ?>
                            <a href="<?= base_url('uploads/repository/' . $doc['file_path']) ?>" target="_blank" class="block w-full py-4 rounded-xl bg-gradient-to-r from-orange-600 to-emerald-600 text-white font-bold text-sm text-center shadow-lg hover:shadow-emerald-500/40 transition-all transform hover:-translate-y-1 group border border-white/20">
                                <i class="fas fa-download mr-2 group-hover:animate-bounce"></i> Download PDF
                            </a>
                        <?php elseif(!empty($doc['document_link'])): ?>
                            <a href="<?= $doc['document_link'] ?>" target="_blank" class="block w-full py-4 rounded-xl bg-gradient-to-r from-orange-600 to-emerald-600 text-white font-bold text-sm text-center shadow-lg hover:shadow-emerald-500/40 transition-all transform hover:-translate-y-1 group border border-white/20">
                                <i class="fas fa-external-link-alt mr-2"></i> Buka Link Eksternal
                            </a>
                        <?php else: ?>
                            <button disabled class="block w-full py-4 rounded-xl bg-slate-100 text-slate-400 font-bold text-sm text-center cursor-not-allowed border border-slate-200">
                                <i class="fas fa-ban mr-2"></i> File Tidak Tersedia
                            </button>
                        <?php endif; ?>

                        <!-- Tombol Sitasi Aktif (Trigger Modal) -->
                        <button @click="showCitation = true" class="block w-full py-4 rounded-xl bg-white border-2 border-slate-100 text-slate-600 font-bold text-sm text-center hover:border-orange-500 hover:text-orange-600 transition-colors">
                            <i class="fas fa-quote-right mr-2"></i> Kutip / Sitasi
                        </button>
                    </div>

                    <!-- Metadata List -->
                    <div class="mt-8 pt-6 border-t border-slate-100 space-y-4">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold">ID Dokumen</span>
                            <span class="font-mono text-slate-700 bg-slate-100 px-2 py-1 rounded">#<?= $doc['id'] ?></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold">Jenis Koleksi</span>
                            <span class="text-slate-700 font-semibold text-right"><?= $doc['category_name'] ?></span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold">Status</span>
                            <span class="text-emerald-600 font-bold bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                                <i class="fas fa-check-circle mr-1"></i> Public
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Admin Actions (Only for Logged In) -->
                <?php if(session()->get('isLoggedIn')): ?>
                <div class="bg-white rounded-2xl border border-slate-200 p-4 flex gap-3 shadow-sm">
                    <a href="/repository/edit/<?= $doc['id'] ?>" class="flex-1 py-2 bg-blue-50 text-blue-600 font-bold text-xs rounded-lg text-center border border-blue-100 hover:bg-blue-600 hover:text-white transition">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="/repository/delete/<?= $doc['id'] ?>" onclick="return confirm('Hapus dokumen ini?')" class="flex-1 py-2 bg-red-50 text-red-600 font-bold text-xs rounded-lg text-center border border-red-100 hover:bg-red-600 hover:text-white transition">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                    </a>
                </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

    <!-- MODAL SITASI (Alpine.js) -->
    <div x-show="showCitation" style="display: none;" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all"
             @click.away="showCitation = false">
            
            <!-- Modal Header -->
            <div class="bg-slate-900 p-6 flex justify-between items-center border-b-4 border-campus-orange">
                <h3 class="text-white font-bold text-lg">Kutip Dokumen</h3>
                <button @click="showCitation = false" class="text-slate-400 hover:text-white transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- Tab Buttons -->
                <div class="flex gap-2 mb-4 bg-slate-100 p-1 rounded-xl">
                    <button @click="activeTab = 'apa'" 
                            :class="activeTab === 'apa' ? 'bg-white text-campus-orange shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                            class="flex-1 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">
                        APA Style
                    </button>
                    <button @click="activeTab = 'bibtex'" 
                            :class="activeTab === 'bibtex' ? 'bg-white text-campus-orange shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                            class="flex-1 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">
                        BibTeX
                    </button>
                </div>

                <!-- APA Content -->
                <div x-show="activeTab === 'apa'" class="space-y-3">
                    <p class="text-xs text-slate-400 font-semibold">Format APA (American Psychological Association)</p>
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 font-serif leading-relaxed select-all" id="citation-apa">
                        <?= $doc['author'] ?>. (<?= $doc['year'] ?>). <em><?= $doc['title'] ?></em>. STIE Tunas Nusantara Repository.
                    </div>
                    <button onclick="copyToClipboard('citation-apa')" class="w-full py-2.5 bg-slate-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-campus-orange transition flex items-center justify-center gap-2">
                        <i class="fas fa-copy"></i> Salin Teks
                    </button>
                </div>

                <!-- BibTeX Content -->
                <div x-show="activeTab === 'bibtex'" class="space-y-3" style="display: none;">
                    <p class="text-xs text-slate-400 font-semibold">Format BibTeX (LaTeX)</p>
                    <div class="p-4 bg-slate-800 border border-slate-700 rounded-xl text-xs text-emerald-400 font-mono leading-relaxed select-all overflow-x-auto" id="citation-bibtex">
@misc{stietn_<?= $doc['id'] ?>,
 author = {<?= $doc['author'] ?>},
 title = {<?= $doc['title'] ?>},
 year = {<?= $doc['year'] ?>},
 publisher = {STIE Tunas Nusantara Repository}
}
                    </div>
                    <button onclick="copyToClipboard('citation-bibtex')" class="w-full py-2.5 bg-slate-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-campus-orange transition flex items-center justify-center gap-2">
                        <i class="fas fa-copy"></i> Salin Kode
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Simple Copy Script -->
<script>
function copyToClipboard(elementId) {
    var range = document.createRange();
    range.selectNode(document.getElementById(elementId));
    window.getSelection().removeAllRanges(); 
    window.getSelection().addRange(range); 
    document.execCommand("copy");
    window.getSelection().removeAllRanges();
    alert("Sitasi berhasil disalin!");
}
</script>
<?= $this->endSection(); ?>