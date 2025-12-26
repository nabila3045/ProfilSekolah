<?php
session_start();

// Jika belum login, paksa kembali ke login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
            padding: 20px;
        }
        .box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
            width: 450px;
            margin: auto;
            text-align: center;
        }
        .box h2 {
            margin-top: 0;
        }
        .menu-link {
            display: block;
            margin: 10px 0;
            background: #007bff;
            padding: 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .menu-link:hover {
            background: #0056b3;
        }
        .logout {
            margin-top: 20px;
            background: #dc3545;
        }
        .logout:hover {
            background: #b22d37;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Selamat datang, <?php echo $_SESSION['admin']; ?>!</h2>
    <p>Kelola Konten Website:</p>

    <a class="menu-link" href="edit_konten.php?menu=beranda">Edit Beranda</a>
    <a class="menu-link" href="edit_struktur.php">Edit Struktur Organisasi</a>
    <a class="menu-link" href="jurusan.php">Edit Jurusan</a>
    <a class="menu-link" href="prestasi.php">Edit Prestasi</a>
    <a class="menu-link" href="ekstrakurikuler.php">Edit Ekstrakurikuler</a>
    <a class="menu-link" href="dokumentasi.php">Edit Dokumentasi</a>
    <a class="menu-link" href="berita.php">Edit Berita</a>
    <a class="menu-link" href="sarpras.php">Edit Sarana &amp; Prasarana</a>
    <a class="menu-link" href="edit_footer.php">Edit Footer</a>
    <a class="menu-link" href="saran.php">Edit Kritik & Saran</a>
    <a class="menu-link" href="edit_sambutan_kepsek.php">Edit Sambutan</a>
    <a class="menu-link" href="edit_visi_misi.php">Edit Visi Misi</a>
    <a class="menu-link logout" href="logout.php">Logout</a>
</div>

</body>
</html>
