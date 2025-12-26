<?php
session_start();
session_destroy();

// Arahkan ke halaman utama
header("Location: http://localhost/profil-sekolah/");
exit();
?>
