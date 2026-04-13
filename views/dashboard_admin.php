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

        .badge-status { 
            padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; 
            font-weight: 700; transition: 0.3s; text-transform: uppercase;
        }
        .bg-menunggu { background: #fef3c7; color: #92400e; }
        .bg-proses { background: #dbeafe; color: #1e40af; }
        .bg-selesai { background: #dcfce7; color: #166534; }

        .search-box {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            transition: 0.3s;
        }
        .search-box:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        @media (max-width: 768px) {
            .sidebar { left: -250px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; }
        }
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
        <button class="btn btn-primary px-4 shadow-sm" onclick="window.print()">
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
        <div class="col-md-3"><div class="card-stat d-flex align-items-center"><div class="p-3 bg-primary text-white rounded-3 me-3"><i class="fa-solid fa-folder fa-lg"></i></div><div><small class="text-muted d-block">TOTAL</small><h4 class="fw-bold mb-0"><?= $total ?></h4></div></div></div>
        <div class="col-md-3"><div class="card-stat d-flex align-items-center"><div class="p-3 bg-warning text-white rounded-3 me-3"><i class="fa-solid fa-clock fa-lg"></i></div><div><small class="text-muted d-block">MENUNGGU</small><h4 class="fw-bold mb-0"><?= $menunggu ?></h4></div></div></div>
        <div class="col-md-3"><div class="card-stat d-flex align-items-center"><div class="p-3 bg-info text-white rounded-3 me-3"><i class="fa-solid fa-spinner fa-lg"></i></div><div><small class="text-muted d-block">PROSES</small><h4 class="fw-bold mb-0"><?= $proses ?></h4></div></div></div>
        <div class="col-md-3"><div class="card-stat d-flex align-items-center"><div class="p-3 bg-success text-white rounded-3 me-3"><i class="fa-solid fa-check fa-lg"></i></div><div><small class="text-muted d-block">SELESAI</small><h4 class="fw-bold mb-0"><?= $selesai ?></h4></div></div></div>
    </div>

    <div class="bg-white rounded-4 shadow-sm p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-table-list me-2 text-primary"></i>Daftar Laporan Masuk</h5>
            
            <div class="d-flex gap-2 no-print">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Cari nama, kelas, atau judul...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table" id="reportTable">
                <thead class="table-light">
                    <tr>
                        <th>Pelapor</th>
                        <th>Waktu Laporan</th>
                        <th>Isi Laporan</th>
                        <th>Status</th>
                        <th class="text-center no-print">Tanggapi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dataArr)): foreach ($dataArr as $row): 
                        $status_db = $row['status'] ?? 'Menunggu';
                        // Format Tanggal: Contoh 13 April 2026, 17:00
                        $timestamp = isset($row['created_at']) ? strtotime($row['created_at']) : time();
                        $formattedDate = date('d M Y, H:i', $timestamp);
                    ?>
                    <tr class="align-middle report-row">
                        <td class="searchable">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama'] ?? 'Anonim'); ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['kelas'] ?? '-'); ?></small>
                        </td>
                        <td class="searchable">
                            <div class="small text-dark"><i class="fa-regular fa-calendar-check me-1 text-primary"></i> <?= $formattedDate; ?> WIB</div>
                        </td>
                        <td class="searchable">
                            <div class="text-primary fw-bold"><?= htmlspecialchars($row['judul_laporan'] ?? ''); ?></div>
                            <small class="text-muted d-block mb-1 italic">"<?= htmlspecialchars($row['feedback'] ?? ''); ?>"</small>
                            <?php if(!empty($row['feedback_admin'])): ?>
                                <div class="badge bg-light text-dark border p-2 mt-1" style="font-weight: 500;">
                                    <i class="fa-solid fa-reply me-1 text-primary"></i> <?= htmlspecialchars($row['feedback_admin']); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-status bg-<?= strtolower($status_db); ?>">
                                <?= $status_db; ?>
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="btn btn-sm <?= ($status_db == 'Selesai') ? 'btn-outline-secondary' : 'btn-dark' ?>" data-bs-toggle="modal" data-bs-target="#modalFeedback<?= $row['id_aspirasi'] ?>">
                                    <i class="fa-solid <?= ($status_db == 'Selesai') ? 'fa-eye' : 'fa-comment-dots' ?> me-1"></i> 
                                    <?= ($status_db == 'Selesai') ? 'Detail' : 'Update' ?>
                                </button>
                                
                                <?php if ($status_db == 'Menunggu'): ?>
                                <form action="index.php?action=hapus_aspirasi" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-light text-muted" title="Sudah diproses tidak bisa dihapus" disabled><i class="fa-solid fa-lock"></i></button>
                                <?php endif; ?>
                            </div>

                            <div class="modal fade" id="modalFeedback<?= $row['id_aspirasi'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header <?= ($status_db == 'Selesai') ? 'bg-success' : 'bg-dark' ?> text-white">
                                            <h5 class="modal-title"><?= ($status_db == 'Selesai') ? 'Laporan Selesai' : 'Update Status Laporan' ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="index.php?action=update_status" method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Ubah Status</label>
                                                    <select name="status" class="form-select" <?= ($status_db == 'Selesai') ? 'disabled' : '' ?>>
                                                        <?php if($status_db == 'Menunggu'): ?>
                                                            <option value="Menunggu" selected>Menunggu</option>
                                                            <option value="Proses">Proses (Kerjakan)</option>
                                                        <?php endif; ?>

                                                        <?php if($status_db == 'Proses'): ?>
                                                            <option value="Proses" selected>Sedang Dikerjakan</option>
                                                            <option value="Selesai">Selesai (Tuntas)</option>
                                                        <?php endif; ?>

                                                        <?php if($status_db == 'Selesai'): ?>
                                                            <option value="Selesai" selected>Selesai</option>
                                                        <?php endif; ?>
                                                    </select>
                                                    <?php if($status_db != 'Menunggu'): ?>
                                                        <small class="text-muted d-block mt-1 italic">* Status tidak bisa dikembalikan ke sebelumnya.</small>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Berikan Feedback / Balasan</label>
                                                    <textarea name="feedback_admin" class="form-control" rows="4" placeholder="Tulis perkembangan laporan..." <?= ($status_db == 'Selesai') ? 'readonly' : '' ?>><?= $row['feedback_admin'] ?? ''; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <?php if($status_db != 'Selesai'): ?>
                                                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                                                <?php endif; ?>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data laporan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3 no-print">
    <div id="notifLaporan" class="toast align-items-center text-white bg-primary border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fa-solid fa-bell animate__animated animate__swing animate__infinite me-2"></i>
                Ada <strong><?= $menunggu ?></strong> laporan menunggu konfirmasi!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // SIDEBAR TOGGLE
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

    // FITUR PENCARIAN REAL-TIME
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('.report-row');
        
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });

    // TOAST SHOW
    document.addEventListener('DOMContentLoaded', function () {
        if (<?= $menunggu ?> > 0) {
            const toastEl = document.getElementById('notifLaporan');
            const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
            toast.show();
        }
    });
</script>
</body>
</html>