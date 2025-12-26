<?php
include "../config/koneksi.php";

$visi = $_POST['visi'];
$misi = $_POST['misi'];

if(!empty($_FILES['foto']['name'])){
    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);

    mysqli_query($koneksi, "UPDATE visi_misi SET visi='$visi', misi='$misi', foto='$foto' WHERE id=1");
}else{
    mysqli_query($koneksi, "UPDATE visi_misi SET visi='$visi', misi='$misi' WHERE id=1");
}

header("Location: edit_visi_misi.php?ok=1");
