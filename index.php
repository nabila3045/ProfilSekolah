<?php
include "config/koneksi.php";

$saran_info = "";

// proses form saran (footer)
if(isset($_POST['kirim_saran'])){
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_saran']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email_saran']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['isi_saran']);

    if($nama != "" && $pesan != ""){
        mysqli_query($koneksi, "INSERT INTO saran (nama, email, pesan)
                                VALUES ('$nama', '$email', '$pesan')");
        $saran_info = "Terima kasih, saran Anda sudah terkirim.";
    } else {
        $saran_info = "Nama dan pesan wajib diisi.";
    }
}

// ambil konten footer dari database
$q_footer = mysqli_query($koneksi, "SELECT * FROM footer LIMIT 1");
$footer   = $q_footer ? mysqli_fetch_assoc($q_footer) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah</title>

    <!-- BOOTSTRAP 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BOOTSTRAP 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
*{
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
    scroll-padding-top:70px; /* offset untuk header fixed */
}

body{
    margin:0;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
    background:#f3f4f6;
    color:#111827;
}

/* ===================== TOPBAR / HEADER ===================== */
.topbar{
    position:sticky;          /* penting */
    top:0;
    left:0;
    right:0;

    background:#ffffff;       /* PUTIH SOLID */
    border-bottom:1px solid #e5e7eb;
    box-shadow:0 4px 12px rgba(15,23,42,.08);

    z-index:1100;

    transition:
        background .25s ease,
        box-shadow .25s ease,
        padding .25s ease,
        backdrop-filter .25s ease;
}

/* wadah logo + menu */
.nav-container{
    width:100%;
    max-width:1400px;      /* lebih lebar supaya nav lega */
    margin:0 auto;
    padding:10px 32px;    /* jarak aman kiri-kanan */
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.brand{
    display:flex;
    align-items:center;
    gap:14px;
    margin-right:auto; /* KUNCI: dorong menu ke kanan */
}


.brand img{
    height:68px;
    filter:drop-shadow(0 4px 10px rgba(15,23,42,0.15));
}

/* teks nama sekolah */
.brand-title{
    display:flex;
    flex-direction:column;
    line-height:1.1;
}
.brand-title span:first-child{
    font-size:20px;
    font-weight:800;
    letter-spacing:0.05em;
    text-transform:uppercase;
    white-space:nowrap;      /* PAKSA 1 BARIS */
}

.brand-title span:last-child{
    font-size:13px;
    color:#6b7280;
}

/* menu di kanan */
.main-nav{
    display:flex;
    align-items:center;
    gap:18px;
    padding-left:40px; /* INI YANG BIKIN GA MEPET */
}

/* link menu (SEMUA, termasuk Login Admin) */
.main-nav a{
    position:relative;
    font-size:13px;
    font-weight:600;
    color:#111827;
    text-decoration:none;
    padding:6px 4px;
    white-space:nowrap;
    transition:color .2s ease;
}

/* garis kuning di bawah saat hover */
.main-nav a::after{
    content:"";
    position:absolute;
    left:0;
    right:0;
    bottom:-4px;
    height:3px;
    border-radius:999px;
    background:#fbbf24;
    transform:scaleX(0);
    transform-origin:center;
    transition:transform .2s ease;
}

.main-nav a:hover{
    color:#f59e0b;
}
.main-nav a:hover::after{
    transform:scaleX(1);
}

/* Login Admin dibikin sama seperti link lain (tidak tombol pill lagi) */
.main-nav a.login-link{
    padding:6px 4px;
    background:transparent;
    color:#111827;
    box-shadow:none;
    border-radius:0;
}
.main-nav a.login-link::after{
    /* pakai underline kuning yang sama, jadi tidak perlu apa-apa di sini */
}

/* ===== efek ketika di-scroll: header jadi putih solid, lebih kecil dikit ===== */
.topbar.scrolled{
    background:#ffffff;
    backdrop-filter:none;
    box-shadow:0 8px 20px rgba(15,23,42,0.12);
}

.topbar.scrolled .nav-container{
    padding-top:6px;
    padding-bottom:6px;
}

/* responsif HP / tablet */
@media (max-width:768px){
    .nav-container{
        flex-direction:column;
        align-items:flex-start;
        padding:8px 16px;
        row-gap:8px;
    }
    .brand img{
        height:56px;
    }
    .brand-title span:first-child{
        font-size:18px;
        letter-spacing:0.06em;
    }
    .main-nav{
        flex-wrap:wrap;
        justify-content:flex-start;
        gap:10px;
    }
}


/* ===================== HERO (slider full width + search) ===================== */
.hero-wrapper{
    position:relative;
    margin-top:0;         /* slider nempel ke atas, di bawah header transparan */
    max-width:100%;
    margin-left:0;
    margin-right:0;
    border-radius:0;
    overflow:hidden;
    box-shadow:none;
}
.hero-wrapper .carousel-item img{
    width:100%;
    height:520px;
    object-fit:cover;
    display:block;
}

/* overlay teks di tengah slider */
.hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to bottom,
        rgba(0,0,0,0.30),
        rgba(0,0,0,0.65)
    );
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#ffffff;
    padding:0 24px;
}
.hero-title{
    font-size:40px;
    font-weight:800;
    letter-spacing:0.04em;
    margin-bottom:12px;
}
.hero-sub{
    font-size:16px;
    margin-bottom:26px;
}
.hero-search{
    display:flex;
    max-width:680px;
    width:100%;
    background:#ffffff;
    border-radius:999px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(15,23,42,0.35);
}
.hero-search input{
    flex:1;
    border:none;
    padding:14px 22px;
    font-size:14px;
    outline:none;
}
.hero-search button{
    border:none;
    padding:0 32px;
    background:#fbbf24;
    font-weight:700;
    font-size:15px;
    color:#111827;
    cursor:pointer;
}
.hero-search button:hover{
    background:#f59e0b;
}

