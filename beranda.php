<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php
include "config/koneksi.php";
$slider = mysqli_query($koneksi, "SELECT * FROM slider ORDER BY id DESC");
?>

<div id="sliderBeranda" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        <?php
        $active = "active";
        while($s = mysqli_fetch_assoc($slider)){
        ?>
            <div class="carousel-item <?= $active ?>">
                <img src="admin/img/slider/<?= $s['foto'] ?>" 
                     class="d-block w-100" 
                     style="max-height:400px; object-fit:cover;">
            </div>
        <?php
            $active = ""; // setelah loop pertama
        }
        ?>

    </div>

    <!-- Navigasi -->
    <button class="carousel-control-prev" type="button" data-bs-target="#sliderBeranda" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#sliderBeranda" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
