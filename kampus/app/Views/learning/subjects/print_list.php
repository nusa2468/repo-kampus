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
    <?php 
        // Logika: Sembunyikan kolom Prodi jika filter prodi sedang aktif
        $hideProdiColumn = ($filters['prodi'] !== 'Semua Prodi'); 
        $colspanCount = $hideProdiColumn ? 4 : 5; // Untuk colspan Total & Sub Total
    ?>
    <div class="no-print fixed top-4 right-4 flex gap-2"><button onclick="window.close()" class="px-4 py-2 bg-slate-200 rounded font-bold shadow">Tutup</button><button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded font-bold shadow">Cetak PDF</button></div>

    <div class="border-b-2 border-slate-800 pb-4 mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik' ?></h1>
            <p class="text-sm font-bold text-slate-600">DAFTAR MATA KULIAH / KURIKULUM</p>
        </div>
        <div class="text-right text-xs text-slate-500">
            <p><b>Filter:</b> Prodi: <?= esc($filters['prodi']) ?> | Kategori: <?= $filters['category'] ?: 'Semua' ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-10 text-center">No</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <?php if(!$hideProdiColumn): ?><th>Program Studi</th><?php endif; ?>
                <th class="text-center">Smt</th>
                <th class="text-center">SKS (T-P-L)</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1; 
                // Variabel Grand Total
                $tSks = 0; $tTeori = 0; $tPrak = 0; $tLap = 0;
                
                // Variabel Sub Total per Semester
                $currentSemester = null;
                $subTotalSks = 0; $subT = 0; $subP = 0; $subL = 0;

                foreach($subjects as $s): 
                    
                    // Cek jika semester berubah (dan bukan iterasi pertama)
                    if ($currentSemester !== null && $currentSemester !== $s['semester']) {
                        echo '<tr class="subtotal-row">';
                        echo '<td colspan="'.$colspanCount.'" class="text-right">Sub Total Semester '.$currentSemester.' :</td>';
                        echo '<td class="text-center text-indigo-700 bg-indigo-50/50 text-sm">'.$subTotalSks.' <span class="text-[10px]">('.$subT.'T-'.$subP.'P-'.$subL.'L)</span></td>';
                        echo '<td></td>';
                        echo '</tr>';
                        
                        // Reset Sub Total untuk semester berikutnya
                        $subTotalSks = 0; $subT = 0; $subP = 0; $subL = 0;
                    }

                    // Update tracker semester dan SKS
                    $currentSemester = $s['semester'];
                    
                    $subTotalSks += $s['credits']; 
                    $subT += ($s['credits_theory'] ?? 0); 
                    $subP += ($s['credits_practicum'] ?? 0); 
                    $subL += ($s['credits_field'] ?? 0);
                    
                    $tSks += $s['credits']; 
                    $tTeori += ($s['credits_theory'] ?? 0); 
                    $tPrak += ($s['credits_practicum'] ?? 0); 
                    $tLap += ($s['credits_field'] ?? 0);
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="font-mono font-bold"><?= $s['code'] ?></td>
                <td><b><?= $s['name'] ?></b></td>
                <?php if(!$hideProdiColumn): ?><td><?= $s['prodi_name'] ?? 'Umum/MKDU' ?></td><?php endif; ?>
                <td class="text-center font-bold"><?= $s['semester'] ?></td>
                <td class="text-center font-black whitespace-nowrap">
                    <?= $s['credits'] ?> 
                    <span class="text-[9px] font-normal text-slate-500">
                        (<?= $s['credits_theory'] ?? 0 ?>T-<?= $s['credits_practicum'] ?? 0 ?>P-<?= $s['credits_field'] ?? 0 ?>L)
                    </span>
                </td>
                <td class="text-[10px] uppercase"><?= $s['category'] ?></td>
            </tr>
            <?php endforeach; ?>

            <?php 
                // Mencetak Sub Total untuk semester terakhir di luar loop
                if ($currentSemester !== null): 
            ?>
                <tr class="subtotal-row">
                    <td colspan="<?= $colspanCount ?>" class="text-right">Sub Total Semester <?= $currentSemester ?> :</td>
                    <td class="text-center text-indigo-700 bg-indigo-50/50 text-sm"><?= $subTotalSks ?> <span class="text-[10px]">(<?= $subT ?>T-<?= $subP ?>P-<?= $subL ?>L)</span></td>
                    <td></td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 font-black">
                <td colspan="<?= $colspanCount ?>" class="text-right uppercase">Grand Total Beban SKS</td>
                <td class="text-center text-lg text-indigo-800 whitespace-nowrap">
                    <?= $tSks ?> <span class="text-xs text-slate-600">(<?= $tTeori ?>T - <?= $tPrak ?>P - <?= $tLap ?>L)</span>
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>