@media (max-width:768px){
    .hero-wrapper{
        margin-top:0;
    }
    .hero-wrapper .carousel-item img{
        height:360px;
    }
    .hero-title{
        font-size:26px;
    }
    .hero-search{
        flex-direction:column;
        border-radius:16px;
    }
    .hero-search button{
        width:100%;
        padding:10px 16px;
    }
}

/* ===================== SECTION UMUM ===================== */
section{
    max-width:1100px;
    margin:24px auto 0;
    padding:24px 20px 0;
}
/* section pertama (Beranda) dikasih jarak dari hero */
#beranda{
    margin-top:40px;
}
h2.section-title{
    text-align:center;
    font-size:28px;
    color:#111827;
    font-weight:800;
    margin-bottom:24px;
}
.section-box{
    background:#ffffff;
    padding:24px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(15,23,42,0.10);
}
.section-box p{
    font-size:15px;
    line-height:1.7;
    color:#374151;
}
.section-divider{
    margin:40px 0 10px;
    border:none;
    border-top:1px solid #e5e7eb;
}

/* ===================== STRUKTUR ===================== */
.struktur-img{
    width:100%;
    max-width:800px;
    border-radius:14px;
    box-shadow:0 8px 22px rgba(15,23,42,0.3);
    transition:0.3s;
}
.struktur-img:hover{
    transform:scale(1.01);
}

/* ===================== KARTU UMUM ===================== */
.card{
    border-radius:18px;
    border:none;
    box-shadow:0 8px 24px rgba(15,23,42,0.10);
}
.card-img-top{
    border-top-left-radius:18px;
    border-top-right-radius:18px;
}
.card-body{
    padding:16px 18px 18px;
}
.card-title{
    font-size:16px;
    font-weight:700;
    margin-bottom:6px;
}
.card-text{
    font-size:14px;
    color:#4b5563;
}

/* ===================== BERITA TERBARU ===================== */
.news-section{
    max-width:100%;
    margin-top:60px;
    padding:0 0 60px;
    background:#031c3b;
    color:#ffffff;
}
.news-section-inner{
    max-width:1100px;
    margin:0 auto;
    padding:40px 20px 0;
}
.news-title{
    text-align:center;
    font-size:30px;
    font-weight:800;
    margin-bottom:10px;
}
.news-underline{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-bottom:30px;
}
.news-underline span{
    width:40px;
    height:3px;
    border-radius:999px;
    background:#fbbf24;
}
.news-card{
    background:#ffffff;
    border-radius:18px;
    overflow:hidden;
    color:#111827;
    display:flex;
    flex-direction:column;
    height:100%;
    box-shadow:0 10px 30px rgba(15,23,42,0.25);
}
.news-img-wrapper{
    position:relative;
}
.news-img-wrapper img{
    width:100%;
    height:210px;
    object-fit:cover;
    display:block;
}
.news-date-badge{
    position:absolute;
    left:16px;
    bottom:16px;
    background:rgba(3,28,59,0.94);
    color:#fbbf24;
    padding:8px 10px;
    border-radius:10px;
    font-weight:700;
    line-height:1.1;
}
.news-date-badge .day{
    font-size:20px;
    display:block;
}
.news-date-badge .month{
    font-size:12px;
    color:#e5e7eb;
}
.news-body{
    padding:14px 16px 18px;
}
.news-body h5{
    font-size:16px;
    font-weight:700;
    margin-bottom:6px;
}
.news-body p{
    font-size:13px;
    color:#4b5563;
    margin-bottom:0;
}
.news-empty{
    text-align:center;
    font-size:14px;
    color:#e5e7eb;
}

