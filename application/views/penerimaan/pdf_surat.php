<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Edaran Disnaker Kota Semarang</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 40px;
            line-height: 1.6;
            color: #000;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }

        .kop-surat img {
            width: 70px;
            margin-right: 15px;
        }

        .kop-surat .text {
            text-align: center;
            flex: 1;
        }

        .kop-surat h2,
        .kop-surat h3 {
            margin: 0;
            font-weight: bold;
        }

        .kop-surat p {
            margin: 2px 0;
            font-size: 13px;
        }

        .info-surat {
            margin-top: 15px;
            font-size: 14px;
            width: 100%;
        }

        .info-surat td {
            vertical-align: top;
            padding: 2px 0;
        }

        .tujuan,
        .isi-surat,
        .penutup,
        .tembusan {
            font-size: 14px;
            margin-top: 15px;
        }

        .isi-surat {
            text-align: justify;
        }

        .ttd {
            margin-top: 40px;
            text-align: right;
        }

        .ttd p {
            margin: 2px 0;
        }
    </style>
</head>

<body>

    <!-- Kop Surat -->
    <table style="width: 100%;">
        <tr>
            <!-- Kolom Logo -->
            <td style="width: 100px; text-align: center;">
                <img src="uploads/gambar/logosem.png" alt="Logo Pemkot" style="width: 90px; height: auto;">
            </td>

            <!-- Kolom Teks Kop Surat -->
            <td style="text-align: center;">
                <h2 style="margin: 0;">PEMERINTAH KOTA SEMARANG</h2>
                <h3 style="margin: 0;">DINAS TENAGA KERJA</h3>
                <p style="margin: 0;">Jl. Ki Mangunsarkoro No. 21 Telp. (024) 8440335 / 8440339</p>
                <p style="margin: 0;"><strong>S E M A R A N G</strong></p>
            </td>
        </tr>
    </table>

    <div style="border: none; border-top: 4px double black; margin-top: 10px;"></div>

    <!-- Info Surat -->
    <table class="info-surat" style="width: 100%;">
        <tr>
            <td style="width: 10%;">Nomor</td>
            <td style="width: 50%;">: <?= $surat['no_surat'] ?></td>
            <td style="text-align: right;" colspan="2">Semarang, <?= $surat['tgl_surat_indo'] ?></td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>: <?= $surat['jml_lampiran'] ?></td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>: <strong><u><?= $surat['perihal'] ?></u></strong></td>
        </tr>
    </table>

    <!-- Tujuan -->
    <div class="tujuan" style="line-height: 1.5; font-family: serif; margin-bottom: 10px;">
        <p style="margin: 0;">Kepada</p>
        <p style="margin: 0;">Yth.<strong><?= strtoupper($surat['kepada']) ?></strong></p>
        <p style="margin: 0;">di –</p>
        <p style="margin: 0; text-decoration: underline; margin-left: 40px"><strong><?= strtoupper($surat['lokasi_tujuan']) ?></strong></p>
    </div>


    <!-- Isi Surat -->
    <?php
    // Ganti baris baru menjadi <br> dan tambahkan <span class="indent"> jika bukan poin
    $isi = explode("\n", $surat['isi']);
    ?>

    <div style="text-align: justify;">
        <?php foreach ($isi as $baris): ?>
            <?php if (preg_match('/^\s*(\d+\.|-)/', $baris)): ?>
                <div style="margin-left: 20px;"><?= htmlspecialchars($baris) ?></div>
            <?php else: ?>
                <p style="text-indent: 40px; margin: 0 0 10px;"><?= htmlspecialchars($baris) ?></p>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- Penutup -->
    <div class="penutup">
        <?= nl2br(htmlspecialchars($surat['penutup'])) ?>
    </div>

    <!-- Tanda Tangan -->
    <div class="ttd">
        <p>KEPALA DINAS TENAGA KERJA</p>
        <img src="<?= base_url('uploads/gambar/' . $surat['foto_ttd']) ?>" alt="Tanda Tangan" style="width:120px; height:auto;">
        <p><strong>Dr. SUTRISNO, S.Km, MH.Kes </strong></p>
        <p>Kepala Dinas Tenaga Kerja</p>
        <p>NIP. 19621121 198703 1 012</p>
    </div>

</body>

</html>