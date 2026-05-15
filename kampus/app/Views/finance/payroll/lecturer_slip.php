<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black mb-1">Slip Gaji Elektronik</h1>
                <p class="text-slate-400 text-sm">Riwayat penghasilan dan honorarium.</p>
            </div>
            
            <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md px-5 py-3 rounded-2xl border border-white/10">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-campus-orange to-red-500 flex items-center justify-center text-white font-bold text-lg shadow-lg border-2 border-slate-800">
                    <?= substr($employee['name'], 0, 1) ?>
                </div>
                <div>
                    <div class="text-white font-bold text-sm"><?= $employee['name_prefix'] ?> <?= $employee['name'] ?></div>
                    <div class="text-[10px] text-slate-300 font-mono"><?= $employee['type'] ?> • <?= $employee['nik'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-history text-slate-400"></i> Riwayat Penerimaan
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5">Periode</th>
                            <th class="px-6 py-5 text-right w-32">Gaji Pokok</th>
                            <th class="px-6 py-5 text-right text-emerald-600 bg-emerald-50/30 w-40 border-l border-emerald-100">
                                <i class="fas fa-plus-circle mr-1"></i> Tunjangan
                            </th>
                            <th class="px-6 py-5 text-right text-red-500 bg-red-50/30 w-40 border-l border-red-100">
                                <i class="fas fa-minus-circle mr-1"></i> Potongan
                            </th>
                            <th class="px-6 py-5 text-right w-48 bg-slate-100 border-l border-slate-200 text-slate-700">Total Diterima</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($payrolls)): ?>
                            <tr><td colspan="7" class="p-12 text-center text-slate-400 italic">Belum ada riwayat gaji.</td></tr>
                        <?php else: ?>
                            <?php foreach($payrolls as $p): ?>
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="px-6 py-4">
                                    <div class="font-black text-slate-800 text-base"><?= date('F Y', strtotime($p['period'].'-01')) ?></div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5">ID: #<?= $p['id'] ?></div>
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-slate-600">
                                    <?= number_format($p['basic_salary'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-emerald-700 font-bold bg-emerald-50/30 border-l border-emerald-100">
                                    + <?= number_format($p['total_allowance'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-red-600 font-bold bg-red-50/30 border-l border-red-100">
                                    - <?= number_format($p['total_deduction'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-black text-slate-800 bg-slate-50 border-l border-slate-200 text-lg">
                                    <?= number_format($p['net_salary'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($p['status'] == 'Paid'): ?>
                                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase border border-emerald-200">
                                            <i class="fas fa-check-circle"></i> Lunas
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-500 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase border border-slate-200">
                                            Proses
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="<?= base_url('finance/payroll/print/'.$p['id']) ?>" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-campus-orange transition shadow-md group-hover:scale-105">
                                        <i class="fas fa-print"></i> Cetak
                                    </a>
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
<?= $this->endSection(); ?>