/* ===================== EKSTRAKURIKULER (bg biru) ===================== */
section#ekskul{
    max-width:100%;
    padding:60px 0 70px;
    margin-top:0;
    background:#031c3b;
    color:#ffffff;
}
section#ekskul .section-title{
    color:#ffffff;
    margin-bottom:30px;
}
section#ekskul .row{
    max-width:1100px;
    margin:0 auto;
    padding:0 20px;
}

@media (max-width:768px){
    section{
        margin-top:30px;
        padding-top:24px;
    }
}
/* ===== FIX TOTAL ALIGNMENT NAVBAR ===== */
.main-nav {
    display: flex;
    align-items: center; /* KUNCI UTAMA */
    gap: 16px;
}

.main-nav > a,
.main-nav > .dropdown {
    display: flex;
    align-items: center;
    height: 100%;
}

/* samakan dropdown toggle dengan link biasa */
.main-nav .dropdown-toggle {
    display: flex;
    align-items: center;
    font-size: 13px;
    font-weight: 600;
    color: #111827;
    text-decoration: none;
    padding: 6px 4px;
    line-height: 1; /* KUNCI */
}

/* hapus efek default bootstrap */
.dropdown-toggle::after {
    margin-left: 6px;
    vertical-align: middle;
}
/* ===== Beranda split dropdown: link + caret ===== */
.beranda-dropdown{
    display:flex;
    align-items:center;
    position:relative;
    gap:4px;
}

.beranda-dropdown .dropdown-link{
    position:relative;
    font-size:13px;
    font-weight:600;
    color:#111827;
    text-decoration:none;
    padding:6px 4px;
    white-space:nowrap;
    transition:color .2s ease;
}

/* underline kuning sama seperti menu lain */
.beranda-dropdown .dropdown-link::after{
    content:"";
    position:absolute;
    left:0;
    right:0;
    bottom:-4px;
    height:3px;
    border-radius:999px;
    background:#fbbf24;
    transform:scaleX(0);
    transform-origin:center;
    transition:transform .2s ease;
}

.beranda-dropdown:hover .dropdown-link{
    color:#f59e0b;
}
.beranda-dropdown:hover .dropdown-link::after{
    transform:scaleX(1);
}

/* tombol caret biar terlihat seperti bagian menu (bukan tombol kotak) */
.beranda-caret{
    background:transparent;
    border:0;
    padding:6px 4px;
    line-height:1;
    color:#111827;
    cursor:pointer;
}
.beranda-caret:focus{
    outline:none;
    box-shadow:none;
}
/* ===================== BERANDA / SELAMAT DATANG ===================== */
#beranda{
    max-width:100%;
    margin:0;
    padding:70px 0 20px; /* rapi, tidak dobel sama rule section */
    background:#f3f4f6;
}

#beranda .container{
    max-width:1100px;
}

.welcome-head h2{
    font-size:34px;
    font-weight:800;
    margin-bottom:6px;
}

.welcome-head p{
    color:#6b7280;
    margin-bottom:0;
}

/* kartu konten selamat datang */
.welcome-card{
    background:#ffffff;
    border-radius:22px;
    padding:30px 26px;
    box-shadow:0 10px 30px rgba(15,23,42,0.08);
}

/* rapikan tulisan kontennya */
.welcome-content{
    max-width:860px;
    margin:0 auto;
    font-size:15px;
    line-height:1.85;
    color:#374151;
}

/* jaga-jaga kalau dari DB ada font macam-macam */
.welcome-content, 
.welcome-content *{
    font-family: inherit !important;
}

.welcome-content p{
    margin:0 0 12px;
}

.welcome-content ul{
    padding-left:18px;
    margin:0 0 12px;
}

.welcome-content hr{
    margin:14px 0;
    border-top:1px solid #e5e7eb;
}

/* versi mobile */
@media (max-width:768px){
    .welcome-head h2{ font-size:26px; }
    .welcome-card{ padding:22px 18px; }
}


</style>

</head>
<body>

<!-- ========== HEADER TRANSPARAN ========== -->
<header class="topbar">
    <div class="nav-container">

        <!-- Logo + Nama Sekolah -->
        <div class="brand">
            <img src="img/logo-smk-trunojoyo.png" alt="Logo SMK 1 Trunojoyo Madura">
            <div class="brand-title">
                <span>SMK 1 TRUNOJOYO MADURA</span>
                <span>Smart, Talented, Motivated</span>
            </div>
        </div>

        <!-- Menu -->
 <nav class="main-nav">
