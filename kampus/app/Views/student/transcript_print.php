<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip - <?= $student['name'] ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.3; color: #000; padding: 0; margin: 0; }
        .container { width: 100%; max-width: 210mm; margin: 0 auto; padding: 10mm; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { font-size: 16pt; margin: 0; text-transform: uppercase; font-weight: bold; }
        .header h2 { font-size: 14pt; margin: 5px 0; font-weight: normal; }
        .meta-table { width: 100%; margin-bottom: 20px; font-size: 11pt; }
        .meta-table td { padding: 2px 0; vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10pt; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 5px 8px; }
        .data-table th { background-color: #eee; font-weight: bold; text-align: center; text-transform: uppercase; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .footer-sign { margin-top: 40px; width: 100%; }
        .sign-box { width: 40%; float: right; text-align: center; }
        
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
            <h1>SEKOLAH TINGGI ILMU EKONOMI</h1>
            <h1>TUNAS NUSANTARA</h1>
            <h2>
                <?= isset($type) && $type == 'temporary' ? 'TRANSKRIP NILAI SEMENTARA' : 'TRANSKRIP NILAI AKADEMIK' ?>
            </h2>
        </div>

        <!-- Identitas -->
        <table class="meta-table">
            <tr>
                <td width="150">Nama Mahasiswa</td>
                <td width="10">:</td>
                <td class="text-bold"><?= $student['name'] ?></td>
                <td width="100">Jenjang</td>
                <td width="10">:</td>
                <td>Strata Satu (S1)</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><?= $student['nim'] ?></td>
                <td>Program Studi</td>
                <td>:</td>
                <td><?= $student['prodi_name'] ?></td>
            </tr>
            <tr>
                <td>Tempat/Tgl Lahir</td>
                <td>:</td>
                <td><?= $student['birth_place'] ?>, <?= date('d-m-Y', strtotime($student['birth_date'])) ?></td>
                <td>Fakultas</td>
                <td>:</td>
                <td><?= $student['faculty_name'] ?? 'Ekonomi & Bisnis' ?></td>
            </tr>
        </table>

        <!-- Tabel Nilai -->
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th width="10%">Sem</th>
                    <th width="8%">SKS (K)</th>
                    <th width="8%">Nilai</th>
                    <th width="8%">Bobot (N)</th>
                    <th width="10%">Mutu (KxN)</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($transcripts as $row): 
                    $hasGrade = isset($row['grade_point']) && is_numeric($row['grade_point']);
                    $mutu = $hasGrade ? ($row['sks'] * $row['grade_point']) : 0;
                    $grade = $row['grade_letter'] ?? '-';
                    $point = $hasGrade ? number_format($row['grade_point'], 2) : '-';
                    $mutuDisplay = $hasGrade ? number_format($mutu, 2) : '-';
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $row['subject_code'] ?></td>
                    <td><?= $row['subject_name'] ?></td>
                    <td class="text-center"><?= $row['target_semester'] ?? ($row['term'] ?? '-') ?></td>
                    <td class="text-center"><?= $row['sks'] ?></td>
                    <td class="text-center text-bold"><?= $grade ?></td>
                    <td class="text-center"><?= $point ?></td>
                    <td class="text-center"><?= $mutuDisplay ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right text-bold">TOTAL KUMULATIF</td>
                    <td class="text-center text-bold"><?= $totalSks ?></td>
                    <td colspan="2"></td>
                    <td class="text-center text-bold"><?= number_format($totalMutu, 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Summary -->
        <table class="meta-table" style="width: 50%; border: 1px solid #000; padding: 10px;">
            <tr>
                <td width="150">Indeks Prestasi Kumulatif</td>
                <td width="10">:</td>
                <td class="text-bold" style="font-size: 14pt;"><?= number_format($ipk, 2) ?></td>
            </tr>
            <tr>
                <td>Predikat Kelulusan</td>
                <td>:</td>
                <td><?= $predikat ?></td>
            </tr>
        </table>

        <!-- Tanda Tangan -->
        <div class="footer-sign">
            <div class="sign-box">
                <p>Jakarta, <?= date('d F Y') ?></p>
                <p>Ketua Program Studi,</p>
                <br><br><br><br>
                <p class="text-bold" style="text-decoration: underline;">(Nama Kaprodi)</p>
                <p>NIDN. ....................</p>
            </div>
        </div>
    </div>
</body>
</html>