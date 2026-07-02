<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// Proses simpan perubahan
if (isset($_POST['simpan'])) {
    $status_baru = $_POST['status_bayar']; // Sesuaikan dengan name di bawah
    mysqli_query($koneksi, "UPDATE transaksi SET status_bayar='$status_baru' WHERE id_transaksi='$id'");
    header("Location: dashboard.php");
    exit;
}

// Ambil data lama
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id'");
$t = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Update Status Pembayaran</title>
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card p-4 shadow">
            <h4 class="fw-bold mb-4">Update Status Pembayaran</h4>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Klien:</label>
                    <input type="text" class="form-control" value="<?= $t['nama_klien']; ?>" disabled>
                </div>
                <div class="mb-3">
                    <label>Pilih Status Baru:</label>
                    <!-- Pastikan name-nya adalah 'status_bayar' sesuai kolom database -->
                    <select name="status_bayar" class="form-select">
                        <option value="Belum Lunas" <?= ($t['status_bayar'] == 'Belum Lunas') ? 'selected' : ''; ?>>Belum Lunas</option>
                        <option value="DP" <?= ($t['status_bayar'] == 'DP') ? 'selected' : ''; ?>>DP</option>
                        <option value="Lunas" <?= ($t['status_bayar'] == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                    </select>
                </div>
                <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>