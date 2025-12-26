<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['upload'])){
    $nama_file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $nama_baru = time() . "_" . $nama_file;
    $folder = "img/slider/" . $nama_baru;

    if(move_uploaded_file($tmp, $folder)){
        mysqli_query($koneksi, "INSERT INTO slider (foto) VALUES ('$nama_baru')");
        header("Location: edit_konten.php?menu=beranda&pesan=uploaded");
    } else {
        echo "Gagal upload gambar!";
    }
}
?>
