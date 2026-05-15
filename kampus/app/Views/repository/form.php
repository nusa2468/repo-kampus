<?= $this->extend('layout/main_layout'); ?>

<?php
// Deteksi Mode: Edit atau Tambah
$isEdit = !empty($doc['id']);
$formAction = $isEdit ? '/repository/update/' . $doc['id'] : '/repository/create';
$pageTitle = $isEdit ? 'Edit Dokumen' : 'Tambah Karya Ilmiah';
$subtitle = $isEdit ? 'Perbarui metadata dokumen #' . $doc['id'] : 'Input dokumen baru ke repository';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION (Solid Dark with Orange-Green Accent) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-orange-500">
        <!-- Accent Line -->
        <div class="absolute bottom-0 left-0 w-1/2 h-2 bg-emerald-500 z-20"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-[11px] font-bold uppercase tracking-widest mb-4">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        Manajemen Dokumen
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black uppercase tracking-tight leading-tight mb-2">
                        <?= explode(' ', $pageTitle)[0] ?> <span class="text-emerald-500"><?= substr(strstr($pageTitle," "), 1) ?></span>
                    </h2>
                    <p class="text-slate-400 font-medium text-sm">
                        <?= $subtitle ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- NAVIGATION / BREADCRUMB -->
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 text-white/80">
                <li class="inline-flex items-center">
                    <a href="/dashboard" class="inline-flex items-center text-xs font-bold hover:text-campus-orange transition-colors">
                        <i class="fas fa-home mr-2"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right mx-2 text-[10px] opacity-50"></i>
                        <a href="/repository" class="text-xs font-bold hover:text-campus-orange transition-colors">Repository</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right mx-2 text-[10px] opacity-50"></i>
                        <span class="text-xs font-bold text-white bg-white/20 px-2 py-0.5 rounded"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Error Alert -->
        <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl shadow-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-bold">
                        <?= session()->getFlashdata('error') ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data" class="p-8 md:p-12">
                <?= csrf_field(); ?>
                
                <!-- Section Title -->
                <div class="flex items-center gap-3 mb-8 border-b border-slate-100 pb-4">
                    <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                        <i class="fas <?= $isEdit ? 'fa-edit' : 'fa-plus' ?>"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Informasi Dokumen</h3>
                        <p class="text-xs text-slate-500">Lengkapi detail karya ilmiah di bawah ini.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- LEFT COLUMN -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Dokumen</label>
                            <textarea name="title" rows="3" class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition font-semibold text-slate-700" placeholder="Masukkan judul lengkap..."><?= old('title', $doc['title'] ?? '') ?></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penulis</label>
                                <!-- PERBAIKAN: Input Penulis Jamak -->
                                <div class="relative">
                                    <input type="text" name="author" value="<?= old('author', $doc['author'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition font-bold text-slate-700 pr-10" placeholder="Penulis 1, Penulis 2, dst...">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                        <i class="fas fa-users text-xs"></i>
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 italic">* Pisahkan dengan koma (,) jika lebih dari satu.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tahun</label>
                                <input type="number" name="year" value="<?= old('year', $doc['year'] ?? date('Y')) ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition font-bold text-slate-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                            <div class="relative">
                                <select name="category_id" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition font-bold text-slate-700 appearance-none cursor-pointer">
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?= $c['id'] ?>" <?= (old('category_id', $doc['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Published At -->
                        <div class="grid grid-cols-2 gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                            <div>
                                <label class="block text-[10px] font-black text-orange-600 uppercase tracking-wider mb-2">Status Publikasi</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-2 rounded-lg bg-white border border-orange-200 focus:border-orange-500 focus:ring-0 text-sm font-bold text-slate-700 appearance-none">
                                        <option value="active" <?= (old('status', $doc['status'] ?? 'active') == 'active') ? 'selected' : '' ?>>Active (Tayang)</option>
                                        <option value="inactive" <?= (old('status', $doc['status'] ?? '') == 'inactive') ? 'selected' : '' ?>>Inactive (Sembunyi)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-orange-400">
                                        <i class="fas fa-check-circle text-xs"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-orange-600 uppercase tracking-wider mb-2">Tanggal Posting</label>
                                <?php
                                    $defaultDate = date('Y-m-d\TH:i');
                                    $dbDate = !empty($doc['published_at']) ? date('Y-m-d\TH:i', strtotime($doc['published_at'])) : $defaultDate;
                                    $value = old('published_at', $dbDate);
                                ?>
                                <input type="datetime-local" name="published_at" 
                                       value="<?= $value ?>" 
                                       class="w-full px-4 py-2 rounded-lg bg-white border border-orange-200 focus:border-orange-500 focus:ring-0 text-sm font-bold text-slate-700">
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-6">
                        
                        <!-- SMART UPLOAD SECTION -->
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Lampiran Dokumen</label>
                            
                            <div class="space-y-4">
                                <!-- Option A: File Upload -->
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 hover:border-emerald-400 transition-colors group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-red-100 text-red-500 rounded-lg flex items-center justify-center text-lg">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-xs font-bold text-slate-700 mb-1">Upload File PDF</p>
                                            <input type="file" name="file_repo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 transition-all cursor-pointer">
                                        </div>
                                    </div>
                                    <?php if($isEdit && !empty($doc['file_path'])): ?>
                                        <div class="mt-2 pl-[3.5rem] flex items-center gap-2">
                                            <span class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded border border-emerald-200 font-bold flex items-center gap-1">
                                                <i class="fas fa-check"></i> Terupload
                                            </span>
                                            <span class="text-[10px] text-slate-400 truncate max-w-[150px] font-mono"><?= $doc['file_path'] ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Divider -->
                                <div class="relative flex items-center py-1">
                                    <div class="flex-grow border-t border-slate-100"></div>
                                    <span class="flex-shrink-0 mx-3 text-[10px] font-black text-slate-300 uppercase tracking-widest">ATAU</span>
                                    <div class="flex-grow border-t border-slate-100"></div>
                                </div>

                                <!-- Option B: Link -->
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-400 transition-colors group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-lg">
                                            <i class="fas fa-link"></i>
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-xs font-bold text-slate-700 mb-1">Link Dokumen Eksternal</p>
                                            <input type="url" name="document_link" value="<?= old('document_link', $doc['document_link'] ?? '') ?>" 
                                                   class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-0 focus:border-blue-500 transition placeholder-slate-400 font-medium text-blue-600" 
                                                   placeholder="https://drive.google.com/file/d/...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Abstrak</label>
                            <textarea name="abstract" rows="5" class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition text-sm text-slate-600 leading-relaxed" placeholder="Tulis ringkasan dokumen..."><?= old('abstract', $doc['abstract'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kata Kunci</label>
                            <input type="text" name="keywords" value="<?= old('keywords', $doc['keywords'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-0 transition text-sm font-semibold text-slate-600" placeholder="Contoh: Akuntansi, Audit, Keuangan">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col md:flex-row justify-between items-center pt-8 mt-8 border-t border-slate-100 gap-4">
                    <?php if($isEdit): ?>
                    <a href="/repository/delete/<?= $doc['id'] ?>" onclick="return confirm('Pindahkan dokumen ini ke sampah?')" class="text-red-500 font-bold text-xs uppercase tracking-widest hover:text-red-700 flex items-center gap-2 transition">
                        <i class="fas fa-trash"></i> Hapus Dokumen
                    </a>
                    <?php else: ?>
                    <div></div> <!-- Spacer -->
                    <?php endif; ?>
                    
                    <div class="flex gap-4 w-full md:w-auto">
                        <a href="/repository" class="flex-1 md:flex-none px-8 py-3 rounded-xl font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 transition text-center uppercase text-xs tracking-widest">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 md:flex-none px-8 py-3 rounded-xl font-bold text-white bg-slate-900 hover:bg-emerald-600 transition shadow-lg hover:shadow-emerald-500/30 uppercase text-xs tracking-widest flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>