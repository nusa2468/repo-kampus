<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; -webkit-print-color-adjust: exact; background: white; }
        @media print {
            @page { size: A4 landscape; margin: 10mm; }
            .no-print { display: none !important; }
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; font-size: 10px; }
        th { background-color: #f8fafc; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body class="p-8">
    <div class="no-print fixed top-4 right-4 flex gap-2">
        <button onclick="window.close()" class="px-4 py-2 bg-slate-200 text-slate-800 rounded font-bold shadow">Tutup</button>
        <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded font-bold shadow">Cetak PDF</button>
    </div>

    <!-- Header Laporan -->
    <div class="flex items-center justify-between border-b-2 border-slate-800 pb-4 mb-6">
        <div>
            <h1 class="text-xl font-black uppercase"><?= $university['name'] ?? 'Politeknik Metalurgi Sumatra' ?></h1>
            <p class="text-xs text-slate-500">Laporan Rincian Daftar Gaji Pegawai</p>
        </div>
        <div class="text-right">
            <h2 class="text-lg font-bold text-slate-800">PERIODE: <?= date('F Y', strtotime($period.'-01')) ?></h2>
            <p class="text-[10px] text-slate-500 mt-1">
                Filter Aktif: Tipe (<?= !empty($filters['type']) ? $filters['type'] : 'Semua' ?>) | 
                Status (<?= !empty($filters['status']) ? $filters['status'] : 'Semua' ?>)
                <?php if(!empty($filters['search'])): ?> | Pencarian: "<?= esc($filters['search']) ?>"<?php endif; ?>
                <?php if(!empty($filters['prodi'])): ?> | Prodi: <?= esc($filters['prodi']) ?><?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th class="w-10 text-center">No</th>
                <th>NIK / Nama Pegawai</th>
                <th>Tipe / Jabatan</th>
                <th class="text-right">Gaji Pokok (Rp)</th>
                <th class="text-right text-emerald-700">Tunjangan (Rp)</th>
                <th class="text-right text-red-600">Potongan (Rp)</th>
                <th class="text-right text-indigo-700">Netto / THP (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1; 
                $gBasic = 0; $gAllow = 0; $gDeduct = 0; $gNet = 0;
                foreach($payrolls as $p): 
                    $gBasic += $p['basic_salary']; $gAllow += $p['total_allowance'];
                    $gDeduct += $p['total_deduction']; $gNet += $p['net_salary'];
            ?>
            <tr>
                <td class="text-center font-mono"><?= $no++ ?></td>
                <td><b class="text-slate-800"><?= $p['employee_name'] ?></b><br><span class="text-[9px] text-slate-500 font-mono"><?= $p['nik'] ?></span></td>
                <td><?= $p['type'] ?><br><span class="text-[9px] text-slate-500"><?= $p['structural_position'] ?? $p['job_position'] ?></span></td>
                <td class="text-right font-mono"><?= number_format($p['basic_salary'], 0, ',', '.') ?></td>
                <td class="text-right font-mono text-emerald-700"><?= number_format($p['total_allowance'], 0, ',', '.') ?></td>
                <td class="text-right font-mono text-red-600"><?= number_format($p['total_deduction'], 0, ',', '.') ?></td>
                <td class="text-right font-mono font-bold text-indigo-700"><?= number_format($p['net_salary'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black">
                <td colspan="3" class="text-right uppercase">Total Keseluruhan</td>
                <td class="text-right font-mono">Rp <?= number_format($gBasic, 0, ',', '.') ?></td>
                <td class="text-right font-mono text-emerald-700">Rp <?= number_format($gAllow, 0, ',', '.') ?></td>
                <td class="text-right font-mono text-red-600">Rp <?= number_format($gDeduct, 0, ',', '.') ?></td>
                <td class="text-right font-mono text-indigo-800">Rp <?= number_format($gNet, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-12 flex justify-end text-center">
        <div class="w-48">
            <p class="text-xs mb-16">Mengetahui,<br>Bagian Keuangan (BAUK)</p>
            <div class="border-b border-slate-400 mb-1"></div>
            <p class="text-[10px] font-bold uppercase">Finance Manager</p>
        </div>
    </div>
</body>
</html>