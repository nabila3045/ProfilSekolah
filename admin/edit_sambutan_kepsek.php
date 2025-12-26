<?php
include "../config/koneksi.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM sambutan_kepsek LIMIT 1")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Sambutan Kepala Sekolah</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family: system-ui, -apple-system, Segoe UI, Arial;
}

.admin-container{
    max-width:900px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 35px rgba(0,0,0,.08);
}

.btn-back{
    text-decoration:none;
    color:#2563eb;
    font-weight:600;
    display:inline-block;
    margin-bottom:15px;
}

h3{
    font-weight:700;
    margin-bottom:25px;
}
</style>
</head>

<body>

<div class="admin-container">

<a href="dashboard.php" class="btn-back">← Kembali</a>

<h3>Edit Sambutan Kepala Sekolah</h3>

<form method="POST" action="proses_sambutan_kepsek.php" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label fw-bold">Isi Sambutan</label>
        <textarea name="isi" id="editor" class="form-control" rows="10">
<?= htmlspecialchars($data['isi']); ?>
        </textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Nama Kepala Sekolah</label>
        <input type="text"
               name="nama_kepsek"
               class="form-control"
               value="<?= htmlspecialchars($data['nama_kepsek']); ?>">
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Foto Kepala Sekolah</label>
        <input type="file" name="foto" class="form-control">
        <small class="text-muted">
            Foto saat ini: <?= $data['foto']; ?>
        </small>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary px-4">
        Simpan Perubahan
    </button>

</form>

</div>

<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
CKEDITOR.replace('editor');
</script>

</body>
</html>
