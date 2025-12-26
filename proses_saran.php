<?php
include "config/koneksi.php";

if (isset($_POST['kirim_saran'])) {

    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_saran']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email_saran']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['isi_saran']);

    mysqli_query($koneksi, "
        INSERT INTO kritik_saran (nama, email, pesan)
        VALUES ('$nama', '$email', '$pesan')
    ");

    header("Location: index.php#footer");
    exit;
}
