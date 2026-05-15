<?= $this->extend('layout/main_layout'); ?>

<?= $this->section('content'); ?>
<div class="bg-slate-50 min-h-screen pb-20">
    
    <!-- Header -->
    <div class="bg-slate-900 pt-10 pb-20 rounded-b-[3rem] shadow-xl border-b-8 border-campus-orange relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        <div class="container mx-auto px-6 text-white relative z-10 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black mb-1">Keuangan</h1>
                <p class="text-slate-400 text-sm">Riwayat tagihan dan pembayaran.</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Tagihan Belum Lunas</p>
                <?php 
                    $unpaid = 0;
                    foreach($bills as $b) if($b['status'] == 'Unpaid') $unpaid += $b['amount'];
                ?>
                <p class="text-3xl font-black text-orange-500">Rp <?= number_format($unpaid, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 -mt-12 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 overflow-hidden p-6">
            
            <?php if(empty($bills)): ?>
                <div class="text-center py-10 text-slate-400">Tidak ada tagihan.</div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach($bills as $b): ?>
                        <div class="border border-slate-100 rounded-2xl p-5 hover:bg-slate-50 transition flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl font-bold
                                    <?= $b['status']=='Paid' ? 'bg-emerald-100 text-emerald-600' : ($b['status']=='Pending' ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600') ?>">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800"><?= $b['type_name'] ?></h4>
                                    <p class="text-xs text-slate-500 font-mono"><?= $b['invoice_number'] ?> • Jatuh Tempo: <?= date('d M Y', strtotime($b['due_date'])) ?></p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <p class="text-lg font-black text-slate-800">Rp <?= number_format($b['amount'], 0, ',', '.') ?></p>
                                <span class="text-[10px] font-bold uppercase px-2 py-1 rounded-full
                                    <?= $b['status']=='Paid' ? 'bg-emerald-100 text-emerald-700' : ($b['status']=='Pending' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') ?>">
                                    <?= $b['status'] ?>
                                </span>
                            </div>

                            <?php if($b['status'] == 'Unpaid'): ?>
                                <button onclick="openPayModal(<?= $b['id'] ?>, '<?= $b['amount'] ?>')" class="px-5 py-2 bg-slate-900 text-white rounded-xl text-sm font-bold hover:bg-campus-orange transition shadow-lg">
                                    Bayar Sekarang
                                </button>
                            <?php elseif($b['status'] == 'Pending'): ?>
                                <button class="px-5 py-2 bg-slate-200 text-slate-500 rounded-xl text-sm font-bold cursor-not-allowed">
                                    Menunggu Verifikasi
                                </button>
                            <?php else: ?>
                                <a href="#" class="px-5 py-2 border border-emerald-200 text-emerald-600 rounded-xl text-sm font-bold hover:bg-emerald-50">
                                    Download Kuitansi
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Bayar -->
<div id="payModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <form id="payForm" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="amount" id="payAmount">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Konfirmasi Pembayaran</h3>
                <button type="button" onclick="document.getElementById('payModal').classList.add('hidden')" class="text-slate-400"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-6 space-y-4">
                <div class="bg-blue-50 p-4 rounded-xl text-sm text-blue-800">
                    <p class="font-bold mb-1">Transfer ke Rekening:</p>
                    <p>Bank Mandiri: <strong>123-00-9876543-2</strong></p>
                    <p>A.n Yayasan Tunas Nusantara</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Upload Bukti Transfer</label>
                    <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-campus-orange text-white font-bold rounded-lg shadow-lg hover:bg-orange-600">Kirim Bukti</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPayModal(id, amount) {
        document.getElementById('payForm').action = '<?= base_url("finance/pay/") ?>' + id;
        document.getElementById('payAmount').value = amount;
        document.getElementById('payModal').classList.remove('hidden');
    }
</script>
<?= $this->endSection(); ?>