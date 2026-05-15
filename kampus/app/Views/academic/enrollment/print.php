<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS Sementara - <?= $student['name'] ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.3; margin: 0; padding: 20px; }
        .container { width: 100%; max-width: 210mm; margin: 0 auto; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { font-size: 14pt; margin: 0; text-transform: uppercase; font-weight: bold; }
        .header h2 { font-size: 12pt; margin: 5px 0; font-weight: normal; }
        .title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 20px; font-size: 12pt; }
        
        .meta-table { width: 100%; margin-bottom: 15px; font-size: 11pt; }
        .meta-table td { padding: 2px 0; vertical-align: top; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10pt; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 4px 6px; }
        .data-table th { background-color: #f0f0f0; text-align: center; font-weight: bold; text-transform: uppercase; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .footer { width: 100%; margin-top: 40px; }
        .sign-box { width: 30%; display: inline-block; vertical-align: top; text-align: center; }
        .sign-spacer { height: 60px; }
        
        @media print {
            @page { size: A4; margin: 10mm; }
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <!-- Kop Surat -->
        <div class="header">
            <h1>SEKOLAH TINGGI ILMU EKONOMI TUNAS NUSANTARA</h1>
            <h2>Program Studi <?= $prodi['name'] ?? '....................' ?></h2>
        </div>

        <div class="title">KARTU RENCANA STUDI (KRS) SEMENTARA</div>

        <!-- Identitas -->
        <table class="meta-table">
            <tr>
                <td width="15%">NIM</td>
                <td width="2%">:</td>
                <td width="40%"><?= $student['nim'] ?></td>
                <td width="15%">Semester</td>
                <td width="2%">:</td>
                <td><?= $year['semester'] ?> <?= $year['name'] ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><strong><?= $student['name'] ?></strong></td>
                <td>Prodi</td>
                <td>:</td>
                <td><?= $prodi['name'] ?? '-' ?></td>
            </tr>
        </table>

        <!-- Tabel MK -->
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th width="10%">Kelas</th>
                    <th width="25%">Jadwal</th>
                    <th width="8%">SKS</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalSks = 0;
                $no = 1; 
                foreach($krs as $row): 
                    $totalSks += $row['sks'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $row['subject_code'] ?></td>
                    <td><?= $row['subject_name'] ?></td>
                    <td class="text-center"><?= $row['class_name'] ?></td>
                    <td><?= $row['day'] ?>, <?= substr($row['start_time'], 0, 5) ?></td>
                    <td class="text-center"><?= $row['sks'] ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($krs)): ?>
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">Belum ada mata kuliah yang diambil.</td>
                </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right"><strong>TOTAL SKS</strong></td>
                    <td class="text-center"><strong><?= $totalSks ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <!-- Tanda Tangan -->
        <div class="footer">
            <div class="sign-box" style="float: left;">
                <p>Menyetujui,<br>Dosen Pembimbing Akademik</p>
                <div class="sign-spacer"></div>
                <p><strong><?= $advisor['name'] ?? '..............................' ?></strong></p>
                <p>NIDN. <?= $advisor['nidn'] ?? '..........' ?></p>
            </div>

            <div class="sign-box" style="float: right;">
                <p>Jakarta, <?= date('d F Y') ?><br>Mahasiswa Ybs,</p>
                <div class="sign-spacer"></div>
                <p><strong><?= $student['name'] ?></strong></p>
                <p>NIM. <?= $student['nim'] ?></p>
            </div>
        </div>
        
        <div style="clear: both; padding-top: 30px; font-size: 8pt; color: #666; font-style: italic;">
            * Dokumen ini adalah draft sementara untuk keperluan bimbingan akademik.
        </div>
    </div>
</body>
</html>