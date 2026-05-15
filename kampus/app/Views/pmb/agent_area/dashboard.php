<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Alpine.js untuk interaktivitas Copy & Tabs -->
<script src="//unpkg.com/alpinejs" defer></script>

<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-32 rounded-b-[3rem] shadow-xl border-b-8 border-orange-500 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black mb-1">Halo, <?= $agent['name'] ?>!</h1>
                <p class="text-slate-400 text-sm">Kode Referal: <span class="bg-orange-500 text-white px-2 py-0.5 rounded font-mono font-bold tracking-wider select-all cursor-pointer" onclick="navigator.clipboard.writeText('<?= $agent['code'] ?>'); alert('Kode disalin!')"><?= $agent['code'] ?></span></p>
            </div>
            
            <div class="text-right">
                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Komisi Cair</p>
                <p class="text-3xl font-black text-emerald-400">Rp <?= number_format($wallet['paid'], 0, ',', '.') ?></p>
                <p class="text-xs text-orange-300 mt-1">Pending: Rp <?= number_format($wallet['pending'], 0, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 -mt-20 relative z-20 space-y-8">
        
        <!-- ROW 1: KPI & Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Stats Column -->
            <div class="space-y-4">
                <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group">
                    <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition"><i class="fas fa-users"></i></div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Leads</p>
                        <p class="text-2xl font-black text-slate-800"><?= $stats['total'] ?></p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:scale-110 transition"><i class="fas fa-user-graduate"></i></div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Lulus Seleksi</p>
                        <p class="text-2xl font-black text-slate-800"><?= $stats['passed'] ?></p>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-4 group">
                    <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-xl group-hover:scale-110 transition"><i class="fas fa-wallet"></i></div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Potensi Bonus</p>
                        <p class="text-xl font-black text-slate-800">Rp <?= number_format($stats['passed'] * $config['base_fee'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>

            <!-- Chart Column -->
            <div class="lg:col-span-2 bg-white p-6 rounded-[2rem] shadow-xl border border-slate-200 relative overflow-hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-slate-700 text-sm uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-chart-line text-campus-orange"></i> Tren Pendaftar
                    </h3>
                </div>
                <div class="h-64 w-full">
                    <canvas id="agentChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ROW 2: Info Skema & Marketing Tools -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" x-data="{ tab: 'scheme' }">
            
            <!-- Marketing Tools (WhatsApp Scripts) -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden" x-data="{ scriptType: 'formal' }">
                <div class="p-6 bg-slate-900 text-white border-b border-slate-800 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-lg">Marketing Tools</h3>
                        <p class="text-xs text-slate-400">Salin naskah promosi siap pakai.</p>
                    </div>
                    <i class="fab fa-whatsapp text-3xl text-green-500"></i>
                </div>
                
                <!-- Tab Pilihan Gaya -->
                <div class="flex border-b border-slate-100 bg-slate-50">
                    <button @click="scriptType = 'formal'" :class="{ 'bg-white text-slate-800 border-b-2 border-orange-500': scriptType === 'formal', 'text-slate-500 hover:text-slate-700': scriptType !== 'formal' }" class="flex-1 py-3 text-xs font-bold uppercase tracking-wider transition">Formal</button>
                    <button @click="scriptType = 'moderat'" :class="{ 'bg-white text-slate-800 border-b-2 border-orange-500': scriptType === 'moderat', 'text-slate-500 hover:text-slate-700': scriptType !== 'moderat' }" class="flex-1 py-3 text-xs font-bold uppercase tracking-wider transition">Moderat</button>
                    <button @click="scriptType = 'genz'" :class="{ 'bg-white text-slate-800 border-b-2 border-orange-500': scriptType === 'genz', 'text-slate-500 hover:text-slate-700': scriptType !== 'genz' }" class="flex-1 py-3 text-xs font-bold uppercase tracking-wider transition">Gen Z</button>
                </div>

                <div class="p-6">
                    <!-- Script Formal -->
                    <div x-show="scriptType === 'formal'" class="space-y-4">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm text-slate-600 italic leading-relaxed" id="text-formal">
                            <?= nl2br($waScripts['formal']) ?>
                        </div>
                        <button onclick="copyText('text-formal')" class="w-full py-3 bg-slate-800 text-white rounded-xl font-bold text-xs uppercase hover:bg-slate-700 transition flex items-center justify-center gap-2">
                            <i class="far fa-copy"></i> Salin Teks
                        </button>
                    </div>

                    <!-- Script Moderat -->
                    <div x-show="scriptType === 'moderat'" class="space-y-4" style="display: none;">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm text-slate-600 italic leading-relaxed" id="text-moderat">
                            <?= nl2br($waScripts['moderat']) ?>
                        </div>
                        <button onclick="copyText('text-moderat')" class="w-full py-3 bg-slate-800 text-white rounded-xl font-bold text-xs uppercase hover:bg-slate-700 transition flex items-center justify-center gap-2">
                            <i class="far fa-copy"></i> Salin Teks
                        </button>
                    </div>

                    <!-- Script Gen Z -->
                    <div x-show="scriptType === 'genz'" class="space-y-4" style="display: none;">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm text-slate-600 italic leading-relaxed" id="text-genz">
                            <?= nl2br($waScripts['genz']) ?>
                        </div>
                        <button onclick="copyText('text-genz')" class="w-full py-3 bg-slate-800 text-white rounded-xl font-bold text-xs uppercase hover:bg-slate-700 transition flex items-center justify-center gap-2">
                            <i class="far fa-copy"></i> Salin Teks
                        </button>
                    </div>
                </div>
            </div>

            <!-- Informasi Skema Komisi (Tetap sama) -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-emerald-50/50">
                    <h3 class="font-bold text-emerald-800 text-sm uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-hand-holding-usd"></i> Skema Keuntungan
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-xs font-bold text-slate-600">Fee Dasar (Per Siswa)</span>
                        <span class="text-sm font-black text-emerald-600">Rp <?= number_format($config['base_fee'], 0, ',', '.') ?></span>
                    </div>
                    
                    <div class="space-y-2">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Bonus Target (Milestone)</p>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs">3</div>
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-orange-400" style="width: <?= min(($stats['passed']/3)*100, 100) ?>%"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Rp <?= number_format($config['target_3_bonus'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">5</div>
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-400" style="width: <?= min(($stats['passed']/5)*100, 100) ?>%"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Rp <?= number_format($config['target_5_bonus'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs">10</div>
                            <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-purple-400" style="width: <?= min(($stats['passed']/10)*100, 100) ?>%"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-600">Rp <?= number_format($config['target_10_bonus'], 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="p-3 bg-blue-50 rounded-xl border border-blue-100 text-xs text-blue-700 leading-relaxed">
                        <i class="fas fa-info-circle mr-1"></i> Bonus <strong>Early Bird</strong> (Gelombang 1) tambahan Rp <?= number_format($config['wave_1_bonus'],0,',','.') ?> per siswa!
                    </div>
                </div>
            </div>

        </div>
        
        <!-- (Sisa View seperti Daftar Referal tetap sama) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- List Referal -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700 text-sm uppercase tracking-widest">Daftar Pendaftar</h3>
                    <span class="text-xs font-bold bg-white px-2 py-1 rounded border border-slate-200"><?= count($referrals) ?> Orang</span>
                </div>
                <div class="p-4 h-80 overflow-y-auto custom-scrollbar">
                    <?php if(empty($referrals)): ?>
                        <p class="text-center text-slate-400 text-xs italic py-10">Belum ada pendaftar menggunakan kode Anda.</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach($referrals as $r): ?>
                                <div class="flex justify-between items-center p-3 border border-slate-100 rounded-xl hover:bg-slate-50">
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm"><?= $r['name'] ?></p>
                                        <p class="text-xs text-slate-400 font-mono"><?= $r['registration_no'] ?></p>
                                    </div>
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase 
                                        <?= $r['status']=='Lulus'?'bg-emerald-100 text-emerald-700':($r['status']=='Baru'?'bg-blue-100 text-blue-700':'bg-slate-100 text-slate-500') ?>">
                                        <?= $r['status'] ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- List Komisi -->
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-slate-700 text-sm uppercase tracking-widest">Riwayat Dompet</h3>
                </div>
                <div class="p-4 h-80 overflow-y-auto custom-scrollbar">
                    <?php if(empty($commissions)): ?>
                        <p class="text-center text-slate-400 text-xs italic py-10">Belum ada riwayat komisi.</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach($commissions as $c): ?>
                                <div class="flex justify-between items-center p-3 border border-slate-100 rounded-xl">
                                    <div>
                                        <p class="font-bold text-slate-800 text-xs line-clamp-1"><?= $c['description'] ?></p>
                                        <p class="text-[10px] text-slate-400"><?= date('d M Y', strtotime($c['created_at'])) ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-mono font-bold text-sm <?= $c['type']=='Withdrawal'?'text-red-500':'text-emerald-600' ?>">
                                            <?= $c['type']=='Withdrawal' ? '-' : '+' ?> Rp <?= number_format($c['amount'],0,',','.') ?>
                                        </p>
                                        <span class="text-[9px] font-bold uppercase <?= $c['status']=='Paid'?'text-emerald-500':'text-orange-400' ?>"><?= $c['status'] ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function copyText(elementId) {
        var text = document.getElementById(elementId).innerText;
        navigator.clipboard.writeText(text).then(function() {
            alert("Naskah berhasil disalin!");
        }, function(err) {
            console.error('Gagal menyalin: ', err);
        });
    }

    // Chart.js Setup
    document.addEventListener('DOMContentLoaded', function() {
        <?php 
            $labels = []; $dataArr = [];
            foreach($chartData as $d) {
                $labels[] = date('M Y', strtotime($d['month'].'-01'));
                $dataArr[] = $d['total'];
            }
        ?>
        const ctx = document.getElementById('agentChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: <?= json_encode($dataArr) ?>,
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#f97316',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>

<?= $this->endSection(); ?>