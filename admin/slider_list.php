<?php
session_start();
include "../config/koneksi.php";

$slider = mysqli_query($koneksi, "SELECT * FROM slider ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Slider</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ccc; padding:10px; text-align:center; }
        img { width:150px; border-radius:8px; }
        a { text-decoration:none; padding:6px 12px; background:#dc3545; color:white; border-radius:5px; }
    </style>
</head>
<body>

<h2>Daftar Foto Slider</h2>

<a href="upload_slider.php" style="background:green;">+ Upload Foto Baru</a>

<table>
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($row = mysqli_fetch_assoc($slider)){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><img src="img/slider/<?= $row['foto']; ?>"></td>
        <td><a href="slider_hapus.php?id=<?= $row['id']; ?>">Hapus</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
