<?php
include '../config/database.php';

$data = mysqli_query(
    $conn,
    "SELECT * FROM galeri ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Galeri UKM</title>

<link rel="stylesheet"
href="../assets/css/style.css?v=<?php echo time(); ?>">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>
<body>

<!-- NAVBAR -->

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

        <h1>Galeri Kegiatan</h1>

        <p>
            Dokumentasi kegiatan, latihan,
            perlombaan, dan event UKM
            Pencak Silat Universitas Gunadarma
        </p>

    </div>

</section>

<!-- GALERI -->

<section class="info">

    <div class="container">

        <div class="gallery-grid">

            <?php while($d = mysqli_fetch_assoc($data)){ ?>

                <div class="gallery-item">

                    <img
                    src="../assets/img/galeri/<?php echo $d['file']; ?>"
                    alt="<?php echo $d['judul']; ?>">

                    <h3>
                        <?php echo $d['judul']; ?>
                    </h3>

                </div>

            <?php } ?>

        </div>

    </div>

</section>

<!-- FOOTER -->

<?php include '../includes/footer.php'; ?>

<script src="../assets/js/script.js"></script>
<script src="../assets/js/chatbot.js"></script>

</body>
</html>