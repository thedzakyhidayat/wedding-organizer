<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

$sukses = "";
$error  = "";

if (isset($_POST['simpan'])) {
    $id_paket  = $_POST['id_paket']; 
    $nama_paket= mysqli_real_escape_string($koneksi, $_POST['nama_paket']);
    $harga     = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $fasilitas = mysqli_real_escape_string($koneksi, $_POST['fasilitas']);

    if (empty($id_paket)) {
        $query = "INSERT INTO paket_wedding (nama_paket, harga, deskripsi, fasilitas) VALUES ('$nama_paket', '$harga', '$deskripsi', '$fasilitas')";
        if (mysqli_query($koneksi, $query)) { $sukses = "Paket baru berhasil ditambahkan!"; } 
        else { $error = "Gagal menambah paket: " . mysqli_error($koneksi); }
    } else {
        $query = "UPDATE paket_wedding SET nama_paket='$nama_paket', harga='$harga', deskripsi='$deskripsi', fasilitas='$fasilitas' WHERE id_paket='$id_paket'";
        if (mysqli_query($koneksi, $query)) { $sukses = "Data paket berhasil diperbarui!"; } 
        else { $error = "Gagal memperbarui paket: " . mysqli_error($koneksi); }
    }
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id_hapus = $_GET['id'];
    $query = "DELETE FROM paket_wedding WHERE id_paket='$id_hapus'";
    if (mysqli_query($koneksi, $query)) { $sukses = "Paket berhasil dihapus!"; } 
    else { $error = "Gagal menghapus paket: " . mysqli_error($koneksi); }
}

$edit_id = $edit_nama = $edit_harga = $edit_deskripsi = $edit_fasilitas = "";
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit') {
    $id_edit = $_GET['id'];
    $query = "SELECT * FROM paket_wedding WHERE id_paket='$id_edit'";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $edit_id        = $row['id_paket'];
        $edit_nama      = $row['nama_paket'];
        $edit_harga     = $row['harga'];
        $edit_deskripsi = $row['deskripsi'];
        $edit_fasilitas = $row['fasilitas'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Paket - WO Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FDFBF7; font-family: 'Playfair Display', 'Georgia', serif; }
        .navbar-jawa { background-color: #5C3A21 !important; border-bottom: 4px solid #D4AF37; }
        .text-emas { color: #D4AF37 !important; }
        .card-jawa { border: 1px solid #5C3A21; }
        .header-jawa { background-color: #5C3A21 !important; color: white !important; border-bottom: 2px solid #D4AF37; }
        .header-emas { background-color: #D4AF37 !important; color: #333 !important; font-weight: bold; }
        .btn-jawa-emas { background-color: #D4AF37 !important; color: #333 !important; font-weight: bold; border: none; }
        .btn-jawa-emas:hover { background-color: #B8952E !important; color: white !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-jawa shadow mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Prambanan <span class="text-emas">WO</span></a>
    <div class="navbar-nav ms-auto">
        <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
        <a class="nav-link text-white" href="transaksi.php">Transaksi</a>
        <a class="nav-link text-white" href="laporan.php">Laporan</a>
        <a class="nav-link active text-emas fw-bold" href="paket_wedding.php">✦ Kelola Paket (CRUD)</a>
        <a class="nav-link text-danger" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <h2 style="color: #5C3A21;">Kelola Master Paket Pernikahan</h2>
    <hr style="border-color: #D4AF37;">

    <?php if($sukses): ?> <div class="alert alert-success"><?= $sukses; ?></div> <?php endif; ?>
    <?php if($error): ?> <div class="alert alert-danger"><?= $error; ?></div> <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm card-jawa">
                <div class="card-header header-jawa fw-bold">
                    <?= !empty($edit_id) ? "✦ Edit Paket Busana & Dekor" : "✦ Tambah Paket Anyar" ?>
                </div>
                <div class="card-body bg-white">
                    <form method="POST" action="paket_wedding.php">
                        <input type="hidden" name="id_paket" value="<?= $edit_id; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Paket</label>
                            <input type="text" name="nama_paket" class="form-control" value="<?= $edit_nama; ?>" required placeholder="Contoh: Paket Jogja Paes Ageng">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= $edit_harga; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2"><?= $edit_deskripsi; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fasilitas Paket</label>
                            <textarea name="fasilitas" class="form-control" rows="3" required placeholder="Tarangan dekorasi, rias pengantin, catering..."><?= $edit_fasilitas; ?></textarea>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-jawa-emas w-100 shadow-sm">
                            <?= !empty($edit_id) ? "Update Data" : "Simpan Paket" ?>
                        </button>
                        <?php if(!empty($edit_id)): ?>
                            <a href="paket_wedding.php" class="btn btn-light w-100 mt-2 border">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm card-jawa">
                <div class="card-header header-emas">Daftar Paket Aktif</div>
                <div class="card-body p-0 bg-white">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark" style="background-color: #3e2514;">
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Harga Resmi</th>
                                <th>Fasilitas Elegan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query  = "SELECT * FROM paket_wedding ORDER BY id_paket DESC";
                            $result = mysqli_query($koneksi, $query);
                            $no     = 1;
                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>".$no++."</td>";
                                    echo "<td class='fw-bold' style='color:#5C3A21;'>".$row['nama_paket']."</td>";
                                    echo "<td class='text-success fw-bold'>Rp ".number_format($row['harga'], 0, ',', '.')."</td>";
                                    echo "<td><small class='text-muted'>".$row['fasilitas']."</small></td>";
                                    echo "<td class='text-center'>
                                            <a href='paket_wedding.php?aksi=edit&id=".$row['id_paket']."' class='btn btn-sm btn-warning mb-1'>Edit</a> 
                                            <a href='paket_wedding.php?aksi=hapus&id=".$row['id_paket']."' class='btn btn-sm btn-danger mb-1' onclick='return confirm(\"Yakin hapus paket?\")'>Hapus</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-3'>Kosong, mangga tambah paket riyen.</td></tr>";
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