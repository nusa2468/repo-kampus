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
        <p class="text-sm font-bold tracking-widest mt-1">REKAPITULASI BEBAN SKS KURIKULUM</p>
        <p class="text-xs text-slate-500 mt-2 font-bold bg-slate-100 inline-block px-4 py-1 rounded">PRODI: <?= mb_strtoupper($filters['prodi']) ?></p>
    </div>

    <table>
        <thead><tr><th class="w-12 text-center">Smt</th><th>Kategori Mata Kuliah</th><th class="text-center w-32">Jml Matkul</th><th class="text-center w-32">Total SKS</th></tr></thead>
        <tbody>
            <?php $tMk=0; $tSks=0; foreach($recap as $r): $tMk+=$r['jml_mk']; $tSks+=$r['jml_sks']; ?>
            <tr>
                <td class="text-center font-black text-lg"><?= $r['semester'] ?></td>
                <td class="font-bold uppercase"><?= $r['category'] ?></td>
                <td class="text-center font-mono text-slate-600"><?= $r['jml_mk'] ?> MK</td>
                <td class="text-center font-mono font-bold text-orange-600"><?= $r['jml_sks'] ?> SKS</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black"><td colspan="2" class="text-right uppercase">Grand Total Kurikulum</td><td class="text-center font-mono"><?= $tMk ?> MK</td><td class="text-center font-mono text-orange-700 text-xl"><?= $tSks ?> SKS</td></tr>
        </tfoot>
    </table>
</body>
</html>