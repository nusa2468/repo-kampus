<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>

<?php
    $colors = ['from-blue-600 to-indigo-700', 'from-emerald-600 to-teal-700', 'from-orange-500 to-red-600', 'from-purple-600 to-violet-700', 'from-pink-600 to-rose-700'];
    $bgClass = $colors[$class['id'] % count($colors)];
    $currentUrl = base_url('elearning/class/' . $class['id']);
    $userId = session()->get('userId');
    $userRole = session()->get('role');
    $isTeacher = ($userRole == 'dosen' || $userRole == 'admin' || $userRole == 'karyawan');
    
    // Cek apakah kelas masih kosong (termasuk manual items)
    $isEmptyClass = empty($posts) && empty($assignmentsMap) && empty($quizzesMap) && empty($manualAssignments) && empty($manualQuizzes);
?>

<div class="bg-slate-50 min-h-screen pb-20" x-data="{ openMenuManual: false }">
    
    <!-- Navbar & Header -->
    <div class="sticky top-16 z-30 bg-white border-b border-slate-200 px-4 py-3 shadow-sm transition-all duration-300">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="<?= base_url('elearning') ?>" class="p-2 rounded-full hover:bg-slate-100 text-slate-500 transition-colors" title="Kembali ke Dashboard LMS">
                    <i class="fas fa-arrow-left text-lg"></i>
                </a>
                <div class="flex-1 min-w-0">
                    <h2 class="font-black text-slate-800 text-lg leading-tight truncate"><?= $class['subject_name'] ?></h2>
                    <p class="font-bold text-slate-500 text-xs truncate">
                        <?= $class['class_name'] ?> • <span class="bg-slate-100 px-1 rounded"><?= $class['subject_code'] ?></span>
                    </p>
                </div>
            </div>
            <div class="flex bg-slate-100 p-1 rounded-xl w-full md:w-auto overflow-x-auto no-scrollbar">
                <?php 
                    $btnClass = "flex-1 md:flex-none px-6 py-2 rounded-lg text-sm font-bold transition-all whitespace-nowrap text-center ";
                    $activeClass = "bg-white text-slate-800 shadow-sm ring-1 ring-black/5";
                    $inactiveClass = "text-slate-500 hover:text-slate-700 hover:bg-slate-200/50";
                ?>
                <a href="<?= $currentUrl ?>?tab=stream" class="<?= $btnClass . ($tab == 'stream' ? $activeClass : $inactiveClass) ?>">Forum & Pengayaan</a>
                <a href="<?= $currentUrl ?>?tab=classwork" class="<?= $btnClass . ($tab == 'classwork' ? $activeClass : $inactiveClass) ?>">Tugas Kelas</a>
                <a href="<?= $currentUrl ?>?tab=people" class="<?= $btnClass . ($tab == 'people' ? $activeClass : $inactiveClass) ?>">Anggota</a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-6 max-w-5xl">
        
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                <i class="fas fa-check-circle text-emerald-600 text-xl"></i>
                <p class="font-semibold text-emerald-800"><?= session()->getFlashdata('success') ?></p>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                <p class="font-semibold text-red-800"><?= session()->getFlashdata('error') ?></p>
            </div>
        <?php endif; ?>

        <!-- ================= STREAM TAB ================= -->
        <?php if($tab == 'stream'): ?>
            <div class="h-48 md:h-64 rounded-[2rem] bg-gradient-to-r <?= $bgClass ?> p-8 relative overflow-hidden shadow-lg mb-8 group">
                <div class="absolute bottom-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-16 -mb-16 pointer-events-none group-hover:scale-110 transition-transform duration-700"></div>
                <div class="relative z-10 h-full flex flex-col justify-end">
                    <h1 class="text-3xl md:text-5xl font-black text-white mb-2 drop-shadow-sm"><?= $class['subject_name'] ?></h1>
                    <p class="text-white/90 text-lg font-medium drop-shadow-sm"><?= $class['class_name'] ?> • Dosen: <?= $class['lecturer_name'] ?></p>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-8">
                 <form action="<?= base_url('elearning/class/postStream/' . $class['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" value="announcement">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 flex-shrink-0">
                            <?= substr(session()->get('fullname') ?? 'U', 0, 1) ?>
                        </div>
                        <div class="flex-1 space-y-3">
                            <textarea name="content" required class="w-full border border-slate-200 bg-slate-50 rounded-xl p-4 text-sm font-medium focus:ring-2 focus:ring-campus-orange focus:bg-white resize-none text-slate-700 placeholder-slate-400" rows="3" placeholder="Umumkan sesuatu ke kelas Anda..."></textarea>
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                <div class="w-full sm:flex-1">
                                    <div class="relative">
                                        <i class="fas fa-link absolute left-3 top-3 text-slate-400"></i>
                                        <input type="url" name="link_url" placeholder="Sematkan Link Materi / YouTube (Opsional)" class="w-full border border-slate-200 bg-slate-50 rounded-lg py-2 pl-9 pr-3 text-xs focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                                    </div>
                                </div>
                                <button type="submit" class="px-6 py-2.5 w-full sm:w-auto text-sm font-bold text-white bg-slate-900 hover:bg-campus-orange rounded-xl shadow-lg hover:shadow-orange-500/30 transition-all">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="space-y-6">
                <?php if(empty($posts)): ?>
                    <div class="text-center py-10 bg-white rounded-2xl border border-slate-200 border-dashed">
                        <i class="far fa-comments text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-400 font-bold text-sm">Belum ada pengumuman di kelas ini.</p>
                    </div>
                <?php endif; ?>

                <?php foreach($posts as $post): ?>
                    <!-- Jangan tampilkan tipe 'material' di stream, karena itu pindah ke Classwork -->
                    <?php if($post['type'] == 'material') continue; ?> 
                    
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full <?= $post['role_name'] == 'dosen' ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-600' ?> flex items-center justify-center font-bold">
                                    <?= substr($post['fullname'],0,1) ?>
                                </div>
                                <div>
                                    <h5 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                                        <?= $post['fullname'] ?>
                                        <?php if($post['role_name'] == 'dosen'): ?>
                                            <span class="bg-campus-orange text-white text-[9px] px-1.5 py-0.5 rounded uppercase tracking-wider">Dosen</span>
                                        <?php endif; ?>
                                    </h5>
                                    <p class="text-[10px] text-slate-400"><?= date('d M Y, H:i', strtotime($post['created_at'])) ?></p>
                                </div>
                            </div>
                            <?php if($post['user_id'] == $userId || $isTeacher): ?>
                                <a href="<?= base_url('elearning/class/deletePost/'.$post['id']) ?>" onclick="return confirm('Hapus postingan ini?')" class="w-8 h-8 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition" title="Hapus Post">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-slate-700 text-sm whitespace-pre-wrap leading-relaxed">
                            <?= $post['content'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <!-- ================= CLASSWORK TAB ================= -->
        <?php elseif($tab == 'classwork'): ?>
            <div class="max-w-4xl mx-auto space-y-8">
                
                <!-- HEADER & ACTION BUTTONS -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-4 border-b border-slate-200 gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Tugas & Materi Kelas</h3>
                        <p class="text-xs text-slate-500 mt-1">Evaluasi Akademik RPS & Modul Pelatihan Mandiri.</p>
                    </div>
                    
                    <?php if($isTeacher): ?>
                    <div class="flex gap-2 relative">
                        <!-- Tombol Sync RPS -->
                        <form action="<?= base_url('elearning/class/syncMasterData/'.$class['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" onclick="return confirm('Tarik pembaruan soal terbaru dari Bank Soal Akademik?')" class="px-4 py-2.5 bg-white text-emerald-600 rounded-xl text-xs font-bold hover:bg-emerald-50 transition shadow-sm border border-emerald-200 flex items-center gap-2">
                                <i class="fas fa-sync-alt"></i> Sync RPS
                            </button>
                        </form>
                        
                        <!-- TOMBOL BUAT MANUAL (HYBRID MODE) -->
                        <div class="relative">
                            <button @click="openMenuManual = !openMenuManual" class="px-4 py-2.5 bg-campus-dark text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition shadow-lg flex items-center gap-2">
                                <i class="fas fa-plus"></i> Tambah Pelatihan / LSP
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="openMenuManual" @click.away="openMenuManual = false" x-cloak
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-slate-100 py-2 z-50 animate-fade-in-down">
                                <button onclick="openModal('modalMaterial'); openMenuManual=false;" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 font-bold flex items-center gap-3">
                                    <div class="w-6 h-6 rounded bg-blue-50 flex items-center justify-center"><i class="fas fa-book text-blue-500"></i></div> Modul Tambahan
                                </button>
                                <button onclick="openModal('modalAssignment'); openMenuManual=false;" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-indigo-600 font-bold flex items-center gap-3">
                                    <div class="w-6 h-6 rounded bg-indigo-50 flex items-center justify-center"><i class="fas fa-file-alt text-indigo-500"></i></div> Tugas Mandiri
                                </button>
                                <button onclick="openModal('modalQuiz'); openMenuManual=false;" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-purple-600 font-bold flex items-center gap-3 border-t border-slate-100">
                                    <div class="w-6 h-6 rounded bg-purple-50 flex items-center justify-center"><i class="fas fa-list-ul text-purple-500"></i></div> Kuis Latihan / LSP
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- ============================================================== -->
                <!-- BLOK A: MATERI & EVALUASI MANDIRI (NON-RPS / PELATIHAN / LSP)  -->
                <!-- ============================================================== -->
                <?php if(!empty($manualAssignments) || !empty($manualQuizzes) || !empty($manualMaterials)): ?>
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-1 shadow-lg mb-8">
                    <div class="bg-white rounded-[1.4rem] p-6 h-full">
                        <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl shadow-inner">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-800 text-lg">Modul Pelatihan & Pengayaan</h3>
                                <p class="text-xs text-slate-400 font-medium">Materi khusus LSP atau tugas di luar kurikulum RPS.</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <!-- Materi Manual -->
                            <?php foreach($manualMaterials as $mat): ?>
                                <div class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl hover:shadow-md transition group/mat relative">
                                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                    <div class="flex-grow min-w-0 pr-8">
                                        <p class="font-bold text-sm text-slate-800 mb-1">Materi Tambahan</p>
                                        <div class="text-xs text-slate-600 leading-relaxed line-clamp-2"><?= $mat['content'] ?></div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mt-2"><?= date('d M Y', strtotime($mat['created_at'])) ?></p>
                                    </div>
                                    <?php if($mat['user_id'] == $userId || $isTeacher): ?>
                                        <a href="<?= base_url('elearning/class/deletePost/'.$mat['id']) ?>" onclick="return confirm('Hapus materi ini?')" class="absolute top-4 right-4 text-slate-300 hover:text-red-500 transition"><i class="fas fa-trash-alt"></i></a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                            <!-- Tugas Manual -->
                            <?php foreach($manualAssignments as $assign): ?>
                                <a href="<?= base_url('elearning/assignment/'.$assign['id']) ?>" class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl hover:shadow-md hover:border-indigo-300 transition group/assign">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0 group-hover/assign:bg-indigo-600 group-hover/assign:text-white transition-colors">
                                        <i class="fas fa-file-alt text-lg"></i>
                                    </div>
                                    <div class="flex-grow min-w-0">
                                        <p class="font-bold text-sm text-slate-800 group-hover/assign:text-indigo-700 truncate transition-colors"><?= $assign['title'] ?></p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">Tenggat: <?= date('d M Y, H:i', strtotime($assign['due_date'])) ?></p>
                                    </div>
                                </a>
                            <?php endforeach; ?>

                            <!-- Kuis Manual -->
                            <?php foreach($manualQuizzes as $q): ?>
                                <?php $quizLink = $isTeacher ? base_url('elearning/quiz/manage/'.$q['id']) : base_url('elearning/quiz/start/'.$q['id']); ?>
                                <a href="<?= $quizLink ?>" class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl hover:shadow-md hover:border-purple-300 transition group/quiz">
                                    <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center flex-shrink-0 group-hover/quiz:bg-purple-600 group-hover/quiz:text-white transition-colors">
                                        <i class="fas fa-list-ul text-lg"></i>
                                    </div>
                                    <div class="flex-grow min-w-0">
                                        <p class="font-bold text-sm text-slate-800 group-hover/quiz:text-purple-700 truncate transition-colors"><?= $q['title'] ?></p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">Durasi: <?= $q['duration'] ?> Menit</p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ============================================================== -->
                <!-- BLOK B: KURIKULUM RESMI (RPS)                                  -->
                <!-- ============================================================== -->
                <?php if(empty($meetings)): ?>
                    <div class="text-center py-10 bg-white rounded-2xl border border-slate-200 border-dashed">
                        <p class="text-slate-500 font-bold">RPS Kurikulum Akademik belum tersedia.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach($meetings as $m): ?>
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden group transition-all hover:shadow-md">
                                <div class="p-5 flex justify-between items-start cursor-pointer hover:bg-slate-50 transition select-none" onclick="toggleTopic(<?= $m['id'] ?>)">
                                    <div class="flex gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center font-black text-sm flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors border border-slate-200">
                                            <?= $m['week_number'] ?>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-slate-800 text-base group-hover:text-emerald-600 transition-colors">
                                                Pertemuan Ke-<?= $m['week_number'] ?>
                                            </h3>
                                            <p class="text-xs font-medium text-slate-500 mt-1 line-clamp-1"><?= $m['ability_final'] ?></p>
                                        </div>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors">
                                        <i id="icon-<?= $m['id'] ?>" class="fas fa-chevron-down transform transition-transform duration-300"></i>
                                    </div>
                                </div>
                                
                                <div id="content-<?= $m['id'] ?>" class="hidden px-5 pb-6 pt-0 border-t border-slate-100 ml-14">
                                    <div class="pt-4 space-y-6">
                                        <!-- Materi Standar (Read Only dari RPS) -->
                                        <div>
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100"><i class="fas fa-lock text-[8px] mr-1"></i> Materi Kurikulum (SN-Dikti)</span>
                                            </div>
                                            <div class="text-sm font-medium text-slate-600 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100 mb-3">
                                                <?= nl2br(esc($m['learning_materials'])) ?>
                                            </div>
                                            
                                            <?php if(!empty($m['attachment_file'])): ?>
                                                <a href="<?= base_url('uploads/materials/'.$m['attachment_file']) ?>" target="_blank" class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-600 hover:border-emerald-300 hover:bg-emerald-50/50 hover:text-emerald-700 transition group/file w-max">
                                                    <div class="w-8 h-8 rounded-lg bg-red-100 text-red-500 flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </div>
                                                    <div class="pr-2"><p class="font-bold">Modul Pembelajaran Resmi</p></div>
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Evaluasi: Tugas & Kuis -->
                                        <?php 
                                            $meetingAssignments = $assignmentsMap[$m['id']] ?? []; 
                                            $meetingQuizzes = $quizzesMap[$m['id']] ?? []; 
                                        ?>

                                        <?php if(!empty($meetingAssignments) || !empty($meetingQuizzes)): ?>
                                        <div class="pt-4 border-t border-slate-100">
                                            <h5 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Evaluasi Akademik</h5>
                                            
                                            <div class="space-y-2">
                                                <!-- Tugas Esai -->
                                                <?php foreach($meetingAssignments as $assign): ?>
                                                    <a href="<?= base_url('elearning/assignment/'.$assign['id']) ?>" class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md hover:border-indigo-300 transition group/assign">
                                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 group-hover/assign:bg-indigo-600 group-hover/assign:text-white transition-colors">
                                                            <i class="fas fa-file-alt text-lg"></i>
                                                        </div>
                                                        <div class="flex-grow min-w-0">
                                                            <p class="font-bold text-sm text-slate-800 group-hover/assign:text-indigo-700 truncate transition-colors"><?= $assign['title'] ?></p>
                                                            <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">Tenggat: <?= date('d M Y, H:i', strtotime($assign['due_date'])) ?></p>
                                                        </div>
                                                        <div class="text-indigo-400 opacity-0 group-hover/assign:opacity-100 transition-opacity"><i class="fas fa-chevron-right"></i></div>
                                                    </a>
                                                <?php endforeach; ?>

                                                <!-- Kuis PG -->
                                                <?php foreach($meetingQuizzes as $q): ?>
                                                    <?php $quizLink = $isTeacher ? base_url('elearning/quiz/manage/'.$q['id']) : base_url('elearning/quiz/start/'.$q['id']); ?>
                                                    <a href="<?= $quizLink ?>" class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md hover:border-blue-300 transition group/quiz">
                                                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 group-hover/quiz:bg-blue-600 group-hover/quiz:text-white transition-colors">
                                                            <i class="fas fa-list-ul text-lg"></i>
                                                        </div>
                                                        <div class="flex-grow min-w-0">
                                                            <div class="flex items-center gap-2">
                                                                <p class="font-bold text-sm text-slate-800 group-hover/quiz:text-blue-700 truncate transition-colors"><?= $q['title'] ?></p>
                                                                <?php if($q['is_active'] == 0 && $isTeacher): ?>
                                                                    <span class="bg-red-100 text-red-600 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Draft</span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="flex items-center gap-2 mt-0.5">
                                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Durasi: <?= $q['duration'] ?> Menit</p>
                                                            </div>
                                                        </div>
                                                        <div class="text-blue-400 opacity-0 group-hover/quiz:opacity-100 transition-opacity"><i class="fas fa-chevron-right"></i></div>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        <!-- ================= PEOPLE TAB ================= -->
        <?php elseif($tab == 'people'): ?>
            <!-- (Bagian people tetap sama persis dengan yang sebelumnya) -->
             <div class="max-w-3xl mx-auto space-y-10">
                <div>
                    <h3 class="text-2xl font-black text-campus-orange border-b-2 border-campus-orange pb-2 mb-4">Pengajar</h3>
                    <div class="flex items-center gap-4 p-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
                        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-xl overflow-hidden shadow-inner border border-slate-200">
                             <?= substr($class['lecturer_name'], 0, 1) ?>
                        </div>
                        <div>
                            <span class="font-bold text-slate-800 text-lg block leading-tight"><?= $class['lecturer_name'] ?></span>
                            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Dosen Pengampu Utama</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-campus-orange border-b border-slate-200 pb-2 mb-4 flex items-center justify-between">
                        <span>Mahasiswa Terdaftar</span>
                        <span class="text-sm text-slate-400 bg-slate-100 px-3 py-1 rounded-lg"><?= count($students) ?> Orang</span>
                    </h3>
                    <?php if(empty($students)): ?>
                        <div class="text-center py-10 bg-white rounded-2xl border border-slate-200 border-dashed">
                            <p class="text-slate-400 font-bold text-sm">Belum ada mahasiswa di kelas ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden divide-y divide-slate-100">
                            <?php foreach($students as $s): ?>
                            <div class="flex items-center gap-4 p-4 hover:bg-slate-50 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold shadow-sm border border-blue-100">
                                    <?= substr($s['name'], 0, 1) ?>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 text-sm leading-tight"><?= $s['name'] ?></p>
                                    <p class="text-[10px] font-mono text-slate-400 mt-0.5"><?= $s['nim'] ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- MODAL UNTUK HYBRID MODE (PELATIHAN/LSP MANDIRI) -->
<?php if($isTeacher): ?>

    <!-- Modal Material -->
    <div id="modalMaterial" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                <form action="<?= base_url('elearning/class/postStream/' . $class['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" value="material">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Upload Modul Tambahan</h3>
                        <button type="button" onclick="closeModal('modalMaterial')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Pesan / Deskripsi</label>
                            <textarea name="content" required rows="2" class="w-full rounded-xl border border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Deskripsi materi..."></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">File (PDF/PPT/Word)</label>
                            <input type="file" name="file_material" accept=".pdf,.doc,.docx,.ppt,.pptx" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-xl p-1">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Atau Link Eksternal</label>
                            <input type="url" name="link_url" class="w-full rounded-xl border border-slate-200 text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="https://...">
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" onclick="closeModal('modalMaterial')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-lg text-sm hover:bg-blue-700 shadow-lg">Upload Modul</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Assignment (Manual) -->
    <div id="modalAssignment" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
                <form action="<?= base_url('elearning/class/create_assignment/'.$class['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Buat Tugas (LSP/Mandiri)</h3>
                        <button type="button" onclick="closeModal('modalAssignment')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div><label class="block text-xs font-bold text-slate-700 mb-1">Judul Tugas</label><input type="text" name="title" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500"></div>
                        <div><label class="block text-xs font-bold text-slate-700 mb-1">Instruksi / Soal</label><textarea name="description" rows="3" class="w-full rounded-xl border border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Batas Waktu (Tenggat)</label><input type="datetime-local" name="due_date" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500"></div>
                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Poin Maksimal</label><input type="number" name="max_score" value="100" class="w-full rounded-xl border border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500"></div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" onclick="closeModal('modalAssignment')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white font-bold rounded-lg text-sm hover:bg-indigo-700 shadow-lg">Buat Tugas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Quiz (Manual) -->
    <div id="modalQuiz" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
                <form action="<?= base_url('elearning/class/create_quiz/'.$class['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Buat Kuis Pelatihan / LSP</h3>
                        <button type="button" onclick="closeModal('modalQuiz')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div><label class="block text-xs font-bold text-slate-700 mb-1">Judul Kuis</label><input type="text" name="title" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-purple-500 focus:border-purple-500"></div>
                        <div><label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label><textarea name="description" rows="2" class="w-full rounded-xl border border-slate-200 text-sm focus:ring-purple-500 focus:border-purple-500"></textarea></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Waktu Mulai</label><input type="datetime-local" name="start_time" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-purple-500 focus:border-purple-500"></div>
                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Waktu Selesai</label><input type="datetime-local" name="end_time" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-purple-500 focus:border-purple-500"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Durasi (Menit)</label><input type="number" name="duration" value="60" required class="w-full rounded-xl border border-slate-200 text-sm focus:ring-purple-500 focus:border-purple-500"></div>
                            <div class="flex flex-col justify-end space-y-2">
                                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="is_random_question" value="1" class="rounded border-slate-300 text-purple-600 focus:ring-purple-500" checked><span class="text-xs font-bold text-slate-600">Acak Soal</span></label>
                                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="is_random_option" value="1" class="rounded border-slate-300 text-purple-600 focus:ring-purple-500" checked><span class="text-xs font-bold text-slate-600">Acak Jawaban</span></label>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" onclick="closeModal('modalQuiz')" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-purple-600 text-white font-bold rounded-lg text-sm hover:bg-purple-700 shadow-lg">Lanjut Kelola Soal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    function toggleTopic(id) {
        const content = document.getElementById('content-' + id);
        const icon = document.getElementById('icon-' + id);
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            content.classList.add('hidden');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out forwards; }
</style>

<?= $this->endSection(); ?>