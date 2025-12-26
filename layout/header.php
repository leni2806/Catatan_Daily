<?php
// cek lokasi file yang panggil header
$cssPath = 'assets/style.css'; // default untuk file di root
// jika file ini dipanggil dari folder 'data', pakai path naik satu folder
if (strpos($_SERVER['SCRIPT_NAME'], '/data/') !== false) {
    $cssPath = '../assets/style.css';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Catatan Harian</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $cssPath ?>" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-pink bg-pink mb-4">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="<?= (strpos($_SERVER['SCRIPT_NAME'], '/data/') !== false) ? '../index.php' : 'index.php' ?>"> Catatan Harian 🪵</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-white" href="<?= (strpos($_SERVER['SCRIPT_NAME'], '/data/') !== false) ? '../index.php' : 'index.php' ?>">Daftar Catatan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="<?= (strpos($_SERVER['SCRIPT_NAME'], '/data/') !== false) ? 'tambah.php' : 'data/tambah.php' ?>">Tambah Catatan</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
