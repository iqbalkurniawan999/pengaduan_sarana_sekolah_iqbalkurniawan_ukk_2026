<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | E-Lapor Animated</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary: #2563eb; --bg: #f1f5f9; }
        body { background-color: var(--bg); font-family: 'Inter', sans-serif; overflow-x: hidden; }

        /* --- CSS UNTUK HAMBURGER & SIDEBAR TOGGLE --- */
        .sidebar { 
            width: 250px; height: 100vh; position: fixed; 
            background: #fff; border-right: 1px solid #e2e8f0; 
            padding-top: 20px; z-index: 1000;
            transition: all 0.3s ease;
            left: 0;
        }

        .sidebar.collapsed { left: -250px; }

        .main-content { 
            margin-left: 250px; padding: 40px; 
            transition: all 0.3s ease;
            animation: fadeIn 1s ease;
        }

        .main-content.expanded { margin-left: 0; }

        #sidebarToggle {
            background: #fff; border: 1px solid #e2e8f0;
            padding: 8px 12px; border-radius: 8px;
            cursor: pointer; color: var(--primary);
            transition: 0.3s;
        }
        #sidebarToggle:hover { background: var(--primary); color: #fff; }

        /* -------------------------------------------- */

        .nav-link { 
            color: #64748b; padding: 12px 20px; margin: 4px 15px; 
            border-radius: 8px; font-weight: 500; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .nav-link:hover { 
            background: var(--primary); color: #fff; 
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }
        .nav-link.active { background: var(--primary); color: #fff; }

        .card-stat { 
            border: none; border-radius: 16px; padding: 25px; 
            background: #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            transition: all 0.4s ease;
        }
        .card-stat:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .icon-box { transition: all 0.4s ease; }
        .card-stat:hover .icon-box { transform: scale(1.2) rotate(10deg); }

        .badge-status { 
            padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; 
            font-weight: 700; transition: 0.3s;
        }
        .bg-menunggu { background: #fef3c7; color: #92400e; box-shadow: 0 2px 5px rgba(251, 191, 36, 0.2); }
        .bg-proses { background: #dbeafe; color: #1e40af; box-shadow: 0 2px 5px rgba(59, 130, 246, 0.2); }
        .bg-selesai { background: #dcfce7; color: #166534; box-shadow: 0 2px 5px rgba(34, 197, 94, 0.2); }

        tr { transition: all 0.3s ease; }
        tr:hover { background-color: #f8fafc !important; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        @media (max-width: 768px) {
            .sidebar { left: -250px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; }
        }

        @media print { .sidebar, .no-print, #sidebarToggle { display: none !important; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="px-4 mb-4 animate__animated animate__pulse animate__infinite animate__slow">
        <h4 class="fw-bold text-primary"><i class="fa-solid fa-bullhorn me-2"></i>E-LAPOR</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="index.php?action=dashboard_admin"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
        <a class="nav-link" href="index.php?action=data_siswa"><i class="fa-solid fa-users me-2"></i> Data Siswa</a>
        <a class="nav-link" href="index.php?action=rekap_laporan"><i class="fa-solid fa-print me-2"></i> Rekap Laporan</a>
        <div class="mt-5 px-3">
            <a href="index.php?action=logout" class="btn btn-outline-danger w-100 border-0"><i class="fa-solid fa-power-off me-2"></i> Keluar</a>
        </div>
    </nav>
</div>

<div class="main-content" id="mainContent">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center gap-3">
            <button id="sidebarToggle" class="shadow-sm">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
            <div>
                <h3 class="fw-bold mb-0">Dashboard Admin</h3>
                <p class="text-muted mb-0">Selamat datang, Pengelola Sistem.</p>
            </div>
        </div>
        <button class="btn btn-primary px-4 shadow-sm animate__animated animate__fadeInRight" onclick="window.print()">
            <i class="fa-solid fa-print me-2"></i> Cetak
        </button>
    </div>

    <?php
    $dataArr = is_array($aspirasiData) ? $aspirasiData : [];
    $total = count($dataArr);
    $menunggu = 0; $proses = 0; $selesai = 0;
    foreach($dataArr as $row) {
        $st = strtolower($row['status'] ?? '');
        if($st == 'menunggu') $menunggu++;
        elseif($st == 'proses') $proses++;
        elseif($st == 'selesai') $selesai++;
    }
    ?>

    <div class="row g-4 mb-5">
        <div class="col-md-3 animate__animated animate__backInUp" style="animation-delay: 0.1s;">
            <div class="card-stat d-flex align-items-center">
                <div class="p-3 bg-primary text-white rounded-3 me-3 icon-box"><i class="fa-solid fa-folder fa-lg"></i></div>
                <div><small class="text-muted d-block">TOTAL</small><h4 class="fw-bold mb-0"><?= $total ?></h4></div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__backInUp" style="animation-delay: 0.2s;">
            <div class="card-stat d-flex align-items-center">
                <div class="p-3 bg-warning text-white rounded-3 me-3 icon-box"><i class="fa-solid fa-clock fa-lg"></i></div>
                <div><small class="text-muted d-block">MENUNGGU</small><h4 class="fw-bold mb-0"><?= $menunggu ?></h4></div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__backInUp" style="animation-delay: 0.3s;">
            <div class="card-stat d-flex align-items-center">
                <div class="p-3 bg-info text-white rounded-3 me-3 icon-box"><i class="fa-solid fa-spinner fa-lg"></i></div>
                <div><small class="text-muted d-block">PROSES</small><h4 class="fw-bold mb-0"><?= $proses ?></h4></div>
            </div>
        </div>
        <div class="col-md-3 animate__animated animate__backInUp" style="animation-delay: 0.4s;">
            <div class="card-stat d-flex align-items-center">
                <div class="p-3 bg-success text-white rounded-3 me-3 icon-box"><i class="fa-solid fa-check fa-lg"></i></div>
                <div><small class="text-muted d-block">SELESAI</small><h4 class="fw-bold mb-0"><?= $selesai ?></h4></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-4 shadow-sm p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
        <h5 class="fw-bold mb-4"><i class="fa-solid fa-table-list me-2 text-primary"></i>Daftar Laporan</h5>
        <div class="table-responsive">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Pelapor</th>
                        <th>Laporan</th>
                        <th>Status</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dataArr)): foreach ($dataArr as $row): ?>
                    <tr class="align-middle">
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama'] ?? 'Anonim'); ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['kelas'] ?? '-'); ?></small>
                        </td>
                        <td>
                            <div class="text-primary fw-600"><?= htmlspecialchars($row['judul_laporan'] ?? ''); ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['feedback'] ?? ''); ?></small>
                        </td>
                        <td>
                            <span class="badge-status bg-<?= strtolower($row['status'] ?? ''); ?> d-inline-block">
                                <?= $row['status'] ?? 'Menunggu'; ?>
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="d-flex gap-2 justify-content-center">
                                <form action="index.php?action=update_status" method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                    <select name="status" class="form-select form-select-sm" style="width: 110px; border-radius: 8px;">
                                        <option value="Menunggu" <?= ($row['status']=='Menunggu')?'selected':''; ?>>Menunggu</option>
                                        <option value="Proses" <?= ($row['status']=='Proses')?'selected':''; ?>>Proses</option>
                                        <option value="Selesai" <?= ($row['status']=='Selesai')?'selected':''; ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark"><i class="fa-solid fa-save"></i></button>
                                </form>
                                <form action="index.php?action=hapus_aspirasi" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data laporan yang masuk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 no-print" style="z-index: 1100;">
    <div id="notifLaporan" class="toast align-items-center text-white bg-primary border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fa-solid fa-bell animate__animated animate__swing animate__infinite me-2"></i>
                Ada <strong><?= $menunggu ?></strong> laporan baru yang menunggu konfirmasi!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // SCRIPT UNTUK TOGGLE SIDEBAR
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const toggleBtn = document.getElementById('sidebarToggle');

    toggleBtn.addEventListener('click', () => {
        if (window.innerWidth > 768) {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        } else {
            sidebar.classList.toggle('active');
        }
    });

    // LOGIKA MENAMPILKAN NOTIFIKASI
    document.addEventListener('DOMContentLoaded', function () {
        const jumlahMenunggu = <?= $menunggu ?>;
        if (jumlahMenunggu > 0) {
            const toastEl = document.getElementById('notifLaporan');
            const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
            toast.show();
        }
    });
</script>

</body>
</html>