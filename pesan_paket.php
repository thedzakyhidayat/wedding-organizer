<?php
// ==========================================
// 1. BAGIAN BACKEND (PROSES MIDTRANS)
// ==========================================

// Hubungkan ke database bawaan project kamu
include 'config/koneksi.php';

// Panggil library Midtrans yang tadi sudah kamu masukkan ke folder config
require_once dirname(__FILE__) . '/config/midtrans-php-master/Midtrans.php';

// Menggunakan Server Key publik sandbox untuk keperluan latihan kuliah
\Midtrans\Config::$serverKey = 'SB-Mid-server-GllgZ96v9v69bnn_u_sAUn2v';
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// Membuat data transaksi otomatis untuk dikirim ke Midtrans
$id_order_unik = "PHWO-" . time();
$total_harga = 5000000;

$params = array(
    'transaction_details' => array(
        'order_id' => $id_order_unik,
        'gross_amount' => $total_harga,
    ),
);

// Minta token transaksi ke server Midtrans
try {
    $snapToken = \Midtrans\Snap::getSnapToken($params);
} catch (Exception $e) {
    echo "Gagal memuat token pembayaran: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Paket Wedding - Prambanan Heritage Wedding Organizer</title>
    <style>
        /* Desain layout menyalin tema cokelat-emas dari tampilan aslimu */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; background-color: #fcfbf7; }
        
        /* Sidebar Kiri */
        .sidebar { width: 250px; background-color: #5a3d28; min-height: 100vh; padding: 20px 0; color: white; }
        .sidebar-brand { text-align: center; padding: 10px 20px 20px; border-bottom: 1px solid #73523a; }
        .sidebar-brand h2 { color: #d4af37; font-size: 16px; margin-bottom: 5px; font-weight: bold; }
        .sidebar-brand span { font-size: 11px; background: white; color: #5a3d28; padding: 2px 8px; border-radius: 5px; font-weight: bold; }
        .menu-list { list-style: none; margin-top: 20px; }
        .menu-list li a { display: block; padding: 15px 20px; color: #dcd1c4; text-decoration: none; font-size: 15px; font-weight: 500; }
        .menu-list li.active a { background-color: #472f1e; color: #d4af37; border-left: 4px solid #d4af37; }
        .menu-list li a:hover { background-color: #472f1e; color: white; }
        .menu-list li.logout a { color: #e74c3c; margin-top: 50px; }

        /* Konten Utama Halaman */
        .main-content { flex: 1; padding: 40px; }
        .header-title h1 { color: #5a3d28; font-size: 28px; margin-bottom: 5px; }
        .header-title p { color: #777; font-size: 14px; margin-bottom: 30px; }
        
        /* Flexbox Pembungkus Form & Catatan */
        .flex-container { display: flex; gap: 30px; align-items: flex-start; }
        
        /* Box Form Pemesanan */
        .card-form { flex: 1.2; background: white; border: 1px solid #e2dbd5; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-header { padding: 20px; border-bottom: 2px solid #d4af37; font-weight: bold; color: #5a3d28; font-size: 18px; }
        .card-body { padding: 25px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: bold; color: #5a3d28; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; background-color: #fafafa; }
        .form-control:focus { outline: none; border-color: #d4af37; background-color: #fff; }
        
        /* Tombol Emas Utama */
        .btn-submit { width: 100%; padding: 14px; background-color: #d4af37; color: #5a3d28; border: none; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.3s; }
        .btn-submit:hover { background-color: #c29d2b; color: white; }

        /* Box Info Kanan */
        .card-info { flex: 1; background: white; border: 1px solid #e2dbd5; border-radius: 8px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .info-title { display: flex; align-items: center; gap: 8px; font-weight: bold; color: #c0392b; margin-bottom: 15px; font-size: 16px; }
        .card-info ul { list-style: none; }
        .card-info ul li { font-size: 13.5px; color: #555; margin-bottom: 15px; line-height: 1.6; position: relative; padding-left: 20px; }
        .card-info ul li::before { content: "•"; color: #d4af37; font-weight: bold; font-size: 18px; position: absolute; left: 0; top: -2px; }
        .badge-status { background-color: #f1c40f; color: #333; padding: 3px 8px; font-size: 11px; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h2>Prambanan Heritage WO</h2>
            <span>KLIEN</span>
        </div>
        <ul class="menu-list">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li class="active"><a href="pesan_paket.php">Pesan Paket Wedding</a></li>
            <li><a href="riwayat_pesanan.php">Riwayat Pemesanan</a></li>
            <li class="logout"><a href="logout.php">Keluar (Logout)</a></li>
        </ul>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <div class="header-title">
            <h1>Form Pemesanan Paket Wedding</h1>
            <p>Pilih konsep pernikahan adat Jawa impian Anda dengan praktis secara mandiri lewat Prambanan Heritage Wedding Organizer.</p>
        </div>

        <div class="flex-container">
            <!-- SEBELAH KIRI: FORM INPUT -->
            <div class="card-form">
                <div class="card-header">Detail Pemesanan</div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="paket">Pilih Paket Wedding</label>
                            <select id="paket" name="paket" class="form-control">
                                <option value="">-- Silakan Pilih Paket --</option>
                                <option value="1">Paket Tradisional Prambanan - Rp 5.000.000</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal Acara Pernikahan</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control">
                        </div>
                        
                        <!-- Tombol Emas Utama -->
                        <button type="submit" id="kirim-pesanan" class="btn-submit">Kirim Form Pemesanan</button>
                    </form>
                </div>
            </div>

            <!-- SEBELAH KANAN: CATATAN INFORMASI -->
            <div class="card-info">
                <div class="info-title">📌 Catatan Penting untuk Calon Pengantin</div>
                <ul>
                    <li>Silakan periksa ketersediaan tanggal gedung terlebih dahulu sebelum mengirim form.</li>
                    <li>Setelah mengirim form pemesanan, status pemesanan Anda akan berstatus <span class="badge-status">BELUM LUNAS</span>.</li>
                    <li>Sistem mendukung pembayaran instan via otomatis lewat scan QRIS maupun akun Virtual Account transfer bank.</li>
                    <li>Validasi perubahan status pesanan akan diproses otomatis di menu riwayat pesanan setelah pembayaran diselesaikan.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ==========================================
    2. BAGIAN FRONTEND (SCRIPT POP-UP MIDTRANS)
    ========================================== -->
    
    <!-- Menggunakan Client Key publik sandbox untuk keperluan latihan kuliah -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-39fG-b48Bv66Qz_8"></script>

    <script type="text/javascript">
        var btnKirim = document.getElementById('kirim-pesanan');

        btnKirim.addEventListener('click', function (e) {
            e.preventDefault(); 

            // Panggil jendela pembayaran Snap Midtrans memakai token dari PHP di atas
            window.snap.pay('<?php echo $snapToken; ?>', {
                onSuccess: function(result) {
                    alert("Pembayaran Sukses! Selamat, pesanan Anda berhasil diproses.");
                    console.log(result);
                    window.location.href = "riwayat_pesanan.php";
                },
                onPending: function(result) {
                    alert("Token pembayaran dibuat. Silakan selesaikan pembayaran QRIS / VA Anda!");
                    console.log(result);
                    window.location.href = "riwayat_pesanan.php";
                },
                onError: function(result) {
                    alert("Aduh, pembayaran Anda gagal dilakukan.");
                    console.log(result);
                },
                onClose: function() {
                    alert('Anda menutup halaman pembayaran sebelum selesai.');
                }
            });
        });
    </script>
</body>
</html>