<?php
$jml = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kritik_saran")
);
?>
<a href="dashboard.php" style="
    display:inline-block;
    margin-bottom:15px;
    color:#2563eb;
    text-decoration:none;
    font-size:14px;
">
← Kembali ke Dashboard
</a>
<body style="min-height:100vh; display:flex; flex-direction:column;">
 


