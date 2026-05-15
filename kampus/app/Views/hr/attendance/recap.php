<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - <?= date('F Y', strtotime($month)) ?></title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f0f0f0; }
        .text-left { text-align: left; }
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        .signature { text-align: center; width: 200px; }
        @media print {
            @page { size: landscape; margin: 10mm; }
            body { -webkit-print-color-adjust: exact; }
        }
        
        /* Status Color Dots (Optional for print) */
        .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; }
        .h { background-color: #10b981; } /* Hadir */
        .t { background-color: #f97316; } /* Telat */
        .i { background-color: #3b82f6; } /* Izin */
        .a { background-color: #ef4444; } /* Alpha */
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>Laporan Rekapitulasi Absensi <?= $type ?></h1>
        <p>Periode: <?= date('F Y', strtotime($month)) ?></p>
        <p>STIE Tunas Nusantara</p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" width="30">No</th>
                <th rowspan="2" width="200">Nama Lengkap</th>
                <th rowspan="2" width="100">NIP/NIM</th>
                <th colspan="<?= $daysInMonth ?>">Tanggal</th>
                <th colspan="4">Total</th>
            </tr>
            <tr>
                <?php for($d=1; $d<=$daysInMonth; $d++): ?>
                    <th width="20"><?= $d ?></th>
                <?php endfor; ?>
                <th width="30">H</th>
                <th width="30">T</th>
                <th width="30">I</th>
                <th width="30">A</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($report)): ?>
                <tr><td colspan="<?= $daysInMonth + 7 ?>" style="padding: 20px;">Tidak ada data.</td></tr>
            <?php else: ?>
                <?php $no=1; foreach($report as $userId => $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="text-left"><?= $r['name'] ?></td>
                    <td><?= $r['code'] ?></td>
                    
                    <?php for($d=1; $d<=$daysInMonth; $d++): ?>
                        <td>
                            <?php 
                                if(isset($r['log'][$d])) {
                                    $s = $r['log'][$d]['status'];
                                    // Kode Singkat untuk Tabel Padat
                                    echo match($s) {
                                        'Hadir' => 'H',
                                        'Telat' => 'T',
                                        'Izin'  => 'I',
                                        'Sakit' => 'S',
                                        'Cuti'  => 'C',
                                        'Alpha' => 'A',
                                        default => '-'
                                    };
                                } else {
                                    echo '';
                                }
                            ?>
                        </td>
                    <?php endfor; ?>

                    <td><?= $r['summary']['Hadir'] ?></td>
                    <td><?= $r['summary']['Telat'] ?></td>
                    <td><?= $r['summary']['Izin'] ?></td>
                    <td><?= $r['summary']['Alpha'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <p><strong>Kepala Bagian SDM</strong></p>
            <br><br><br>
            <p>( ........................... )</p>
        </div>
        <div class="signature">
            <p>Jakarta, <?= date('d F Y') ?></p>
            <p><strong>Staff Administrasi</strong></p>
            <br><br><br>
            <p>( <?= session()->get('fullname') ?> )</p>
        </div>
    </div>

</body>
</html>