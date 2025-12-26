<?php
include "../config/koneksi.php";
include "../inc/header.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM visi_misi LIMIT 1")
);
?>

<div class="container my-5" style="max-width:900px;">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali</a>

    <h3 class="mb-4">Edit Visi & Misi</h3>

    <form method="POST" action="proses_visi_misi.php" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="fw-bold">Visi</label>
            <textarea name="visi" class="form-control" rows="4"><?php echo $data['visi']; ?></textarea>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Misi</label>
            <textarea name="misi" id="editor" class="form-control" rows="8">
                <?php echo $data['misi']; ?>
            </textarea>
        </div>

        <div class="mb-3">
            <label class="fw-bold">Foto Sekolah</label>
            <input type="file" name="foto" class="form-control">
            <small class="text-muted">Foto saat ini: <?php echo $data['foto']; ?></small>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            Simpan Perubahan
        </button>

    </form>
</div>

<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor');
</script>

<?php include "../inc/footer.php"; ?>
