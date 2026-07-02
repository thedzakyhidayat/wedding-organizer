<?php
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika menggunakan settingan default Laragon
$db   = "db_wedding_organizer";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>