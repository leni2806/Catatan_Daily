<?php 
include 'config/koneksi.php';
include 'layout/header.php'; 
?>

<h2 class="mb-4 text-center text-pink fw-bold"> Daftar Catatan Harian </h2>

<a href="data/tambah.php" class="btn btn-add mb-3">+ Tambah Catatan</a>

<?php
$data = mysqli_query($conn, "SELECT * FROM catatan ORDER BY created_at DESC");

if (mysqli_num_rows($data) == 0) {
    echo "<p class='text-center text-pink fw-semibold'>Belum ada catatan.</p>";
}

while ($row = mysqli_fetch_assoc($data)) {
?>
    <div class="card p-3">
        <h4 class="card-title"><?= htmlspecialchars($row['judul']); ?></h4>
        <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])); ?></p>
        <small class="text-muted">
            Dibuat: <?= $row['created_at']; ?><br>
            Diubah: <?= $row['updated_at']; ?>
        </small>
        <div class="mt-3">
            <a href="data/edit.php?id=<?= $row['id_catatan']; ?>" class="btn-edit">Edit</a>
            <a href="data/hapus.php?id=<?= $row['id_catatan']; ?>" 
               class="btn-delete" 
               onclick="return confirm('Yakin hapus catatan?')">Hapus</a>
        </div>
    </div>
<?php
}
?>

<?php include 'layout/footer.php'; ?>
