<?php
include "config/koneksi.php";
include "inc/header.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM visi_misi LIMIT 1")
);
?>

<section class="visi-misi-section">
    <div class="container">

        <h1 class="page-title">Visi & Misi Sekolah</h1>

        <div class="content-card">

            <!-- FOTO SEKOLAH -->
            <div class="photo-box">
                <img src="admin/img/<?php echo $data['foto']; ?>" alt="Foto Sekolah">
            </div>

            <!-- VISI -->
            <div class="content-block">
                <h3>Visi</h3>
                <p><?php echo nl2br($data['visi']); ?></p>
            </div>

            <!-- MISI -->
            <div class="content-block">
                <h3>Misi</h3>
                <?php echo $data['misi']; ?>
            </div>

        </div>

    </div>
</section>

<?php include "inc/footer.php"; ?>

<style>
.visi-misi-section{
    background:#f3f4f6;
    padding:60px 0;
}

.page-title{
    text-align:center;
    font-size:34px;
    font-weight:800;
    margin-bottom:35px;
    color:#111827;
}

.content-card{
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:40px;
    border-radius:22px;
    box-shadow:0 15px 40px rgba(15,23,42,.12);
}

.photo-box{
    text-align:center;
    margin-bottom:35px;
}

.photo-box img{
    width:100%;
    max-height:360px;
    object-fit:cover;
    border-radius:18px;
}

.content-block{
    margin-bottom:30px;
}

.content-block h3{
    font-weight:700;
    margin-bottom:10px;
    color:#111827;
}

.content-block p,
.content-block li{
    font-size:15.8px;
    line-height:1.9;
    color:#374151;
}

@media(max-width:768px){
    .content-card{
        padding:25px;
    }
    .page-title{
        font-size:26px;
    }
}
</style>
