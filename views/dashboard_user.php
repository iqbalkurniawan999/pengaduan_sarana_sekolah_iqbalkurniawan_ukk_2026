<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard | E-LAPOR Animated</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary: #2563eb; --accent: #3b82f6; --bg: #f8fafc; }
        body { background-color: var(--bg); color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        /* --- SIDEBAR GLASSMORPHISM --- */
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(226, 232, 240, 0.8); 
            z-index: 1000;
            animation: slideInLeft 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .main-content { margin-left: 260px; padding: 40px; }

        /* --- NAV ANIMATION --- */
        .nav-link { 
            color: #64748b; padding: 15px 25px; border-radius: 12px; 
            margin: 5px 15px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }
        .nav-link:hover { 
            background: rgba(37, 99, 235, 0.1); 
            color: var(--primary); 
            transform: translateX(10px);
        }
        .nav-link.active { 
            background: var(--primary); color: white; 
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3); 
        }

        /* --- CARD ANIMATIONS --- */
        .card-custom { 
            background: white; border: none; border-radius: 24px; 
            padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
            transition: all 0.5s ease;
        }
        .card-custom:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.06); 
        }

        /* --- FORM STYLING --- */
        .form-control { 
            border-radius: 14px; background: #f1f5f9; border: 2px solid transparent; 
            padding: 14px; transition: all 0.3s ease; 
        }
        .form-control:focus { 
            background: #fff; border-color: var(--primary); 
            box-shadow: 0 0 0 5px rgba(37,99,235,0.1); 
            transform: scale(1.01);
        }

        /* --- STATUS BADGE ANIMATION --- */
        .status-badge { 
            font-size: 0.7rem; font-weight: 800; padding: 6px 14px; 
            border-radius: 100px; text-transform: uppercase;
            display: inline-block; transition: 0.3s;
        }
        .status-badge:hover { transform: scale(1.1) rotate(2deg); }
        .status-menunggu { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .status-proses { background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }
        .status-selesai { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }

        /* --- CUSTOM BUTTON --- */
        .btn-submit {
            background: var(--primary); border: none; border-radius: 15px;
            padding: 15px; color: white; font-weight: 700;
            transition: all 0.4s ease;
            position: relative; overflow: hidden;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            background: #1d4ed8;
        }

        /* --- TABLE ROW ANIMATION --- */
        tbody tr { animation: fadeIn 0.5s ease forwards; opacity: 0; }
        <?php for($i=0; $i<10; $i++): ?>
        tbody tr:nth-child(<?= $i+1 ?>) { animation-delay: <?= 0.1 * ($i+1) ?>s; }
        <?php endfor; ?>

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-100px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media print { .sidebar, .no-print { display: none !important; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4 fw-bold text-center fs-4 text-primary animate__animated animate__fadeIn">
        <i class="fa-solid fa-paper-plane me-2 animate__animated animate__bounce animate__infinite animate__slow"></i> E-LAPOR
    </div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link active" href="index.php?action=dashboard_user"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        <div class="mt-auto p-3 mb-4">
            <a class="nav-link text-danger animate__animated animate__fadeInUp" href="index.php?action=logout">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
            </a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="card-custom mb-5 animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded-circle p-3 me-4 shadow-lg animate__animated animate__zoomIn">
                <i class="fa-solid fa-user-astronaut fa-2x"></i>
            </div>
            <div>
                <h2 class="fw-bold text-dark mb-1">Halo, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
                <p class="text-muted m-0">Sistem siap menerima laporan aspirasi Anda hari ini.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5 animate__animated animate__fadeInLeft" style="animation-delay: 0.3s;">
            <div class="card-custom">
                <h5 class="fw-bold mb-4 d-flex align-items-center">
                    <span class="p-2 bg-primary-subtle rounded-3 me-3"><i class="fa-solid fa-pen-nib text-primary"></i></span>
                    Buat Laporan Baru
                </h5>
                <form action="index.php?action=simpan_aspirasi" method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary mb-2">OBJEK KERUSAKAN</label>
                        <input type="text" name="judul" class="form-control" placeholder="Apa yang bermasalah?" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary mb-2">LOKASI KEJADIAN</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: Gedung A Lt.2" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-secondary mb-2">DESKRIPSI LENGKAP</label>
                        <textarea name="feedback" class="form-control" rows="4" placeholder="Ceritakan detail kendalanya..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit w-100 shadow-sm">KIRIM LAPORAN <i class="fa-solid fa-paper-plane ms-2"></i></button>
                </form>
            </div>
        </div>

        <div class="col-lg-7 animate__animated animate__fadeInRight" style="animation-delay: 0.5s;">
            <div class="card-custom p-0 overflow-hidden border">
                <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold m-0"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>RIWAYAT LAPORAN SAYA</h6>
                    <span class="badge rounded-pill bg-light text-dark px-3 py-2 border"><?= count($aspirasiData) ?> Laporan</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="bg-light small text-secondary">
                                <th class="ps-4 py-3">TANGGAL</th>
                                <th class="py-3">INFORMASI</th>
                                <th class="text-center py-3">STATUS</th>
                                <th class="text-center py-3">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($aspirasiData)): foreach ($aspirasiData as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="small fw-bold"><?= date('d M', strtotime($row['tanggal_lapor'])); ?></div>
                                    <div class="text-muted small"><?= date('Y', strtotime($row['tanggal_lapor'])); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                                    <small class="text-primary"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($row['kelas']); ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge status-<?= strtolower($row['status']); ?>">
                                        <i class="fa-solid fa-circle fa-2xs me-1"></i> <?= $row['status']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['status'] == 'Menunggu'): ?>
                                    <button class="btn-edit animate__animated animate__pulse animate__infinite" 
                                            onclick="openEditModal('<?= $row['id_aspirasi'] ?>', '<?= htmlspecialchars($row['judul_laporan']) ?>', '<?= htmlspecialchars($row['kelas']) ?>', '<?= htmlspecialchars($row['feedback']) ?>')"
                                            style="border:none; background: #f1f5f9; padding: 8px 12px; border-radius: 10px; color: #2563eb;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <?php else: ?>
                                    <span class="text-muted"><i class="fa-solid fa-lock"></i></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada aktivitas laporan terdeteksi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg animate__animated animate__zoomIn" style="border-radius: 28px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-edit me-2"></i>Update Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=edit_aspirasi" method="POST">
        <div class="modal-body px-4">
            <input type="hidden" name="id_aspirasi" id="edit_id">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">OBJEK</label>
                <input type="text" name="judul" id="edit_judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">LOKASI</label>
                <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">DESKRIPSI</label>
                <textarea name="feedback" id="edit_feedback" class="form-control" rows="4" required></textarea>
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn-submit w-100">SIMPAN PERUBAHAN</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openEditModal(id, judul, kelas, feedback) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_kelas').value = kelas;
        document.getElementById('edit_feedback').value = feedback;
        
        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();
    }
</script>
</body>
</html>