<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-8 pb-16 rounded-b-[3rem] shadow-lg mb-[-3rem] border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-3xl font-black text-white">Input Nilai</h1>
                    <p class="text-slate-400 text-sm mt-1">Portal Penilaian Akademik Dosen</p>
                </div>
                
                <?php 
                    $activeLabel = '';
                    $uniqueProdis = []; 
                    
                    if (!empty($schedules)) {
                        $first = reset($schedules);
                        $activeLabel = ($first['year_name'] ?? '') . ' (' . ($first['semester'] ?? '') . ')';

                        // Ambil daftar Prodi unik dari jadwal yang ada
                        foreach ($schedules as $sch) {
                            // Pastikan key prodi_code dan prodi_name ada (dari join model)
                            $pCode = $sch['prodi_code'] ?? '';
                            $pName = $sch['prodi_name'] ?? '';
                            if ($pCode && $pName) {
                                $uniqueProdis[$pCode] = $pName;
                            }
                        }
                        asort($uniqueProdis);
                    }
                ?>
                <?php if($activeLabel): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 px-4 py-2 rounded-xl text-right">
                    <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Tahun Akademik Aktif</div>
                    <div class="text-white font-black text-lg shadow-sm"><?= $activeLabel ?></div>
                </div>
                <?php endif; ?>
            </div>

            <?php if(isset($lecturer)): ?>
            <div class="mt-6 inline-flex items-center gap-3 bg-white/10 px-5 py-3 rounded-2xl border border-white/10 backdrop-blur-sm">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-campus-orange to-red-500 flex items-center justify-center text-white font-bold shadow-lg">
                    <?= substr($lecturer['name'], 0, 1) ?>
                </div>
                <div>
                    <div class="text-white font-bold text-sm leading-tight">
                        <?= $lecturer['name_prefix'] ?? '' ?> <?= $lecturer['name'] ?><?= $lecturer['name_suffix'] ?? '' ?>
                    </div>
                    <div class="text-xs text-slate-300 font-mono mt-0.5">
                        <?= $lecturer['nidn'] ?? 'NIDN' ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 pb-20 relative z-10 mt-12">
        
        <?php if(empty($schedules)): ?>
            <div class="bg-white rounded-3xl p-12 text-center shadow-xl border border-slate-200">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 border-2 border-dashed border-slate-200">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="font-bold text-slate-700">Belum Ada Kelas</h3>
                <p class="text-sm text-slate-500">Anda belum memiliki jadwal mengajar pada sistem.</p>
            </div>
        <?php else: ?>

            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden flex flex-col min-h-[600px]">
                
                <!-- Controls: Search & Filter -->
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row justify-between items-center gap-4">
                    
                    <!-- Search Box -->
                    <div class="relative w-full xl:w-72">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" id="searchInput" placeholder="Cari Mata Kuliah / Kode..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-campus-orange focus:ring-campus-orange transition-shadow shadow-sm">
                    </div>

                    <!-- Filters & Page Size -->
                    <div class="flex flex-wrap items-center gap-3 w-full xl:w-auto">
                        
                        <!-- Filter Prodi (DIPASTIKAN MUNCUL) -->
                        <select id="filterProdi" class="bg-white border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-campus-orange focus:border-campus-orange block p-2.5 shadow-sm min-w-[150px]">
                            <option value="">Semua Prodi</option>
                            <?php foreach($uniqueProdis as $code => $name): ?>
                                <option value="<?= $code ?>"><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>

                        <!-- Filter Hari -->
                        <select id="filterDay" class="bg-white border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-campus-orange focus:border-campus-orange block p-2.5 shadow-sm min-w-[120px]">
                            <option value="">Semua Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                        
                        <!-- Rows Per Page -->
                        <div class="flex items-center gap-2 border-l border-slate-200 pl-3">
                            <span class="text-xs font-bold text-slate-400">Show:</span>
                            <select id="rowsPerPage" class="bg-white border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-campus-orange focus:border-campus-orange block p-2.5 shadow-sm w-20">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto flex-grow">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-xs uppercase font-black text-slate-400 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-5 w-16 text-center">No</th>
                                <th class="px-6 py-5">Mata Kuliah</th>
                                <th class="px-6 py-5">Kelas & Waktu</th>
                                <th class="px-6 py-5 text-center">Peserta</th>
                                <th class="px-6 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="scheduleTableBody">
                            <?php $no = 1; foreach($schedules as $s): ?>
                            <!-- DATA-PRODI DIPASANG DI SINI -->
                            <tr class="hover:bg-slate-50 transition group schedule-row" 
                                data-day="<?= $s['day'] ?>"
                                data-prodi="<?= $s['prodi_code'] ?? '' ?>">
                                
                                <td class="px-6 py-4 text-center font-mono text-xs text-slate-400 row-number"><?= $no++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-base subject-name"><?= $s['subject_name'] ?></div>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <div class="text-xs text-slate-500 font-mono bg-slate-100 inline-block px-1.5 py-0.5 rounded subject-code">
                                            <?= $s['subject_code'] ?> • <?= $s['sks'] ?> SKS
                                        </div>
                                        <?php if(!empty($s['prodi_name'])): ?>
                                            <span class="text-[10px] bg-orange-50 text-orange-600 px-1.5 py-0.5 rounded border border-orange-100 font-bold uppercase tracking-wider">
                                                <?= $s['prodi_name'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-1 text-[10px] text-slate-400">
                                        <?= $s['year_name'] ?? '-' ?> (<?= $s['semester'] ?? '-' ?>)
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-xs font-bold border border-blue-100">
                                            Kelas <?= $s['class_name'] ?? $s['class_label'] ?? 'A' ?>
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-500 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-campus-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="schedule-day"><?= $s['day'] ?></span>, <?= isset($s['start_time']) ? substr($s['start_time'],0,5) : (isset($s['time_start']) ? substr($s['time_start'],0,5) : '') ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-black text-slate-700 text-lg"><?= $s['filled'] ?? 0 ?></span>
                                    <span class="text-[10px] text-slate-400 font-medium block">/ <?= $s['quota'] ?> Mhs</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= base_url('academic/grading/input/' . $s['id']) ?>" 
                                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-campus-orange hover:shadow-lg hover:shadow-orange-500/30 transition-all transform hover:-translate-y-0.5">
                                        <span>Input Nilai</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Pagination -->
                <div class="p-4 border-t border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-slate-600">
                    <div class="font-medium">
                        Menampilkan <span id="startRow">0</span> - <span id="endRow">0</span> dari <span id="totalRows">0</span> kelas
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="prevPage" class="px-3 py-1 bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <span class="font-bold text-slate-800" id="pageIndicator">1</span>
                        <button type="button" id="nextPage" class="px-3 py-1 bg-white border border-slate-200 rounded-lg hover:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Script untuk Pencarian, Filter & Pagination -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const filterDay = document.getElementById('filterDay');
    const filterProdi = document.getElementById('filterProdi'); // SELECTOR PRODI
    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    
    const rows = Array.from(document.querySelectorAll('.schedule-row'));
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageIndicator = document.getElementById('pageIndicator');
    const startRowEl = document.getElementById('startRow');
    const endRowEl = document.getElementById('endRow');
    const totalRowsEl = document.getElementById('totalRows');

    let currentPage = 1;
    let rowsPerPage = parseInt(rowsPerPageSelect?.value || 10);
    let filteredRows = rows; // Awalnya semua baris

    // Fungsi Utama: Terapkan Filter & Pencarian
    function applyFilters() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedDay = filterDay ? filterDay.value : '';
        const selectedProdi = filterProdi ? filterProdi.value : ''; // VALUE PRODI

        filteredRows = rows.filter(row => {
            const subjectName = row.querySelector('.subject-name').innerText.toLowerCase();
            const subjectCode = row.querySelector('.subject-code').innerText.toLowerCase();
            const day = row.getAttribute('data-day');
            const prodi = row.getAttribute('data-prodi'); // ATTRIBUTE PRODI

            // Logika Pencarian
            const matchesSearch = subjectName.includes(searchTerm) || subjectCode.includes(searchTerm);
            
            // Logika Filter Hari
            const matchesDay = selectedDay === '' || day === selectedDay;

            // Logika Filter Prodi
            const matchesProdi = selectedProdi === '' || prodi === selectedProdi;

            return matchesSearch && matchesDay && matchesProdi;
        });

        currentPage = 1; // Reset ke halaman 1 setiap kali filter berubah
        updatePagination();
    }

    // Fungsi Update Tampilan Pagination
    function updatePagination() {
        const totalRows = filteredRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        // 1. Sembunyikan semua baris asli dulu
        rows.forEach(row => row.style.display = 'none');

        // 2. Tampilkan hanya baris yang lolos filter & masuk range halaman
        filteredRows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = '';
            }
        });

        // 3. Update Info Text Footer
        if (totalRowsEl) totalRowsEl.innerText = totalRows;
        if (startRowEl) startRowEl.innerText = totalRows > 0 ? start + 1 : 0;
        if (endRowEl) endRowEl.innerText = Math.min(end, totalRows);
        if (pageIndicator) pageIndicator.innerText = currentPage;

        // 4. Update State Tombol Prev/Next
        if (prevBtn) prevBtn.disabled = currentPage === 1;
        if (nextBtn) nextBtn.disabled = currentPage === totalPages;
    }

    // Event Listeners
    if(searchInput) searchInput.addEventListener('input', applyFilters);
    if(filterDay) filterDay.addEventListener('change', applyFilters);
    if(filterProdi) filterProdi.addEventListener('change', applyFilters); // LISTENER PRODI
    
    if(rowsPerPageSelect) {
        rowsPerPageSelect.addEventListener('change', (e) => {
            rowsPerPage = parseInt(e.target.value);
            applyFilters();
        });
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
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                updatePagination();
            }
        });
    }

    // Jalankan sekali saat load
    if(rows.length > 0) updatePagination();
});
</script>

<?= $this->endSection(); ?>