<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-24">
    
    <!-- Navbar Simple -->
    <div class="bg-white border-b border-slate-200 px-6 py-4 sticky top-20 z-30">
        <div class="container mx-auto flex items-center gap-4">
            <a href="javascript:history.back()" class="p-2 rounded-full hover:bg-slate-100 text-slate-500 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="font-bold text-slate-800 text-xl line-clamp-1"><?= $assignment['title'] ?></h1>
                <p class="text-xs text-slate-500">Tenggat: <?= date('d M Y, H:i', strtotime($assignment['due_date'])) ?></p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-8 max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: Deskripsi Soal (Semua Role) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-campus-orange/10 text-campus-orange flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002 2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800"><?= $assignment['title'] ?></h2>
                            <span class="text-xs font-bold bg-slate-100 text-slate-500 px-2 py-1 rounded">Poin Maks: <?= $assignment['max_score'] ?></span>
                        </div>
                    </div>
                    
                    <div class="prose prose-slate max-w-none text-slate-600">
                        <?= nl2br(esc($assignment['description'])) ?>
                    </div>
                </div>

                <!-- TAMPILAN DOSEN: Tabel Penilaian -->
                <?php if($role == 'dosen' || $role == 'admin'): ?>
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-700">Status Pengumpulan</h3>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-xs font-bold"><?= count($submissions) ?> Mahasiswa</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500">
                                <tr>
                                    <th class="px-6 py-4">Mahasiswa</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">File</th>
                                    <th class="px-6 py-4 w-32">Nilai</th>
                                    <th class="px-6 py-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach($submissions as $sub): ?>
                                <tr>
                                    <td class="px-6 py-4 font-medium text-slate-800">
                                        <?= $sub['name'] ?> <br>
                                        <span class="text-xs text-slate-400 font-mono"><?= $sub['nim'] ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($sub['submission_id']): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold <?= $sub['status']=='graded' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' ?>">
                                                <?= ucfirst($sub['status']) ?>
                                                <?php if(strtotime($sub['submitted_at']) > strtotime($assignment['due_date'])): ?>
                                                    <span class="text-red-500 ml-1">(Late)</span>
                                                <?php endif; ?>
                                            </span>
                                            <div class="text-[10px] text-slate-400 mt-1">
                                                <?= date('d M H:i', strtotime($sub['submitted_at'])) ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-xs italic">Belum mengumpulkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($sub['file_path']): ?>
                                            <a href="<?= base_url('uploads/assignments/'.$sub['file_path']) ?>" target="_blank" class="text-blue-600 hover:underline text-xs flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                Unduh
                                            </a>
                                        <?php endif; ?>
                                        <?php if($sub['link_url']): ?>
                                            <a href="<?= $sub['link_url'] ?>" target="_blank" class="text-blue-600 hover:underline text-xs flex items-center gap-1 mt-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                                Link
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Form Nilai -->
                                    <form action="<?= base_url('elearning/assignment/grade/'.$sub['submission_id']) ?>" method="post">
                                    <td class="px-6 py-4">
                                        <?php if($sub['submission_id']): ?>
                                            <input type="number" name="score" value="<?= $sub['score'] ?>" max="<?= $assignment['max_score'] ?>" class="w-20 rounded-lg border-slate-300 text-sm focus:ring-campus-orange" placeholder="0-100">
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($sub['submission_id']): ?>
                                            <button type="submit" class="bg-slate-900 text-white p-2 rounded-lg hover:bg-campus-orange transition shadow-md">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    </form>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- KOLOM KANAN: Form Upload (Mahasiswa) -->
            <?php if($role == 'mahasiswa'): ?>
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-200 sticky top-40">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-slate-800 text-lg">Tugas Anda</h3>
                        <?php if($mySubmission): ?>
                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-black">Diserahkan</span>
                        <?php else: ?>
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-black">Belum Diserahkan</span>
                        <?php endif; ?>
                    </div>

                    <?php if($mySubmission): ?>
                        <!-- Tampilan Setelah Submit -->
                        <div class="mb-6 p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <?php if($mySubmission['file_path']): ?>
                                <div class="flex items-center gap-3 mb-2 text-sm text-slate-700">
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    <span class="truncate">File Terupload</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="text-xs text-slate-400 mt-2 border-t border-slate-200 pt-2">
                                Diserahkan pada: <?= date('d M Y, H:i', strtotime($mySubmission['submitted_at'])) ?>
                            </div>
                        </div>

                        <?php if($mySubmission['status'] == 'graded'): ?>
                            <div class="mb-6">
                                <p class="text-sm font-bold text-slate-500 mb-1">Nilai Anda:</p>
                                <div class="text-4xl font-black text-campus-orange">
                                    <?= $mySubmission['score'] ?> <span class="text-lg text-slate-400 font-medium">/ <?= $assignment['max_score'] ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <button class="w-full py-3 bg-white border border-slate-300 text-slate-500 font-bold rounded-xl mb-4 hover:bg-slate-50 transition cursor-not-allowed" disabled>
                                Menunggu Penilaian
                            </button>
                        <?php endif; ?>
                        
                        <!-- Re-submit button logic could go here -->

                    <?php else: ?>
                        <!-- Form Upload -->
                        <form action="<?= base_url('elearning/assignment/submit/'.$assignment['id']) ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="space-y-4 mb-6">
                                <label class="block">
                                    <span class="text-sm font-bold text-slate-600 mb-1 block">Upload File</span>
                                    <input type="file" name="file_submission" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition"/>
                                </label>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    </div>
                                    <input type="url" name="link_url" placeholder="Atau tempel Link (GDrive/Youtube)" class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-campus-orange">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-campus-orange transition transform active:scale-95">
                                Tandai Selesai
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>