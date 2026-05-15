<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24" x-data="{ showModal: false, selectedStudent: null, studentName: '', currentAdvisor: '' }">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-green shadow-2xl">
        <div class="absolute top-0 right-0 w-96 h-96 bg-campus-orange/10 rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-campus-green/10 rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-campus-green uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-green animate-pulse"></span>
                        Academic Mentorship
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Dosen <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-green to-emerald-400">Wali</span>
                    </h1>
                    <p class="text-slate-400 text-sm max-w-lg leading-relaxed">
                        Penetapan Pembimbing Akademik (PA) untuk pendampingan studi mahasiswa.
                    </p>
                </div>
                
                <!-- KPI STATS -->
                <div class="flex gap-3">
                    <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[100px]">
                        <p class="text-[9px] text-slate-400 uppercase font-black tracking-widest mb-1">Total Mhs</p>
                        <p class="text-2xl font-black text-white"><?= $stats['total_mhs'] ?></p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[100px]">
                        <p class="text-[9px] text-emerald-400 uppercase font-black tracking-widest mb-1">Terploting</p>
                        <p class="text-2xl font-black text-emerald-400"><?= $stats['sudah_ada_pa'] ?></p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 text-center min-w-[100px]">
                        <p class="text-[9px] text-orange-400 uppercase font-black tracking-widest mb-1">Belum Ada</p>
                        <p class="text-2xl font-black text-orange-400"><?= $stats['belum_ada_pa'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT CONTAINER -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER CARD -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-8">
            <form action="" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="relative md:col-span-1">
                    <input type="text" name="search" value="<?= esc($f_search) ?>" placeholder="Cari Nama / NIM..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-0 focus:border-campus-green font-bold text-slate-600">
                    <i class="fas fa-search absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                </div>
                <div>
                    <select name="prodi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-green bg-slate-50 font-bold text-slate-600 focus:ring-0">
                        <option value="">-- Semua Prodi --</option>
                        <?php foreach($prodi_list as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($f_prodi == $p['id']) ? 'selected' : '' ?>><?= $p['level'] ?> - <?= $p['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-green bg-slate-50 font-bold text-slate-600 focus:ring-0">
                        <option value="">-- Status Plotting --</option>
                        <option value="mapped" <?= ($f_status == 'mapped') ? 'selected' : '' ?>>Sudah Punya PA</option>
                        <option value="unmapped" <?= ($f_status == 'unmapped') ? 'selected' : '' ?>>Belum Ada PA</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 text-white rounded-xl text-sm font-bold hover:bg-campus-green transition shadow-lg">Filter</button>
                    <?php if($f_search || $f_prodi || $f_status): ?>
                        <a href="/academic/advising" class="px-3 py-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 transition border border-red-100 flex items-center justify-center"><i class="fas fa-undo text-xs"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABLE DATA -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5">Mahasiswa</th>
                            <th class="px-6 py-5">Prodi & Angkatan</th>
                            <th class="px-6 py-5">Dosen Wali (PA)</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach($assignments as $a): ?>
                        <tr class="hover:bg-slate-50 transition group">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-base"><?= $a['student_name'] ?></div>
                                <div class="text-[10px] text-campus-green font-mono font-bold"><?= $a['nim'] ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-700"><?= $a['prodi_name'] ?></div>
                                <div class="text-[10px] text-slate-400">Angkatan <?= $a['entry_year'] ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($a['advisor_name']): ?>
                                    <div class="flex items-center gap-2 text-slate-700 font-medium">
                                        <i class="fas fa-user-tie text-blue-500"></i> <?= $a['advisor_name'] ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-red-400 italic flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> Belum Ada</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-600 border border-emerald-100">Aktif</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button 
                                    @click="showModal = true; selectedStudent = '<?= $a['student_id'] ?>'; studentName = '<?= $a['student_name'] ?>'; currentAdvisor = '<?= $a['advisor_id'] ?? '' ?>'"
                                    class="px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-campus-green transition shadow-md flex items-center gap-2 ml-auto">
                                    <i class="fas fa-user-edit"></i> <?= $a['advisor_name'] ? 'Ganti' : 'Tetapkan' ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                <?= $pager_links ?>
            </div>
        </div>
    </div>

    <!-- MODAL PENETAPAN DOSEN (Alpine.js) -->
    <div x-show="showModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm" x-cloak>
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-white/10" @click.away="showModal = false">
            <div class="bg-slate-900 p-6 flex justify-between items-center border-b-4 border-campus-green">
                <h3 class="text-white font-bold text-lg">Plotting Dosen Wali</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="/academic/advising/assign" method="post" class="p-8 space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="student_id" :value="selectedStudent">
                
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Mahasiswa</label>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 font-black text-slate-800 text-base" x-text="studentName"></div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Pilih Dosen Pembimbing</label>
                    <select name="lecturer_id" class="w-full px-4 py-3 rounded-2xl border border-slate-200 font-bold text-slate-700 focus:border-campus-green bg-white shadow-sm appearance-none cursor-pointer" x-model="currentAdvisor">
                        <option value="">-- Pilih Dosen --</option>
                        <?php foreach($dosen_list as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= $d['name_prefix'] ?> <?= $d['name'] ?><?= $d['name_suffix'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showModal = false" class="flex-1 py-3.5 bg-slate-100 text-slate-500 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-slate-900 text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-campus-green transition shadow-lg shadow-green-500/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
    [x-cloak] { display: none !important; }
</style>
<?= $this->endSection(); ?>