<div class="dropdown beranda-dropdown">
    <!-- LINK: klik langsung ke section Selamat Datang -->
    <a href="#beranda" class="dropdown-link">Profil Sekolah</a>

    <!-- CARET: untuk buka dropdown (tetap bisa tap di mobile) -->
    <button class="dropdown-toggle beranda-caret"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Toggle Beranda menu"></button>

    <ul class="dropdown-menu shadow border-0 rounded-3">
        <li><a class="dropdown-item" href="sambutan.php">Sambutan Kepala Sekolah</a></li>
        <li><a class="dropdown-item" href="visi-misi.php">Visi &amp; Misi</a></li>
    </ul>
</div>


    <a href="#struktur">Struktur</a>
    <a href="#jurusan">Jurusan</a>
    <a href="#prestasi">Prestasi</a>
    <a href="#ekskul">Ekstrakurikuler</a>
    <a href="#dokumentasi">Dokumentasi</a>
    <a href="#berita">Berita</a>
    <a href="#sarana">Sarana &amp; Prasarana</a>
    <a href="admin/login.php" class="login-link">Admin</a>

</nav>

    </div>
</header>

<?php
// SLIDER BERANDA
$slider = mysqli_query($koneksi, "SELECT * FROM slider ORDER BY id DESC");
?>

<!-- ========== HERO (SLIDER + SEARCH) ========== -->
<div class="hero-wrapper">
    <!-- slider bootstrap -->
    <div id="sliderBeranda" class="carousel slide" data-bs-ride="carousel">
 <div class="carousel-inner">

   <?php
$slider = mysqli_query($koneksi, "SELECT * FROM slider ORDER BY id DESC");
$jumlah = ($slider) ? mysqli_num_rows($slider) : 0;
?>

<div class="carousel-inner">

    <?php if($jumlah > 0): ?>
        <?php $active = "active"; ?>
        <?php while($s = mysqli_fetch_assoc($slider)): ?>
            <div class="carousel-item <?= $active ?>">
                <img src="admin/img/slider/<?= htmlspecialchars($s['foto']) ?>" class="d-block w-100" alt="Slider">
            </div>
            <?php $active = ""; ?>
        <?php endwhile; ?>
    <?php else: ?>
        <!-- default kalau belum ada slider -->
        <div class="carousel-item active">
            <img src="img/default-slider.jpg" class="d-block w-100" alt="Default Slider">
        </div>
    <?php endif; ?>

    <!-- slide sambutan kamu tetap boleh ada -->
    <div class="carousel-item <?= ($jumlah==0 ? '' : '') ?>">
        ...
    </div>

</div>


    <!-- SLIDE 2 : SAMBUTAN KEPALA SEKOLAH -->
    <div class="carousel-item">

        <div class="hero-overlay">
            <h2 class="hero-title">Sambutan Kepala Sekolah</h2>

            <div style="
                max-width:900px;
                background:#ffffff;
                color:#111827;
                padding:30px;
                border-radius:18px;
                text-align:left;
                box-shadow:0 10px 30px rgba(0,0,0,.25);
            ">

                <?php
                $q = mysqli_query(
                    $koneksi,
                    "SELECT konten FROM menu_konten WHERE menu='sambutan'"
                );
                $sambutan = mysqli_fetch_assoc($q);

                echo !empty($sambutan['konten'])
                    ? $sambutan['konten']
                    : '<p>Sambutan kepala sekolah belum diisi.</p>';
                ?>

            </div>
        </div>

    </div>

</div>


    <!-- overlay judul + kolom cari -->
    <div class="hero-overlay">
        <h1 class="hero-title">SMK 1 TRUNOJOYO MADURA</h1>
        <p class="hero-sub">Smart, Talented, Motivated</p>

        <form class="hero-search" action="#berita" method="get">
            <input type="text" name="q" placeholder="Apa yang ingin Anda cari?">
            <button type="submit">Cari</button>
        </form>
    </div>
</div>

<?php
// Ambil KONTEN & VISI MISI dari database
$konten_beranda = mysqli_query($koneksi, "SELECT konten, visi_misi FROM menu_konten WHERE menu='beranda'");
$beranda = mysqli_fetch_assoc($konten_beranda);
?>

