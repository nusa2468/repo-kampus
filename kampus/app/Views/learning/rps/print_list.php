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
        .subtotal-row td { background-color: #f8fafc; font-weight: bold; font-style: italic; color: #475569; }
    </style>
</head>
<body class="p-8">
    <div class="no-print fixed top-4 right-4 flex gap-2">
        <button onclick="window.close()" class="px-4 py-2 bg-slate-200 rounded font-bold shadow">Tutup</button>
        <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded font-bold shadow">Cetak PDF</button>
    </div>

    <div class="border-b-2 border-slate-800 pb-4 mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black uppercase"><?= $university['name'] ?? 'Politeknik Metalurgi Sumatra' ?></h1>
            <p class="text-sm font-bold text-slate-600 uppercase tracking-widest mt-1">DAFTAR KELENGKAPAN RPS (RENCANA PEMBELAJARAN SEMESTER)</p>
        </div>
        <div class="text-right text-[10px] text-slate-500 bg-slate-50 px-3 py-2 rounded border border-slate-200">
            <p><b>Filter Aktif:</b></p>
            <p>Prodi: <?= esc($filters['prodi']) ?></p>
            <p>Smt: <?= $filters['semester'] ?> | Status: <?= $filters['status'] ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="w-10 text-center">No</th>
                <th>Kode</th>
                <th>Mata Kuliah & Prodi</th>
                <th class="text-center">SKS (T-P-L)</th>
                <th class="text-center">Semester</th>
                <th>Smt Berlaku RPS</th>
                <th>Dosen Pengembang</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1; 
                $currentSemester = null;
                
                // Variabel Sub Total
                $subTotalSks = 0; $subT = 0; $subP = 0; $subL = 0;
                
                // Variabel Grand Total
                $grandTotalSks = 0; $grandT = 0; $grandP = 0; $grandL = 0;

                foreach($rps_list as $r): 
                    // Cetak Sub Total jika semester berubah dan bukan data pertama
                    if ($currentSemester !== null && $currentSemester !== $r['default_semester']) {
                        echo '<tr class="subtotal-row">';
                        echo '<td colspan="3" class="text-right">Sub Total Semester '.$currentSemester.' :</td>';
                        echo '<td class="text-center text-indigo-700 bg-indigo-50/50 text-sm">'.$subTotalSks.' <span class="text-[9px] font-normal text-slate-500">('.$subT.'T-'.$subP.'P-'.$subL.'L)</span></td>';
                        echo '<td colspan="4"></td>';
                        echo '</tr>';
                        
                        // Reset Sub Total
                        $subTotalSks = 0; $subT = 0; $subP = 0; $subL = 0;
                    }
                    
                    $currentSemester = $r['default_semester'];
                    
                    // Kalkulasi Akumulasi SKS
                    $subTotalSks += $r['sks'];
                    $subT += ($r['credits_theory'] ?? 0);
                    $subP += ($r['credits_practicum'] ?? 0);
                    $subL += ($r['credits_field'] ?? 0);
                    
                    $grandTotalSks += $r['sks'];
                    $grandT += ($r['credits_theory'] ?? 0);
                    $grandP += ($r['credits_practicum'] ?? 0);
                    $grandL += ($r['credits_field'] ?? 0);
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="font-mono font-bold"><?= $r['mk_code'] ?></td>
                <td>
                    <b><?= $r['mk_name'] ?></b>
                    <br><span style="font-size: 9px; color: #64748b;"><?= $r['prodi_name'] ?? 'MK UMUM / INSTITUSI' ?></span>
                </td>
                <td class="text-center font-bold">
                    <?= $r['sks'] ?> <span style="font-size: 9px; font-weight: normal; color: #64748b;">(<?= $r['credits_theory'] ?? 0 ?>T-<?= $r['credits_practicum'] ?? 0 ?>P-<?= $r['credits_field'] ?? 0 ?>L)</span>
                </td>
                <td class="text-center font-black text-slate-700"><?= $r['default_semester'] ?></td>
                <td class="text-[10px]"><?= $r['semester_applied'] ?? '-' ?></td>
                <td class="text-[10px]"><?= $r['dosen_name'] ?? '-' ?></td>
                <td class="text-center">
                    <?php if(!empty($r['rps_id'])): ?>
                        <?= $r['rps_status'] == 'published' ? '<span style="color: #059669; font-weight: bold;">PUBLISHED</span>' : '<span style="color: #2563eb; font-weight: bold;">DRAFT</span>' ?>
                    <?php else: ?>
                        <span style="color: #dc2626; font-weight: bold;">KOSONG</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php 
                // Cetak Sub Total untuk Semester Terakhir
                if ($currentSemester !== null): 
            ?>
                <tr class="subtotal-row">
                    <td colspan="3" class="text-right">Sub Total Semester <?= $currentSemester ?> :</td>
                    <td class="text-center text-indigo-700 bg-indigo-50/50 text-sm"><?= $subTotalSks ?> <span class="text-[9px] font-normal text-slate-500">(<?= $subT ?>T-<?= $subP ?>P-<?= $subL ?>L)</span></td>
                    <td colspan="4"></td>
                </tr>
            <?php endif; ?>
            
            <?php if(empty($rps_list)): ?>
                <tr><td colspan="8" class="text-center py-8 italic text-slate-400">Tidak ada data ditemukan sesuai filter.</td></tr>
            <?php endif; ?>
        </tbody>
        
        <?php if(!empty($rps_list)): ?>
        <tfoot>
            <tr class="bg-slate-100 font-black">
                <td colspan="3" class="text-right uppercase">Grand Total Beban SKS :</td>
                <td class="text-center text-lg text-indigo-800 whitespace-nowrap">
                    <?= $grandTotalSks ?> <span class="text-[10px] text-slate-500 font-normal">(<?= $grandT ?>T - <?= $grandP ?>P - <?= $grandL ?>L)</span>
                </td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</body>
</html>