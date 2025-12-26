<?php
include '../config/koneksi.php';
include '../layout/header.php';
?>

<h2 class="mb-4 text-center text-pink fw-bold">+ Tambah Catatan Baru</h2>

<form action="simpan.php" method="post" class="mx-auto" style="max-width: 600px;">
    <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" required>
    </div>
    <div class="mb-3">
        <label for="isi" class="form-label">Isi Catatan</label>
        <textarea class="form-control" id="isi" name="isi" rows="6" required></textarea>
    </div>
    <input type="hidden" name="id_catatan" value="">
    <button type="submit" class="btn btn-add">Simpan</button>
    <a href="../index.php" class="btn btn-secondary ms-2">Batal</a>
</form>

<?php include '../layout/footer.php'; ?>
