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

        /* Reset untuk tampilan layar agar mirip kertas */
        .sheet {
            margin: 0 auto;
            width: 210mm; /* Lebar A5 Landscape */
            height: 148mm; /* Tinggi A5 Landscape */
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        @media print {
            @page { 
                size: A5 landscape; 
                margin: 5mm; /* Margin diperkecil agar muat 1 halaman */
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
            }
            /* Memaksa elemen tidak pecah halaman */
            .print-no-break {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-200 py-4 md:py-10 flex justify-center items-start min-h-screen">

    <!-- Tombol Kontrol -->
    <div class="fixed top-5 right-5 flex gap-3 no-print z-50">
        <button onclick="window.close()" class="px-5 py-2.5 bg-white text-slate-700 font-bold rounded-xl shadow-lg border border-slate-200 hover:bg-slate-50 transition">
            <i class="fas fa-times mr-2"></i> Tutup
        </button>
        <button onclick="window.print()" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak A5
        </button>
    </div>

    <!-- KONTEN KWITANSI (Ukuran A5) -->
    <div class="sheet bg-white rounded-xl overflow-hidden flex flex-col print:rounded-none">
        
        <!-- Header: Logo & Judul -->
        <div class="px-6 py-4 border-b-4 border-slate-800 flex justify-between items-center bg-slate-50 print:bg-transparent shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-university"></i>
                </div>
                <div>
                    <h1 class="text-base font-black text-slate-900 uppercase leading-tight"><?= esc($university['name'] ?? 'Politeknik Metalurgi Sumatra') ?></h1>
                    <p class="text-[9px] text-slate-500 font-medium">finance@polmetsumatra.ac.id | Telp: (0761) 123456</p>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-3xl font-black text-slate-200 uppercase tracking-tighter print:text-slate-300">KWITANSI</h2>
                <p class="text-[11px] font-bold text-slate-800 mt-0 font-mono tracking-tighter"><?= $bill['invoice_number'] ?></p>
            </div>
        </div>

        <!-- Body: Detail & Tabel -->
        <div class="px-6 py-4 flex-1 flex flex-col">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <!-- Info Mahasiswa -->
                <div class="border-l-2 border-slate-100 pl-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Diterima Dari:</p>
                    <h3 class="text-sm font-black text-slate-800 uppercase leading-tight"><?= $bill['student_name'] ?></h3>
                    <p class="text-[10px] font-bold text-slate-600 font-mono">NIM: <?= $bill['nim'] ?></p>
                    <p class="text-[10px] text-slate-500 uppercase"><?= $bill['prodi_level'] ?> - <?= $bill['prodi_name'] ?></p>
                </div>
                
                <!-- Info Transaksi -->
                <div class="text-right border-r-2 border-slate-100 pr-3">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Rincian:</p>
                    <p class="text-[11px] font-bold text-slate-700">Tgl: <?= date('d M Y', strtotime($transaction['payment_date'] ?? $bill['updated_at'])) ?></p>
                    <p class="text-[10px] text-slate-500">Metode: <?= $transaction['payment_method'] ?? 'Transfer' ?></p>
                    <p class="text-[10px] text-slate-500">Ref: <span class="font-mono text-blue-600 font-bold"><?= $transaction['reference_code'] ?? '-' ?></span></p>
                </div>
            </div>

            <!-- Tabel (Rapat) -->
            <div class="border border-slate-200 rounded-lg overflow-hidden mb-4">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-2 font-bold text-slate-600 uppercase tracking-wider">Keterangan Pembayaran</th>
                            <th class="px-4 py-2 font-bold text-slate-600 uppercase tracking-wider text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-3 text-slate-700 font-medium">
                                Pembayaran <span class="font-bold text-slate-900"><?= $bill['type_name'] ?></span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-black text-slate-800 text-sm">
                                <?= number_format($bill['amount'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-slate-50">
                        <tr class="border-t border-slate-200">
                            <td class="px-4 py-2 text-right font-black text-slate-500 uppercase text-[10px]">TOTAL DIBAYARKAN</td>
                            <td class="px-4 py-2 text-right font-mono font-black text-emerald-600 text-lg">
                                Rp <?= number_format($bill['amount'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer: Pengesahan -->
            <div class="mt-auto flex justify-between items-end">
                <div class="flex items-center gap-3 bg-emerald-50 px-4 py-2 rounded-xl border border-emerald-100">
                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center text-sm shadow-sm">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <p class="text-emerald-700 font-black uppercase tracking-tighter text-[11px]">LUNAS / VERIFIED</p>
                        <p class="text-[8px] text-slate-400 font-medium leading-none">Validasi Elektronik SIAKAD</p>
                    </div>
                </div>
                
                <div class="flex flex-col items-center">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Finance Officer</p>
                    <div class="p-1 bg-white border border-slate-100 rounded-lg shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=VERIFIED-<?= $bill['invoice_number'] ?>-<?= $transaction['reference_code'] ?? 'N/A' ?>" 
                             alt="QR Verification" 
                             class="w-16 h-16">
                    </div>
                    <div class="mt-1.5 text-center">
                        <p class="text-[8px] font-black text-slate-800 uppercase tracking-tighter leading-none">Digital Signature</p>
                        <p class="text-[7px] text-slate-400 uppercase leading-none">Bagian Keuangan (BAUK)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>