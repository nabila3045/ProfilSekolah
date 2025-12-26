<?php
include "inc/header.php";
include "config/koneksi.php";

// ambil data sambutan
$q = mysqli_query($koneksi, "SELECT * FROM sambutan_kepsek LIMIT 1");
$data = mysqli_fetch_assoc($q);
?>

<section class="sambutan-section">
    <div class="container">

        <h1 class="sambutan-title">Sambutan Kepala Sekolah</h1>

        <div class="sambutan-card">

            <!-- FOTO -->
            <?php if (!empty($data['foto'])): ?>
            <div class="sambutan-photo">
                <img src="admin/img/<?php echo $data['foto']; ?>" alt="Kepala Sekolah">
            </div>
            <?php endif; ?>

            <!-- ISI -->
            <div class="sambutan-text">
                <?php
                // pisahkan paragraf otomatis
                $paragraf = explode("\n", $data['isi']);
                foreach ($paragraf as $p) {
                    if (trim($p) != "") {
                        echo "<p>$p</p>";
                    }
                }
                ?>

            </div>

        </div>
    </div>
</section>

<style>
.sambutan-section{
    background:#f3f4f6;
    padding:60px 0;
}

.sambutan-title{
    text-align:center;
    font-size:32px;
    font-weight:800;
    margin-bottom:40px;
    color:#111827;
}

.sambutan-card{
    max-width:900px;
    margin:auto;
    background:#fff;
    border-radius:24px;
    padding:40px;
    box-shadow:0 20px 45px rgba(15,23,42,.12);
}

.sambutan-photo{
    text-align:center;
    margin-bottom:30px;
}

.sambutan-photo img{
    width:160px;            /* DIPERKECIL */
    height:160px;
    object-fit:cover;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(15,23,42,.25);
}

.sambutan-text p{
    font-size:15.8px;
    line-height:1.9;
    color:#374151;
    text-align:justify;
    margin-bottom:18px;
}

.sambutan-text p:first-child strong{
    font-weight:800;
}

.ttd{
    margin-top:40px;
    text-align:right;      /* KE KANAN */
    font-size:15px;
    color:#111827;
}

@media (max-width:768px){
    .sambutan-card{padding:25px;}
    .sambutan-photo img{
        width:130px;
        height:130px;
    }
}
</style>

<?php include "inc/footer.php"; ?>
