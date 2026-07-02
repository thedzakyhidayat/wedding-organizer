<?php
session_start();
include 'config/koneksi.php';

// Proteksi halaman: harus login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Logika menghitung total omset (pendapatan yang sudah masuk)
$query_omset = "SELECT SUM(jumlah_bayar) AS total_omset FROM transaksi";
$result_omset = mysqli_query($koneksi, $query_omset);
$data_omset = mysqli_fetch_assoc($result_omset);
$total_omset = $data_omset['total_omset'] ?? 0;

// Logika menghitung total piutang (sisa pembayaran dari status DP/Belum Lunas)
$query_piutang = "SELECT SUM(total_harga - jumlah_bayar) AS total_piutang FROM transaksi";
$result_piutang = mysqli_query($koneksi, $query_piutang);
$data_piutang = mysqli_fetch_assoc($result_piutang);
$total_piutang = $data_piutang['total_piutang'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - WO Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Playfair Display', 'Georgia', serif; }
        .navbar-jawa { background-color: #5C3A21 !important; border-bottom: 4px solid #D4AF37; }
        .text-emas { color: #D4AF37 !important; }
        .card-jawa { border: 1px solid #5C3A21; background-color: white; }
        .header-jawa { background-color: #5C3A21 !important; color: white !important; border-bottom: 2px solid #D4AF37; }
        .btn-cetak { background-color: #D4AF37 !important; color: #333 !important; font-weight: bold; border: none; }
        .btn-cetak:hover { background-color: #B8952E !important; color: white !important; }
        
        /* Mengatur tampilan khusus saat dicetak (Print Mode) */
        @media print {
            .navbar, .btn-cetak, p.text-muted { display: none !important; }
            body { background-color: #fff; padding: 20px; }
            .card-jawa { border: none; }
            .table { border: 1px solid #000; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-jawa shadow mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Prambanan <span class="text-emas">WO</span></a>
    <div class="navbar-nav ms-auto">
        <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
        <a class="nav-link text-white" href="transaksi.php">Transaksi</a>
        <a class="nav-link active text-emas fw-bold" href="laporan.php">Laporan</a>
        <?php if ($_SESSION['role'] == 'super_admin') : ?>
            <a class="nav-link text-emas fw-bold" href="paket_wedding.php">✦ Kelola Paket (CRUD)</a>
        <?php endif; ?>
        <a class="nav-link text-danger" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 style="color: #5C3A21; margin: 0;">Serat Laporan Keuangan (Reporting)</h2>
        <!-- Tombol memicu pencetakan dokumen/PDF bawaan windows -->
        <button onclick="window.print()" class="btn btn-cetak shadow-sm px-4 py-2">🖨️ Cetak Dokumen / PDF</button>
    </div>
    <p class="text-muted">Dokumentasi pembukuan finansial resmi dari seluruh reservasi hajatan pernikahan.</p>
    <hr style="border-color: #D4AF37;">

    <!-- RINGKASAN MODAL KEUANGAN -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card p-3 shadow-sm text-center" style="border-top: 5px solid #198754;">
                <h6 class="text-muted text-uppercase small">Arta Mlebet (Total Omset Masuk)</h6>
                <h3 class="text-success fw-bold">Rp <?= number_format($total_omset, 0, ',', '.'); ?></h3>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card p-3 shadow-sm text-center" style="border-top: 5px solid #dc3545;">
                <h6 class="text-muted text-uppercase small">Sisa Piutang (Kekurangan Klien)</h6>
                <h3 class="text-danger fw-bold">Rp <?= number_format($total_piutang, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR LAPORAN UTAMA -->
    <div class="card shadow-sm card-jawa">
        <div class="card-header header-jawa fw-bold">Daftar Rekapitulasi Pembayaran Klien</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0 valign-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Nota</th>
                        <th>Nama Klien</th>
                        <th>Paket Adat</th>
                        <th>Total Biaya</th>
                        <th>Jumlah Bayar</th>
                        <th>Sisa Tagihan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT transaksi.*, paket_wedding.nama_paket 
                              FROM transaksi 
                              LEFT JOIN paket_wedding ON transaksi.id_paket = paket_wedding.id_paket 
                              ORDER BY transaksi.id_transaksi ASC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if(mysqli_num_rows($result) > 0) {
                        while($r = mysqli_fetch_assoc($result)) {
                            $sisa_tagihan = $r['total_harga'] - $r['jumlah_bayar'];
                            
                            $status_color = "text-danger";
                            if($r['status_bayar'] == 'Lunas') $status_color = "text-success fw-bold";
                            if($r['status_bayar'] == 'DP') $status_color = "text-warning fw-bold";

                            echo "<tr>";
                            echo "<td>".$no++."</td>";
                            echo "<td>".date('d/m/Y', strtotime($r['tanggal_transaksi']))."</td>";
                            echo "<td class='fw-bold'>".$r['nama_klien']."</td>";
                            echo "<td>".($r['nama_paket'] ?? 'Paket Kustom')."</td>";
                            echo "<td>Rp ".number_format($r['total_harga'], 0, ',', '.')."</td>";
                            echo "<td>Rp ".number_format($r['jumlah_bayar'], 0, ',', '.')."</td>";
                            echo "<td class='text-secondary'>Rp ".number_format($sisa_tagihan, 0, ',', '.')."</td>";
                            echo "<td class='".$status_color."'>".$r['status_bayar']."</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center py-4 text-muted'>Belum ada rekaman sirkulasi keuangan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>