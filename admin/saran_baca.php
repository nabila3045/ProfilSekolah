<?php
include "../config/koneksi.php";
include "../inc/header.php";

$id = $_GET['id'] ?? 0;

// tandai dibaca
mysqli_query($koneksi, "UPDATE saran SET status='dibaca' WHERE id='$id'");

$s = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM saran WHERE id='$id'")
);
?>

<div class="container my-5" style="max-width:700px;">
    <a href="saran.php">← Kembali</a>

    <h4 class="mt-3">Detail Saran</h4>

    <div class="card mt-3">
        <div class="card-body">
            <p><b>Nama:</b> <?= htmlspecialchars($s['nama']) ?></p>
            <p><b>Email:</b> <?= $s['email'] ?: '-' ?></p>
            <hr>
            <p><?= nl2br(htmlspecialchars($s['isi'])) ?></p>
        </div>
    </div>
</div>

<?php include "../inc/footer.php"; ?>
