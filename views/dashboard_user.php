<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard | E-LAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary: #2563eb; --accent: #3b82f6; --bg: #f8fafc; }
        body { background-color: var(--bg); color: #334155; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
            border-right: 1px solid rgba(226, 232, 240, 0.8); z-index: 1000;
            animation: slideInLeft 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .main-content { margin-left: 260px; padding: 40px; }

        .nav-link { 
            color: #64748b; padding: 15px 25px; border-radius: 12px; 
            margin: 5px 15px; transition: all 0.4s ease; 
        }
        .nav-link:hover { background: rgba(37, 99, 235, 0.1); color: var(--primary); transform: translateX(10px); }
        .nav-link.active { background: var(--primary); color: white; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3); }

        .card-custom { 
            background: white; border: none; border-radius: 24px; 
            padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); 
        }
        .form-control { border-radius: 14px; background: #f1f5f9; border: 2px solid transparent; padding: 14px; }
        .form-control:focus { background: #fff; border-color: var(--primary); box-shadow: 0 0 0 5px rgba(37,99,235,0.1); }

        .btn-submit {
            background: var(--primary); border: none; border-radius: 15px;
            padding: 18px; color: white; font-weight: 700; transition: all 0.4s ease;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4); }

        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-100px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4 fw-bold text-center fs-4 text-primary">
        <i class="fa-solid fa-paper-plane me-2 animate__animated animate__bounce animate__infinite animate__slow"></i> E-LAPOR
    </div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link active" href="index.php?action=dashboard_user"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
        <a class="nav-link" href="index.php?action=histori_user"><i class="fa-solid fa-clock-rotate-left me-2"></i> Histori Laporan</a>
        <div class="mt-auto p-3 mb-4">
            <a class="nav-link text-danger" href="index.php?action=logout"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="card-custom mb-5 animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded-circle p-3 me-4 shadow-lg">
                <i class="fa-solid fa-user-astronaut fa-2x"></i>
            </div>
            <div>
                <h2 class="fw-bold text-dark mb-1">Halo, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
                <p class="text-muted m-0">Ada fasilitas yang bermasalah? Laporkan sekarang agar segera kami tindak lanjuti.</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9 animate__animated animate__fadeInUp">
            <div class="card-custom border">
                <h4 class="fw-bold mb-4 d-flex align-items-center">
                    <span class="p-2 bg-primary-subtle rounded-3 me-3"><i class="fa-solid fa-pen-nib text-primary"></i></span>
                    Form Aspirasi Baru
                </h4>
                <form action="index.php?action=simpan_aspirasi" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold text-secondary mb-2">OBJEK / JUDUL LAPORAN</label>
                            <input type="text" name="judul" class="form-control" placeholder="Misal: AC Rusak, Kursi Patah" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold text-secondary mb-2">LOKASI KEJADIAN</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Misal: Ruang Teori 4" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-secondary mb-2">DETAIL MASALAH</label>
                        <textarea name="feedback" class="form-control" rows="5" placeholder="Ceritakan detail kendala yang kamu alami..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit w-100 shadow-sm">KIRIM ADUAN SEKARANG <i class="fa-solid fa-paper-plane ms-2"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>