<!-- KONTEN BERANDA -->
<section id="beranda">
    <div class="container">

        <!-- JUDUL -->
        <div class="welcome-head text-center mb-4">
            <h2>Selamat Datang</h2>
            <p>Website Resmi SMK 1 Trunojoyo Madura</p>
        </div>

        <!-- KONTEN -->
        <div class="welcome-card">
            <div class="welcome-content">
                <?php
                if (!empty($beranda['konten'])) {
                    echo $beranda['konten'];
                } else {
                    // DESKRIPSI DEFAULT (kalau DB masih kosong)
                    echo '
                    <p><strong>SMK 1 Trunojoyo Madura</strong> adalah sekolah menengah kejuruan yang berkomitmen membentuk lulusan yang berkarakter, terampil, dan siap bersaing di dunia kerja maupun melanjutkan studi.</p>

                    <p>Kami menghadirkan pembelajaran yang relevan dengan kebutuhan industri, didukung guru profesional, fasilitas memadai, serta budaya sekolah yang disiplin dan berorientasi prestasi.</p>

                    <ul>
                        <li><strong>Program keahlian beragam</strong> sesuai perkembangan dunia usaha & industri.</li>
                        <li><strong>Link &amp; Match</strong> melalui PKL, kerja sama DUDI, dan kegiatan produktif.</li>
                        <li><strong>Pembinaan karakter</strong> untuk membentuk siswa berakhlak dan bertanggung jawab.</li>
                    </ul>

                    <p class="mb-0">Silakan jelajahi menu <strong>Jurusan</strong>, <strong>Prestasi</strong>, dan <strong>Dokumentasi</strong> untuk mengenal kami lebih dekat.</p>
                    ';
                }
                ?>
            </div>
        </div>

        <!-- HIGHLIGHT ANGKA -->
        <div class="row text-center mt-5 g-4">
            <div class="col-md-3 col-6">
                <div class="bg-white rounded-4 shadow-sm p-3">
                    <h3 class="fw-bold text-warning mb-1">5+</h3>
                    <small class="text-muted">Program Keahlian</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white rounded-4 shadow-sm p-3">
                    <h3 class="fw-bold text-warning mb-1">10+</h3>
                    <small class="text-muted">Prestasi</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white rounded-4 shadow-sm p-3">
                    <h3 class="fw-bold text-warning mb-1">1000+</h3>
                    <small class="text-muted">Siswa Aktif</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white rounded-4 shadow-sm p-3">
                    <h3 class="fw-bold text-warning mb-1">30+</h3>
                    <small class="text-muted">Guru & Staf</small>
                </div>
            </div>
        </div>

        <!-- KEUNGGULAN -->
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="bg-white h-100 rounded-4 shadow-sm p-4 text-center">
                    <h5 class="fw-bold">Pendidikan Karakter</h5>
                    <p class="text-muted small mb-0">
                        Membentuk siswa berakhlak, disiplin, dan bertanggung jawab.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white h-100 rounded-4 shadow-sm p-4 text-center">
                    <h5 class="fw-bold">Link & Match Industri</h5>
                    <p class="text-muted small mb-0">
                        Kerja sama dengan dunia usaha dan dunia industri.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white h-100 rounded-4 shadow-sm p-4 text-center">
                    <h5 class="fw-bold">Guru Profesional</h5>
                    <p class="text-muted small mb-0">
                        Didukung tenaga pendidik berpengalaman dan kompeten.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<?php
// ======================== STRUKTUR ORGANISASI ========================
$q_struktur = mysqli_query($koneksi, "SELECT * FROM struktur ORDER BY id DESC LIMIT 1");
$data_struktur = $q_struktur ? mysqli_fetch_assoc($q_struktur) : null;
?>

<section id="struktur">
    <h2 class="section-title">Struktur Organisasi</h2>

    <div class="section-box">
        <!-- GAMBAR -->
        <?php if($data_struktur && !empty($data_struktur['gambar'])): ?>
            <div style="text-align:center; margin-bottom:22px;">
                <img
                    src="admin/img/struktur/<?php echo htmlspecialchars($data_struktur['gambar']); ?>"
                    class="struktur-img"
                    alt="Struktur Organisasi SMK 1 Trunojoyo Madura">
            </div>
        <?php else: ?>
            <p style="text-align:center; color:#6b7280; margin-bottom:22px;">
                Belum ada gambar struktur organisasi.
            </p>
        <?php endif; ?>

        <!-- DESKRIPSI -->
        <div style="font-size:15px; line-height:1.85; color:#374151;">
            <?php
            if($data_struktur && !empty($data_struktur['deskripsi'])){
                // kalau deskripsi kamu berisi HTML dari admin, biarkan echo apa adanya
                echo $data_struktur['deskripsi'];
            } else {
                echo "<p style='margin:0; color:#6b7280;'><i>Belum ada deskripsi struktur organisasi.</i></p>";
            }
            ?>
        </div>
    </div>
