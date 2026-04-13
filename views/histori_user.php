<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Laporan | E-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary: #2563eb; --bg: #f8fafc; }
        body { background-color: var(--bg); color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: #fff; border-right: 1px solid #e2e8f0; z-index: 1000;
        }
        .main-content { margin-left: 260px; padding: 40px; }

        .nav-link { color: #64748b; padding: 15px 25px; border-radius: 12px; margin: 5px 15px; transition: 0.3s; }
        .nav-link:hover { background: rgba(37, 99, 235, 0.1); color: var(--primary); }
        .nav-link.active { background: var(--primary); color: white; }

        .card-table { background: white; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); overflow: hidden; }
        
        .status-badge { 
            font-size: 0.7rem; font-weight: 800; padding: 6px 14px; 
            border-radius: 100px; text-transform: uppercase;
        }
        .status-menunggu { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .status-proses { background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }
        .status-selesai { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }

        .admin-reply {
            background: #f8fafc; border-left: 4px solid var(--primary);
            padding: 12px 15px; border-radius: 0 12px 12px 12px;
            margin-top: 10px; font-size: 0.85rem;
        }
        .admin-reply small { color: var(--primary); font-weight: 800; display: block; margin-bottom: 2px; }

        .btn-edit { border: none; background: #f1f5f9; padding: 8px 12px; border-radius: 10px; color: #2563eb; transition: 0.3s; }
        .btn-edit:hover { background: var(--primary); color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4 fw-bold text-center fs-4 text-primary">E-LAPOR</div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link" href="index.php?action=dashboard_user"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        <a class="nav-link active" href="index.php?action=histori_user"><i class="fa-solid fa-clock-rotate-left me-2"></i> Histori Laporan</a>
        <div class="mt-auto p-3 mb-4">
            <a class="nav-link text-danger" href="index.php?action=logout"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <h2 class="fw-bold">Riwayat Laporan</h2>
            <p class="text-muted">Pantau terus status perbaikan laporan kamu di sini.</p>
        </div>
        <div class="badge bg-white text-primary border p-3 rounded-pill shadow-sm">
            Total: <?= count($aspirasiData) ?> Aduan
        </div>
    </div>

    <div class="card-table animate__animated animate__fadeInUp border">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="bg-light small text-secondary">
                        <th class="ps-4 py-3">TANGGAL</th>
                        <th class="py-3">INFORMASI LAPORAN</th>
                        <th class="text-center py-3">STATUS</th>
                        <th class="text-center py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($aspirasiData)): foreach ($aspirasiData as $row): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="small fw-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_lapor'])); ?></div>
                            <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($row['kelas']); ?></small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['judul_laporan']); ?></div>
                            <div class="text-muted small">"<?= htmlspecialchars($row['feedback']); ?>"</div>
                            
                            <?php if(!empty($row['feedback_admin'])): ?>
                                <div class="admin-reply animate__animated animate__headShake">
                                    <small>BALASAN PETUGAS:</small>
                                    <?= htmlspecialchars($row['feedback_admin']); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="status-badge status-<?= strtolower($row['status']); ?>">
                                <i class="fa-solid fa-circle fa-2xs me-1"></i> <?= $row['status']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($row['status'] == 'Menunggu'): ?>
                                <button class="btn-edit" 
                                    onclick="openEditModal('<?= $row['id_aspirasi'] ?>', '<?= htmlspecialchars($row['judul_laporan']) ?>', '<?= htmlspecialchars($row['kelas']) ?>', '<?= htmlspecialchars($row['feedback']) ?>')">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            <?php else: ?>
                                <span class="text-muted"><i class="fa-solid fa-lock me-1"></i> Locked</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted">Kamu belum pernah mengirim laporan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold m-0">Revisi Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="index.php?action=edit_aspirasi" method="POST">
        <div class="modal-body px-4">
            <input type="hidden" name="id_aspirasi" id="edit_id">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">OBJEK</label>
                <input type="text" name="judul" id="edit_judul" class="form-control" style="background:#f1f5f9; border-radius:12px;" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">LOKASI</label>
                <input type="text" name="kelas" id="edit_kelas" class="form-control" style="background:#f1f5f9; border-radius:12px;" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">DESKRIPSI</label>
                <textarea name="feedback" id="edit_feedback" class="form-control" rows="4" style="background:#f1f5f9; border-radius:12px;" required></textarea>
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn btn-primary w-100 p-3 fw-bold shadow-sm" style="border-radius:15px;">SIMPAN PERUBAHAN</button>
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
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>
</body>
</html>