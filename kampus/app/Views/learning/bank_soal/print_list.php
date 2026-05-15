<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; -webkit-print-color-adjust: exact; background: white; }
        @media print { @page { size: A4 landscape; margin: 10mm; } .no-print { display: none !important; } }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; font-size: 11px; }
        th { background-color: #f8fafc; font-weight: bold; text-transform: uppercase; }
        .subtotal-row td { background-color: #f1f5f9; font-weight: bold; font-style: italic; color: #475569; }
    </style>
</head>
<body class="p-8">
    <div class="no-print fixed top-4 right-4 flex gap-2"><button onclick="window.close()" class="px-4 py-2 bg-slate-200 rounded font-bold shadow">Tutup</button><button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded font-bold shadow">Cetak PDF</button></div>

    <div class="border-b-2 border-slate-800 pb-4 mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik' ?></h1>
            <p class="text-sm font-bold text-slate-600">DAFTAR KETERSEDIAAN BANK SOAL</p>
        </div>
        <div class="text-right text-xs text-slate-500">
            <p><b>Filter:</b> Prodi: <?= esc($filters['prodi']) ?> | Smt: <?= $filters['semester'] ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-10 text-center">No</th>
                <th class="w-24">Kode MK</th>
                <th>Mata Kuliah & Prodi</th>
                <th class="text-center w-16">Smt</th>
                <th class="text-center w-32">Ketersediaan</th>
                <th>Rincian Paket Soal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1; 
                $currentSemester = null;
                $subTotalMK = 0; $subTotalBank = 0;
                $grandTotalMK = 0; $grandTotalBank = 0;

                foreach($subjects as $s): 
                    $mkBanks = $banks_map[$s['id']] ?? [];
                    
                    if ($currentSemester !== null && $currentSemester !== $s['semester']) {
                        echo '<tr class="subtotal-row">';
                        echo '<td colspan="3" class="text-right">Sub Total Semester '.$currentSemester.' :</td>';
                        echo '<td class="text-center text-slate-700">'.$subTotalMK.' MK</td>';
                        echo '<td class="text-center text-indigo-700 bg-indigo-50/50 text-sm">'.$subTotalBank.' Paket</td>';
                        echo '<td></td>';
                        echo '</tr>';
                        $subTotalMK = 0; $subTotalBank = 0;
                    }

                    $currentSemester = $s['semester'];
                    $subTotalMK++; 
                    $subTotalBank += count($mkBanks);
                    $grandTotalMK++; 
                    $grandTotalBank += count($mkBanks);
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="font-mono font-bold text-center"><?= $s['code'] ?></td>
                <td>
                    <b><?= $s['name'] ?></b><br>
                    <span class="text-[9px] text-slate-500"><?= $s['prodi_name'] ?? 'Umum/Institusi' ?></span>
                </td>
                <td class="text-center font-bold text-lg"><?= $s['semester'] ?></td>
                <td class="text-center font-black whitespace-nowrap <?= empty($mkBanks) ? 'text-red-500 bg-red-50/50' : 'text-emerald-600 bg-emerald-50/50' ?>">
                    <?= empty($mkBanks) ? 'KOSONG' : count($mkBanks) . ' PAKET' ?>
                </td>
                <td>
                    <?php if(!empty($mkBanks)): ?>
                        <ul class="list-disc pl-4 text-[9px] text-slate-600">
                            <?php foreach($mkBanks as $b): ?>
                                <li><b>[<?= $b['type'] ?>]</b> <?= $b['title'] ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <span class="text-[9px] text-slate-400 italic">Belum ada paket soal dibuat.</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if ($currentSemester !== null): ?>
                <tr class="subtotal-row">
                    <td colspan="3" class="text-right">Sub Total Semester <?= $currentSemester ?> :</td>
                    <td class="text-center text-slate-700"><?= $subTotalMK ?> MK</td>
                    <td class="text-center text-indigo-700 bg-indigo-50/50 text-sm"><?= $subTotalBank ?> Paket</td>
                    <td></td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black text-sm">
                <td colspan="3" class="text-right uppercase">Grand Total Ketersediaan</td>
                <td class="text-center text-slate-700 whitespace-nowrap"><?= $grandTotalMK ?> MK</td>
                <td class="text-center text-indigo-800 whitespace-nowrap"><?= $grandTotalBank ?> PAKET</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>