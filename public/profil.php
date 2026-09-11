<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Profil UKM</title>

<link rel="stylesheet"
href="../assets/css/style.css?v=<?php echo time(); ?>">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>
<body>

<!-- =========================
     NAVBAR
========================= -->

<header class="navbar">

    <div class="container nav-wrapper">

        <!-- Logo -->
        <div class="logo">

            <img src="../assets/img/mp.png" alt="Logo UKM">

            <div class="logo-text">

                UKM Pencak Silat

                <span>Universitas Gunadarma</span>

            </div>

        </div>

        <!-- Tombol Hamburger -->
        <div class="menu-toggle" id="menu-toggle">
            <i class="fa-solid fa-bars"></i>
        </div>

        <!-- Menu -->
        <nav class="menu" id="menu">

            <a href="index.php">Home</a>

            <a href="profil.php">Profil</a>

            <a href="pengumuman.php">Pengumuman</a>

            <a href="pendaftaran.php">Pendaftaran</a>

            <a href="galeri.php">Galeri</a>

            <a href="upload_berkas.php">Upload Berkas</a>

            <a href="../admin/login.php" class="login-btn">

                <i class="fa fa-user"></i>

                Login

            </a>

        </nav>

    </div>

</header>
<!-- HEADER -->

<section class="page-header">

    <div class="container">

        <h1>

            Profil UKM Pencak Silat

        </h1>

        <p>

            Mengenal lebih dekat organisasi
            UKM Pencak Silat Universitas Gunadarma

        </p>

    </div>

</section>

<!-- CONTENT -->

<section class="info">

<div class="container">

    <div class="info-grid">

        <!-- CARD -->

        <div class="card">

            <h2>

                Sejarah & Filosofi

            </h2>

            <p>

                UKM Pencak Silat Universitas Gunadarma
                merupakan organisasi mahasiswa yang bergerak
                di bidang seni bela diri tradisional Indonesia.

                <br><br>

                Organisasi ini bertujuan membentuk karakter
                disiplin, sportif, dan meningkatkan prestasi mahasiswa.

                <br><br>

                Selain sebagai wadah olahraga,
                UKM ini juga menjaga budaya pencak silat
                sebagai warisan bangsa.

            </p>

        </div>

        <!-- CARD -->

        <div class="card dark">

            <h2>

                Visi

            </h2>

            <p>

                Menjadi UKM bela diri unggulan
                yang aktif, berprestasi,
                dan berkarakter.

            </p>

            <br>

            <h2>

                Misi

            </h2>

            <p>

                • Mengembangkan kemampuan atlet

                <br><br>

                • Menjaga budaya pencak silat

                <br><br>

                • Meningkatkan solidaritas anggota

            </p>

        </div>

    </div>

    <!-- STATS -->

    <div class="stats">

        <div class="stat-box">

            <h1>20+</h1>

            <span>Medali</span>

        </div>

        <div class="stat-box">

            <h1>50</h1>

            <span>Anggota Aktif</span>

        </div>

        <div class="stat-box">

            <h1>25</h1>

            <span>Kejuaraan</span>

        </div>

       

    </div>

</div>

</section>

<!-- FOOTER -->

<?php include '../includes/footer.php'; ?>
<!-- JS -->
<script src="../assets/js/script.js"></script>
<script src="../assets/js/chatbot.js"></script>
