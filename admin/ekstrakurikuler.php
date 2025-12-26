<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// ====== HAPUS EKSTRAKURIKULER ======
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];

    $q = mysqli_query($koneksi, "SELECT foto FROM ekstrakurikuler WHERE id=$id");
    $d = mysqli_fetch_assoc($q);

    if($d && $d['foto'] != "" && file_exists("img/ekstrakurikuler/".$d['foto'])){
        unlink("img/ekstrakurikuler/".$d['foto']);
    }

    mysqli_query($koneksi, "DELETE FROM ekstrakurikuler WHERE id=$id");
    header("Location: ekstrakurikuler.php?msg=hapus");
    exit();
}

// ====== MODE EDIT ======
$edit = false;
$data_edit = [];

if(isset($_GET['edit'])){
    $edit = true;
    $id_edit = (int)$_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler WHERE id=$id_edit");
    $data_edit = mysqli_fetch_assoc($q_edit);
}

// ====== SIMPAN (TAMBAH / EDIT) ======
if(isset($_POST['simpan'])){
    $id_hidden  = $_POST['id'];
    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $pembina    = mysqli_real_escape_string($koneksi, $_POST['pembina']);
    $jadwal     = mysqli_real_escape_string($koneksi, $_POST['jadwal']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file_baru = "";

    // upload foto
    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ""){
        $nama_file = $_FILES['foto']['name'];
        $tmp       = $_FILES['foto']['tmp_name'];

        $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_baru = time()."_ekskul.".$ekstensi;

        // pastikan folder admin/img/ekstrakurikuler sudah ada
        move_uploaded_file($tmp, "img/ekstrakurikuler/".$nama_file_baru);

        // kalau mode edit, hapus foto lama
        if($id_hidden != ""){
            $q_lama = mysqli_query($koneksi, "SELECT foto FROM ekstrakurikuler WHERE id=".(int)$id_hidden);
            $d_lama = mysqli_fetch_assoc($q_lama);
            if($d_lama && $d_lama['foto'] != "" && file_exists("img/ekstrakurikuler/".$d_lama['foto'])){
                unlink("img/ekstrakurikuler/".$d_lama['foto']);
            }
        }
    }

    // INSERT BARU
    if($id_hidden == ""){
        mysqli_query($koneksi, "INSERT INTO ekstrakurikuler (nama, pembina, jadwal, deskripsi, foto)
                                VALUES ('$nama', '$pembina', '$jadwal', '$deskripsi', '$nama_file_baru')");
        header("Location: ekstrakurikuler.php?msg=tambah");
        exit();
    } 
    // UPDATE
    else {
        $id_update = (int)$id_hidden;

        if($nama_file_baru == ""){
            mysqli_query($koneksi, "UPDATE ekstrakurikuler 
                                    SET nama='$nama', pembina='$pembina', jadwal='$jadwal', deskripsi='$deskripsi'
                                    WHERE id=$id_update");
        } else {
            mysqli_query($koneksi, "UPDATE ekstrakurikuler 
                                    SET nama='$nama', pembina='$pembina', jadwal='$jadwal', deskripsi='$deskripsi',
                                        foto='$nama_file_baru'
                                    WHERE id=$id_update");
        }

        header("Location: ekstrakurikuler.php?msg=edit");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Ekstrakurikuler</title>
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
        input[type=text], textarea{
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
        .foto-ekskul{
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
    <h2>Kelola Ekstrakurikuler</h2>

    <?php
    if(isset($_GET['msg'])){
        if($_GET['msg']=='tambah') echo "<div class='alert'>Ekstrakurikuler baru berhasil ditambahkan.</div>";
        if($_GET['msg']=='edit')   echo "<div class='alert'>Data ekstrakurikuler berhasil diperbarui.</div>";
        if($_GET['msg']=='hapus')  echo "<div class='alert'>Ekstrakurikuler berhasil dihapus.</div>";
    }
    ?>

    <!-- FORM TAMBAH / EDIT -->
    <h3><?php echo $edit ? "Edit Ekstrakurikuler" : "Tambah Ekstrakurikuler Baru"; ?></h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $edit ? $data_edit['id'] : ""; ?>">

        <div class="form-group">
            <label>Nama Ekstrakurikuler</label>
            <input type="text" name="nama" required
                   value="<?php echo $edit ? htmlspecialchars($data_edit['nama']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Pembina</label>
            <input type="text" name="pembina"
                   value="<?php echo $edit ? htmlspecialchars($data_edit['pembina']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Jadwal</label>
            <input type="text" name="jadwal"
                   placeholder="contoh: Sabtu, 14.00–16.00"
                   value="<?php echo $edit ? htmlspecialchars($data_edit['jadwal']) : ""; ?>">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi"><?php echo $edit ? htmlspecialchars($data_edit['deskripsi']) : ""; ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto</label>
            <?php if($edit && $data_edit['foto']!=""){ ?>
                <div style="margin-bottom:8px;">
                    <img src="img/ekstrakurikuler/<?php echo $data_edit['foto']; ?>" class="foto-ekskul">
                </div>
                <small>Jika tidak ingin mengganti foto, biarkan kosong.</small><br>
            <?php } ?>
            <input type="file" name="foto" <?php echo $edit ? "" : "required"; ?>>
        </div>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <!-- TABEL DAFTAR EKSKUL -->
    <h3 style="margin-top:25px;">Daftar Ekstrakurikuler</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Pembina</th>
            <th>Jadwal</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $q = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler ORDER BY nama ASC");
        while($row = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>
                <?php if($row['foto']!=""){ ?>
                    <img src="img/ekstrakurikuler/<?php echo $row['foto']; ?>" class="foto-ekskul">
                <?php } ?>
            </td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['pembina']); ?></td>
            <td><?php echo htmlspecialchars($row['jadwal']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
            <td>
                <a href="ekstrakurikuler.php?edit=<?php echo $row['id']; ?>" class="btn-aksi btn-edit">Edit</a>
                <a href="ekstrakurikuler.php?hapus=<?php echo $row['id']; ?>" class="btn-aksi btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
