<?= $this->extend('layout/main_layout'); ?>

<?php
/**
 * View Form Tahun Akademik - Vision 2035 Standard
 * Lokasi: app/Views/academic/config/form_year.php
 */

// Logika Deteksi Mode (Tambah vs Edit)
$isEdit = !empty($year['id']);
$formAction = $isEdit ? '/academic/config/update_year/' . $year['id'] : '/academic/config/create_year';
$pageTitle = $isEdit ? 'Edit Tahun Akademik' : 'Tambah Tahun Akademik';
?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION (Vision 2035 Style) -->
    <div class="bg-slate-900 relative pt-12 pb-24 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <!-- Abstract Graphics Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i> Home</a>
                <span class="mx-3 opacity-30">/</span>
                <a href="/academic/config" class="hover:text-white transition">Konfigurasi</a>
                <span class="mx-3 opacity-30">/</span>
                <span class="text-campus-orange"><?= $isEdit ? 'Edit' : 'Baru' ?></span>
            </nav>

            <div class="max-w-2xl text-white">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold uppercase tracking-widest mb-4 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-campus-orange animate-pulse"></span>
                    Academic Cycle Setup
                </div>
                <h1 class="text-3xl md:text-5xl font-black leading-tight mb-4">
                    <?= $pageTitle ?>
                </h1>
                <p class="text-slate-400 font-medium text-sm">
                    Mendefinisikan periode semester baru untuk proses registrasi, pengisian KRS, dan jadwal perkuliahan secara sistematis.
                </p>
            </div>
        </div>
    </div>

    <!-- 2. MAIN FORM CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        <div class="max-w-2xl mx-auto bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            
            <form action="<?= $formAction ?>" method="post" class="p-8 md:p-12 space-y-8">
                <?= csrf_field() ?>

                <div class="space-y-6">
                    <!-- Nama Tahun Akademik -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1 tracking-widest">Nama Tahun Akademik</label>
                        <div class="relative">
                            <input type="text" name="name" value="<?= old('name', $year['name'] ?? '') ?>" 
                                   class="w-full px-5 py-4 rounded-xl border border-slate-200 font-bold text-slate-700 text-lg focus:border-campus-orange focus:ring-0 transition placeholder-slate-300" 
                                   placeholder="Contoh: 2026/2027" required>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-300">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                        <p class="text-[9px] text-slate-400 mt-2 ml-1 italic">* Gunakan format YYYY/YYYY (Tahun Mulai / Tahun Selesai)</p>
                    </div>

                    <!-- Semester -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1 ml-1 tracking-widest">Semester</label>
                        <div class="relative">
                            <select name="semester" class="w-full px-5 py-4 rounded-xl border border-slate-200 bg-white font-bold text-slate-700 focus:border-campus-orange transition cursor-pointer appearance-none">
                                <option value="Ganjil" <?= (old('semester', $year['semester'] ?? '') == 'Ganjil') ? 'selected' : '' ?>>Semester Ganjil</option>
                                <option value="Genap" <?= (old('semester', $year['semester'] ?? '') == 'Genap') ? 'selected' : '' ?>>Semester Genap</option>
                                <option value="Pendek" <?= (old('semester', $year['semester'] ?? '') == 'Pendek') ? 'selected' : '' ?>>Semester Antara (Pendek)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-300">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Info Alert -->
                    <div class="p-5 bg-orange-50 rounded-2xl border border-orange-100 flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-200 flex items-center justify-center text-orange-600 shrink-0 shadow-sm">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-orange-800 mb-1">Status Perencanaan</p>
                            <p class="text-[11px] text-orange-700 leading-relaxed">
                                Tahun ajaran baru secara default akan disimpan dengan status <strong>"Perencanaan"</strong>. Anda harus mengaktifkannya secara manual melalui tombol "Aktifkan" di halaman daftar untuk memulai siklus akademik yang berjalan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <div class="pt-8 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="/academic/config" class="px-8 py-3 rounded-xl bg-white border border-slate-200 text-slate-500 font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-10 py-3 rounded-xl bg-slate-900 text-white font-bold text-xs uppercase tracking-wider hover:bg-campus-green transition shadow-xl hover:shadow-emerald-500/30 flex items-center gap-2 border-b-4 border-slate-700 active:border-b-0 active:translate-y-1">
                        <i class="fas fa-save"></i> <?= $isEdit ? 'Update Data' : 'Simpan Tahun' ?>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>