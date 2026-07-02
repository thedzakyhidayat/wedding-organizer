<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$sukses = "";
$error  = "";

if (isset($_POST['register'])) {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    
    // Cek apakah username sudah terpakai
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar! Sila pilih username liyane.";
    } else {
        // Daftarkan user baru dengan role otomatis sebagai 'klien'
        $query_ins = "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama_lengkap', 'klien')";
        if (mysqli_query($koneksi, $query_ins)) {
            $sukses = "Akun kasil digawe! Mangga <a href='login.php' class='fw-bold text-dark'>Mlebet (Login)</a>.";
        } else {
            $error = "Gagal membuat akun: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Klien - WO Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Playfair Display', 'Georgia', serif; }
        .register-container { max-width: 450px; margin-top: 80px; }
        .card { border: 2px solid #D4AF37; }
        .bg-jawa { background-color: #5C3A21 !important; border-bottom: 3px solid #D4AF37; }
        .btn-emas { background-color: #D4AF37 !important; border-color: #D4AF37 !important; color: #333 !important; font-weight: bold; }
        .btn-emas:hover { background-color: #B8952E !important; color: #fff !important; }
    </style>
</head>
<body>

<div class="container register-container shadow-sm">
    <div class="card">
        <div class="card-header bg-jawa text-white text-center py-4">
            <h4 class="mb-0" style="letter-spacing: 1px;">Daftar Akun Anyar</h4>
            <small style="color: #D4AF37; font-style: italic;">Prambanan Wedding Organizer</small>
        </div>
        <div class="card-body p-4 bg-white">
            
            <?php if($sukses): ?> <div class="alert alert-success text-center"><?= $sukses; ?></div> <?php endif; ?>
            <?php if($error): ?> <div class="alert alert-danger text-center"><?= $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #5C3A21;">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap Anda" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #5C3A21;">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Buat username baru" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #5C3A21;">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                </div>
                <button type="submit" name="register" class="btn btn-emas w-100 py-2 text-uppercase mt-2 shadow-sm">Daftar Akun</button>
                <div class="text-center mt-3">
                    <small class="text-muted">Sampun gadhah akun? <a href="login.php" style="color: #5C3A21; font-weight: bold;">Mlebet mriki</a></small>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>