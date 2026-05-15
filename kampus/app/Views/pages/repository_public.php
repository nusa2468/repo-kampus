<?= $this->extend('pages/landing_page'); ?>

<?= $this->section('content'); ?>
<section class="min-h-screen w-full relative overflow-hidden flex flex-col items-center justify-center abstract-vision pt-20">
    <!-- Digital Grid Pattern -->
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
    
    <!-- Abstract Shapes -->
    <div class="absolute top-1/4 -left-20 w-96 h-96 bg-campus-orange/30 rounded-full blur-[120px] animate-pulse-slow"></div>
    <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-campus-green/30 rounded-full blur-[120px] animate-pulse-slow"></div>

    <div class="container mx-auto px-6 relative z-10 text-center">
        
        <!-- Brand Badge -->
        <div class="inline-block mb-6 animate-float">
            <div class="glass-card px-6 py-2 rounded-full border border-white/20">
                <span class="text-campus-orange font-black tracking-[0.3em] text-xs uppercase italic">Digital Library Portal</span>
            </div>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-7xl font-black text-white mb-6 tracking-tighter leading-tight">
            AKSES <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-campus-green">KNOWLEDGE</span>
            <br>STIE TUNAS NUSANTARA
        </h1>
        
        <p class="text-lg md:text-xl font-light text-slate-400 mb-10 tracking-wide max-w-2xl mx-auto">
            Temukan ribuan Skripsi, Tesis, Jurnal, dan Karya Ilmiah civitas akademika untuk referensi penelitian Anda.
        </p>

        <!-- SEARCH BAR UTAMA (Portal Access) -->
        <div class="w-full max-w-3xl mx-auto mb-16 relative group z-20">
            <div class="absolute -inset-1 bg-gradient-to-r from-campus-orange via-yellow-500 to-campus-green rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-1000 group-hover:duration-200"></div>
            
            <form action="/repository" method="get" class="relative flex items-center glass-search p-2 rounded-2xl shadow-2xl">
                <div class="pl-4 pr-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" 
                       class="w-full bg-transparent border-none outline-none text-slate-800 font-bold text-lg placeholder-slate-400 h-12" 
                       placeholder="Kata kunci, judul, atau nama penulis..."
                       autocomplete="off">
                
                <button type="submit" class="hidden md:block ml-2 bg-slate-900 text-white px-8 py-3 rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-campus-orange transition-colors shadow-lg">
                    Cari
                </button>
            </form>
            
            <!-- Quick Tags -->
            <div class="mt-4 flex flex-wrap justify-center gap-3 text-xs font-bold text-slate-500">
                <span class="uppercase tracking-widest opacity-50 pt-0.5">Tren Pencarian:</span>
                <a href="/repository?search=Digital+Marketing" class="hover:text-campus-orange transition decoration-campus-orange hover:underline underline-offset-4">Digital Marketing</a>
                <a href="/repository?search=Audit" class="hover:text-campus-green transition decoration-campus-green hover:underline underline-offset-4">Audit</a>
                <a href="/repository?search=UMKM" class="hover:text-blue-400 transition decoration-blue-400 hover:underline underline-offset-4">UMKM</a>
            </div>
        </div>

        <!-- 4 Kategori Utama Grid (Direct Access) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-5xl mx-auto">
            <a href="/repository?category=skripsi" class="glass-card p-6 rounded-2xl group hover:border-campus-orange hover:bg-white/5 transition duration-300 text-left block">
                <div class="w-10 h-10 rounded-lg bg-orange-500/20 text-campus-orange flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <p class="text-campus-orange text-[10px] font-bold uppercase tracking-widest mb-1">Jenjang S1</p>
                <h3 class="text-white font-bold text-lg">Skripsi</h3>
            </a>
            
            <a href="/repository?category=tesis" class="glass-card p-6 rounded-2xl group hover:border-campus-orange hover:bg-white/5 transition duration-300 text-left block">
                <div class="w-10 h-10 rounded-lg bg-orange-500/20 text-campus-orange flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
                <p class="text-campus-orange text-[10px] font-bold uppercase tracking-widest mb-1">Jenjang S2</p>
                <h3 class="text-white font-bold text-lg">Tesis</h3>
            </a>
            
            <a href="/repository?category=artikel-jurnal" class="glass-card p-6 rounded-2xl group hover:border-campus-green hover:bg-white/5 transition duration-300 text-left block">
                <div class="w-10 h-10 rounded-lg bg-green-500/20 text-campus-green flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                </div>
                <p class="text-campus-green text-[10px] font-bold uppercase tracking-widest mb-1">Publikasi</p>
                <h3 class="text-white font-bold text-lg">Jurnal</h3>
            </a>
            
            <a href="/repository?category=laporan-penelitian" class="glass-card p-6 rounded-2xl group hover:border-campus-green hover:bg-white/5 transition duration-300 text-left block">
                <div class="w-10 h-10 rounded-lg bg-green-500/20 text-campus-green flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <p class="text-campus-green text-[10px] font-bold uppercase tracking-widest mb-1">Riset Dosen</p>
                <h3 class="text-white font-bold text-lg">Laporan</h3>
            </a>
        </div>

        <div class="mt-16 animate-bounce">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.5em] mb-4 text-center">Scroll</p>
            <div class="w-px h-12 bg-gradient-to-b from-white/20 to-transparent mx-auto"></div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>