</section>


<?php
// Ambil teks jurusan dari menu_konten
$q_jurusan_text = mysqli_query($koneksi, "SELECT konten FROM menu_konten WHERE menu='jurusan'");
$jurusan_text   = mysqli_fetch_assoc($q_jurusan_text);

// Ambil daftar jurusan dari tabel jurusan
$jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY id ASC");
?>

<!-- JURUSAN / PROGRAM KEAHLIAN -->
<section id="jurusan">
    <h2 class="section-title">Program Keahlian / Jurusan</h2>

    <?php if (!empty($jurusan_text['konten'])): ?>
        <div class="section-box" style="margin-bottom:25px;">
            <?php echo $jurusan_text['konten']; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php while($j = mysqli_fetch_assoc($jurusan)) : ?>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <?php if (!empty($j['foto'])): ?>
                        <img src="admin/img/jurusan/<?php echo $j['foto']; ?>"
                             alt="<?php echo $j['nama']; ?>"
                             class="card-img-top"
                             style="height:180px; object-fit:cover;">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title fw-bold" style="color:#000000;">
                            <?php echo $j['nama']; ?>
                        </h5>

                        <p class="mb-1" style="font-weight:bold; color:#555;">
                            <?php echo $j['singkatan']; ?>
                        </p>

                        <p class="card-text" style="color:#444; font-size:14px;">
                            <?php echo $j['deskripsi']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php

// ======================== PRESTASI ========================
$prestasi = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY tahun DESC, id DESC LIMIT 6");
?>

<section id="prestasi" style="padding:40px 0;">
    
    <div class="container">

        <h2 class="section-title text-center mb-4" style="font-weight:800;">
            Prestasi Siswa
        </h2>

        <?php if(!$prestasi || mysqli_num_rows($prestasi) == 0): ?>
            <p class="text-center">Belum ada data prestasi.</p>
        <?php else: ?>

            <div class="row g-4 justify-content-center">
                <?php while($p = mysqli_fetch_assoc($prestasi)) : ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100"
                             style="border-radius:18px; overflow:hidden;">

                            <?php if(!empty($p['foto'])): ?>
                                <img src="admin/img/prestasi/<?php echo $p['foto']; ?>"
                                     alt="<?php echo htmlspecialchars($p['nama']); ?>"
                                     style="width:100%; height:220px; object-fit:cover;">
                            <?php endif; ?>

                            <div class="card-body p-4">
                                <h5 style="font-weight:700; margin-bottom:6px;">
                                    <?php echo htmlspecialchars($p['nama']); ?>
                                </h5>

                                <div style="font-size:14px; font-weight:600; color:#6b7280; margin-bottom:10px;">
                                    <?php echo htmlspecialchars($p['tingkat']); ?> • <?php echo htmlspecialchars($p['tahun']); ?>
                                </div>

                                <p style="font-size:14px; color:#374151; line-height:1.6;">
                                    <?php echo nl2br(htmlspecialchars($p['deskripsi'])); ?>
                                </p>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php

