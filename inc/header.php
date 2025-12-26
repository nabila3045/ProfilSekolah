<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SMK 1 Trunojoyo Madura</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ===== CSS NAVBAR & GLOBAL ===== -->
    <style>
    body{
        margin:0;
        font-family:system-ui, Arial, sans-serif;
        background:#f3f4f6;
    }

    .topbar{
        position:sticky;
        top:0;
        background:#fff;
        border-bottom:1px solid #e5e7eb;
        z-index:999;
    }

    .nav-container{
        max-width:1400px;
        margin:auto;
        padding:10px 32px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .brand{
        display:flex;
        align-items:center;
        gap:12px;
    }

    .brand img{
        height:48px; /* INI YANG BIKIN LOGO NORMAL */
    }

    .brand-title span:first-child{
        font-weight:800;
        font-size:18px;
        white-space:nowrap;
    }

    .brand-title span:last-child{
        font-size:13px;
        color:#6b7280;
    }

    .main-nav{
        display:flex;
        align-items:center;
        gap:18px;
    }

    .main-nav a,
    .dropdown-toggle{
        font-size:14px;
        font-weight:600;
        text-decoration:none;
        color:#111827;
    }

    </style>
</head>

<body>

<header class="topbar">
    <div class="nav-container">

        <div class="brand">
            <img src="img/logo-smk-trunojoyo.png">
            <div class="brand-title">
                <span>SMK 1 TRUNOJOYO MADURA</span>
                <span>Smart, Talented, Motivated</span>
            </div>
        </div>

        <nav class="main-nav">

            <div class="dropdown">
                <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#">
                    Beranda
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="sambutan.php">Sambutan Kepala Sekolah</a></li>
                    <li><a class="dropdown-item" href="visi-misi.php">Visi & Misi</a></li>
                </ul>
            </div>

            <a href="admin/login.php">Admin</a>
        </nav>

    </div>
</header>
