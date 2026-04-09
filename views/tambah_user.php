<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User | E-ADMIN Animated</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root { --primary: #2563eb; --bg: #f1f5f9; }
        body { background-color: var(--bg); font-family: 'Inter', sans-serif; display: flex; align-items: center; min-height: 100vh; }
        .card-custom { 
            border: none; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); 
            background: white; overflow: hidden;
        }
        .form-control, .form-select { 
            border-radius: 12px; padding: 12px; border: 2px solid #f1f5f9; background: #f8fafc; transition: 0.3s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: none; background: #fff; }
        .btn-primary { 
            border-radius: 12px; padding: 12px; font-weight: 700; background: var(--primary); border: none;
            transition: 0.4s;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card-custom p-4 p-md-5 animate__animated animate__fadeInUp">
                    <div class="text-center mb-4">
                        <div class="bg-primary-subtle text-primary d-inline-block p-3 rounded-circle mb-3">
                            <i class="fa-solid fa-user-plus fa-2xl"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Tambah Pengguna</h3>
                        <p class="text-muted">Daftarkan akun admin atau siswa baru</p>
                    </div>

                    <form action="index.php?action=tambah_user_admin" method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold text-secondary mb-2">NAMA LENGKAP</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-secondary mb-2">USERNAME</label>
                            <input type="text" name="username" class="form-control" placeholder="Username untuk login" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-secondary mb-2">PASSWORD</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-secondary mb-2">HAK AKSES (ROLE)</label>
                            <select name="role" class="form-select" required>
                                <option value="user">Siswa (User)</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">SIMPAN USER</button>
                        <a href="index.php?action=data_siswa" class="btn btn-light w-100 text-muted" style="border-radius: 12px;">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>