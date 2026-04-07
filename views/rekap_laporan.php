<?php
// FIX: Set zona waktu ke Jakarta agar jam cetak akurat (WIB)
date_default_timezone_set("Asia/Jakarta");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Aspirasi | E-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background-color: #fff; font-family: 'Times New Roman', Times, serif; color: #000; }
        .container-report { padding: 50px; }
        
        /* Kop Surat */
        .kop-surat { border-bottom: 4px double #000; margin-bottom: 30px; padding-bottom: 10px; text-align: center; }
        .kop-surat h2 { margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 14px; }

        /* Tabel Khusus Cetak */
        .table-laporan { border: 1px solid #000 !important; }
        .table-laporan th { background-color: #f2f2f2 !important; border: 1px solid #000 !important; text-align: center; vertical-align: middle; font-weight: bold; }
        .table-laporan td { border: 1px solid #000 !important; padding: 10px; vertical-align: top; }

        /* Status Badge */
        .badge-print { border: 1px solid #000; padding: 2px 8px; font-size: 11px; font-weight: bold; text-transform: uppercase; border-radius: 4px; }

        /* Tanda Tangan */
        .ttd-section { margin-top: 50px; width: 100%; }
        .ttd-box { float: right; width: 250px; text-align: center; }

        /* Pengaturan Print */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .container-report { padding: 0; width: 100%; }
            @page { size: A4; margin: 1.5cm; }
        }
    </style>
</head>
<body>

<div class="container container-report">
    <div class="no-print d-flex justify-content-between mb-4">
        <a href="index.php?action=dashboard_admin" class="btn btn-secondary shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-print me-2"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="kop-surat">
        <h2>PEMERINTAH KOTA CIMAHI</h2>
        <h3>DINAS PENDIDIKAN - SMK SANGKURIANG 1 CIMAHI</h3>
        <p>Jl. Sangkuriang No.76, Cipageran, Kec. Cimahi Utara, Kota Cimahi, Jawa Barat 40511</p>
        <p>Email: smk.sangkuriang.1.cimahi@gmail.com | Website: www.e-lapor.com</p>
    </div>

    <div class="text-center mb-4">
        <h4 class="fw-bold text-decoration-underline">REKAPITULASI LAPORAN PENGADUAN</h4>
        <p>Dicetak pada: <?= date('d F Y, H:i:s') ?> WIB</p>
    </div>

    <?php 
    $dataArr = is_array($aspirasiData) ? $aspirasiData : [];
    $totalLaporan = count($dataArr);
    ?>

    <div class="row mb-4">
        <div class="col-4">
            <div class="p-2 border border-dark text-center">
                <small>Total Laporan</small>
                <h5 class="fw-bold mb-0"><?= $totalLaporan ?></h5>
            </div>
        </div>
    </div>

    <table class="table table-laporan">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Pelapor</th>
                <th width="30%">Isi Laporan</th>
                <th width="15%">Status</th>
                <th width="15%">Ket.</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            if ($totalLaporan > 0): 
                foreach ($dataArr as $row): 
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_lapor'])) ?></td>
                <td>
                    <strong><?= htmlspecialchars($row['nama'] ?? 'Tanpa Nama') ?></strong><br>
                    <small>Kelas: <?= htmlspecialchars($row['kelas'] ?? '-') ?></small>
                </td>
                <td>
                    <strong><?= htmlspecialchars($row['judul_laporan'] ?? '-') ?></strong><br>
                    <small><?= htmlspecialchars($row['feedback'] ?? '-') ?></small>
                </td>
                <td class="text-center">
                    <span class="badge-print">
                        <?= strtoupper($row['status'] ?? 'Menunggu') ?>
                    </span>
                </td>
                <td><?= (isset($row['status']) && $row['status'] == 'Selesai') ? 'Sudah Ditindak' : '-' ?></td>
            </tr>
            <?php 
                endforeach; 
            else: 
            ?>
            <tr>
                <td colspan="6" class="text-center py-4">Belum ada data laporan yang masuk.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd-section">
        <div class="ttd-box">
            <p>Cimahi, <?= date('d F Y') ?></p>
            <p>Mengetahui,</p>
            <p class="fw-bold mb-5">Petugas Administrator</p>
            <br><br>
            <p class="fw-bold text-decoration-underline">( Iqbal Kurniawan )</p>
            <p>NISN. 0071344002</p>
        </div>
    </div>
</div>

</body>
</html>