<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; -webkit-print-color-adjust: exact; background: white; }
        @media print { @page { size: A4 portrait; margin: 15mm; } .no-print { display: none !important; } }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; font-size: 12px; }
        th { background-color: #f8fafc; font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body class="p-8">
    <div class="no-print fixed top-4 right-4 flex gap-2">
        <button onclick="window.close()" class="px-4 py-2 bg-slate-200 rounded font-bold shadow">Tutup</button>
        <button onclick="window.print()" class="px-4 py-2 bg-orange-600 text-white rounded font-bold shadow">Cetak PDF</button>
    </div>

    <div class="text-center border-b-2 border-slate-800 pb-4 mb-8">
        <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik Metalurgi Sumatra' ?></h1>
        <p class="text-sm font-bold tracking-widest mt-1">REKAPITULASI KETERSEDIAAN RPS</p>
        <p class="text-xs text-slate-500 mt-2 font-bold bg-slate-100 inline-block px-4 py-1 rounded">PRODI: <?= mb_strtoupper($filters['prodi']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center w-20">Semester</th>
                <th class="text-center">Total Mata Kuliah</th>
                <th class="text-center text-emerald-600 bg-emerald-50">Telah Terbit (Published)</th>
                <th class="text-center text-blue-600 bg-blue-50">Review (Draft)</th>
                <th class="text-center text-red-600 bg-red-50">Belum Dibuat</th>
                <th class="text-center w-24">Cakupan (%)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $tMk=0; $tPub=0; $tDraft=0; $tMiss=0; 
                foreach($recap as $r): 
                    $tMk += $r['total_mk']; 
                    $tPub += $r['published'];
                    $tDraft += $r['draft'];
                    $tMiss += $r['missing'];
                    $cov = ($r['total_mk'] > 0) ? round((($r['published'] + $r['draft']) / $r['total_mk']) * 100) : 0;
            ?>
            <tr>
                <td class="text-center font-black text-lg"><?= $r['semester'] ?></td>
                <td class="text-center font-bold text-slate-700"><?= $r['total_mk'] ?> MK</td>
                <td class="text-center font-bold text-emerald-600"><?= $r['published'] ?></td>
                <td class="text-center font-bold text-blue-600"><?= $r['draft'] ?></td>
                <td class="text-center font-bold text-red-600"><?= $r['missing'] ?></td>
                <td class="text-center font-bold <?= $cov == 100 ? 'text-emerald-600' : 'text-orange-600' ?>"><?= $cov ?>%</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <?php $grandCov = ($tMk > 0) ? round((($tPub + $tDraft) / $tMk) * 100) : 0; ?>
            <tr class="bg-slate-100 font-black">
                <td class="text-right uppercase">TOTAL</td>
                <td class="text-center font-mono text-lg"><?= $tMk ?> MK</td>
                <td class="text-center text-emerald-700 text-lg"><?= $tPub ?></td>
                <td class="text-center text-blue-700 text-lg"><?= $tDraft ?></td>
                <td class="text-center text-red-700 text-lg"><?= $tMiss ?></td>
                <td class="text-center <?= $grandCov == 100 ? 'text-emerald-700' : 'text-orange-700' ?> text-lg"><?= $grandCov ?>%</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>