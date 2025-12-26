<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$menu = $_GET['menu'];

// Ambil konten utama
$q = mysqli_query($koneksi, "SELECT * FROM menu_konten WHERE menu='$menu'");
$data = mysqli_fetch_assoc($q);

// Jika belum ada data, buat otomatis
if(!$data){
    mysqli_query($koneksi, "INSERT INTO menu_konten (menu, konten, visi_misi) VALUES ('$menu', '', '')");
    $q = mysqli_query($koneksi, "SELECT * FROM menu_konten WHERE menu='$menu'");
    $data = mysqli_fetch_assoc($q);
}

// SIMPAN KONTEN
if(isset($_POST['simpan_beranda'])){
    $konten = $_POST['konten'];
    $visi = $_POST['visi_misi'];

    mysqli_query($koneksi, "UPDATE menu_konten 
        SET konten='$konten', visi_misi='$visi' 
        WHERE menu='$menu'");

    $pesan = "Konten Beranda & Visi Misi berhasil diperbarui!";
}

// UPLOAD SLIDER
if(isset($_POST['upload_slider'])){
    $nama = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $baru = time() . "_" . $nama;
    move_uploaded_file($tmp, "img/slider/".$baru);

    mysqli_query($koneksi, "INSERT INTO slider (foto) VALUES ('$baru')");
}

if (isset($_GET['hapus_slider'])) {
    $id = (int) $_GET['hapus_slider'];

    // Ambil nama foto berdasarkan ID
    $q = mysqli_query($koneksi, "SELECT foto FROM slider WHERE id = $id LIMIT 1");
    $row = mysqli_fetch_assoc($q);

    // Hapus file kalau memang ada dan itu file (bukan folder)
    if ($row && !empty($row['foto'])) {
        $file = __DIR__ . "/img/slider/" . $row['foto']; // ini = admin/img/slider/...

        if (is_file($file)) {
            unlink($file);
        }
    }

    // Hapus data slider di DB
    mysqli_query($koneksi, "DELETE FROM slider WHERE id = $id");

    header("Location: edit_konten.php?menu=beranda");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Beranda</title>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <style>
        body { font-family: Arial; padding:20px; background:#f5f5f5; }
        .box { background:white; padding:20px; border-radius:10px; width:900px; margin:auto; }
        .alert { padding:10px; background:#d4edda; border-left:5px solid #28a745; }
        .slider-img { width:130px; height:75px; object-fit:cover; border-radius:6px; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        table th, table td { padding:10px; border-bottom:1px solid #ddd; }
        button { padding:8px 18px; background:#007bff; color:white; border:none; border-radius:5px; }
        a.btn-del { padding:6px 10px; background:#dc3545; color:white; border-radius:5px; text-decoration:none; }

        /* Tombol Back */
        .btn-back {
            display:inline-flex;
            align-items:center;
            gap:6px;
            margin-bottom:18px;
            padding:8px 14px;
            background:#6c757d;
            color:white;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
            transition:0.2s;
        }
        .btn-back:hover { background:#5a6268; }
    </style>
</head>
<body>

<div class="box">

    <!-- TOMBOL BACK -->
    <a href="dashboard.php" class="btn-back">← Kembali</a>

    <h2>Edit Beranda</h2>

    <?php if(isset($pesan)) echo "<div class='alert'>$pesan</div>"; ?>

    <!-- FORM KONTEN BERANDA & VISI MISI -->
    <form method="POST">
        <h3>Konten Beranda</h3>
        <textarea name="konten"><?php echo $data['konten']; ?></textarea>
        <script>CKEDITOR.replace('konten');</script>

        <h3 style="margin-top:25px;">Visi & Misi</h3>
        <textarea name="visi_misi"><?php echo $data['visi_misi']; ?></textarea>
        <script>CKEDITOR.replace('visi_misi');</script>

        <button type="submit" name="simpan_beranda">SIMPAN SEMUA</button>
    </form>

    <hr><br>

    <!-- UPLOAD SLIDER -->
    <h3>Tambah Slider Foto</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="foto" required>
        <button type="submit" name="upload_slider">UPLOAD</button>
    </form>

    <h3 style="margin-top:20px;">Daftar Foto Slider</h3>

    <table>
        <tr>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php
        $slider = mysqli_query($koneksi, "SELECT * FROM slider ORDER BY id DESC");
        while($s = mysqli_fetch_assoc($slider)){
            echo "
            <tr>
                <td><img class='slider-img' src='img/slider/{$s['foto']}'></td>
                <td>
                    <a class='btn-del' href='edit_konten.php?menu=beranda&hapus_slider={$s['id']}'
                       onclick=\"return confirm('Hapus foto ini?')\">
                        Hapus
                    </a>
                </td>
            </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
