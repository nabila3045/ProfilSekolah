<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$q_footer = mysqli_query($koneksi, "SELECT * FROM footer LIMIT 1");
$footer   = $q_footer ? mysqli_fetch_assoc($q_footer) : null;

if(isset($_POST['simpan'])){
    $teks = mysqli_real_escape_string($koneksi, $_POST['teks_kiri']);
    $maps = mysqli_real_escape_string($koneksi, $_POST['maps_embed']);

    if($footer){
        $id = (int)$footer['id'];
        mysqli_query($koneksi, "UPDATE footer 
                                SET teks_kiri='$teks', maps_embed='$maps'
                                WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO footer (teks_kiri, maps_embed)
                                VALUES ('$teks', '$maps')");
    }

    header("Location: edit_footer.php?msg=sukses");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Footer</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f1f1f1;padding:20px;}
        .box{background:#fff;padding:20px;max-width:900px;margin:auto;
             border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,.15);}
        h2{text-align:center;margin-top:0;}
        .back-link{display:inline-block;margin-bottom:10px;text-decoration:none;
                   background:#6c757d;color:#fff;padding:6px 12px;border-radius:6px;font-size:14px;}
        .alert{padding:10px;margin:10px 0;background:#d4edda;color:#155724;
               border-left:5px solid #28a745;border-radius:4px;}
        .form-group{margin-bottom:12px;}
        label{display:block;font-weight:bold;margin-bottom:4px;}
        textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;box-sizing:border-box;}
        textarea.teks{height:120px;}
        textarea.maps{height:120px;font-family:monospace;font-size:13px;}
        small{font-size:12px;color:#666;}
        button{padding:8px 18px;background:#007bff;border:none;color:#fff;border-radius:5px;cursor:pointer;}
        button:hover{background:#0056b3;}
    </style>
</head>
<body>
<div class="box">
    <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    <h2>Edit Footer</h2>

    <?php if(isset($_GET['msg']) && $_GET['msg']=='sukses'): ?>
        <div class="alert">Footer berhasil disimpan.</div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Konten Footer (alamat, kontak, dll)</label>
            <textarea name="teks_kiri" class="teks"><?php
                echo $footer ? htmlspecialchars($footer['teks_kiri']) : "";
            ?></textarea>
            <small>Isi alamat sekolah, kontak, dll. Bisa pakai &lt;br&gt; untuk ganti baris.</small>
        </div>

        <div class="form-group">
            <label>Kode Embed Google Maps</label>
            <textarea name="maps_embed" class="maps"><?php
                echo $footer ? htmlspecialchars($footer['maps_embed']) : "";
            ?></textarea>
            <small>Cara: Google Maps → Bagikan → Sematkan peta → copy kode &lt;iframe&gt;.</small>
        </div>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>
</body>
</html>
