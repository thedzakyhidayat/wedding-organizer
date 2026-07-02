<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['login']     = true; 
        $_SESSION['id_user']   = $row['id_user'];
        $_SESSION['username']  = $row['username'];
        $_SESSION['nama']      = $row['nama_lengkap'];
        $_SESSION['role']      = $row['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah! Periksa kembali.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Prambanan Heritage WO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Playfair Display', serif; }
        .login-card { max-width: 400px; margin: 80px auto; border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(92, 58, 33, 0.2); }
        .bg-jawa { background-color: #5C3A21 !important; border-top-left-radius: 15px; border-top-right-radius: 15px; }
        .btn-emas { background-color: #D4AF37 !important; border-color: #D4AF37 !important; color: #fff !important; font-weight: bold; }
        .btn-emas:hover { background-color: #B8952E !important; }
        .form-control:focus { border-color: #D4AF37; box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25); }
    </style>
</head>
<body>

<div class="container">
    <div class="card login-card">
        <div class="card-header bg-jawa text-white text-center py-4">
            <h4 class="mb-0 fw-bold">Prambanan Heritage</h4>
            <small style="color: #D4AF37; font-style: italic;">Mlebet Dateng Sistem</small>
        </div>
        <div class="card-body p-4">
            
            <?php if($error): ?>
                <div class="alert alert-danger text-center small"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #5C3A21;">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #5C3A21;">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required autocomplete="new-password">
                </div>
                <button type="submit" name="login" class="btn btn-emas w-100 py-2 text-uppercase mt-2">Mlebet (Login)</button>
                <div class="text-center mt-3">
                    <p class="mb-0" style="font-size: 0.9rem; color: #666;">
                        Belum punya akun? <a href="register.php" style="color: #5C3A21; font-weight: bold; text-decoration: none;">Daftar di sini</a>
                    </p>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>