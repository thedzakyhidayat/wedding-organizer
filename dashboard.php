<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Prambanan Heritage WO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Georgia', serif; }
        .sidebar { background-color: #5C3A21; min-height: 100vh; color: white; border-right: 3px solid #D4AF37; }
        .sidebar a { color: #dfd5c6; text-decoration: none; display: block; padding: 12px 20px; font-weight: bold; }
        .sidebar a:hover, .sidebar a.active { background-color: #422917; color: #D4AF37; }
        .card-custom { border-top: 4px solid #D4AF37 !important; }
        .text-sogan { color: #5C3A21; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 p-0 sidebar">
            <div class="text-center py-4 border-bottom" style="border-color: rgba(212,175,55,0.3) !important;">
                <h5 class="fw-bold mb-0" style="color: #D4AF37;">Prambanan Heritage WO</h5>
                <small class="badge bg-light text-dark mt-2 text-uppercase"><?= $role; ?></small>
            </div>
            <div class="mt-3">
                <a href="dashboard.php" class="active">🏠 Dashboard</a>
                
                <?php if ($role == 'super_admin' || $role == 'admin'): ?>
                    <a href="paket_wedding.php">📦 Data Paket</a>
                    <a href="transaksi.php">💸 Transaksi WO</a>
                    <a href="laporan.php">📋 Cetak Laporan</a>
                <?php endif; ?>

                <?php if ($role == 'klien'): ?>
                    <a href="pesan_paket.php">🛒 Pesan Paket Wedding</a>
                    <a href="riwayat_pesanan.php">📜 Riwayat Pemesanan</a>
                <?php endif; ?>
                
                <hr style="border-color: rgba(212,175,55,0.3);">
                <a href="logout.php" class="text-danger">🚪 Keluar (Logout)</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h2 class="fw-bold text-sogan">Sugeng Rawuh, <?= $nama; ?>!</h2>
                <div class="text-muted"><?= date('l, d F Y'); ?></div>
            </div>

            <!-- Bagian Khusus Admin -->
            <?php if ($role == 'super_admin' || $role == 'admin'): ?>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm card-custom bg-white">
                            <div class="card-body p-4">
                                <h6 class="text-muted text-uppercase fw-bold">Total Transaksi</h6>
                                <h2 class="fw-bold text-sogan mt-2"><?= mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi"))['total']; ?> Pasangan</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm card-custom mb-4">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="fw-bold text-sogan">📋 Pantauan Pembayaran Klien</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Klien</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM transaksi");
                                while($t = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $t['nama_klien']; ?></td>
                                    <td>
                                        <span class="badge bg-<?= ($t['status_bayar'] == 'Lunas') ? 'success' : 'warning'; ?>">
                                            <?= $t['status_bayar']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="update_status.php?id=<?= $t['id_transaksi']; ?>" class="btn btn-sm btn-outline-primary">Update Status</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bagian Khusus Klien -->
            <?php if ($role == 'klien'): ?>
                <div class="card shadow-sm card-custom bg-white p-4 mb-4">
                    <h4 class="fw-bold text-sogan mb-3">Langkah Mudah Mewujudkan Pernikahan Impian Anda:</h4>
                    <ol class="lead fs-6" style="line-height: 2;">
                        <li>Buka menu <strong class="text-sogan">Pesan Paket Wedding</strong> di sebelah kiri.</li>
                        <li>Pilih paket dekorasi & catering adat Jawa klasik yang Anda inginkan.</li>
                        <li>Isi tanggal acara beserta detail lokasi pemesanan.</li>
                        <li>Lakukan konfirmasi pembayaran DP/Lunas ke admin via WhatsApp untuk validasi pemesanan.</li>
                    </ol>
                </div>
                <div class="alert alert-warning border-0 shadow-sm">
                    ✨ <strong>Butuh Konsultasi Kilat?</strong> Hubungi tim Pranoto Coro kami secara gratis kapan pun melalui tombol WhatsApp di halaman utama.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>