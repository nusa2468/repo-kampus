<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=JetBrains+Mono:wght@700&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
        }

        /* Tampilan Layar Simulasi Kertas A5 Landscape */
        .sheet {
            margin: 0 auto;
            width: 210mm; 
            height: 148mm; 
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
        }

        @media print {
            @page { 
                size: A5 landscape; 
                margin: 5mm; 
            }
            body { 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important; 
                background-color: white !important; 
                margin: 0;
                padding: 0;
            }
            .no-print { display: none !important; }
            .sheet {
                width: 100%;
                height: 100%;
                box-shadow: none;
                margin: 0;
                border: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200 py-4 md:py-10 flex justify-center items-start min-h-screen">

    <!-- Tombol Kontrol (Tidak Ikut Tercetak) -->
    <div class="fixed top-5 right-5 flex gap-3 no-print z-50">
        <button onclick="window.close()" class="px-5 py-2.5 bg-white text-slate-700 font-bold rounded-xl shadow-lg border border-slate-200 hover:bg-slate-50 transition">
            <i class="fas fa-times mr-2"></i> Tutup
        </button>
        <button onclick="window.print()" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak Slip A5
        </button>
    </div>

    <!-- KERTAS SLIP GAJI A5 -->
    <div class="sheet bg-white rounded-xl overflow-hidden flex flex-col border border-slate-200 print:border-none">
        
        <!-- HEADER KOP SURAT -->
        <div class="px-6 py-4 border-b-4 border-slate-900 flex justify-between items-center bg-slate-50 print:bg-transparent shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-university"></i>
                </div>
                <div>
                    <h1 class="text-sm font-black text-slate-900 uppercase leading-tight"><?= esc($university['name'] ?? 'Politeknik Metalurgi Sumatra') ?></h1>
                    <p class="text-[9px] text-slate-500 font-medium">Bagian Administrasi Keuangan (BAUK)</p>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-black text-indigo-600 uppercase tracking-tighter print:text-slate-800">SLIP GAJI</h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Periode: <?= date('F Y', strtotime($payroll['period'].'-01')) ?></p>
            </div>
        </div>

        <!-- IDENTITAS PEGAWAI -->
        <div class="px-6 py-3 border-b border-slate-100 bg-white shrink-0">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <table class="text-[10px] text-slate-700 w-full">
                        <tr><td class="w-20 font-bold text-slate-400">NAMA</td><td>: <span class="font-black uppercase"><?= $payroll['name_prefix'] ?> <?= $payroll['name'] ?> <?= $payroll['name_suffix'] ?></span></td></tr>
                        <tr><td class="font-bold text-slate-400">NIK / NIDN</td><td>: <span class="font-mono"><?= $payroll['nik'] ?></span></td></tr>
                    </table>
                </div>
                <div>
                    <table class="text-[10px] text-slate-700 w-full">
                        <tr><td class="w-20 font-bold text-slate-400">JABATAN</td><td>: <span class="font-bold uppercase"><?= $payroll['structural_position'] ?? ($payroll['job_position'] ?? $payroll['functional_position']) ?></span></td></tr>
                        <tr><td class="font-bold text-slate-400">UNIT/PRODI</td><td>: <span class="font-bold"><?= $payroll['prodi'] ?? 'Pusat (Rektorat)' ?></span></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- RINCIAN KEUANGAN (Kiri: Pendapatan, Kanan: Potongan) -->
        <div class="px-6 py-4 flex-1 flex gap-6">
            
            <?php 
                $earnings = array_filter($items, fn($i) => $i['type'] == 'earning');
                $deductions = array_filter($items, fn($i) => $i['type'] == 'deduction');
            ?>

            <!-- KIRI: PENDAPATAN -->
            <div class="w-1/2">
                <h3 class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest border-b border-emerald-200 pb-1 mb-2">Pendapatan</h3>
                <table class="w-full text-[10px] text-slate-600">
                    <tr>
                        <td class="py-1">Gaji Pokok</td>
                        <td class="py-1 text-right font-mono font-bold">Rp <?= number_format($payroll['basic_salary'], 0, ',', '.') ?></td>
                    </tr>
                    <?php foreach($earnings as $e): ?>
                    <tr>
                        <td class="py-1 text-slate-500 truncate max-w-[150px]"><?= $e['name'] ?></td>
                        <td class="py-1 text-right font-mono">Rp <?= number_format($e['amount'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <!-- KANAN: POTONGAN -->
            <div class="w-1/2 border-l border-slate-100 pl-6">
                <h3 class="text-[10px] font-bold text-red-500 uppercase tracking-widest border-b border-red-200 pb-1 mb-2">Potongan</h3>
                <table class="w-full text-[10px] text-slate-600">
                    <?php if(empty($deductions)): ?>
                        <tr><td class="py-1 italic text-slate-400">- Tidak ada potongan -</td></tr>
                    <?php else: ?>
                        <?php foreach($deductions as $d): ?>
                        <tr>
                            <td class="py-1 text-slate-500 truncate max-w-[150px]"><?= $d['name'] ?></td>
                            <td class="py-1 text-right font-mono">Rp <?= number_format($d['amount'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>

        </div>

        <!-- TOTAL & TTD -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 shrink-0 mt-auto">
            <div class="flex justify-between items-end">
                
                <!-- TTD & QR -->
                <div class="flex items-center gap-4">
                    <div class="p-1 bg-white border border-slate-200 rounded shadow-sm">
                        <!-- QR Code Digenerate Dinamis Berdasarkan ID dan NIK Pegawai -->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=PAYROLL-<?= $payroll['id'] ?>-<?= $payroll['nik'] ?>" 
                             alt="QR Verification" class="w-12 h-12">
                    </div>
                    <div>
                        <p class="text-[8px] text-slate-400 uppercase tracking-widest font-bold mb-3">Finance Officer</p>
                        <div class="w-24 border-b border-slate-300"></div>
                        <p class="text-[7px] text-slate-400 uppercase mt-1">Digital Signature</p>
                    </div>
                </div>

                <!-- Penerimaan Bersih -->
                <div class="text-right bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-0.5">Penerimaan Bersih (THP)</p>
                    <p class="text-xl font-black text-indigo-700 font-mono tracking-tighter">
                        Rp <?= number_format($payroll['net_salary'], 0, ',', '.') ?>
                    </p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>