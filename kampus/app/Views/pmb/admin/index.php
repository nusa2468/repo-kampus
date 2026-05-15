<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange">
        <div class="container mx-auto px-6 text-white">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h1 class="text-3xl font-black mb-1">Manajemen PMB</h1>
                    <p class="text-slate-400 text-sm">Kelola data pendaftar dan seleksi mahasiswa baru.</p>
                </div>
                
                <!-- (3) Label Periode Aktif -->
                <?php if($activePeriod): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-5 py-2.5 rounded-2xl text-right shadow-lg">
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Gelombang Aktif</div>
                    <div class="text-sm font-black text-white"><?= $activePeriod['name'] ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="grid grid-cols-3 gap-4 mt-6 max-w-2xl">
                <div class="bg-white/10 p-4 rounded-xl text-center border border-white/10">
                    <p class="text-[10px] uppercase font-bold text-slate-300">Total Pendaftar</p>
                    <p class="text-2xl font-black"><?= $stats['total'] ?></p>
                </div>
                <div class="bg-white/10 p-4 rounded-xl text-center border border-white/10">
                    <p class="text-[10px] uppercase font-bold text-orange-300">Perlu Verifikasi</p>
                    <p class="text-2xl font-black"><?= $stats['total'] - $stats['passed'] ?></p>
                </div>
                <div class="bg-white/10 p-4 rounded-xl text-center border border-white/10">
                    <p class="text-[10px] uppercase font-bold text-emerald-300">Lulus Seleksi</p>
                    <p class="text-2xl font-black"><?= $stats['passed'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-8 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden min-h-[500px]">
            
            <!-- Toolbar -->
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <form action="" method="get" class="relative w-full md:w-80 group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="<?= esc($f_search) ?>" placeholder="Cari Nama / No. Reg..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-campus-orange">
                    <!-- Retain Filters -->
                    <?php if($f_status): ?><input type="hidden" name="status" value="<?= $f_status ?>"><?php endif; ?>
                    <?php if($f_prodi): ?><input type="hidden" name="prodi" value="<?= $f_prodi ?>"><?php endif; ?>
                </form>
                
                <form action="" method="get" class="flex gap-2 w-full md:w-auto">
                    <?php if($f_search): ?><input type="hidden" name="search" value="<?= esc($f_search) ?>"><?php endif; ?>
                    
                    <!-- (2) Filter Prodi -->
                    <select name="prodi" onchange="this.form.submit()" class="bg-white border border-slate-200 text-sm rounded-xl p-2.5 focus:ring-campus-orange max-w-[150px]">
                        <option value="">Semua Prodi</option>
                        <?php foreach($prodis as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $f_prodi == $p['id'] ? 'selected' : '' ?>><?= $p['name'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select name="status" onchange="this.form.submit()" class="bg-white border border-slate-200 text-sm rounded-xl p-2.5 focus:ring-campus-orange">
                        <option value="">Semua Status</option>
                        <option value="Baru" <?= $f_status=='Baru'?'selected':'' ?>>Baru</option>
                        <option value="Verifikasi" <?= $f_status=='Verifikasi'?'selected':'' ?>>Verifikasi</option>
                        <option value="Lulus" <?= $f_status=='Lulus'?'selected':'' ?>>Lulus</option>
                        <option value="Gagal" <?= $f_status=='Gagal'?'selected':'' ?>>Gagal</option>
                    </select>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-black text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 w-12 text-center">No</th>
                            <th class="px-6 py-4">Pendaftar</th>
                            <th class="px-6 py-4">Pilihan Prodi</th>
                            <!-- (4) Kolom Kode Agen -->
                            <th class="px-6 py-4 text-center">Referal</th>
                            <th class="px-6 py-4 text-center">Nilai Ujian</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                            $page = $pager->getCurrentPage('pmb') ?? 1;
                            $perPage = $pager->getPerPage('pmb') ?? 10;
                            $no = 1 + ($perPage * ($page - 1));
                        ?>
                        <?php foreach($applicants as $a): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <!-- (1) Penomoran -->
                            <td class="px-6 py-4 text-center text-slate-400 font-mono text-xs"><?= $no++ ?></td>
                            
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800"><?= $a['name'] ?></div>
                                <div class="text-[10px] text-campus-orange font-mono"><?= $a['registration_no'] ?></div>
                                <div class="text-[10px] text-slate-400 mt-0.5"><?= $a['school_origin'] ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-xs">1. <?= $a['prodi1_name'] ?></div>
                                <?php if($a['prodi2_name']): ?>
                                    <div class="text-[10px] text-slate-400">2. <?= $a['prodi2_name'] ?></div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- (4) Kode Agen -->
                            <td class="px-6 py-4 text-center">
                                <?php if($a['agent_code']): ?>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-600 rounded-lg text-[10px] font-bold border border-purple-100" title="<?= $a['agent_name'] ?>">
                                        <?= $a['agent_code'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-300 text-[10px]">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 text-center font-mono font-bold"><?= $a['score_test'] ?? '-' ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase 
                                    <?= $a['status']=='Lulus'?'bg-emerald-100 text-emerald-700':($a['status']=='Gagal'?'bg-red-100 text-red-700':'bg-slate-100 text-slate-500') ?>">
                                    <?= $a['status'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button onclick="openModal(<?= htmlspecialchars(json_encode($a)) ?>)" class="px-3 py-1.5 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-campus-orange transition">Review</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                <?= $pager->links('pmb', 'default_full') ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Review (Tetap Sama) -->
<div id="modalReview" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <form id="formReview" method="post">
            <?= csrf_field() ?>
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Review Pendaftar</h3>
                <button type="button" onclick="document.getElementById('modalReview').classList.add('hidden')" class="text-slate-400"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-6 space-y-4">
                <div class="text-center mb-4">
                    <p class="text-xs text-slate-400">Nama Pendaftar</p>
                    <h2 class="text-xl font-black text-slate-800" id="mName"></h2>
                    <p class="text-xs font-mono text-campus-orange" id="mReg"></p>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Nilai Ujian Masuk</label>
                    <input type="number" name="score_test" id="mScore" class="w-full rounded-xl border-slate-300 text-center font-bold text-lg focus:ring-campus-orange" placeholder="0-100">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Keputusan</label>
                    <select name="status" id="mStatus" class="w-full rounded-xl border-slate-300 focus:ring-campus-orange font-bold">
                        <option value="Baru">Baru / Belum Diproses</option>
                        <option value="Verifikasi">Verifikasi Berkas</option>
                        <option value="Lulus">LULUS SELEKSI</option>
                        <option value="Gagal">TIDAK LULUS</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">Catatan Panitia</label>
                    <textarea name="notes" id="mNotes" rows="2" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalReview').classList.add('hidden')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-campus-orange text-white font-bold rounded-lg text-sm hover:bg-orange-600 shadow-lg">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(data) {
        document.getElementById('mName').innerText = data.name;
        document.getElementById('mReg').innerText = data.registration_no;
        document.getElementById('mScore').value = data.score_test;
        document.getElementById('mStatus').value = data.status;
        document.getElementById('mNotes').value = data.notes;
        
        document.getElementById('formReview').action = '/pmb/admin/update_status/' + data.id;
        document.getElementById('modalReview').classList.remove('hidden');
    }
</script>
<?= $this->endSection(); ?>