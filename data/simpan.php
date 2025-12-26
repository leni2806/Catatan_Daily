<?php
include '../config/koneksi.php';

$judul = mysqli_real_escape_string($conn, $_POST['judul']);
$isi = mysqli_real_escape_string($conn, $_POST['isi']);
$id_catatan = $_POST['id_catatan'] ?? '';

date_default_timezone_set('Asia/Jakarta');
$waktu_sekarang = date('Y-m-d H:i:s');

if ($id_catatan) {
    // Update catatan
    $sql = "UPDATE catatan SET judul = '$judul', isi = '$isi', updated_at = '$waktu_sekarang' WHERE id_catatan = '$id_catatan'";
} else {
    // Insert catatan baru
    $sql = "INSERT INTO catatan (judul, isi, created_at, updated_at) VALUES ('$judul', '$isi', '$waktu_sekarang', '$waktu_sekarang')";
}

if (mysqli_query($conn, $sql)) {
    header('Location: ../index.php');
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
