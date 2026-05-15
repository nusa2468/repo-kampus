<?php
/**
 * Topbar Component - Optimized for Main Layout Shell
 * Menghapus tag <header> ganda untuk mencegah layout bertumpuk
 */
?>
<!-- Left Side: Mobile Toggle & Welcome -->
<div class="flex items-center gap-3">
    <!-- Button memicu variabel 'sidebarOpen' di layout utama -->
    <button @click="sidebarOpen = !sidebarOpen" 
            class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors focus:outline-none"
            aria-label="Buka Menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
    
    <div class="hidden md:block">
        <h2 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">
            Selamat datang, <span class="text-slate-900 font-black"><?= esc(session()->get('fullname') ?? session()->get('name') ?? 'Pengguna') ?></span>
        </h2>
    </div>
</div>

<!-- Right Side: User Menu & Status -->
<div class="flex items-center space-x-3 sm:space-x-4">
    
    <!-- Status Badge (Mobile Hidden) -->
    <div class="hidden sm:flex items-center px-3 py-1 bg-emerald-50 border border-emerald-100 rounded-full shadow-sm">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-2"></span>
        <span class="text-[9px] font-black text-emerald-700 uppercase tracking-wider">Sistem Online</span>
    </div>

    <div class="h-6 w-px bg-slate-200 hidden xs:block"></div>

    <!-- User Dropdown -->
    <div x-data="{ open: false }" @click.away="open = false" class="relative">
        <button @click="open = !open" 
                class="flex items-center space-x-2 sm:space-x-3 p-1 rounded-xl hover:bg-slate-100 transition-all focus:outline-none group">
            
            <div class="text-right hidden sm:block">
                <p class="text-xs font-bold text-slate-900 leading-none group-hover:text-campus-orange transition-colors">
                    <?= esc(session()->get('fullname') ?? session()->get('name') ?? 'User') ?>
                </p>
                <p class="text-[9px] text-slate-400 uppercase tracking-widest mt-1 font-medium">
                    <!-- Dinamis menyesuaikan Role (Admin, Dosen, Mahasiswa, dll) -->
                    <?= esc(ucwords(session()->get('role') ?? 'Guest')) ?>
                </p>
            </div>
            
            <!-- Avatar -->
            <div class="w-9 h-9 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center text-campus-orange font-black shadow-sm group-hover:scale-105 group-hover:bg-campus-orange group-hover:text-white transition-all">
                <?= strtoupper(substr(session()->get('fullname') ?? session()->get('name') ?? 'A', 0, 1)) ?>
            </div>
        </button>

        <!-- Dropdown Menu -->
        <div x-show="open" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-75"
             class="absolute right-0 mt-2 w-56 bg-white border border-slate-100 rounded-3xl shadow-2xl z-[60] overflow-hidden">
            
            <div class="px-4 py-4 border-b border-slate-50 bg-slate-50/50">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.15em] mb-1">Akun Login (SSO)</p>
                <p class="text-xs font-bold text-slate-800 truncate">
                    <?= esc(session()->get('username') ?? session()->get('email') ?? 'user@kampus.ac.id') ?>
                </p>
            </div>

            <div class="p-2 space-y-1">
                <a href="<?= base_url('profile') ?>" class="flex items-center px-3 py-2.5 text-xs text-slate-600 hover:bg-slate-50 hover:text-campus-orange rounded-2xl transition-all font-medium group">
                    <i class="fas fa-user-circle w-5 text-slate-400 group-hover:text-campus-orange"></i>
                    Profil Saya
                </a>
            </div>

            <div class="p-2 border-t border-slate-50">
                <a href="<?= base_url('logout') ?>" class="flex items-center px-3 py-2.5 text-xs text-red-600 hover:bg-red-50 rounded-2xl transition-all font-bold group">
                    <i class="fas fa-power-off w-5 text-red-400 group-hover:text-red-600"></i>
                    <span class="uppercase tracking-wider">Keluar Sistem</span>
                </a>
            </div>
        </div>
    </div>
</div>