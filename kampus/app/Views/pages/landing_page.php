<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'POLMET SUMATRA - Politeknik Metalurgi Sumatra'; ?></title>
    
    <!-- Tailwind CSS 3.4 via CDN for development -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js untuk fitur Interaktif (Mobile Menu) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'campus-orange': '#f97316', // Orange-500
                        'campus-green': '#15803d',  // Green-700
                        'campus-dark': '#1e293b',   // Slate-800
                    },
                    animation: {
                        'pulse-slow': 'pulse 8s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        
        .abstract-vision {
            background: radial-gradient(circle at 20% 30%, rgba(249, 115, 22, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(21, 128, 61, 0.15) 0%, transparent 50%),
                        #0f172a;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Mencegah kedipan saat load Alpine.js */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen overflow-x-hidden">

    <!-- VISION 2035 ILLUSTRATION: 1 FULL SCREEN (Only show on Home Page) -->
    <?php if(uri_string() == '' || uri_string() == 'home'): ?>
    <section class="min-h-[100svh] w-full relative overflow-hidden flex items-center justify-center abstract-vision py-20 lg:py-0">
        <!-- Digital Grid Pattern -->
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <!-- Abstract Shapes (Energi & Kreativitas vs Stabilitas) -->
        <div class="absolute top-1/4 -left-20 w-64 h-64 md:w-96 md:h-96 bg-campus-orange/30 rounded-full blur-[80px] md:blur-[120px] animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 -right-20 w-64 h-64 md:w-96 md:h-96 bg-campus-green/30 rounded-full blur-[80px] md:blur-[120px] animate-pulse-slow"></div>

        <div class="container mx-auto px-6 relative z-10 text-center mt-10 md:mt-0">
            <div class="inline-block mb-6 animate-float">
                <div class="glass-card px-4 py-1.5 md:px-6 md:py-2 rounded-full border border-white/20">
                    <span class="text-campus-orange font-black tracking-[0.2em] md:tracking-[0.3em] text-xs md:text-sm uppercase italic">Vision 2035</span>
                </div>
            </div>

            <!-- Diubah ukurannya agar muat di layar HP (text-4xl/5xl untuk mobile) -->
            <h1 class="text-4xl sm:text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 md:mb-8 tracking-tighter leading-tight">
                POLMET <br class="sm:hidden"><span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-campus-green">SUMATRA</span>
            </h1>
            
            <p class="text-lg sm:text-xl md:text-3xl font-light text-slate-400 mb-12 tracking-wide uppercase px-4">
                Pionir Hilirisasi Mineral & Metalurgi
            </p>

            <!-- 4 Keywords Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 max-w-5xl mx-auto">
                <div class="glass-card p-4 md:p-6 rounded-2xl group hover:border-campus-orange transition duration-500">
                    <p class="text-campus-orange text-[10px] md:text-xs font-bold uppercase tracking-widest mb-1 md:mb-2">Pilar I</p>
                    <h3 class="text-white font-bold text-sm md:text-lg">Energi Industri</h3>
                </div>
                <div class="glass-card p-4 md:p-6 rounded-2xl group hover:border-campus-orange transition duration-500">
                    <p class="text-campus-orange text-[10px] md:text-xs font-bold uppercase tracking-widest mb-1 md:mb-2">Pilar II</p>
                    <h3 class="text-white font-bold text-sm md:text-lg">Inovasi Teknologi</h3>
                </div>
                <div class="glass-card p-4 md:p-6 rounded-2xl group hover:border-campus-green transition duration-500">
                    <p class="text-campus-green text-[10px] md:text-xs font-bold uppercase tracking-widest mb-1 md:mb-2">Pilar III</p>
                    <h3 class="text-white font-bold text-sm md:text-lg">Hilirisasi Mineral</h3>
                </div>
                <div class="glass-card p-4 md:p-6 rounded-2xl group hover:border-campus-green transition duration-500">
                    <p class="text-campus-green text-[10px] md:text-xs font-bold uppercase tracking-widest mb-1 md:mb-2">Pilar IV</p>
                    <h3 class="text-white font-bold text-sm md:text-lg line-clamp-1">Keberlanjutan</h3>
                </div>
            </div>

            <div class="mt-16 animate-bounce hidden md:block">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.5em] mb-4 text-center"><a href="#profil">Scroll Ke Bawah</a></p>
                <div class="w-px h-12 bg-gradient-to-b from-white/20 to-transparent mx-auto"></div>
            </div>
        </div>

        <!-- Futuristic Abstract Element -->
        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
            <svg class="w-full max-w-4xl opacity-10" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="url(#grad1)" d="M44.7,-76.4C58.1,-69.2,69.2,-58.1,76.4,-44.7C83.6,-31.3,86.9,-15.7,85.2,-0.9C83.6,13.8,77.1,27.7,68.4,40.1C59.7,52.4,48.8,63.2,35.7,70.9C22.6,78.6,7.3,83.1,-7.9,81.7C-23.1,80.3,-38.3,73,-51,62.8C-63.7,52.6,-73.9,39.6,-79.8,24.8C-85.7,10,-87.3,-6.6,-83.4,-21.8C-79.5,-37,-70.1,-50.7,-57.8,-58.5C-45.5,-66.3,-30.3,-68.2,-16.4,-73.4C-2.5,-78.6,10.2,-87.1,24.3,-88.1C38.4,-89.1,53.8,-82.6,44.7,-76.4Z" transform="translate(100 100)" />
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#f97316;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#15803d;stop-opacity:1" />
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </section>
    <?php endif; ?>

    <!-- Top Bar (Hidden on small mobile) -->
    <div class="bg-campus-green text-white py-2 text-xs md:text-sm hidden md:block relative z-20">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex space-x-4">
                <span class="flex items-center">📍 Kawasan Industri Mineral, Sumatra</span>
                <span class="flex items-center">📧 info@polmetsumatra.ac.id</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-campus-orange transition">SIAKAD</a>
                <a href="#" class="hover:text-campus-orange transition">E-Library</a>
                <a href="#" class="hover:text-campus-orange transition">E-Journal</a>
            </div>
        </div>
    </div>

    <!-- Navigation dengan ALPINE.JS untuk state Mobile Menu -->
    <nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b-2 border-campus-orange/20 shadow-sm relative">
        <div class="container mx-auto px-4 md:px-6 py-3 md:py-4 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="<?= site_url('/') ?>" class="flex items-center space-x-3 z-50">
                <div class="h-10 w-10 bg-gradient-to-br from-campus-orange to-campus-green rounded-lg flex items-center justify-center text-white font-bold text-xl">PM</div>
                <div>
                    <h1 class="text-lg md:text-xl font-extrabold leading-none text-campus-dark uppercase tracking-tighter">POLITEKNIK <span class="text-campus-orange">METALURGI</span> <span class="text-campus-green">SUMATRA</span></h1>
                    <p class="text-[9px] md:text-[10px] text-slate-500 font-semibold uppercase tracking-widest">Polmet Sumatra</p>
                </div>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-6 font-semibold text-slate-600 text-sm">
                <a href="#profil" class="hover:text-campus-green transition">Profil</a>
                <a href="#akademik" class="hover:text-campus-green transition">Akademik</a>
                <a href="#prodi" class="hover:text-campus-orange transition">Program Studi</a>
                <a href="#kerjasama" class="hover:text-campus-orange transition">Kerjasama</a>
                
                <div class="flex items-center space-x-3 ml-2 pl-4 border-l border-slate-200">
                    <a href="#pmb" class="bg-campus-orange text-white px-5 py-2 rounded-full hover:bg-orange-600 shadow-lg shadow-orange-500/30 transition font-bold">PMB Karyawan</a>
                    
                    <?php if(session()->get('isLoggedIn')): ?>
                        <a href="<?= site_url('dashboard') ?>" class="flex items-center space-x-2 bg-slate-100 text-campus-dark px-4 py-2 rounded-full hover:bg-slate-200 transition font-bold border border-slate-200">
                            Dashboard
                        </a>
                    <?php else: ?>
                        <!-- LINK LOGIN DIPERBAIKI DI SINI -->
                        <a href="<?= site_url('login') ?>" class="flex items-center space-x-2 bg-campus-dark text-white px-5 py-2 rounded-full hover:bg-slate-800 shadow-lg shadow-slate-900/20 transition font-bold cursor-pointer">
                            Login SSO
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hamburger Button (Mobile) -->
            <button @click="open = !open" class="lg:hidden text-campus-dark p-2 focus:outline-none z-50">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-campus-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak 
             @click.away="open = false"
             class="absolute top-full left-0 w-full bg-white shadow-2xl border-t border-slate-100 lg:hidden flex flex-col pt-2 pb-6 px-6 space-y-4">
            
            <a href="#profil" @click="open = false" class="block py-2 text-slate-700 font-bold hover:text-campus-green border-b border-slate-50">Profil</a>
            <a href="#akademik" @click="open = false" class="block py-2 text-slate-700 font-bold hover:text-campus-green border-b border-slate-50">Akademik</a>
            <a href="#prodi" @click="open = false" class="block py-2 text-slate-700 font-bold hover:text-campus-orange border-b border-slate-50">Program Studi</a>
            <a href="#kerjasama" @click="open = false" class="block py-2 text-slate-700 font-bold hover:text-campus-orange border-b border-slate-50">Kerjasama</a>
            
            <div class="flex flex-col space-y-3 mt-4 pt-4 border-t border-slate-100">
                <a href="#pmb" @click="open = false" class="w-full text-center bg-campus-orange text-white px-5 py-3 rounded-xl shadow-md transition font-bold">PMB Khusus Karyawan</a>
                
                <?php if(session()->get('isLoggedIn')): ?>
                    <a href="<?= site_url('dashboard') ?>" class="text-center bg-slate-100 text-campus-dark px-4 py-3 rounded-xl font-bold">Dashboard</a>
                <?php else: ?>
                    <!-- LINK LOGIN MOBILE DIPERBAIKI DI SINI -->
                    <a href="<?= site_url('login') ?>" class="text-center bg-campus-dark text-white px-4 py-3 rounded-xl font-bold shadow-md cursor-pointer">Login SSO</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow w-full">
        
        <?php if(uri_string() == '' || uri_string() == 'home' || uri_string() == '/'): ?>
        <!-- SECTION 1: PROFIL (VISI, MISI, TAGLINE, SEJARAH) -->
        <section id="profil" class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="max-w-3xl mx-auto text-center mb-16">
                    <span class="text-campus-orange font-bold tracking-widest uppercase text-sm">Tentang Kami</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-campus-dark mt-2 mb-4">Politeknik Metalurgi Sumatra</h2>
                    <p class="text-xl text-campus-green font-semibold italic">"Menempa Logam, Membangun Peradaban."</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <!-- Sejarah -->
                    <div class="space-y-6">
                        <h3 class="text-2xl font-bold text-campus-dark border-b-2 border-campus-orange inline-block pb-2">Sejarah Singkat</h3>
                        <p class="text-slate-600 leading-relaxed text-justify">
                            Didirikan sebagai respons strategis terhadap mandat Undang-Undang No. 3 Tahun 2020 tentang hilirisasi mineral, <strong>Polmet Sumatra</strong> lahir untuk menjembatani kesenjangan antara ketersediaan sumber daya alam melimpah di Sumatra dengan kebutuhan tenaga kerja ahli di sektor Smelter dan pengolahan. Kami merupakan institusi pendidikan tinggi pionir yang memfokuskan diri 100% pada rantai nilai industri metalurgi, mulai dari ekstraksi hingga menjadi produk akhir.
                        </p>
                    </div>

                    <!-- Visi & Misi -->
                    <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50">
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-campus-dark mb-3 flex items-center gap-2">
                                <span class="bg-campus-orange w-8 h-8 rounded-full flex items-center justify-center text-white">V</span> Visi
                            </h3>
                            <p class="text-slate-600 italic">"Menjadi pusat keunggulan pendidikan vokasi metalurgi terkemuka di Asia Tenggara yang berwawasan lingkungan pada tahun 2035."</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-campus-dark mb-3 flex items-center gap-2">
                                <span class="bg-campus-green w-8 h-8 rounded-full flex items-center justify-center text-white">M</span> Misi
                            </h3>
                            <ul class="space-y-3 text-slate-600">
                                <li class="flex gap-3"><span class="text-campus-orange">✓</span> Menyelenggarakan pendidikan terapan berstandar industri di bidang metalurgi dan pengolahan mineral.</li>
                                <li class="flex gap-3"><span class="text-campus-orange">✓</span> Melaksanakan riset terapan dan inovasi teknologi yang mendukung efisiensi pabrik Smelter.</li>
                                <li class="flex gap-3"><span class="text-campus-orange">✓</span> Membangun kolaborasi Link & Match yang kuat dengan industri pertambangan global.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: AKADEMIK -->
        <section id="akademik" class="py-20 bg-slate-100 border-t border-slate-200">
            <div class="container mx-auto px-6 text-center">
                <span class="text-campus-green font-bold tracking-widest uppercase text-sm">Sistem Pembelajaran</span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-campus-dark mt-2 mb-12">Akademik Terapan <span class="text-campus-orange">Industri</span></h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-orange-100 text-campus-orange rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-campus-dark mb-3">70% Praktik Lapangan</h3>
                        <p class="text-slate-500 text-sm">Kurikulum dirancang khusus agar mahasiswa lebih banyak berada di laboratorium dan lapangan (Pabrik/Smelter) dibandingkan di ruang kelas teori.</p>
                    </div>
                    <!-- Feature 2 -->
                    <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 transform md:-translate-y-4">
                        <div class="w-16 h-16 bg-green-100 text-campus-green rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-campus-dark mb-3">Teaching Factory</h3>
                        <p class="text-slate-500 text-sm">Fasilitas kampus dilengkapi dengan Mini Smelter dan Laboratorium Metalurgi terakreditasi sebagai simulasi langsung lingkungan pabrik.</p>
                    </div>
                    <!-- Feature 3 -->
                    <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-slate-100 text-campus-dark rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-campus-dark mb-3">Sertifikasi Kompetensi</h3>
                        <p class="text-slate-500 text-sm">Lulusan dibekali sertifikat keahlian spesifik dari BNSP (Badan Nasional Sertifikasi Profesi) yang diakui oleh industri tambang nasional & internasional.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: PROGRAM STUDI -->
        <section id="prodi" class="py-20 bg-campus-dark text-white relative overflow-hidden">
            <!-- Background pattern -->
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center mb-16">
                    <span class="text-campus-orange font-bold tracking-widest uppercase text-sm">Fakultas Terapan</span>
                    <h2 class="text-3xl md:text-5xl font-extrabold mt-2 mb-4">Program Studi Unggulan</h2>
                    <p class="text-slate-400 max-w-2xl mx-auto">Dirancang secara spesifik berdasarkan analisis "Link & Match" untuk menjawab kebutuhan SDM operasional pada pabrik pengolahan mineral (Smelter).</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Prodi 1 -->
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700 hover:border-campus-orange transition group">
                        <div class="bg-campus-orange text-white text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">Diploma 4 / Sarjana Terapan</div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-campus-orange transition">Teknologi Metalurgi</h3>
                        <p class="text-slate-400 text-sm mb-4 border-b border-slate-700 pb-4">Fokus pada ekstraksi mineral, proses peleburan (smelting), dan pemurnian logam dasar. Ini merupakan keilmuan inti dari pabrik pengolahan.</p>
                        <p class="text-xs text-slate-500 font-semibold uppercase">Relevansi: Inti Operasional Pabrik</p>
                    </div>
                    <!-- Prodi 2 -->
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700 hover:border-campus-green transition group">
                        <div class="bg-campus-green text-white text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">Diploma 4 / Sarjana Terapan</div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-campus-green transition">Teknologi Kimia Industri</h3>
                        <p class="text-slate-400 text-sm mb-4 border-b border-slate-700 pb-4">Mempelajari pengolahan material menggunakan reaksi kimia dan teknik kontrol kualitas (Quality Control) di laboratorium terpadu.</p>
                        <p class="text-xs text-slate-500 font-semibold uppercase">Relevansi: Operasional Pemurnian Kimia</p>
                    </div>
                    <!-- Prodi 3 -->
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700 hover:border-blue-400 transition group">
                        <div class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">Diploma 4 / Sarjana Terapan</div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition">Teknologi Rekayasa Otomasi</h3>
                        <p class="text-slate-400 text-sm mb-4 border-b border-slate-700 pb-4">Keahlian sistem kontrol robotik, PLC, dan instrumen digital di lini produksi untuk modernisasi pabrik yang efisien dan otomatis.</p>
                        <p class="text-xs text-slate-500 font-semibold uppercase">Relevansi: Modernisasi & Kontrol Digital</p>
                    </div>
                    <!-- Prodi 4 -->
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700 hover:border-yellow-400 transition group lg:col-start-1 lg:col-end-2">
                        <div class="bg-yellow-600 text-white text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">Diploma 3 (Ahli Madya)</div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-yellow-400 transition">Teknik Perawatan Mesin Industri</h3>
                        <p class="text-slate-400 text-sm mb-4 border-b border-slate-700 pb-4">Mencetak teknisi andal untuk perawatan (maintenance) alat-alat berat pengolah mineral seperti crusher, kiln, dan conveyor belt.</p>
                        <p class="text-xs text-slate-500 font-semibold uppercase">Relevansi: Menjamin Umur Mesin Pabrik</p>
                    </div>
                    <!-- Prodi 5 -->
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700 hover:border-purple-400 transition group lg:col-start-2 lg:col-end-3">
                        <div class="bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">Diploma 4 / Sarjana Terapan</div>
                        <h3 class="text-xl font-bold mb-2 group-hover:text-purple-400 transition">Logistik Pertambangan & Mineral</h3>
                        <p class="text-slate-400 text-sm mb-4 border-b border-slate-700 pb-4">Mengelola rantai pasok (Supply Chain) sejak dari tapak tambang, distribusi ke pabrik, hingga logistik pengiriman ekspor bahan jadi.</p>
                        <p class="text-xs text-slate-500 font-semibold uppercase">Relevansi: Efisiensi Distribusi & Stok</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: KERJASAMA INDUSTRI -->
        <section id="kerjasama" class="py-20 bg-white">
            <div class="container mx-auto px-6 text-center">
                <span class="text-campus-orange font-bold tracking-widest uppercase text-sm">Sinergi</span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-campus-dark mt-2 mb-6">Jejaring Industri & Smelter</h2>
                <p class="text-slate-600 max-w-2xl mx-auto mb-12">Polmet Sumatra bermitra langsung dengan berbagai kawasan industri dan perusahaan pemurnian mineral untuk memastikan penempatan magang (On the Job Training) dan penyerapan kerja lulusan.</p>
                
                <!-- Mockup Logos -->
                <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-50 grayscale hover:grayscale-0 transition duration-500">
                    <div class="text-2xl font-black font-serif tracking-tighter">MINERAL<span class="text-campus-orange">CORP</span></div>
                    <div class="text-2xl font-black font-sans tracking-widest">SUMATRA<span class="text-campus-green">SMELT</span></div>
                    <div class="text-2xl font-black flex items-center gap-1"><div class="w-6 h-6 bg-slate-800 rounded-sm"></div> GLOBAL METALS</div>
                    <div class="text-2xl font-black italic">MINING<span class="text-blue-600">TECH</span></div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: ADMISSION / PMB KHUSUS KARYAWAN -->
        <section id="pmb" class="py-20 bg-gradient-to-br from-campus-orange to-orange-700 text-white relative overflow-hidden">
            <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-1/4 translate-y-1/4">
                <svg width="400" height="400" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="container mx-auto px-6 relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
                <div class="w-full md:w-3/5 space-y-6">
                    <div class="bg-white/20 px-4 py-2 rounded-lg inline-block font-bold tracking-widest text-sm uppercase">Penerimaan Mahasiswa Baru</div>
                    <h2 class="text-4xl md:text-5xl font-black leading-tight">Jalur Khusus Calon Karyawan & Karyawan Industri</h2>
                    <p class="text-orange-100 text-lg leading-relaxed">
                        Tingkatkan jenjang karir Anda! Polmet Sumatra membuka program *Upskilling* dan Rekrutmen Terintegrasi. Program ini didesain khusus bagi pekerja lapangan di Smelter yang ingin meraih gelar Diploma, atau bagi masyarakat umum yang mencari program <strong>Ikatan Dinas</strong> (Lulus Langsung Kerja).
                    </p>
                    <ul class="space-y-3 font-semibold text-white/90">
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Jadwal Kuliah Fleksibel (Shift Classes)</li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Pengakuan Pengalaman Kerja (RPL)</li>
                        <li class="flex items-center gap-3"><svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Subsidi Biaya Pendidikan dari Perusahaan Mitra</li>
                    </ul>
                </div>
                
                <div class="w-full md:w-2/5">
                    <div class="bg-white text-slate-800 p-8 rounded-3xl shadow-2xl flex flex-col items-center justify-center text-center">
                        <div class="w-20 h-20 bg-orange-100 text-campus-orange rounded-full flex items-center justify-center mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-3 text-campus-dark">Siap Bergabung?</h3>
                        <p class="text-slate-500 mb-8 leading-relaxed">Amankan kuota kelas Karyawan Batch I untuk semester ini. Pendaftaran dilakukan secara terpusat melalui portal PMB.</p>
                        
                        <!-- PERBAIKAN HTML LINK PENDAFTARAN -->
                        <a href="<?= site_url('pmb') ?>" class="w-full bg-campus-dark text-white font-bold py-4 px-6 rounded-xl hover:bg-slate-800 transition shadow-lg flex items-center justify-center gap-2 group cursor-pointer">
                            <span>Buka Halaman Pendaftaran</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Content untuk halaman lain (seperti form Login/Dashboard) akan dimuat di sini -->
        <?= $this->renderSection('content'); ?>

    </main>

    <!-- Footer -->
    <footer class="bg-campus-dark text-white pt-12 md:pt-16 pb-8">
        <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 md:gap-12 border-b border-slate-700 pb-12">
            <div class="space-y-4">
                <h3 class="text-2xl font-bold uppercase"><span class="text-campus-orange">POLMET</span> SUMATRA</h3>
                <p class="text-slate-400 text-sm leading-relaxed italic">"Mencetak SDM unggul dan siap kerja di bidang metalurgi, pengolahan mineral, dan hilirisasi industri untuk mendukung kemajuan Sumatra dan Indonesia."</p>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4 text-campus-green">Program Studi Unggulan</h4>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li><a href="#prodi" class="hover:text-campus-orange transition">D4 Teknologi Metalurgi</a></li>
                    <li><a href="#prodi" class="hover:text-campus-orange transition">D4 Teknologi Kimia Industri</a></li>
                    <li><a href="#prodi" class="hover:text-campus-orange transition">D4 Teknologi Rekayasa Otomasi</a></li>
                    <li><a href="#prodi" class="hover:text-campus-orange transition">D3 Teknik Perawatan Mesin Industri</a></li>
                    <li><a href="#prodi" class="hover:text-campus-orange transition">D4 Logistik Pertambangan & Mineral</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4 text-campus-green">Tautan Penting</h4>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li><a href="#" class="hover:text-campus-orange transition">Kalender Akademik</a></li>
                    <li><a href="#kerjasama" class="hover:text-campus-orange transition">Pusat Karir & Link-Match Industri</a></li>
                    <li><a href="#" class="hover:text-campus-orange transition">Portal Alumni</a></li>
                    <li><a href="<?= site_url('portal/repository') ?>" class="hover:text-campus-orange transition">Repository</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4 text-campus-green">Hubungi Kami</h4>
                <div class="space-y-3 text-slate-400 text-sm">
                    <p class="flex items-start gap-2"><span class="mt-0.5">📍</span> <span>Kawasan Industri Mineral, Sumatra, Indonesia</span></p>
                    <p class="flex items-start gap-2"><span class="mt-0.5">📧</span> <span>info@polmetsumatra.ac.id</span></p>
                </div>
            </div>
        </div>
        <div class="container mx-auto px-6 pt-8 flex flex-col md:flex-row justify-between items-center text-slate-500 text-[10px] md:text-xs uppercase tracking-widest text-center md:text-left gap-4">
            <p>&copy; 2026 Politeknik Metalurgi Sumatra (POLMET SUMATRA). All Rights Reserved.</p>
            <div class="flex space-x-6 font-bold">
                <a href="#" class="hover:text-white transition">Instagram</a>
                <a href="#" class="hover:text-white transition">LinkedIn</a>
                <a href="#" class="hover:text-white transition">YouTube</a>
            </div>
        </div>
    </footer>

</body>
</html>