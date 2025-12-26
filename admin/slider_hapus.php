<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Ambil nama file
$q = mysqli_query($koneksi, "SELECT foto FROM slider WHERE id=$id");
$data = mysqli_fetch_assoc($q);
$file = "img/slider/" . $data['foto'];

// Hapus file fisik
if(file_exists($file)){
    unlink($file);
}

// Hapus database
mysqli_query($koneksi, "DELETE FROM slider WHERE id=$id");

header("Location: edit_konten.php?menu=beranda&pesan=deleted");
exit();
?>
