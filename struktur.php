<?php
include "config/koneksi.php";

// Ambil data struktur
$q = mysqli_query($koneksi, "SELECT * FROM struktur LIMIT 1");
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struktur Organisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#f0f0f0; font-family: Arial; }
        .container-box {
            background:white;
            padding:25px;
            border-radius:12px;
            max-width:900px;
            margin:auto;
            box-shadow:0 0 12px rgba(0,0,0,0.15);
        }
        .struktur-img {
            width:100%;
            max-height:650px;
            object-fit:contain;
            border-radius:10px;
            border:1px solid #ddd;
            margin-bottom:25px;
        }
        h2 {
            text-align:center;
            margin-bottom:25px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <div class="container-box">

        <h2>Struktur Organisasi</h2>

        <!-- TAMPILKAN GAMBAR -->
        <?php if($data['gambar'] != "") { ?>
            <img src="admin/img/struktur/<?php echo $data['gambar']; ?>" class="struktur-img">
        <?php } else { ?>
            <p style="text-align:center; color:red;">Gambar struktur belum diupload.</p>
        <?php } ?>

        <!-- TAMPILKAN DESKRIPSI -->
        <div style="margin-top:20px; font-size:16px;">
            <?php 
            if($data['deskripsi'] == ""){
                echo "<i>Belum ada deskripsi struktur organisasi.</i>";
            } else {
                echo $data['deskripsi']; 
            }
            ?>
        </div>

    </div>
</div>

</body>
</html>
