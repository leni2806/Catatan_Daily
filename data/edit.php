<?php
include '../config/koneksi.php';
include '../layout/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    // Kalau id tidak dikirim, redirect ke index
    header('Location: ../index.php');
    exit;
}

// Escape id supaya aman dari SQL Injection sederhana
$id_safe = mysqli_real_escape_string($conn, $id);

$query = mysqli_query($conn, "SELECT * FROM catatan WHERE id_catatan = '$id_safe'");
$catatan = mysqli_fetch_assoc($query);

if (!$catatan) {
    echo '<p class="text-center text-pink fw-semibold mt-5">Catatan tidak ditemukan.</p>';
    include '../layout/footer.php';
    exit;
}
?>

<h2 class="mb-4 text-center text-pink fw-bold">✏️ Edit Catatan</h2>

<form action="simpan.php" method="post" class="mx-auto" style="max-width: 600px;">
    <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($catatan['judul']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="isi" class="form-label">Isi Catatan</label>
        <textarea class="form-control" id="isi" name="isi" rows="6" required><?= htmlspecialchars($catatan['isi']); ?></textarea>
    </div>
    <input type="hidden" name="id_catatan" value="<?= $catatan['id_catatan']; ?>">
    <button type="submit" class="btn btn-add">Update</button>
    <a href="../index.php" class="btn btn-secondary ms-2">Batal</a>
</form>

<?php include '../layout/footer.php'; ?>