// ======================== EKSTRAKURIKULER ========================
$ekskul = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler ORDER BY nama ASC");
?>
<section id="ekskul">
    <h2 class="section-title">Ekstrakurikuler</h2>

    <div class="row g-4">
        <?php if(mysqli_num_rows($ekskul) == 0): ?>
            <p class="text-center">Belum ada data ekstrakurikuler.</p>
        <?php else: ?>
            <?php while($e = mysqli_fetch_assoc($ekskul)) : ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">
                        <?php if(!empty($e['foto'])): ?>
                            <img src="admin/img/ekstrakurikuler/<?php echo $e['foto']; ?>"
                                 alt="<?php echo htmlspecialchars($e['nama']); ?>"
                                 class="card-img-top"
                                 style="height:180px; object-fit:cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title fw-bold" style="color:#000000;">
                                <?php echo htmlspecialchars($e['nama']); ?>
                            </h5>
                            <?php if(!empty($e['pembina'])): ?>
                                <p class="mb-1" style="font-size:14px; color:#555;">
                                    Pembina: <?php echo htmlspecialchars($e['pembina']); ?>
                                </p>
                            <?php endif; ?>
                            <?php if(!empty($e['jadwal'])): ?>
                                <p class="mb-1" style="font-size:14px; color:#555;">
                                    Jadwal: <?php echo htmlspecialchars($e['jadwal']); ?>
                                </p>
                            <?php endif; ?>
                            <p class="card-text" style="font-size:14px; color:#444;">
                                <?php echo nl2br($e['deskripsi']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<?php
// ======================== DOKUMENTASI / GALERI ========================
$dokumentasi = mysqli_query($koneksi, "SELECT * FROM dokumentasi ORDER BY tanggal DESC, id DESC LIMIT 12");
?>
<section id="dokumentasi">
    <h2 class="section-title">Dokumentasi Kegiatan</h2>

    <?php if(mysqli_num_rows($dokumentasi) == 0): ?>
        <p class="text-center">Belum ada dokumentasi kegiatan.</p>
    <?php else: ?>
        <div class="row g-3">
            <?php while($d = mysqli_fetch_assoc($dokumentasi)) : ?>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                        <img src="admin/img/dokumentasi/<?php echo $d['foto']; ?>"
                             alt="<?php echo htmlspecialchars($d['judul']); ?>"
                             class="card-img-top"
                             style="height:140px; object-fit:cover;">
                        <div class="card-body p-2">
                            <h6 class="mb-1" style="font-size:13px; font-weight:bold;">
                                <?php echo htmlspecialchars($d['judul']); ?>
                            </h6>
                            <?php if(!empty($d['kategori'])): ?>
                                <div style="font-size:11px; color:#777;">
                                    <?php echo htmlspecialchars($d['kategori']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if(!empty($d['tanggal'])): ?>
                                <div style="font-size:11px; color:#777;">
                                    <?php echo htmlspecialchars($d['tanggal']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>

<?php
// ======================== BERITA TERBARU ========================
$berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 3");
?>
<section id="berita" class="news-section">
    <div class="news-section-inner">
        <h2 class="news-title">Berita Terbaru</h2>
        <div class="news-underline">
            <span></span><span></span>
        </div>

        <?php if(!$berita || mysqli_num_rows($berita) == 0): ?>
            <p class="news-empty">Belum ada berita terbaru.</p>
        <?php else: ?>
            <div class="row g-4">
                <?php while($b = mysqli_fetch_assoc($berita)) :
                    $tgl = !empty($b['tanggal']) ? strtotime($b['tanggal']) : time();
                    $day = date('d', $tgl);
                    $monthYear = date('M, Y', $tgl);

                    $isi = strip_tags($b['isi']);
                    if(strlen($isi) > 110){
                        $isi = substr($isi, 0, 110).'...';
                    }
                ?>
                <div class="col-md-4">
                    <article class="news-card">
                        <div class="news-img-wrapper">
                            <?php if(!empty($b['foto'])): ?>
                                <img src="admin/img/berita/<?php echo htmlspecialchars($b['foto']); ?>"
                                     alt="<?php echo htmlspecialchars($b['judul']); ?>">
                            <?php else: ?>
                                <img src="img/default-berita.jpg" alt="Berita">
                            <?php endif; ?>

                            <div class="news-date-badge">
                                <span class="day"><?php echo $day; ?></span>
                                <span class="month"><?php echo $monthYear; ?></span>
                            </div>
                        </div>
                        <div class="news-body">
                            <h5><?php echo htmlspecialchars($b['judul']); ?></h5>
                            <p><?php echo htmlspecialchars($isi); ?></p>
                        </div>
                    </article>
                </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
// ======================== SARANA & PRASARANA ========================
$sarpras = mysqli_query($koneksi, "SELECT * FROM sarpras ORDER BY kategori, nama");
?>
<section id="sarana">
    <h2 class="section-title">Sarana &amp; Prasarana</h2>

    <?php if(!$sarpras || mysqli_num_rows($sarpras) == 0): ?>
        <p class="text-center">Belum ada data sarana &amp; prasarana.</p>
    <?php else: ?>
        <div class="row g-4 justify-content-center">
            <?php while($sp = mysqli_fetch_assoc($sarpras)) : ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">
                        <?php if(!empty($sp['foto'])): ?>
                            <img src="admin/img/sarpras/<?php echo htmlspecialchars($sp['foto']); ?>"
                                 alt="<?php echo htmlspecialchars($sp['nama']); ?>"
                                 class="card-img-top"
                                 style="height:200px; object-fit:cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title">
                                <?php echo htmlspecialchars($sp['nama']); ?>
                            </h5>
                            <p class="mb-1" style="font-size:14px; font-weight:600; color:#4b5563;">
                                <?php echo htmlspecialchars($sp['kategori']); ?>
                                <?php if(!empty($sp['lokasi'])): ?>
                                    · <?php echo htmlspecialchars($sp['lokasi']); ?>
                                <?php endif; ?>
                            </p>
                            <p class="card-text" style="font-size:14px;">
                                <?php echo nl2br(htmlspecialchars($sp['deskripsi'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>
<?php
$saran_info = "";

if(isset($_GET['saran']) && $_GET['saran'] == "ok"){
    $saran_info = "Terima kasih, kritik & saran berhasil dikirim.";
}
?>


<!-- ========== FOOTER ========== -->
<footer id="footer" style="background:#111827; color:white; margin-top:40px; padding:30px 0 15px;">
    <div class="container" style="max-width:1000px;">
        <div class="row g-4">

            <!-- Kolom 1: info sekolah -->
            <div class="col-md-4">
                <h5 style="font-weight:bold;">Tentang Sekolah</h5>
                <div style="font-size:14px; color:#e5e7eb; margin-top:6px;">
                    <?php
                    if($footer && !empty($footer['teks_kiri'])){
                        echo nl2br($footer['teks_kiri']);
                    } else {
                        echo "Isi konten footer di menu <b>Edit Footer</b> (admin).";
                    }
                    ?>
                </div>
            </div>

            <!-- Kolom 2: Google Maps -->
            <div class="col-md-4">
                <h5 style="font-weight:bold;">Lokasi</h5>
                <div style="border-radius:10px; overflow:hidden; height:200px; margin-top:6px;">
                    <?php
                    if($footer && !empty($footer['maps_embed'])){
                        echo $footer['maps_embed']; // iframe maps
                    } else {
                        echo "<div style='background:#1f2937; color:#9ca3af; height:100%;
                                     display:flex; align-items:center; justify-content:center;
                                     font-size:13px; text-align:center; padding:10px;'>
                               Belum ada peta Google Maps.<br>
                               Tambahkan kode embed di menu <b>Edit Footer</b> (admin).
                              </div>";
                    }
                    ?>
                </div>
            </div>

<!-- Kolom 3: form kritik & saran -->
<div class="col-md-4">
    <h5 style="font-weight:bold;">Kritik &amp; Saran</h5>

    <?php if(!empty($saran_info)): ?>
        <div style="background:#065f46; color:#d1fae5; padding:6px 10px;
                    border-radius:6px; font-size:13px; margin:8px 0;">
            <?= $saran_info ?>
        </div>
    <?php endif; ?>

    <!-- FORM YANG BENAR -->
    <form method="POST" action="proses_kritik_saran.php" style="margin-top:6px;">
        <div class="mb-2">
            <input type="text" name="nama_saran"
                   class="form-control form-control-sm"
                   placeholder="Nama" required>
        </div>

        <div class="mb-2">
            <input type="email" name="email_saran"
                   class="form-control form-control-sm"
                   placeholder="Email (opsional)">
        </div>

        <div class="mb-2">
            <textarea name="isi_saran" rows="3"
                      class="form-control form-control-sm"
                      placeholder="Tulis kritik / saran..." required></textarea>
        </div>

        <button type="submit" name="kirim_saran"
                class="btn btn-sm btn-light"
                style="color:#111827; font-weight:bold;">
            Kirim
        </button>
    </form>
</div>

                 
        <hr style="border-color:#374151; margin:20px 0 10px;">

        <div class="text-center" style="font-size:13px; color:#9ca3af;">
            &copy; <?php echo date('Y'); ?> SMK 1 Trunojoyo Madura. All rights reserved.
        </div>
    </div>
</footer>
<script>
document.addEventListener('scroll', function () {
    const header = document.querySelector('.topbar');
    if (!header) return;

    if (window.scrollY > 40) {
        header.classList.add('scrolled');   // header jadi sedikit lebih kecil
    } else {
        header.classList.remove('scrolled');
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdownWrap = document.querySelector('.beranda-dropdown');
    if (!dropdownWrap) return;

    const toggleBtn = dropdownWrap.querySelector('[data-bs-toggle="dropdown"]');
    if (!toggleBtn) return;

    const dd = bootstrap.Dropdown.getOrCreateInstance(toggleBtn, { autoClose: true });

    const isDesktop = () => window.matchMedia('(min-width: 769px)').matches;

    dropdownWrap.addEventListener('mouseenter', () => {
        if (isDesktop()) dd.show();
    });

    dropdownWrap.addEventListener('mouseleave', () => {
        if (isDesktop()) dd.hide();
    });

    // kalau klik "Beranda" (link), pastikan dropdown nutup
    const link = dropdownWrap.querySelector('.dropdown-link');
    link.addEventListener('click', () => dd.hide());
});
</script>


</body>
</html>
