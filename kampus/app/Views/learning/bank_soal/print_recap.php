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
    <div class="no-print fixed top-4 right-4 flex gap-2"><button onclick="window.close()" class="px-4 py-2 bg-slate-200 rounded font-bold shadow">Tutup</button><button onclick="window.print()" class="px-4 py-2 bg-orange-600 text-white rounded font-bold shadow">Cetak PDF</button></div>

    <div class="text-center border-b-2 border-slate-800 pb-4 mb-8">
        <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik' ?></h1>
        <p class="text-sm font-bold tracking-widest mt-1">REKAPITULASI BANK SOAL KURIKULUM</p>
        <p class="text-xs text-slate-500 mt-2 font-bold bg-slate-100 inline-block px-4 py-1 rounded">PRODI: <?= mb_strtoupper($filters['prodi']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-12 text-center" rowspan="2">Smt</th>
                <th class="text-center" rowspan="2">Total MK</th>
                <th class="text-center" colspan="3">Ketersediaan Bank Soal</th>
            </tr>
            <tr>
                <th class="text-center text-red-600 bg-red-50 text-[10px]">Ujian (UTS/UAS)</th>
                <th class="text-center text-blue-600 bg-blue-50 text-[10px]">Tugas/Kuis Harian</th>
                <th class="text-center text-emerald-700 bg-emerald-50">Total Paket</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $tMk=0; $tUjian=0; $tTugas=0; $tBank=0; 
                foreach($recap as $r): 
                    $tMk+=$r['total_mk']; 
                    $tUjian+=$r['total_ujian']; 
                    $tTugas+=$r['total_tugas']; 
                    $tBank+=$r['total_banks']; 
            ?>
            <tr>
                <td class="text-center font-black text-lg"><?= $r['semester'] ?></td>
                <td class="text-center font-mono text-slate-600 font-bold"><?= $r['total_mk'] ?> MK</td>
                <td class="text-center font-mono text-red-600 font-bold bg-red-50/20"><?= $r['total_ujian'] ?> Paket</td>
                <td class="text-center font-mono text-blue-600 font-bold bg-blue-50/20"><?= $r['total_tugas'] ?> Paket</td>
                <td class="text-center font-mono text-emerald-700 font-black bg-emerald-50 text-lg"><?= $r['total_banks'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black text-sm">
                <td class="text-right uppercase">TOTAL</td>
                <td class="text-center font-mono"><?= $tMk ?> MK</td>
                <td class="text-center font-mono text-red-700"><?= $tUjian ?> Pkt</td>
                <td class="text-center font-mono text-blue-700"><?= $tTugas ?> Pkt</td>
                <td class="text-center font-mono text-emerald-700 text-xl"><?= $tBank ?> Paket</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>