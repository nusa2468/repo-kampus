<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; -webkit-print-color-adjust: exact; background: white; }
        @media print {
            @page { size: A4 portrait; margin: 15mm; }
            .no-print { display: none !important; }
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; font-size: 11px; }
        th { background-color: #f8fafc; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body class="p-8">
    <div class="no-print fixed top-4 right-4 flex gap-2">
        <button onclick="window.close()" class="px-4 py-2 bg-slate-200 text-slate-800 rounded font-bold shadow">Tutup</button>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded font-bold shadow">Cetak PDF</button>
    </div>

    <!-- Header Laporan -->
    <div class="text-center border-b-2 border-slate-800 pb-4 mb-8">
        <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik Metalurgi Sumatra' ?></h1>
        <p class="text-sm text-slate-800 font-bold tracking-widest mt-1">REKAPITULASI PENGELUARAN GAJI PEGAWAI</p>
        <p class="text-xs text-slate-600 font-bold mt-1 tracking-wider">- BERDASARKAN KATEGORI / TIPE PEGAWAI -</p>
        <p class="text-xs text-slate-500 mt-3 font-bold">PERIODE: <?= mb_strtoupper(date('F Y', strtotime($period.'-01'))) ?></p>
        
        <div class="mt-2.5 inline-block bg-slate-50 border border-slate-200 px-4 py-1.5 rounded text-[9px] text-slate-500">
            <span class="font-bold text-slate-700">Filter Aktif:</span> 
            Tipe (<?= !empty($filters['type']) ? $filters['type'] : 'Semua' ?>) | 
            Status (<?= !empty($filters['status']) ? $filters['status'] : 'Semua' ?>)
            <?php if(!empty($filters['search'])): ?> | Pencarian: "<?= esc($filters['search']) ?>"<?php endif; ?>
            <?php if(!empty($filters['prodi'])): ?> | Prodi: <?= esc($filters['prodi']) ?><?php endif; ?>
            <?php if(!empty($filters['unit'])): ?> | Unit: <?= esc($filters['unit']) ?><?php endif; ?>
        </div>
    </div>

    <!-- Tabel Rekap -->
    <table>
        <thead>
            <tr>
                <th class="w-12 text-center">No</th>
                <th class="text-left">Kategori / Tipe Pegawai</th>
                <th class="text-center">Jml Orang</th>
                <th class="text-right">Total Gaji Pokok</th>
                <th class="text-right">Total Tunjangan</th>
                <th class="text-right">Total Pengeluaran Bersih</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1; 
                $gQty = 0; $gBasic = 0; $gAllow = 0; $gNet = 0;
                foreach($recap as $r): 
                    $gQty += $r['qty']; $gBasic += $r['total_basic'];
                    $gAllow += $r['total_allowance']; $gNet += $r['total_net'];
            ?>
            <tr>
                <td class="text-center font-mono"><?= $no++ ?></td>
                <td class="font-bold text-slate-800 uppercase"><?= $r['type'] ?></td>
                <td class="text-center font-mono font-bold"><?= $r['qty'] ?></td>
                <td class="text-right font-mono">Rp <?= number_format($r['total_basic'], 0, ',', '.') ?></td>
                <td class="text-right font-mono text-emerald-700">Rp <?= number_format($r['total_allowance'], 0, ',', '.') ?></td>
                <td class="text-right font-mono font-bold text-indigo-700">Rp <?= number_format($r['total_net'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black">
                <td colspan="2" class="text-right uppercase">Grand Total Beban Institusi</td>
                <td class="text-center font-mono"><?= $gQty ?></td>
                <td class="text-right font-mono">Rp <?= number_format($gBasic, 0, ',', '.') ?></td>
                <td class="text-right font-mono text-emerald-700">Rp <?= number_format($gAllow, 0, ',', '.') ?></td>
                <td class="text-right font-mono text-indigo-800 text-sm">Rp <?= number_format($gNet, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-16 flex justify-between px-10 text-center">
        <div class="w-48">
            <p class="text-xs mb-20">Menyetujui,<br>Direktur Utama / Rektor</p>
            <div class="border-b border-slate-400 mb-1"></div>
            <p class="text-[10px] font-bold uppercase">(....................................)</p>
        </div>
        <div class="w-48">
            <p class="text-xs mb-20">Dibuat Oleh,<br>Kepala Keuangan (BAUK)</p>
            <div class="border-b border-slate-400 mb-1"></div>
            <p class="text-[10px] font-bold uppercase">(....................................)</p>
        </div>
    </div>
</body>
</html>