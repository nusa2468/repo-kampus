<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem]">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center text-white">
                <div>
                    <h1 class="text-3xl font-black">Program Studi</h1>
                    <p class="text-slate-400 text-sm">Manajemen Program Studi dan Akreditasi.</p>
                </div>
                <a href="/institution/program/new" class="bg-campus-orange hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg transition flex items-center gap-2 border border-white/10">
                    <i class="fas fa-plus"></i> Tambah Prodi
                </a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 pb-20 relative z-10">
        
        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- FILTER BAR (FITUR BARU) -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 mb-6">
            <form action="" method="get" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Cari Nama/Kode</label>
                    <input type="text" name="search" value="<?= esc($filter_search) ?>" placeholder="Nama Prodi atau Kode..." class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-campus-orange font-medium">
                </div>
                <div class="flex-1 w-full">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Filter Fakultas</label>
                    <select name="faculty" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600">
                        <option value="">-- Semua Fakultas --</option>
                        <?php foreach($faculties as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= ($filter_faculty == $f['id']) ? 'selected' : '' ?>>
                                <?= $f['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex-1 w-full">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Filter Jurusan</label>
                    <select name="department" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-campus-orange bg-slate-50 font-bold text-slate-600">
                        <option value="">-- Semua Jurusan --</option>
                        <?php foreach($departments as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= ($filter_dept == $d['id']) ? 'selected' : '' ?>>
                                <?= $d['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-900 transition shadow-md h-[42px]">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    <?php if($filter_search || $filter_faculty || $filter_dept): ?>
                        <a href="/institution/program" class="bg-red-50 text-red-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-red-100 transition border border-red-100 h-[42px] flex items-center">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABLE DATA -->
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col min-h-[400px]">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode</th>
                            <th class="px-6 py-4">Program Studi</th>
                            <th class="px-6 py-4 text-center">Jenjang</th>
                            <th class="px-6 py-4">Unit Pengelola</th>
                            <th class="px-6 py-4 text-center">Akreditasi</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($programs)): ?>
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4">
                                    <i class="fas fa-graduation-cap text-2xl text-slate-300"></i>
                                </div>
                                <p>Belum ada data program studi.</p>
                                <p class="text-xs mt-1">Silakan tambahkan data baru.</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($programs as $p): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <!-- Kode -->
                                <td class="px-6 py-4 font-mono font-bold text-campus-orange"><?= $p['code'] ?></td>
                                
                                <!-- Nama Prodi & Rumpun -->
                                <td class="px-6 py-4">
                                    <span class="font-black text-slate-800 text-base block"><?= $p['name'] ?></span>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 uppercase tracking-wide border border-slate-200">
                                        <?= $p['science_family'] ?>
                                    </span>
                                </td>

                                <!-- Jenjang -->
                                <td class="px-6 py-4 text-center">
                                    <?php 
                                        $lvlColor = 'bg-blue-100 text-blue-700 border-blue-200'; // Default S1/S2/S3
                                        if(in_array($p['level'], ['D3', 'D4'])) $lvlColor = 'bg-purple-100 text-purple-700 border-purple-200'; // Vokasi
                                        elseif(in_array($p['level'], ['Profesi', 'Sp-1', 'Sp-2'])) $lvlColor = 'bg-orange-100 text-orange-700 border-orange-200'; // Profesi
                                    ?>
                                    <span class="<?= $lvlColor ?> px-3 py-1 rounded-lg font-black text-xs border shadow-sm">
                                        <?= $p['level'] ?>
                                    </span>
                                </td>

                                <!-- Unit Pengelola (Fakultas & Jurusan) -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700"><?= $p['faculty_name'] ?></div>
                                    <?php if(!empty($p['department_name'])): ?>
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            <i class="fas fa-level-up-alt rotate-90 mr-1"></i> Dept. <?= $p['department_name'] ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Akreditasi -->
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded font-bold text-xs border border-emerald-200">
                                        <?= $p['accreditation'] ?>
                                    </span>
                                    <?php if(!empty($p['accreditation_expiry_date'])): ?>
                                        <div class="text-[9px] text-slate-400 mt-1 font-mono group-hover:text-slate-600 transition-colors">
                                            Exp: <?= date('d/m/Y', strtotime($p['accreditation_expiry_date'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-[9px] text-slate-300 mt-1 italic">-</div>
                                    <?php endif; ?>
                                </td>

                                <!-- Aksi (Edit & Hapus) -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="/institution/program/edit/<?= $p['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit Data">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <a href="/institution/program/delete/<?= $p['id'] ?>" onclick="return confirm('Hapus Program Studi ini? Data terkait mungkin akan hilang.')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Data">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION LINKS (FITUR BARU) -->
            <div class="p-6 border-t border-slate-100 bg-slate-50">
                <?= $pager->links('programs', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>