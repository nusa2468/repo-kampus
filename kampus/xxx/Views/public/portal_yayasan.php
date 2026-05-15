<?= $this->extend('layout/public_layout') ?>

<?= $this->section('content') ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-black px-6 py-20">
    <div class="max-w-7xl w-full">
        <!-- Header Utama -->
        <div class="text-center mb-16 animate-fade-in-down">
            <p class="text-sm font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-4">
                Selamat Datang di Portal
            </p>
            <h1 class="text-5xl md:text-6xl font-black text-gray-900 dark:text-white tracking-tight mb-6">
                <?= esc($settings['nama_yayasan'] ?? 'Yayasan Pendidikan') ?>
            </h1>
            <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 font-medium italic max-w-4xl mx-auto mb-8">
                "<?= esc($settings['motto'] ?? 'Membangun Peradaban dengan Ilmu dan Amal') ?>"
            </p>
            <div class="w-32 h-1 bg-gradient-to-r from-sky-500 to-emerald-500 rounded-full mx-auto"></div>
        </div>

        <!-- Unit Sekolah Cards - Dynamic Flex Layout (Center Alignment) -->
        <!-- UBAH: Dari Grid ke Flex agar item selalu rata tengah berapapun jumlahnya -->
        <div class="flex flex-wrap justify-center gap-8 mb-20">
            <?php
            // Definisi Style Visual (Hanya Warna & Ikon, Konten Teks dari DB)
            $styleMap = [
                'TK' => [
                    'color' => 'from-pink-500 to-rose-600',
                    'icon'  => 'fa-shapes',
                    'text'  => 'text-pink-600 dark:text-pink-400',
                ],
                'PAUD' => [
                    'color' => 'from-pink-500 to-rose-600',
                    'icon'  => 'fa-shapes',
                    'text'  => 'text-pink-600 dark:text-pink-400',
                ],
                'SD' => [
                    'color' => 'from-amber-500 to-orange-600',
                    'icon'  => 'fa-child',
                    'text'  => 'text-amber-600 dark:text-amber-400',
                ],
                'MI' => [
                    'color' => 'from-amber-500 to-orange-600',
                    'icon'  => 'fa-child',
                    'text'  => 'text-amber-600 dark:text-amber-400',
                ],
                'SMP' => [
                    'color' => 'from-emerald-500 to-teal-600',
                    'icon'  => 'fa-user-graduate',
                    'text'  => 'text-emerald-600 dark:text-emerald-400',
                ],
                'MTS' => [
                    'color' => 'from-emerald-500 to-teal-600',
                    'icon'  => 'fa-user-graduate',
                    'text'  => 'text-emerald-600 dark:text-emerald-400',
                ],
                'SMA' => [
                    'color' => 'from-sky-500 to-blue-600',
                    'icon'  => 'fa-university',
                    'text'  => 'text-sky-600 dark:text-sky-400',
                ],
                'MA' => [
                    'color' => 'from-sky-500 to-blue-600',
                    'icon'  => 'fa-university',
                    'text'  => 'text-sky-600 dark:text-sky-400',
                ],
                'SMK' => [
                    'color' => 'from-violet-500 to-purple-600',
                    'icon'  => 'fa-tools',
                    'text'  => 'text-violet-600 dark:text-violet-400',
                ],
            ];

            // Render Loop
            if (!empty($units) && is_array($units)) :
                foreach ($units as $u):
                    $kode = strtoupper($u['kode_jenjang'] ?? '');
                    
                    if ($kode === 'GLOBAL') continue;

                    // 1. Ambil Style Visual
                    $style = $styleMap[$kode] ?? [
                        'color' => 'from-slate-500 to-gray-600',
                        'icon'  => 'fa-school',
                        'text'  => 'text-slate-600 dark:text-slate-400',
                    ];
                    
                    // 2. Ambil Konten Dinamis dari Settings
                    $config = $u['config'] ?? [];
                    $namaUnit = $config['nama_sekolah'] ?? $u['nama_jenjang'] ?? "Unit $kode";
                    $mottoUnit = $config['motto'] ?? 'Berprestasi & Berakhlak';
                    $descUnit = $config['deskripsi_singkat'] ?? 'Layanan pendidikan berkualitas untuk membangun generasi masa depan yang unggul.';

            ?>
                <!-- 
                    UBAH: Item Width Responsive 
                    Mobile: w-full (100%)
                    Tablet: w-[48%] (2 per baris)
                    Desktop: w-[31%] (3 per baris) 
                    Ini memastikan centering bekerja sempurna dengan flexbox
                -->
                <div class="w-full md:w-[48%] lg:w-[31%] group bg-white dark:bg-gray-800 rounded-3xl shadow-lg hover:shadow-2xl border border-gray-100 dark:border-white/10 overflow-hidden transition-all duration-500 hover:-translate-y-4 flex flex-col">
                    <div class="h-2 bg-gradient-to-r <?= $style['color'] ?>"></div>
                    <div class="p-10 text-center flex flex-col h-full">
                        <div class="w-20 h-20 mx-auto mb-8 rounded-2xl bg-gradient-to-br <?= $style['color'] ?> text-white flex items-center justify-center shadow-xl transform group-hover:rotate-6 transition-transform duration-500">
                            <i class="fas <?= $style['icon'] ?> text-2xl"></i>
                        </div>
                        
                        <h3 class="text-2xl font-black text-gray-900 dark:text-white mb-3">
                            <?= esc($namaUnit) ?>
                        </h3>
                        
                        <span class="inline-block px-4 py-2 mb-6 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-black text-xs uppercase tracking-widest self-center">
                            <?= esc($mottoUnit) ?>
                        </span>
                        
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed mb-8 flex-grow">
                            <?= esc($descUnit) ?>
                        </p>
                        
                        <div class="space-y-3 mt-auto">
                            <!-- Link ke Landing Page Unit -->
                            <a href="<?= base_url(strtolower($kode)) ?>"
                               class="block w-full py-4 bg-gradient-to-r <?= $style['color'] ?> text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-lg hover:shadow-xl transition-all active:scale-98">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Kunjungi Website
                            </a>
                            
                            <!-- Link Login Spesifik -->
                            <a href="<?= base_url('login') ?>"
                               class="block text-center text-xs font-bold <?= $style['text'] ?> hover:underline mt-2">
                                <i class="fas fa-sign-in-alt mr-1"></i>
                                Login Staff / Siswa
                            </a>
                        </div>
                    </div>
                </div>
            <?php 
                endforeach; 
            else:
            ?>
                <!-- Tampilan Jika Belum Ada Data Unit Aktif -->
                <div class="w-full text-center py-12 bg-white rounded-3xl border border-dashed border-gray-300">
                    <i class="fas fa-school text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 font-bold">Belum ada unit sekolah yang diaktifkan.</p>
                    <p class="text-xs text-gray-400">Silakan login sebagai admin untuk mengatur Master Data Jenjang.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Footer Portal -->
        <div class="text-center text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-800 pt-8">
            <p class="text-2xl font-black text-gray-900 dark:text-white mb-2">
                <?= esc($settings['nama_yayasan'] ?? 'Yayasan Pendidikan') ?>
            </p>
            <p class="text-sm mb-8 flex items-center justify-center gap-2">
                <i class="fas fa-map-marker-alt text-red-500"></i>
                <?= esc($settings['alamat'] ?? 'Jl. Pendidikan Utama No. 01') ?>
            </p>
            <p class="text-[10px] uppercase tracking-widest opacity-70">
                &copy; <?= date('Y') ?> • Managed by ICT Team • All Rights Reserved
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in-down {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fade-in-down 0.8s ease-out forwards;
    }
</style>

<?= $this->endSection() ?>