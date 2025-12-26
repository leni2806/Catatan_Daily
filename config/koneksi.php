<?php
$host = "localhost";
$user = "root";   // sesuaikan username mysql kamu
$pass = "";       // sesuaikan password mysql kamu
$db   = "catatan_harian";  // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
