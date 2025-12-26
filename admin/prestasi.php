<?php
session_start();
include "../config/koneksi.php";

/* ================= CEK LOGIN ================= */
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* ================= HAPUS PRESTASI ================= */
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];

    $q = mysqli_query($koneksi, "SELECT foto FROM prestasi WHERE id=$id");
    $d = mysqli_fetch_assoc($q);

    if($d && $d['foto'] != "" && file_exists("img/prestasi/".$d['foto'])){
        unlink("img/prestasi/".$d['foto']);
    }

    mysqli_query($koneksi, "DELETE FROM prestasi WHERE id=$id");
    header("Location: prestasi.php?msg=hapus");
    exit();
}

/* ================= MODE EDIT ================= */
$edit = false;
$data_edit = [];

if(isset($_GET['edit'])){
    $edit = true;
    $id_edit = (int)$_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM prestasi WHERE id=$id_edit");
    $data_edit = mysqli_fetch_assoc($q_edit);
}

/* ================= SIMPAN DATA ================= */
if(isset($_POST['simpan'])){
    $id_hidden = $_POST['id'];
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $tingkat   = mysqli_real_escape_string($koneksi, $_POST['tingkat']);
    $tahun     = mysqli_real_escape_string($koneksi, $_POST['tahun']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $foto_baru = "";

    if(!empty($_FILES['foto']['name'])){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = time()."_prestasi.".$ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/prestasi/".$foto_baru);

        if($id_hidden != ""){
            $q_lama = mysqli_query($koneksi, "SELECT foto FROM prestasi WHERE id=".(int)$id_hidden);
            $d_lama = mysqli_fetch_assoc($q_lama);
            if($d_lama && file_exists("img/prestasi/".$d_lama['foto'])){
                unlink("img/prestasi/".$d_lama['foto']);
            }
        }
    }

    if($id_hidden == ""){
        mysqli_query($koneksi, "INSERT INTO prestasi (nama, tingkat, tahun, deskripsi, foto)
            VALUES ('$nama','$tingkat','$tahun','$deskripsi','$foto_baru')");
        header("Location: prestasi.php?msg=tambah");
    } else {
        if($foto_baru == ""){
            mysqli_query($koneksi, "UPDATE prestasi SET 
                nama='$nama', tingkat='$tingkat', tahun='$tahun', deskripsi='$deskripsi'
                WHERE id=".(int)$id_hidden);
        } else {
            mysqli_query($koneksi, "UPDATE prestasi SET 
                nama='$nama', tingkat='$tingkat', tahun='$tahun', deskripsi='$deskripsi', foto='$foto_baru'
                WHERE id=".(int)$id_hidden);
        }
        header("Location: prestasi.php?msg=edit");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Prestasi</title>

<style>
*{box-sizing:border-box}

body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

/* ===== FIX HEADER OFFSET ===== */
.admin-wrapper{
    padding-top:120px;
    padding-bottom:80px;
}

/* ===== BOX ===== */
.box{
    max-width:1100px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

h2{text-align:center;margin:10px 0 20px}
h3{margin-top:30px}

/* ===== BUTTON ===== */
.back-link{
    display:inline-block;
    margin-bottom:15px;
    background:#6c757d;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.alert{
    background:#d4edda;
    color:#155724;
    padding:12px;
    border-left:5px solid #28a745;
    border-radius:6px;
    margin:15px 0;
}

/* ===== FORM ===== */
.form-group{margin-bottom:14px}
label{font-weight:bold;font-size:14px;margin-bottom:6px;display:block}
input,textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}
textarea{height:100px}
button{
    padding:10px 22px;
    background:#007bff;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
button:hover{background:#0056b3}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    font-size:14px;
}
th,td{
    border-bottom:1px solid #e5e7eb;
    padding:10px;
    vertical-align:top;
}
th{background:#f9fafb}

.foto-prestasi{
    width:100px;
    height:70px;
    object-fit:cover;
    border-radius:6px;
}

/* ===== ACTION ===== */
.btn-aksi{
    display:inline-block;
    padding:6px 10px;
    border-radius:6px;
    color:#fff;
    font-size:12px;
    text-decoration:none;
    margin-bottom:4px;
}
.btn-edit{background:#17a2b8}
.btn-hapus{background:#dc3545}
</style>
</head>

<body>

<div class="admin-wrapper">
<div class="box">

<a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
<h2>Kelola Prestasi</h2>

<?php
if(isset($_GET['msg'])){
    if($_GET['msg']=='tambah') echo "<div class='alert'>Prestasi berhasil ditambahkan.</div>";
    if($_GET['msg']=='edit')   echo "<div class='alert'>Prestasi berhasil diperbarui.</div>";
    if($_GET['msg']=='hapus')  echo "<div class='alert'>Prestasi berhasil dihapus.</div>";
}
?>

<h3><?= $edit ? "Edit Prestasi" : "Tambah Prestasi"; ?></h3>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $edit ? $data_edit['id'] : '' ?>">

<div class="form-group">
<label>Nama Prestasi</label>
<input type="text" name="nama" required value="<?= $edit ? htmlspecialchars($data_edit['nama']) : '' ?>">
</div>

<div class="form-group">
<label>Tingkat</label>
<input type="text" name="tingkat" required value="<?= $edit ? htmlspecialchars($data_edit['tingkat']) : '' ?>">
</div>

<div class="form-group">
<label>Tahun</label>
<input type="text" name="tahun" required value="<?= $edit ? htmlspecialchars($data_edit['tahun']) : '' ?>">
</div>

<div class="form-group">
<label>Deskripsi</label>
<textarea name="deskripsi" required><?= $edit ? htmlspecialchars($data_edit['deskripsi']) : '' ?></textarea>
</div>

<div class="form-group">
<label>Foto</label>
<?php if($edit && $data_edit['foto']!=""){ ?>
<img src="img/prestasi/<?= $data_edit['foto'] ?>" class="foto-prestasi"><br>
<small>Biarkan kosong jika tidak diganti</small>
<?php } ?>
<input type="file" name="foto" <?= $edit ? "" : "required" ?>>
</div>

<button type="submit" name="simpan">Simpan</button>
</form>

<h3>Daftar Prestasi</h3>
<table>
<tr>
<th>No</th><th>Foto</th><th>Nama</th><th>Tingkat</th><th>Tahun</th><th>Deskripsi</th><th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($koneksi,"SELECT * FROM prestasi ORDER BY tahun DESC,id DESC");
while($p=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?php if($p['foto']){ ?><img src="img/prestasi/<?= $p['foto'] ?>" class="foto-prestasi"><?php } ?></td>
<td><?= htmlspecialchars($p['nama']) ?></td>
<td><?= htmlspecialchars($p['tingkat']) ?></td>
<td><?= htmlspecialchars($p['tahun']) ?></td>
<td><?= nl2br(htmlspecialchars($p['deskripsi'])) ?></td>
<td>
<a href="?edit=<?= $p['id'] ?>" class="btn-aksi btn-edit">Edit</a>
<a href="?hapus=<?= $p['id'] ?>" class="btn-aksi btn-hapus" onclick="return confirm('Hapus prestasi?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>

</div>
</div>

</body>
</html>
