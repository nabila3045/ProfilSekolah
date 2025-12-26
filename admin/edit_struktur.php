<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$q = mysqli_query($koneksi, "SELECT * FROM struktur LIMIT 1");
$data = mysqli_fetch_assoc($q);

// Jika kosong, buat 1 baris
if(!$data){
    mysqli_query($koneksi, "INSERT INTO struktur (gambar, deskripsi) VALUES ('','')");
    $q = mysqli_query($koneksi, "SELECT * FROM struktur LIMIT 1");
    $data = mysqli_fetch_assoc($q);
}

// SIMPAN
if(isset($_POST['simpan'])){
    $deskripsi = $_POST['deskripsi'];

    // Upload gambar
    if($_FILES['gambar']['name'] != ""){
        $nama = $_FILES['gambar']['name'];
        $tmp  = $_FILES['gambar']['tmp_name'];
        $baru = time() . "_" . $nama;

        move_uploaded_file($tmp, "img/struktur/" . $baru);

        mysqli_query($koneksi, "UPDATE struktur SET gambar='$baru' WHERE id=1");
    }

    mysqli_query($koneksi, "UPDATE struktur SET deskripsi='$deskripsi' WHERE id=1");
    $pesan = "Struktur Organisasi berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Struktur Organisasi</title>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <style>
        body { 
            font-family: Arial; 
            background:#f1f1f1;
            padding: 25px;
        }
        .box {
            width: 700px;
            margin: auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.15);
        }
        .alert {
            padding:10px;
            background:#d4edda;
            color:#155724;
            border-left:5px solid #28a745;
            margin-bottom:15px;
        }
        .back {
            background:#6c757d;
            padding:8px 14px;
            color:white;
            text-decoration:none;
            border-radius:6px;
            display:inline-block;
            margin-bottom:15px;
        }
        button {
            padding:10px 20px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
        }
        img.preview {
            width:100%;
            margin-bottom:15px;
            border-radius:8px;
        }
    </style>
</head>
<body>

<div class="box">

    <a href="dashboard.php" class="back">← Kembali</a>

    <h2>Edit Struktur Organisasi</h2>

    <?php if(isset($pesan)) echo "<div class='alert'>$pesan</div>"; ?>

    <form method="POST" enctype="multipart/form-data">

        <h3>Gambar Struktur</h3>

        <?php if($data['gambar'] != "") { ?>
            <img src="img/struktur/<?php echo $data['gambar']; ?>" class="preview">
        <?php } ?>

        <input type="file" name="gambar">

        <h3 style="margin-top:20px;">Deskripsi Struktur Organisasi</h3>
        <textarea name="deskripsi"><?php echo $data['deskripsi']; ?></textarea>
        <script>CKEDITOR.replace('deskripsi');</script>

        <br><br>
        <button type="submit" name="simpan">SIMPAN</button>
    </form>

</div>

</body>
</html>
