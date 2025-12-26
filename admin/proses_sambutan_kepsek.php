<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $isi  = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kepsek']);

    // ambil foto lama
    $old = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT foto FROM sambutan_kepsek LIMIT 1")
    );
    $foto = $old['foto'];

    // upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = time().'_'.$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);
    }

    mysqli_query($koneksi, "
        UPDATE sambutan_kepsek SET
        isi='$isi',
        nama_kepsek='$nama',
        foto='$foto'
        WHERE id=1
    ");

    header("Location: edit_sambutan_kepsek.php?ok=1");
    exit;
}
