<?php
include '../config/database.php';

$data = mysqli_query(
    $conn,
    "SELECT * FROM pengumuman ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengumuman UKM</title>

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

<section class="page-header">

    <div class="container">

        <h1>Pengumuman UKM</h1>

        <p>
            Informasi terbaru kegiatan,
            event, dan pengumuman resmi
            UKM Pencak Silat Universitas Gunadarma
        </p>

    </div>

</section>

<section class="info">

<div class="container">

    <div class="announcement-grid">

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

        <div class="announcement-card">

            <div class="announcement-content">

                <span class="badge">

                    Pengumuman

                </span>

                <h2>

                    <?php echo $d['judul']; ?>

                </h2>

                <p>

                    <?php echo substr($d['isi'],0,120); ?>...

                </p>

                <a
                href="detail_pengumuman.php?id=<?php echo $d['id']; ?>"
                class="read-more">

                    Baca Selengkapnya

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</section>

<?php include '../includes/footer.php'; ?>

<!-- Javascript -->
<script src="../assets/js/script.js"></script>
<script src="../assets/js/chatbot.js"></script>

</body>
</html>