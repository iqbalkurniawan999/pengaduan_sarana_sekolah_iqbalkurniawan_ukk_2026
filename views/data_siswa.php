<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna | E-ADMIN Animated</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary: #2563eb; --bg: #f1f5f9; }
        body { background-color: var(--bg); font-family: 'Inter', sans-serif; overflow-x: hidden; }

        /* --- SIDEBAR GLASSMORPHISM --- */
        .sidebar { 
            width: 250px; height: 100vh; position: fixed; 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(226, 232, 240, 0.8); 
            z-index: 1000;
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

        /* --- NAV LINK ANIMATION --- */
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

        /* --- CARD & TABLE STYLING --- */
        .card-table { 
            background: white; border: none; border-radius: 24px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
            transition: all 0.5s ease;
        }
        
        .role-badge { 
            font-size: 0.7rem; font-weight: 800; padding: 6px 14px; 
            border-radius: 100px; text-transform: uppercase;
            display: inline-block; transition: 0.3s;
        }
        .role-badge:hover { transform: scale(1.1) rotate(2deg); }
        .role-admin { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .role-user { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

        .btn-add { 
            background: var(--primary); color: white; border: none; 
            padding: 12px 24px; border-radius: 14px; font-weight: 700; 
            transition: all 0.4s ease;
        }
        .btn-add:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            color: white;
        }

        /* --- TABLE ROW ANIMATION --- */
        tbody tr { animation: fadeInRow 0.5s ease forwards; opacity: 0; transition: 0.3s; }
        <?php for($i=0; $i<15; $i++): ?>
        tbody tr:nth-child(<?= $i+1 ?>) { animation-delay: <?= 0.1 * ($i+1) ?>s; }
        <?php endfor; ?>

        @keyframes fadeInRow {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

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
        <h4 class="fw-bold text-primary mt-4"><i class="fa-solid fa-bullhorn me-2"></i>E-LAPOR</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php?action=dashboard_admin"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
        <a class="nav-link active" href="index.php?action=data_siswa"><i class="fa-solid fa-users me-2"></i> Data Siswa</a>
        <a class="nav-link" href="index.php?action=rekap_laporan"><i class="fa-solid fa-print me-2"></i> Rekap Laporan</a>
        <div class="mt-5 px-3">
            <a href="index.php?action=logout" class="btn btn-outline-danger w-100 border-0"><i class="fa-solid fa-power-off me-2"></i> Keluar</a>
        </div>
    </nav>
</div>

<div class="main-content" id="mainContent">
    <div class="d-flex justify-content-between align-items-center mb-5 no-print animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center gap-3">
            <button id="sidebarToggle" class="shadow-sm">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
            <div>
                <h3 class="fw-bold mb-0">Manajemen Pengguna</h3>
                <p class="text-muted mb-0">Data akun administrator dan siswa terdaftar.</p>
            </div>
        </div>
        <button class="btn btn-add shadow-sm animate__animated animate__fadeInRight" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            <i class="fa-solid fa-plus-circle me-2"></i> TAMBAH USER
        </button>
    </div>

    <div class="card-table bg-white p-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-secondary small border-bottom">
                        <th class="ps-4 py-3">NO</th>
                        <th class="py-3">NAMA LENGKAP</th>
                        <th class="py-3">USERNAME</th>
                        <th class="py-3">HAK AKSES</th>
                        <th class="text-center py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Ambil ID user yang sedang login dari session
                    $current_user_id = $_SESSION['id_user'] ?? null;

                    if(!empty($usersData)): $no = 1; foreach($usersData as $row): ?>
                    <tr>
                        <td class="ps-4 text-muted small">#<?= $no++; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle text-primary rounded-circle p-2 me-3" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-user fa-sm"></i>
                                </div>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($row['nama']); ?>
                                    <?php if($row['id_user'] == $current_user_id): ?>
                                        <span class="badge bg-primary ms-1" style="font-size: 10px;">ANDA</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted font-monospace small"><?= htmlspecialchars($row['username']); ?></td>
                        <td>
                            <span class="role-badge role-<?= strtolower($row['role']); ?>">
                                <i class="fa-solid fa-circle fa-2xs me-1"></i> <?= $row['role']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if($row['id_user'] == $current_user_id): ?>
                                <button class="btn btn-outline-secondary btn-sm border-0 rounded-3 p-2" title="Tidak dapat menghapus akun sendiri" disabled>
                                    <i class="fa-solid fa-user-lock"></i>
                                </button>
                            <?php else: ?>
                                <a href="index.php?action=hapus_user&id=<?= $row['id_user']; ?>" 
                                   class="btn btn-outline-danger btn-sm border-0 rounded-3 p-2" 
                                   onclick="return confirm('Hapus user ini?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Data pengguna tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg animate__animated animate__zoomIn" style="border-radius: 28px;">
      <div class="modal-header border-0 pt-4 px-4">
        <h5 class="fw-bold m-0 text-dark"><i class="fa-solid fa-user-plus me-2 text-primary"></i>Tambah Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="index.php?action=tambah_user_admin" method="POST">
        <div class="modal-body px-4">
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">NAMA LENGKAP</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama siswa/admin" required style="border-radius:14px; padding: 12px; background: #f8fafc; border: 2px solid transparent;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="Untuk login" required style="border-radius:14px; padding: 12px; background: #f8fafc; border: 2px solid transparent;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required style="border-radius:14px; padding: 12px; background: #f8fafc; border: 2px solid transparent;">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-secondary mb-2">HAK AKSES (ROLE)</label>
                <select name="role" class="form-select" style="border-radius:14px; padding: 12px; background: #f8fafc; border: 2px solid transparent;">
                    <option value="user">Siswa</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
        </div>
        <div class="modal-footer border-0 p-4 pt-0">
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:15px; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);">SIMPAN DATA USER</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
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

    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });
</script>
</body>
</html>