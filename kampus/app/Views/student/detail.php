<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">

    <!-- 1. HERO SECTION (Vision 2035 Gradient Style) -->
    <div class="bg-slate-900 relative pt-10 pb-32 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        
        <!-- Abstract Graphics (Oranye & Hijau) -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-campus-orange/20 to-transparent rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-campus-green/20 to-transparent rounded-full blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/4"></div>
        <div class="absolute top-20 left-1/3 w-20 h-20 bg-white/5 rounded-full blur-xl animate-pulse"></div>

        <div class="container mx-auto px-6 relative z-10">
            <!-- Navigasi Breadcrumb & Tombol Aksi -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
                
                <nav class="flex items-center text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-white/5 px-4 py-2 rounded-full border border-white/10 backdrop-blur-sm">
                    <a href="/dashboard" class="hover:text-white transition flex items-center gap-1"><i class="fas fa-home"></i></a>
                    <span class="mx-2 opacity-30">/</span>
                    <a href="/student/mahasiswa" class="hover:text-white transition">Mahasiswa</a>
                    <span class="mx-2 opacity-30">/</span>
                    <span class="text-campus-orange">Detail Profil</span>
                </nav>
                
                <!-- TOMBOL AKSI LENGKAP -->
                <div class="flex items-center gap-3">
                    <a href="/student/mahasiswa" class="px-4 py-2 rounded-xl bg-white/10 border border-white/10 text-white font-bold text-xs hover:bg-white/20 transition flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    
                    <?php if(session()->get('role') == 'admin' || session()->get('role') == 'karyawan'): ?>
                    <a href="/student/mahasiswa/edit/<?= $student['id'] ?>" class="px-5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white font-bold text-xs hover:shadow-lg hover:shadow-blue-500/40 transition flex items-center gap-2 border border-blue-400">
                        <i class="fas fa-edit"></i> Edit Data
                    </a>
                    <a href="/student/mahasiswa/delete/<?= $student['id'] ?>" onclick="return confirm('Hapus data mahasiswa ini secara permanen?')" class="px-5 py-2 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white font-bold text-xs hover:shadow-lg hover:shadow-red-500/40 transition flex items-center gap-2 border border-red-400">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profile Header Card -->
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-end">
                
                <!-- Foto Profil dengan Ring Aksen -->
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-br from-campus-orange to-campus-green rounded-full blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                    <div class="w-32 h-32 md:w-44 md:h-44 rounded-full border-4 border-slate-900 shadow-2xl overflow-hidden bg-slate-800 relative z-10">
                        <?php if(!empty($student['photo'])): ?>
                            <img src="<?= base_url('uploads/students/' . $student['photo']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['name']) ?>&size=256&background=random&color=fff" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <!-- Status Badge -->
                    <div class="absolute bottom-2 right-2 z-20">
                        <?php if($student['status'] == 'Aktif'): ?>
                            <div class="w-10 h-10 bg-emerald-500 rounded-full border-4 border-slate-900 flex items-center justify-center text-white shadow-lg transform group-hover:scale-110 transition" title="Aktif">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                        <?php elseif($student['status'] == 'Lulus'): ?>
                            <div class="w-10 h-10 bg-blue-500 rounded-full border-4 border-slate-900 flex items-center justify-center text-white shadow-lg" title="Lulus">
                                <i class="fas fa-graduation-cap text-sm"></i>
                            </div>
                        <?php else: ?>
                            <div class="w-10 h-10 bg-slate-500 rounded-full border-4 border-slate-900 flex items-center justify-center text-white shadow-lg" title="<?= $student['status'] ?>">
                                <i class="fas fa-minus text-sm"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Info Utama -->
                <div class="text-center md:text-left flex-1 pb-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/10 border border-white/10 text-[10px] font-bold text-white uppercase tracking-widest mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-campus-orange animate-pulse"></span>
                        <?= $student['prodi_level'] ?? 'Mahasiswa' ?>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-2 tracking-tight">
                        <?= $student['name'] ?>
                    </h1>
                    <p class="text-slate-400 font-mono font-bold text-lg mb-6 tracking-wide flex items-center justify-center md:justify-start gap-3">
                        <span class="text-campus-green">NIM: <?= $student['nim'] ?></span>
                        <span class="w-1 h-1 bg-slate-500 rounded-full"></span>
                        <span>Angkatan <?= $student['entry_year'] ?></span>
                    </p>

                    <!-- Mini Stats Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-left">
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 hover:bg-white/10 transition group">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider mb-1">Program Studi</p>
                            <p class="text-white font-bold text-sm truncate group-hover:text-campus-orange transition"><?= $student['prodi_name'] ?? '-' ?></p>
                        </div>
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider mb-1">Semester Saat Ini</p>
                            <div class="flex items-end gap-1">
                                <span class="text-2xl font-black text-white leading-none"><?= $student['current_semester'] ?></span>
                                <span class="text-[10px] text-slate-400 mb-0.5">/ 8</span>
                            </div>
                        </div>
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider mb-1">IPK Terakhir</p>
                            <div class="flex items-end gap-1">
                                <span class="text-2xl font-black text-campus-green leading-none">
                                    <?= !empty($activities) ? end($activities)['ipk'] : '0.00' ?>
                                </span>
                            </div>
                        </div>
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/5 hover:bg-white/10 transition">
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-wider mb-1">Status Akademik</p>
                            <p class="text-white font-bold text-sm"><?= $student['status'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CONTENT DETAILS -->
    <div class="container mx-auto px-6 -mt-20 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT: Biodata -->
            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fas fa-address-card text-campus-orange"></i> Biodata Mahasiswa
                    </h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex justify-between flex-col sm:flex-row sm:items-center gap-1">
                            <span class="text-slate-500 text-xs font-bold uppercase">NIK (KTP)</span>
                            <span class="font-mono font-bold text-slate-700 bg-slate-50 px-2 py-0.5 rounded border border-slate-200"><?= $student['nik'] ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">TTL</span>
                            <span class="font-bold text-slate-700 text-right"><?= $student['birth_place'] ?>,<br><?= date('d M Y', strtotime($student['birth_date'])) ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">Gender</span>
                            <span class="font-bold text-slate-700"><?= $student['gender'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-slate-500 text-xs font-bold uppercase">Agama</span>
                            <span class="font-bold text-slate-700"><?= $student['religion'] ?></span>
                        </li>
                        <li class="flex justify-between items-center pt-2 border-t border-dashed border-slate-100">
                            <span class="text-slate-500 text-xs font-bold uppercase">Nama Ibu</span>
                            <span class="font-bold text-slate-700"><?= $student['mother_name'] ?></span>
                        </li>
                    </ul>

                    <div class="mt-6 pt-6 border-t border-slate-100">
                         <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Kontak</h4>
                         <ul class="space-y-3 text-sm">
                            <li class="flex items-center gap-3 text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100">
                                <i class="fas fa-envelope text-campus-orange"></i> <?= $student['email'] ?? '-' ?>
                            </li>
                             <li class="flex items-center gap-3 text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100">
                                <i class="fas fa-phone text-campus-green"></i> <?= $student['phone'] ?? '-' ?>
                            </li>
                         </ul>
                    </div>
                </div>

                <!-- Info Kelulusan (Jika Ada) -->
                <?php if($student['status'] == 'Lulus'): ?>
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-orange-400 to-green-400"></div>
                    
                    <h3 class="text-xs font-black text-blue-200 uppercase tracking-widest mb-4 flex items-center gap-2 relative z-10">
                        <i class="fas fa-certificate text-yellow-300"></i> Data Kelulusan
                    </h3>
                    <div class="space-y-4 relative z-10">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-blue-300">Nomor Ijazah</p>
                            <p class="font-mono font-bold text-lg tracking-wide"><?= $student['diploma_number'] ?? '-' ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-blue-300">Tanggal Lulus</p>
                            <p class="font-bold"><?= $student['graduation_date'] ? date('d F Y', strtotime($student['graduation_date'])) : '-' ?></p>
                        </div>
                        <div class="bg-white/10 p-3 rounded-xl border border-white/5">
                            <p class="text-[9px] uppercase font-bold text-blue-300 mb-1">Judul Tugas Akhir</p>
                            <p class="text-sm italic leading-relaxed opacity-90">"<?= $student['thesis_title'] ?? '-' ?>"</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- RIGHT: Aktivitas Perkuliahan -->
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden flex flex-col h-full min-h-[500px]">
                    
                    <div class="p-8 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
                        <h3 class="font-black text-slate-800 flex items-center gap-3 text-lg">
                            <span class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shadow-sm border border-purple-200">
                                <i class="fas fa-chart-line"></i>
                            </span>
                            Riwayat Studi (KHS)
                        </h3>
                        <div class="flex gap-2">
                             <span class="text-[10px] font-bold text-slate-500 bg-white border border-slate-200 px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm">
                                Total SKS: <?= !empty($activities) ? end($activities)['sks_total'] : '0' ?>
                             </span>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto flex-grow">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                                <tr>
                                    <!-- TAMBAHAN: Kolom No -->
                                    <th class="px-6 py-4 w-12 text-center tracking-wider">No</th>
                                    <th class="px-6 py-4 tracking-wider">Semester</th>
                                    <th class="px-6 py-4 text-center tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-center tracking-wider">SKS Sem</th>
                                    <th class="px-6 py-4 text-center tracking-wider">SKS Total</th>
                                    <th class="px-6 py-4 text-center tracking-wider">IPS</th>
                                    <th class="px-6 py-4 text-center tracking-wider">IPK</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100" id="activityTableBody">
                                <?php if(!empty($activities)): ?>
                                    <?php $no=1; foreach($activities as $act): ?>
                                    <tr class="hover:bg-slate-50 transition duration-150 group activity-row">
                                        <td class="px-6 py-4 text-center font-mono text-xs text-slate-400"><?= $no++ ?></td>
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-slate-800 text-base"><?= $act['academic_year'] ?></span>
                                            <span class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $act['semester']=='Ganjil'?'bg-orange-50 text-orange-600 border border-orange-100':'bg-blue-50 text-blue-600 border border-blue-100' ?>">
                                                <?= $act['semester'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase <?= $act['status'] == 'Aktif' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200' ?>">
                                                <?= $act['status'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-mono font-bold text-slate-600"><?= $act['sks_semester'] ?></td>
                                        <td class="px-6 py-4 text-center font-mono text-slate-400"><?= $act['sks_total'] ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-100"><?= $act['ips'] ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="font-black text-slate-800 bg-slate-100 px-2 py-1 rounded border border-slate-200"><?= $act['ipk'] ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <!-- UBAH: Colspan dari 6 menjadi 7 karena ada tambahan No -->
                                        <td colspan="7" class="p-16 text-center text-slate-400">
                                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3 border border-slate-100">
                                                <i class="fas fa-folder-open text-2xl text-slate-300"></i>
                                            </div>
                                            <p class="text-xs font-bold uppercase tracking-wider">Belum ada riwayat studi</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- TAMBAHAN: Footer Pagination -->
                    <?php if(!empty($activities)): ?>
                    <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500">
                        <div>
                            Menampilkan <span id="startRow" class="font-bold text-slate-700">0</span> - <span id="endRow" class="font-bold text-slate-700">0</span> dari <span id="totalRows" class="font-bold text-slate-700"><?= count($activities) ?></span> riwayat
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="prevPage" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-sm">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <span class="font-bold text-slate-800 w-8 text-center" id="pageIndicator">1</span>
                            <button type="button" id="nextPage" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition shadow-sm">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SCRIPT PAGINATION -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = Array.from(document.querySelectorAll('.activity-row'));
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageIndicator = document.getElementById('pageIndicator');
    const startRowEl = document.getElementById('startRow');
    const endRowEl = document.getElementById('endRow');
    const totalRowsEl = document.getElementById('totalRows');
    
    let currentPage = 1;
    const rowsPerPage = 10; // Batas 10 baris per halaman
    const totalRows = rows.length;

    function updatePagination() {
        if(totalRows === 0) return;

        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        rows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        if(startRowEl) startRowEl.innerText = totalRows > 0 ? start + 1 : 0;
        if(endRowEl) endRowEl.innerText = Math.min(end, totalRows);
        if(pageIndicator) pageIndicator.innerText = currentPage;

        if(prevBtn) prevBtn.disabled = currentPage === 1;
        if(nextBtn) nextBtn.disabled = currentPage === totalPages;
    }

    if(prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                updatePagination();
            }
        });
    }

    if(nextBtn) {
        nextBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(totalRows / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                updatePagination();
            }
        });
    }

    updatePagination();
});
</script>
<?= $this->endSection(); ?>