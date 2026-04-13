<?php
session_start();

// 1. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "db_elapor"; 

$db = mysqli_connect($host, $user, $pass, $db_name);

if (!$db) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// 2. ROUTING LOGIC
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

switch ($action) {
    
    // ==========================================
    // HALAMAN LOGIN & PROSES
    // ==========================================
    case 'login':
        if (isset($_SESSION['role'])) {
            header("Location: index.php?action=dashboard_" . $_SESSION['role']);
            exit();
        }
        include "views/login.php";
        break;

    case 'proses_login':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = mysqli_real_escape_string($db, $_POST['username']);
            $password = mysqli_real_escape_string($db, $_POST['password']);

            $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            $query = mysqli_query($db, $sql);
            $user = mysqli_fetch_assoc($query);

            if ($user) {
                $roleInput = strtolower($user['role']);
                $role = ($roleInput == 'user') ? 'user' : 'admin';

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['role']    = $role; 
                
                header("Location: index.php?action=dashboard_" . $role);
                exit();
            } else {
                header("Location: index.php?action=login&pesan=gagal");
                exit();
            }
        }
        break;

    case 'proses_registrasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama     = mysqli_real_escape_string($db, $_POST['nama']);
            $username = mysqli_real_escape_string($db, $_POST['username']);
            $password = mysqli_real_escape_string($db, $_POST['password']);
            $role = 'user'; 

            $sql = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";
            
            if (mysqli_query($db, $sql)) {
                header("Location: index.php?action=login&pesan=registrasi_berhasil");
            } else {
                echo "Gagal Registrasi: " . mysqli_error($db);
            }
        }
        break;

    // ==========================================
    // DATA USER / SISWA (ADMIN ONLY)
    // ==========================================
    case 'data_siswa':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        $query = mysqli_query($db, "SELECT * FROM users ORDER BY role ASC");
        $usersData = [];
        while ($row = mysqli_fetch_assoc($query)) { $usersData[] = $row; }
        include "views/data_siswa.php";
        break;

    case 'tambah_user_admin':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama     = mysqli_real_escape_string($db, $_POST['nama']);
            $username = mysqli_real_escape_string($db, $_POST['username']);
            $password = mysqli_real_escape_string($db, $_POST['password']);
            $role     = mysqli_real_escape_string($db, $_POST['role']);

            $sql = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";
            if (mysqli_query($db, $sql)) {
                header("Location: index.php?action=data_siswa&pesan=sukses");
            }
        }
        break;

    case 'hapus_user':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { exit(); }
        $id = mysqli_real_escape_string($db, $_GET['id']);
        mysqli_query($db, "DELETE FROM users WHERE id_user = '$id'");
        header("Location: index.php?action=data_siswa&pesan=hapus");
        break;

    // ==========================================
    // DASHBOARD ADMIN & LAPORAN
    // ==========================================
    case 'dashboard_admin':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        $sql = "SELECT a.*, u.nama FROM aspirasi a 
                JOIN users u ON a.id_user = u.id_user 
                ORDER BY a.id_aspirasi DESC";
        $query = mysqli_query($db, $sql);
        $aspirasiData = [];
        while ($row = mysqli_fetch_assoc($query)) { $aspirasiData[] = $row; }
        include "views/dashboard_admin.php";
        break;

    case 'rekap_laporan':
        $sql = "SELECT a.*, u.nama FROM aspirasi a 
                JOIN users u ON a.id_user = u.id_user 
                ORDER BY a.tanggal_lapor DESC";
        $query = mysqli_query($db, $sql);
        $aspirasiData = [];
        while ($row = mysqli_fetch_assoc($query)) { $aspirasiData[] = $row; }
        include "views/rekap_laporan.php";
        break;

    case 'update_status':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_aspirasi = mysqli_real_escape_string($db, $_POST['id_aspirasi']);
            $status = mysqli_real_escape_string($db, $_POST['status']);
            $feedback_admin = mysqli_real_escape_string($db, $_POST['feedback_admin']);

            $sql = "UPDATE aspirasi SET status = '$status', feedback_admin = '$feedback_admin' WHERE id_aspirasi = '$id_aspirasi'";
            if (mysqli_query($db, $sql)) {
                header("Location: index.php?action=dashboard_admin&pesan=update_sukses");
            } else {
                echo "Gagal Update: " . mysqli_error($db);
            }
        }
        break;

    case 'hapus_aspirasi':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_aspirasi = mysqli_real_escape_string($db, $_POST['id_aspirasi']);
            mysqli_query($db, "DELETE FROM aspirasi WHERE id_aspirasi = '$id_aspirasi'");
            header("Location: index.php?action=dashboard_admin&pesan=hapus_sukses");
        }
        break;

    // ==========================================
    // DASHBOARD USER & ASPIRASI (FITUR SISWA)
    // ==========================================
    case 'dashboard_user':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
            header("Location: index.php?action=login");
            exit();
        }
        // Dashboard sekarang hanya menampilkan form input
        include "views/dashboard_user.php";
        break;

    case 'histori_user':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
            header("Location: index.php?action=login");
            exit();
        }
        $id_user = $_SESSION['id_user'];
        // Mengambil data laporan khusus milik user yang sedang login
        $query = mysqli_query($db, "SELECT * FROM aspirasi WHERE id_user = '$id_user' ORDER BY id_aspirasi DESC");
        $aspirasiData = [];
        while ($row = mysqli_fetch_assoc($query)) { $aspirasiData[] = $row; }
        
        include "views/histori_user.php";
        break;

    case 'simpan_aspirasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_user = $_SESSION['id_user'];
            $judul = mysqli_real_escape_string($db, $_POST['judul']);
            $kelas = mysqli_real_escape_string($db, $_POST['kelas']);
            $feedback = mysqli_real_escape_string($db, $_POST['feedback']);
            $sql = "INSERT INTO aspirasi (id_user, judul_laporan, kelas, feedback, tanggal_lapor, status) 
                    VALUES ('$id_user', '$judul', '$kelas', '$feedback', NOW(), 'Menunggu')";
            mysqli_query($db, $sql);
            
            // REDIRECT KE HISTORI agar user bisa lihat laporannya masuk
            header("Location: index.php?action=histori_user&pesan=sukses");
        }
        break;

    case 'edit_aspirasi':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_aspirasi = mysqli_real_escape_string($db, $_POST['id_aspirasi']);
            $judul       = mysqli_real_escape_string($db, $_POST['judul']);
            $kelas       = mysqli_real_escape_string($db, $_POST['kelas']);
            $feedback    = mysqli_real_escape_string($db, $_POST['feedback']);

            $sql = "UPDATE aspirasi SET 
                    judul_laporan = '$judul', 
                    kelas = '$kelas', 
                    feedback = '$feedback' 
                    WHERE id_aspirasi = '$id_aspirasi'";

            if (mysqli_query($db, $sql)) {
                // REDIRECT KE HISTORI setelah edit
                header("Location: index.php?action=histori_user&pesan=edit_sukses");
            } else {
                echo "Gagal Edit: " . mysqli_error($db);
            }
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?action=login");
        break;

    default:
        header("Location: index.php?action=login");
        break;
}
?>