<?php
include "../config/koneksi.php";
include "../inc/header.php";

$data = mysqli_query($koneksi, "SELECT * FROM kritik_saran ORDER BY created_at DESC");
?>

<div class="container my-5">
    <h3>Kritik & Saran</h3>

    <table class="table table-bordered mt-3">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
        </tr>

        <?php $no=1; while($d = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['email'] ?></td>
            <td><?= nl2br($d['pesan']) ?></td>
            <td><?= $d['created_at'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include "../inc/footer.php"; ?>
