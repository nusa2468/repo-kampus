<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-gray-50 min-h-screen pb-24">
    
    <!-- 1. HERO SECTION -->
    <div class="bg-slate-900 relative pt-10 pb-28 rounded-b-[3rem] overflow-hidden border-b-8 border-campus-orange shadow-2xl">
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-white">
                    <nav class="flex mb-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                        <a href="/academic/config" class="hover:text-white transition">Konfigurasi</a>
                        <span class="mx-2">/</span>
                        <span class="text-campus-orange">Kalender</span>
                    </nav>
                    <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-2">
                        Kalender <span class="text-transparent bg-clip-text bg-gradient-to-r from-campus-orange to-yellow-400">Akademik</span>
                    </h1>
                    <p class="text-slate-400 text-sm">
                        Periode Aktif: <span class="text-white font-bold"><?= $activeYear['name'] ?> (<?= $activeYear['semester'] ?>)</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN CONTENT -->
    <div class="container mx-auto px-6 -mt-16 relative z-20">
        
        <!-- Notifikasi Sukses -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 rounded-xl shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <span class="font-bold text-sm"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- LEFT: INPUT AGENDA (4 Cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden sticky top-24">
                    <div class="p-6 bg-slate-900 text-white border-b-4 border-campus-green">
                        <h3 class="font-bold text-sm uppercase tracking-widest">Tambah Agenda</h3>
                    </div>
                    <form action="/academic/config/create_event" method="post" class="p-6 space-y-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="acad_year_id" value="<?= $activeYear['id'] ?>">
                        
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Kegiatan</label>
                            <input type="text" name="event_name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold" placeholder="Contoh: Pengisian KRS" required>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Mulai</label>
                                <input type="date" name="start_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Selesai</label>
                                <input type="date" name="end_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Keterangan</label>
                            <textarea name="description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-campus-green transition shadow-lg">
                            Simpan Agenda
                        </button>
                    </form>
                </div>
            </div>

            <!-- RIGHT: DAFTAR AGENDA (8 Cols) -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b">
                                <tr>
                                    <th class="px-6 py-4">Waktu</th>
                                    <th class="px-6 py-4">Kegiatan</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach($events as $e): ?>
                                <tr class="hover:bg-slate-50 transition group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-campus-orange flex flex-col items-center justify-center font-black border border-orange-100 shadow-sm">
                                                <span class="text-[9px] uppercase"><?= date('M', strtotime($e['start_date'])) ?></span>
                                                <span class="text-base leading-none"><?= date('d', strtotime($e['start_date'])) ?></span>
                                            </div>
                                            <div class="text-[10px] text-slate-400 font-bold">
                                                s/d <?= date('d M Y', strtotime($e['end_date'])) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800 text-base"><?= $e['event_name'] ?></div>
                                        <p class="text-xs text-slate-400"><?= $e['description'] ?></p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                            <!-- Tombol Edit -->
                                            <button onclick="openEditModal(<?= htmlspecialchars(json_encode($e)) ?>)" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit Agenda">
                                                <i class="fas fa-edit text-xs"></i>
                                            </button>
                                            <!-- Tombol Hapus -->
                                            <a href="/academic/config/delete_event/<?= $e['id'] ?>" onclick="return confirm('Hapus agenda ini?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-100 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Agenda">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($events)): ?>
                                    <tr><td colspan="3" class="p-12 text-center text-slate-300 italic">Belum ada agenda yang diatur.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Edit Agenda -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-in-up">
        <form action="/academic/config/update_event" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="edit_id">
            
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Edit Agenda Akademik</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-red-500"><i class="fas fa-times"></i></button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Kegiatan</label>
                    <input type="text" name="event_name" id="edit_event_name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold focus:border-campus-orange focus:ring-campus-orange" required>
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Mulai</label>
                        <input type="date" name="start_date" id="edit_start_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:border-campus-orange focus:ring-campus-orange" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Selesai</label>
                        <input type="date" name="end_date" id="edit_end_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:border-campus-orange focus:ring-campus-orange" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Keterangan</label>
                    <textarea name="description" id="edit_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-campus-orange focus:ring-campus-orange"></textarea>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-slate-500 font-bold hover:bg-slate-200 rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-campus-orange text-white font-bold rounded-lg text-sm hover:bg-orange-600 shadow-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_event_name').value = data.event_name;
        document.getElementById('edit_start_date').value = data.start_date;
        document.getElementById('edit_end_date').value = data.end_date;
        document.getElementById('edit_description').value = data.description;
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
    }
</script>
<?= $this->endSection(); ?>