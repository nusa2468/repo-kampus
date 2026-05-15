<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- 1. Header (Sticky) -->
    <div class="bg-white border-b border-slate-200 sticky top-0 z-30 px-6 py-4 shadow-sm">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="<?= base_url('academic/advising') ?>" class="p-2 rounded-full hover:bg-slate-100 text-slate-400 transition" title="Kembali ke Dashboard">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h1 class="font-bold text-xl text-slate-800"><?= esc($student['name']) ?></h1>
                    <p class="text-xs text-slate-500 font-mono">
                        <?= esc($student['nim']) ?> • 
                        <span class="text-campus-orange"><?= esc($year['name']) ?> <?= esc($year['semester']) ?></span>
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="text-right hidden md:block">
                    <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Status KRS</p>
                    <?php 
                        $statusColor = match($status) {
                            'Disetujui' => 'text-emerald-600',
                            'Diajukan' => 'text-campus-orange',
                            'Ditolak' => 'text-red-600',
                            default => 'text-slate-500'
                        };
                    ?>
                    <p class="font-black text-lg <?= $statusColor ?>">
                        <?= strtoupper($status) ?>
                    </p>
                </div>
                
                <!-- Action Buttons (Hanya jika status Diajukan) -->
                <?php if($status == 'Diajukan'): ?>
                    <div class="flex gap-2">
                        <!-- Form Reject (All) -->
                        <form action="<?= base_url('academic/advising/approve_krs') ?>" method="post" onsubmit="return confirm('KRS akan dikembalikan ke mahasiswa sebagai Draft untuk diperbaiki. Lanjutkan?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                            <input type="hidden" name="year_id" value="<?= $year['id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="px-5 py-2.5 rounded-xl border-2 border-red-100 text-red-600 font-bold text-sm hover:bg-red-50 transition">
                                <i class="fas fa-undo mr-1"></i> Revisi
                            </button>
                        </form>

                        <!-- Form Approve (All) -->
                        <form action="<?= base_url('academic/advising/approve_krs') ?>" method="post" onsubmit="return confirm('Setujui seluruh rencana studi mahasiswa ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                            <input type="hidden" name="year_id" value="<?= $year['id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-campus-orange text-white font-bold text-sm shadow-lg hover:bg-orange-600 transition flex items-center gap-2">
                                <i class="fas fa-check-circle"></i> Setujui Semua
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 2. Content -->
    <div class="container mx-auto px-6 mt-8">
        
        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Summary Card (Kiri) -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-100">
                    <h3 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2 text-sm uppercase tracking-wider">Ringkasan Akademik</h3>
                    
                    <div class="space-y-4">
                        <!-- IPS Lalu (Dummy / Placeholder) -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">IPK Terakhir</span>
                            <span class="font-black text-slate-800 text-lg">3.50</span>
                        </div>
                        
                        <!-- Jatah SKS -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">Jatah SKS</span>
                            <span class="font-black text-slate-800 text-lg">24</span>
                        </div>

                        <!-- Total Diambil -->
                        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                            <span class="text-sm text-slate-500 font-bold">Total SKS Diambil</span>
                            <span class="font-black text-2xl <?= $totalSks > 24 ? 'text-red-500' : 'text-campus-orange' ?>">
                                <?= $totalSks ?>
                            </span>
                        </div>
                    </div>
                    
                    <?php if($totalSks > 24): ?>
                        <div class="mt-6 p-3 bg-red-50 text-red-600 text-xs rounded-xl border border-red-100 flex items-start gap-2">
                            <i class="fas fa-exclamation-triangle mt-0.5 text-lg"></i>
                            <span class="leading-relaxed"><strong>Peringatan:</strong> Total SKS melebihi batas maksimal yang diizinkan (24). Mohon minta mahasiswa mengurangi mata kuliah.</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Chat Box Dummy (Fitur Masa Depan) -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 opacity-60 pointer-events-none grayscale">
                    <h3 class="font-bold text-slate-400 mb-2 text-xs uppercase tracking-widest">Catatan Pembimbing</h3>
                    <textarea class="w-full border-slate-200 rounded-xl text-sm bg-slate-50" rows="3" placeholder="Tulis catatan untuk mahasiswa..." disabled></textarea>
                    <button class="mt-2 w-full py-2 bg-slate-200 text-slate-400 rounded-lg text-xs font-bold" disabled>Kirim Catatan</button>
                </div>
            </div>

            <!-- List Mata Kuliah (Kanan) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-200 overflow-hidden min-h-[500px]">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-700 flex items-center gap-2">
                            <i class="fas fa-list-ul text-slate-400"></i> Rencana Studi Semester Ini
                        </h3>
                        <span class="text-xs font-bold text-slate-400 bg-white border border-slate-200 px-2 py-1 rounded-lg">
                            <?= count($krs) ?> Mata Kuliah
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                                <tr>
                                    <th class="px-6 py-4 w-12 text-center">No</th>
                                    <th class="px-6 py-4">Mata Kuliah</th>
                                    <th class="px-6 py-4">Jadwal & Dosen</th>
                                    <th class="px-6 py-4 text-center">SKS</th>
                                    <th class="px-6 py-4 text-center">Kelas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($krs)): ?>
                                    <tr><td colspan="5" class="p-12 text-center text-slate-400 italic">Mahasiswa belum memilih mata kuliah.</td></tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach($krs as $k): ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-center font-mono text-xs text-slate-400"><?= $no++ ?></td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-800"><?= $k['mk_name'] ?></div>
                                            <div class="text-[10px] font-mono text-slate-400 mt-0.5 flex items-center gap-2">
                                                <span class="bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200"><?= $k['mk_code'] ?></span>
                                                <span class="uppercase tracking-wide font-bold text-slate-400"><?= $k['category'] ?? 'Wajib' ?></span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-xs font-bold text-slate-600 flex items-center gap-1">
                                                <i class="far fa-clock text-slate-400"></i>
                                                <?= $k['day'] ?? 'Senin' ?>, <?= substr($k['start_time'] ?? '00:00', 0, 5) ?>
                                            </div>
                                            <div class="text-[10px] text-slate-400 mt-1 truncate w-48" title="<?= $k['lecturer_name'] ?>">
                                                Dosen: <?= $k['lecturer_name'] ?? '-' ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="font-black text-slate-700 bg-slate-100 w-8 h-8 flex items-center justify-center rounded-lg mx-auto">
                                                <?= $k['sks'] ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-bold border border-blue-100">
                                                <?= $k['class_name'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>