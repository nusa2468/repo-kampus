<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<!-- Alpine.js untuk Tab & Template -->
<script src="//unpkg.com/alpinejs" defer></script>

<div class="bg-slate-50 min-h-screen pb-20" x-data="{ activeTab: 'backup' }">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-cyan-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="p-1.5 bg-cyan-600 rounded-lg">
                        <i class="fas fa-database text-white text-xs"></i>
                    </div>
                    <h2 class="text-xs font-bold text-cyan-400 uppercase tracking-widest">System Maintenance</h2>
                </div>
                <h1 class="text-3xl font-black mb-1">Pusat Data</h1>
                <p class="text-slate-400 text-sm">Backup berkala dan migrasi data massal.</p>
            </div>
            
            <!-- Tab Navigation -->
            <div class="flex bg-white/10 p-1 rounded-xl backdrop-blur-md border border-white/10">
                <button @click="activeTab = 'backup'" 
                        :class="activeTab === 'backup' ? 'bg-cyan-500 text-white shadow-lg' : 'text-slate-400 hover:text-white hover:bg-white/5'"
                        class="px-6 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-300">
                    <i class="fas fa-hdd mr-2"></i> Backup & Restore
                </button>
                <button @click="activeTab = 'migration'" 
                        :class="activeTab === 'migration' ? 'bg-cyan-500 text-white shadow-lg' : 'text-slate-400 hover:text-white hover:bg-white/5'"
                        class="px-6 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-300">
                    <i class="fas fa-exchange-alt mr-2"></i> Migrasi Data
                </button>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10 space-y-8">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2 animate-fade-in-down">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-lg flex items-center gap-2 animate-fade-in-down">
                <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- TAB 1: BACKUP & RESTORE -->
        <div x-show="activeTab === 'backup'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-0 md:gap-12 relative">
                    <!-- Divider Vertical -->
                    <div class="hidden md:block absolute top-8 bottom-8 left-1/2 w-px bg-slate-100"></div>

                    <!-- Backup Section -->
                    <div class="text-center space-y-6 p-4">
                        <div class="relative inline-block group">
                            <div class="absolute inset-0 bg-cyan-500/20 rounded-full blur-xl group-hover:blur-2xl transition-all duration-500"></div>
                            <div class="w-24 h-24 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full flex items-center justify-center relative z-10 shadow-lg group-hover:-translate-y-2 transition-transform duration-300">
                                <i class="fas fa-cloud-download-alt text-4xl text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-800 text-2xl mb-2">Backup Database</h4>
                            <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                                Unduh salinan lengkap database sistem (SQL) untuk keamanan data. Lakukan minimal seminggu sekali.
                            </p>
                        </div>
                        <a href="<?= base_url('settings/data/backup') ?>" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 hover:bg-cyan-600 text-white rounded-2xl font-bold transition shadow-xl hover:shadow-cyan-500/30 transform hover:-translate-y-1">
                            <i class="fas fa-download"></i> Download Backup (.sql)
                        </a>
                    </div>

                    <!-- Restore Section -->
                    <div class="text-center space-y-6 p-4 border-t md:border-t-0 border-slate-100 pt-8 md:pt-4">
                        <div class="relative inline-block group">
                            <div class="absolute inset-0 bg-orange-500/20 rounded-full blur-xl group-hover:blur-2xl transition-all duration-500"></div>
                            <div class="w-24 h-24 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center relative z-10 shadow-lg group-hover:-translate-y-2 transition-transform duration-300">
                                <i class="fas fa-history text-4xl text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-800 text-2xl mb-2">Restore Database</h4>
                            <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                                Kembalikan data dari file backup (.sql). <span class="text-red-500 font-bold">PERHATIAN:</span> Data saat ini akan ditimpa total!
                            </p>
                        </div>
                        <form action="<?= base_url('settings/data/restore') ?>" method="post" enctype="multipart/form-data" onsubmit="return confirm('APAKAH ANDA YAKIN? \n\nProses ini akan MENGHAPUS SELURUH DATA SAAT INI dan menggantinya dengan data dari file backup. \n\nTindakan ini TIDAK DAPAT DIBATALKAN.')">
                            <?= csrf_field() ?>
                            <div class="relative max-w-xs mx-auto mb-4">
                                <input type="file" name="backup_file" accept=".sql" required class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 border border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50">
                            </div>
                            <button type="submit" class="inline-flex items-center gap-2 px-8 py-4 bg-white border-2 border-orange-100 text-orange-600 hover:bg-orange-50 hover:border-orange-200 rounded-2xl font-bold transition shadow-sm hover:shadow-md">
                                <i class="fas fa-upload"></i> Jalankan Restore
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: MIGRASI DATA (IMPORT/EXPORT) -->
        <div x-show="activeTab === 'migration'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- CARD 1: PEGAWAI -->
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-6 flex flex-col hover:border-blue-300 transition duration-300 group">
                    <div class="mb-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-4 group-hover:scale-110 transition border border-blue-100">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h3 class="font-black text-slate-800 text-lg">Data Pegawai</h3>
                        <p class="text-xs text-slate-500 mt-1">Dosen & Tenaga Kependidikan</p>
                    </div>

                    <div class="mt-auto space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="downloadTemplate('employee')" class="py-2 bg-slate-100 text-slate-600 rounded-xl text-[10px] font-bold uppercase tracking-wider hover:bg-slate-200 transition">
                                <i class="fas fa-file-csv mr-1"></i> Template
                            </button>
                            <a href="<?= base_url('settings/data/export/employee') ?>" class="py-2 bg-blue-50 text-blue-600 rounded-xl text-[10px] font-bold uppercase tracking-wider text-center hover:bg-blue-100 transition flex items-center justify-center">
                                <i class="fas fa-download mr-1"></i> Export
                            </a>
                        </div>
                        
                        <form action="<?= base_url('settings/data/import/employee') ?>" method="post" enctype="multipart/form-data" class="relative">
                            <input type="file" name="import_file" accept=".csv" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="w-full py-3 bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-blue-600 transition shadow-lg flex items-center justify-center gap-2">
                                <i class="fas fa-upload"></i> Import CSV
                            </button>
                        </form>
                    </div>
                </div>

                <!-- CARD 2: MAHASISWA -->
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-6 flex flex-col hover:border-emerald-300 transition duration-300 group">
                    <div class="mb-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl mb-4 group-hover:scale-110 transition border border-emerald-100">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="font-black text-slate-800 text-lg">Data Mahasiswa</h3>
                        <p class="text-xs text-slate-500 mt-1">Data Induk Mahasiswa Aktif</p>
                    </div>

                    <div class="mt-auto space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="downloadTemplate('student')" class="py-2 bg-slate-100 text-slate-600 rounded-xl text-[10px] font-bold uppercase tracking-wider hover:bg-slate-200 transition">
                                <i class="fas fa-file-csv mr-1"></i> Template
                            </button>
                            <a href="<?= base_url('settings/data/export/student') ?>" class="py-2 bg-emerald-50 text-emerald-600 rounded-xl text-[10px] font-bold uppercase tracking-wider text-center hover:bg-emerald-100 transition flex items-center justify-center">
                                <i class="fas fa-download mr-1"></i> Export
                            </a>
                        </div>
                        
                        <form action="<?= base_url('settings/data/import/student') ?>" method="post" enctype="multipart/form-data" class="relative">
                            <input type="file" name="import_file" accept=".csv" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="w-full py-3 bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-emerald-600 transition shadow-lg flex items-center justify-center gap-2">
                                <i class="fas fa-upload"></i> Import CSV
                            </button>
                        </form>
                    </div>
                </div>

                <!-- CARD 3: MATA KULIAH -->
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-6 flex flex-col hover:border-purple-300 transition duration-300 group">
                    <div class="mb-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 text-2xl mb-4 group-hover:scale-110 transition border border-purple-100">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="font-black text-slate-800 text-lg">Mata Kuliah</h3>
                        <p class="text-xs text-slate-500 mt-1">Katalog Kurikulum & MK</p>
                    </div>

                    <div class="mt-auto space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="downloadTemplate('subject')" class="py-2 bg-slate-100 text-slate-600 rounded-xl text-[10px] font-bold uppercase tracking-wider hover:bg-slate-200 transition">
                                <i class="fas fa-file-csv mr-1"></i> Template
                            </button>
                            <a href="<?= base_url('settings/data/export/subject') ?>" class="py-2 bg-purple-50 text-purple-600 rounded-xl text-[10px] font-bold uppercase tracking-wider text-center hover:bg-purple-100 transition flex items-center justify-center">
                                <i class="fas fa-download mr-1"></i> Export
                            </a>
                        </div>
                        
                        <form action="<?= base_url('settings/data/import/subject') ?>" method="post" enctype="multipart/form-data" class="relative">
                            <input type="file" name="import_file" accept=".csv" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <button type="button" class="w-full py-3 bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-purple-600 transition shadow-lg flex items-center justify-center gap-2">
                                <i class="fas fa-upload"></i> Import CSV
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    // Fungsi Download Template CSV di Client-Side (Tanpa Request Server)
    function downloadTemplate(type) {
        let headers = [];
        let filename = '';

        if (type === 'employee') {
            headers = ['user_id', 'nik', 'name', 'name_prefix', 'name_suffix', 'gender', 'email_campus', 'type', 'homebase_id', 'status'];
            filename = 'template_pegawai.csv';
        } else if (type === 'student') {
            headers = ['user_id', 'nim', 'name', 'gender', 'birth_place', 'birth_date', 'prodi_id', 'entry_year', 'status'];
            filename = 'template_mahasiswa.csv';
        } else if (type === 'subject') {
            headers = ['code', 'name', 'name_en', 'credits', 'prodi_id', 'semester', 'category', 'description', 'is_active'];
            filename = 'template_matakuliah.csv';
        }

        if (headers.length > 0) {
            let csvContent = "data:text/csv;charset=utf-8," + headers.join(",") + "\n";
            // Tambah baris contoh dummy agar user paham formatnya
            if(type === 'employee') csvContent += "1,123456,Budi Santoso,Dr.,M.Kom,L,budi@campus.ac.id,Dosen,1,Aktif\n";
            if(type === 'student') csvContent += "2,2023001,Siti Aminah,P,Jakarta,2000-01-01,1,2023,Aktif\n";
            if(type === 'subject') csvContent += "MKK001,Pemrograman Web,Web Programming,3,1,3,Wajib,Belajar PHP,1\n";

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }
</script>
<?= $this->endSection(); ?>