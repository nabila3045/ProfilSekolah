<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// ====== HAPUS ======
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];

    $q = mysqli_query($koneksi, "SELECT foto FROM dokumentasi WHERE id=$id");
    $d = mysqli_fetch_assoc($q);

    if($d && $d['foto'] != "" && file_exists("img/dokumentasi/".$d['foto'])){
        unlink("img/dokumentasi/".$d['foto']);
    }

    mysqli_query($koneksi, "DELETE FROM dokumentasi WHERE id=$id");
    header("Location: dokumentasi.php?msg=hapus");
    exit();
}

// ====== MODE EDIT ======
$edit = false;
$data_edit = [];

if(isset($_GET['edit'])){
    $edit = true;
    $id_edit = (int)$_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM dokumentasi WHERE id=$id_edit");
    $data_edit = mysqli_fetch_assoc($q_edit);
}

// ====== SIMPAN (TAMBAH / EDIT) ======
if(isset($_POST['simpan'])){
    $id_hidden  = $_POST['id'];
    $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $nama_file_baru = "";

    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ""){
        $nama_file = $_FILES['foto']['name'];
        $tmp       = $_FILES['foto']['tmp_name'];

        $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_baru = time()."_dok.".$ekstensi;

        move_uploaded_file($tmp, "img/dokumentasi/".$nama_file_baru);

        if($id_hidden != ""){
            $q_lama = mysqli_query($koneksi, "SELECT foto FROM dokumentasi WHERE id=".(int)$id_hidden);
            $d_lama = mysqli_fetch_assoc($q_lama);
            if($d_lama && $d_lama['foto'] != "" && file_exists("img/dokumentasi/".$d_lama['foto'])){
                unlink("img/dokumentasi/".$d_lama['foto']);
            }
        }
    }

    // INSERT BARU
    if($id_hidden == ""){
        mysqli_query($koneksi, "INSERT INTO dokumentasi (judul, kategori, tanggal, keterangan, foto)
                                VALUES ('$judul', '$kategori', '$tanggal', '$keterangan', '$nama_file_baru')");
        header("Location: dokumentasi.php?msg=tambah");
        exit();
    }
    // UPDATE
    else {
        $id_update = (int)$id_hidden;

        if($nama_file_baru == ""){
            mysqli_query($koneksi, "UPDATE dokumentasi 
                        SET judul='$judul', kategori='$kategori', tanggal='$tanggal', keterangan='$keterangan'
                        WHERE id=$id_update");
        } else {
            mysqli_query($koneksi, "UPDATE dokumentasi 
                        SET judul='$judul', kategori='$kategori', tanggal='$tanggal',
                            keterangan='$keterangan', foto='$nama_file_baru'
                        WHERE id=$id_update");
        }
        header("Location: dokumentasi.php?msg=edit");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Dokumentasi</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f1f1f1;
            padding:20px;
        }
        .box{
            background:white;
            padding:20px;
            max-width:1000px;
            margin:auto;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.15);
        }
        h2{
            margin-top:0;
            text-align:center;
        }
        h3{
            margin-top:20px;
        }
        .back-link{
            display:inline-block;
            margin-bottom:10px;
            text-decoration:none;
            background:#6c757d;
            color:white;
            padding:6px 12px;
            border-radius:6px;
            font-size:14px;
        }
        .alert{
            padding:10px;
            margin:10px 0;
            background:#d4edda;
            color:#155724;
            border-left:5px solid #28a745;
            border-radius:4px;
        }
        form .form-group{
            margin-bottom:10px;
        }
        label{
            display:block;
            font-weight:bold;
            margin-bottom:4px;
        }
        input[type=text], input[type=date], textarea{
            width:100%;
            padding:8px;
            border:1px solid #ccc;
            border-radius:4px;
            box-sizing:border-box;
        }
        textarea{
            height:90px;
        }
        input[type=file]{
            margin-top:5px;
        }
        button{
            padding:8px 18px;
            background:#007bff;
            border:none;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }
        button:hover{
            background:#0056b3;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            font-size:14px;
        }
        th, td{
            border-bottom:1px solid #ddd;
            padding:8px;
            text-align:left;
            vertical-align:top;
        }
        th{
            background:#f5f5f5;
        }
        .foto-dok{
            width:90px;
            height:60px;
            object-fit:cover;
            border-radius:4px;
        }
        .btn-aksi{
            display:inline-block;
            padding:4px 8px;
            font-size:12px;
            border-radius:4px;
            text-decoration:none;
            color:white;
        }
        .btn-edit{
            background:#17a2b8;
        }
        .btn-hapus{
            background:#dc3545;
        }
    </style>
</head>
<body>

<div class="box">
    <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    <h2>Kelola Dokumentasi</h2>

    <?php
    if(isset($_GET['msg'])){
        if($_GET['msg']=='tambah') echo "<div class='alert'>Dokumentasi baru berhasil ditambahkan.</div>";
        if($_GET['msg']=='edit')   echo "<div class='alert'>Data dokumentasi berhasil diperbarui.</div>";
        if($_GET['msg']=='hapus')  echo "<div class='alert'>Dokumentasi berhasil dihapus.</div>";
    }
    ?>

    <!-- FORM TAMBAH / EDIT -->
    <h3><?php echo $edit ? "Edit Dokumentasi" : "Tambah Dokumentasi Baru"; ?></h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $edit ? $data_edit['id'] : ""; ?>">

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" required
                   value="<?php echo $edit ? htmlspecialchars($data_edit['judul']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori"
                   placeholder="Kegiatan, Lomba, Ekskul, dll"
                   value="<?php echo $edit ? htmlspecialchars($data_edit['kategori']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal"
                   value="<?php echo $edit ? htmlspecialchars($data_edit['tanggal']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan"><?php echo $edit ? htmlspecialchars($data_edit['keterangan']) : ""; ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto</label>
            <?php if($edit && $data_edit['foto']!=""){ ?>
                <div style="margin-bottom:8px;">
                    <img src="img/dokumentasi/<?php echo $data_edit['foto']; ?>" class="foto-dok">
                </div>
                <small>Jika tidak ingin mengganti foto, biarkan kosong.</small><br>
            <?php } ?>
            <input type="file" name="foto" <?php echo $edit ? "" : "required"; ?>>
        </div>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <!-- TABEL DAFTAR DOKUMENTASI -->
    <h3 style="margin-top:25px;">Daftar Dokumentasi</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($koneksi, "SELECT * FROM dokumentasi ORDER BY tanggal DESC, id DESC");
        while($row = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>
                <?php if($row['foto']!=""){ ?>
                    <img src="img/dokumentasi/<?php echo $row['foto']; ?>" class="foto-dok">
                <?php } ?>
            </td>
            <td><?php echo htmlspecialchars($row['judul']); ?></td>
            <td><?php echo htmlspecialchars($row['kategori']); ?></td>
            <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['keterangan'])); ?></td>
            <td>
                <a href="dokumentasi.php?edit=<?php echo $row['id']; ?>" class="btn-aksi btn-edit">Edit</a>
                <a href="dokumentasi.php?hapus=<?php echo $row['id']; ?>" class="btn-aksi btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus dokumentasi ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
