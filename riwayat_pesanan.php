<?php
session_start();
include 'config/koneksi.php';

// Proteksi: Pastikan hanya user dengan role klien yang bisa mengakses
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || $_SESSION['role'] !== 'klien') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan - Prambanan WO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Georgia', serif; }
        .sidebar { background-color: #5C3A21; min-height: 100vh; color: white; border-right: 3px solid #D4AF37; }
        .sidebar a { color: #dfd5c6; text-decoration: none; display: block; padding: 12px 20px; font-weight: bold; }
        .sidebar a:hover, .sidebar a.active { background-color: #422917; color: #D4AF37; }
        .text-sogan { color: #5C3A21; }
        .badge-belum { background-color: #dc3545; color: white; }
        .badge-dp { background-color: #fd7e14; color: white; }
        .badge-lunas { background-color: #198754; color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar">
            <div class="text-center py-4 border-bottom" style="border-color: rgba(212,175,55,0.3) !important;">
                <h5 class="fw-bold mb-0" style="color: #D4AF37;">Prambanan WO</h5>
                <small class="badge bg-light text-dark mt-2 text-uppercase"><?= $_SESSION['role']; ?></small>
            </div>
            <div class="mt-3">
                <a href="dashboard.php">🏠 Dashboard</a>
                <a href="pesan_paket.php">🛒 Pesan Paket Wedding</a>
                <a href="riwayat_pesanan.php" class="active">📜 Riwayat Pemesanan</a>
                <hr style="border-color: rgba(212,175,55,0.3);">
                <a href="logout.php" class="text-danger">🚪 Keluar (Logout)</a>
            </div>
        </div>

        <div class="col-md-10 p-4">
            <div class="border-bottom pb-3 mb-4">
                <h2 class="fw-bold text-sogan">Riwayat Pemesanan Anda</h2>
                <p class="text-muted mb-0">Pantau status pengajuan pesanan dan konfirmasi pembayaran Anda di sini.</p>
            </div>

            <div class="card shadow-sm border-0 bg-white p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Tanggal Pernikahan</th>
                                <th>Total Harga</th>
                                <th>Status Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Menggabungkan (JOIN) tabel transaksi dengan paket_wedding untuk mengambil nama_paket
                            $no = 1;
                            $query_riwayat = mysqli_query($koneksi, "
                                SELECT transaksi.*, paket_wedding.nama_paket 
                                FROM transaksi 
                                JOIN paket_wedding ON transaksi.id_paket = paket_wedding.id_paket
                                WHERE transaksi.id_user = '$id_user'
                                ORDER BY transaksi.id_transaksi DESC
                            ");

                            if (mysqli_num_rows($query_riwayat) > 0) {
                                while ($row = mysqli_fetch_assoc($query_riwayat)) {
                                    // Atur warna badge status berdasarkan database kamu (Belum Lunas, DP, Lunas)
                                    $status_badge = "badge-belum";
                                    if ($row['status_bayar'] == 'DP') { $status_badge = "badge-dp"; }
                                    if ($row['status_bayar'] == 'Lunas') { $status_badge = "badge-lunas"; }
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><span class="fw-bold text-sogan"><?= $row['nama_paket']; ?></span></td>
                                        <td class="text-center"><?= date('d F Y', strtotime($row['tanggal_pernikahan'])); ?></td>
                                        <td class="text-end fw-semibold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <span class="badge <?= $status_badge; ?> px-3 py-2 text-uppercase"><?= $row['status_bayar']; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($row['status_bayar'] == 'Belum Lunas'): ?>
                                                <a href="https://wa.me/6285710422330?text=Halo%20Admin%20Prambanan%20WO,%20saya%20mau%20konfirmasi%20pembayaran%20untuk%20pesanan%20ID:%20<?= $row['id_transaksi']; ?>" target="_blank" class="btn btn-success btn-sm fw-bold">
                                                    🟢 Konfirmasi WA
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Belum ada riwayat pemesanan paket wedding.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>