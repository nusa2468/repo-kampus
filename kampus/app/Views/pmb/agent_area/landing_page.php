<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra Agen Pendidikan | STIE Tunas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(to right, #f97316, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- NAVBAR -->
    <nav class="fixed w-full z-50 bg-slate-900/90 backdrop-blur-md border-b border-white/10">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-orange-500/20">
                    <i class="fas fa-handshake"></i>
                </div>
                <div>
                    <h1 class="font-black text-white text-lg leading-none">Mitra STIE-TN</h1>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Agent Partnership</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= base_url('login') ?>" class="hidden md:inline-block text-slate-300 hover:text-white font-bold text-sm transition">Masuk</a>
                <a href="<?= base_url('pmb/agent/register') ?>" class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-orange-500/30">
                    Daftar Agen
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 bg-slate-900 overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500/20 rounded-full blur-[120px] -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-orange-400 text-xs font-bold uppercase tracking-widest mb-6 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Peluang Penghasilan Tak Terbatas
            </div>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white mb-8 leading-tight tracking-tight">
                Ubah Jejaring Anda Menjadi <br>
                <span class="gradient-text">Sumber Penghasilan</span>
            </h1>
            <p class="text-slate-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                Bergabunglah sebagai Mitra Agen Pendidikan STIE Tunas Nusantara. Dapatkan komisi kompetitif, bonus pencapaian, dan berkontribusi mencerdaskan bangsa.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?= base_url('pmb/agent/register') ?>" class="px-8 py-4 bg-white text-slate-900 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-slate-100 transition shadow-xl hover:scale-105 transform duration-200">
                    Mulai Sekarang
                </a>
                <a href="#simulasi" class="px-8 py-4 bg-white/5 text-white border border-white/10 rounded-2xl font-bold text-sm uppercase tracking-widest hover:bg-white/10 transition">
                    Hitung Komisi
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto border-t border-white/10 pt-10">
                <div>
                    <p class="text-3xl font-black text-white">500k</p>
                    <p class="text-xs text-slate-500 uppercase font-bold">Fee Dasar / Mhs</p>
                </div>
                <div>
                    <p class="text-3xl font-black text-white">4 Level</p>
                    <p class="text-xs text-slate-500 uppercase font-bold">Jenjang Karir</p>
                </div>
                <div>
                    <p class="text-3xl font-black text-white">24/7</p>
                    <p class="text-xs text-slate-500 uppercase font-bold">Akses Dashboard</p>
                </div>
                <div>
                    <p class="text-3xl font-black text-white">Realtime</p>
                    <p class="text-xs text-slate-500 uppercase font-bold">Tracking Data</p>
                </div>
            </div>
        </div>
    </header>

    <!-- WHY JOIN -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Kenapa Bergabung?</h2>
                <p class="text-slate-500 max-w-xl mx-auto">Kami menawarkan sistem kemitraan yang transparan, mudah, dan sangat menguntungkan bagi Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-8 rounded-[2rem] bg-slate-50 border border-slate-100 hover:border-orange-200 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600 text-2xl mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Komisi & Bonus Besar</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Selain fee dasar Rp 500rb/mahasiswa, dapatkan bonus progresif hingga jutaan rupiah saat mencapai target tertentu.</p>
                </div>
                
                <!-- Card 2 -->
                <div class="p-8 rounded-[2rem] bg-slate-50 border border-slate-100 hover:border-blue-200 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600 text-2xl mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Dashboard Canggih</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Pantau status pendaftar, cek akumulasi komisi, dan unduh materi promosi (Flyer/Caption WA) dalam satu aplikasi.</p>
                </div>

                <!-- Card 3 -->
                <div class="p-8 rounded-[2rem] bg-slate-50 border border-slate-100 hover:border-emerald-200 hover:shadow-xl transition duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Produk Bernilai Tinggi</h3>
                    <p class="text-slate-500 leading-relaxed text-sm">Anda memasarkan Pendidikan. STIE-TN memiliki reputasi baik dan biaya terjangkau, sehingga mudah untuk dijual.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALCULATOR SIMULATION -->
    <section id="simulasi" class="py-20 bg-slate-900 text-white relative overflow-hidden" x-data="commissionCalculator()">
        <!-- Bg Decoration -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-orange-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                <div>
                    <h2 class="text-3xl md:text-5xl font-black mb-6">Hitung Potensi<br><span class="text-orange-500">Pendapatan Anda</span></h2>
                    <p class="text-slate-400 text-lg mb-8 leading-relaxed">
                        Cukup dengan mereferensikan teman, keluarga, atau siswa Anda. Lihat berapa banyak yang bisa Anda dapatkan bulan ini.
                    </p>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Jumlah Mahasiswa Lulus</label>
                            <input type="range" x-model="students" min="1" max="50" class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-orange-500">
                            <div class="flex justify-between text-xs text-slate-500 mt-2 font-mono">
                                <span>1</span>
                                <span>10</span>
                                <span>25</span>
                                <span>50</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="bg-white/10 rounded-2xl p-4 w-24 text-center border border-white/10">
                                <span class="block text-4xl font-black text-white" x-text="students">1</span>
                            </div>
                            <span class="text-xl font-bold text-slate-300">Mahasiswa</span>
                        </div>
                    </div>
                </div>

                <!-- Result Card -->
                <div class="bg-white text-slate-900 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-orange-500 text-white text-[10px] font-bold px-4 py-1 rounded-bl-xl uppercase tracking-wider">Estimasi Pendapatan</div>
                    
                    <div class="space-y-6">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                            <span class="text-sm font-bold text-slate-500">Fee Dasar (500rb x <span x-text="students"></span>)</span>
                            <span class="font-mono font-bold text-slate-800" x-text="formatRupiah(baseCommission)"></span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-500">Bonus Target</span>
                                <span class="text-[10px] text-orange-500 italic" x-show="bonus > 0">Milestone Unlocked! 🚀</span>
                            </div>
                            <span class="font-mono font-bold text-emerald-600" x-text="formatRupiah(bonus)"></span>
                        </div>
                        
                        <div class="pt-2">
                            <p class="text-xs text-center text-slate-400 mb-2 uppercase tracking-widest font-bold">Total Diterima</p>
                            <p class="text-4xl md:text-5xl font-black text-center text-slate-900 tracking-tight" x-text="formatRupiah(total)"></p>
                        </div>

                        <a href="<?= base_url('pmb/agent/register') ?>" class="block w-full py-4 bg-slate-900 hover:bg-orange-600 text-white text-center rounded-xl font-bold transition shadow-lg">
                            Ambil Kesempatan Ini
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- STEPS -->
    <section class="py-20 bg-slate-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black text-slate-900">Cara Kerja Simpel</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-xl font-bold text-slate-900 shadow-sm mx-auto mb-4 group-hover:bg-slate-900 group-hover:text-white transition">1</div>
                    <h3 class="font-bold text-slate-800 mb-2">Daftar Akun</h3>
                    <p class="text-sm text-slate-500">Isi formulir pendaftaran agen secara gratis.</p>
                </div>
                <!-- Step 2 -->
                <div class="text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-xl font-bold text-slate-900 shadow-sm mx-auto mb-4 group-hover:bg-slate-900 group-hover:text-white transition">2</div>
                    <h3 class="font-bold text-slate-800 mb-2">Dapat Kode</h3>
                    <p class="text-sm text-slate-500">Dapatkan Kode Referal unik & materi promosi.</p>
                </div>
                <!-- Step 3 -->
                <div class="text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-xl font-bold text-slate-900 shadow-sm mx-auto mb-4 group-hover:bg-slate-900 group-hover:text-white transition">3</div>
                    <h3 class="font-bold text-slate-800 mb-2">Sebar Link</h3>
                    <p class="text-sm text-slate-500">Bagikan info PMB ke calon mahasiswa potensial.</p>
                </div>
                <!-- Step 4 -->
                <div class="text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-xl font-bold text-slate-900 shadow-sm mx-auto mb-4 group-hover:bg-orange-500 group-hover:text-white transition">4</div>
                    <h3 class="font-bold text-slate-800 mb-2">Cuan Cair</h3>
                    <p class="text-sm text-slate-500">Tarik komisi setiap kali mahasiswa Anda lulus seleksi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER CTA -->
    <section class="py-12 bg-white border-t border-slate-200">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Siap Menambah Penghasilan?</h2>
            <div class="flex justify-center gap-4">
                <a href="<?= base_url('pmb/agent/register') ?>" class="px-8 py-3 bg-orange-600 hover:bg-orange-500 text-white rounded-xl font-bold transition shadow-lg">Gabung Sekarang</a>
                <a href="<?= base_url() ?>" class="px-8 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition">Kembali ke Home</a>
            </div>
            <p class="mt-8 text-xs text-slate-400">&copy; <?= date('Y') ?> STIE Tunas Nusantara. All rights reserved.</p>
        </div>
    </section>

    <script>
        function commissionCalculator() {
            return {
                students: 5,
                get baseCommission() {
                    return this.students * 500000;
                },
                get bonus() {
                    let b = 0;
                    if (this.students >= 3) b += 500000;
                    if (this.students >= 5) b += 1000000;
                    if (this.students >= 10) b += 2500000;
                    
                    // Bonus progresif > 10 (tiap 5 orang)
                    if (this.students > 10) {
                        let extraSteps = Math.floor((this.students - 10) / 5);
                        b += extraSteps * 1500000;
                    }
                    return b;
                },
                get total() {
                    return this.baseCommission + this.bonus;
                },
                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
                }
            }
        }
    </script>
</body>
</html>