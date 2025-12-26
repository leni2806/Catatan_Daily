<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? '';

if ($id) {
    $sql = "DELETE FROM catatan WHERE id_catatan = '$id'";
    mysqli_query($conn, $sql);
}

header('Location: ../index.php');
exit;
?>
