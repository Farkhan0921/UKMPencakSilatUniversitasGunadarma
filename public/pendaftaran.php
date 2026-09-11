<?php
include '../config/database.php';

if(isset($_POST['daftar'])){

    $nama     = $_POST['nama'];
    $npm      = $_POST['npm'];
    $jurusan  = $_POST['jurusan'];
    $nohp     = $_POST['nohp'];
    $alamat   = $_POST['alamat'];

    $simpan = mysqli_query($conn,"
        INSERT INTO anggota
        (
            nama,
            npm,
            jurusan,
            no_hp,
            alamat,
            foto,
            tanggal_daftar
        )
        VALUES
        (
            '$nama',
            '$npm',
            '$jurusan',
            '$nohp',
            '$alamat',
            '',
            NOW()
        )
    ");

    if($simpan){
        echo "
        <script>
            alert('Pendaftaran anda sudah Berhasil, admin akan menghubungi anda melalui WhatsApp');
            window.location='pendaftaran.php';
        </script>
        ";
    }else{
        echo "
        <script>
            alert('Pendaftaran Gagal');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pendaftaran Anggota</title>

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

            Pendaftaran Anggota Baru

        </h1>

        <p>

            Bergabung bersama UKM Pencak Silat
            Universitas Gunadarma

        </p>

    </div>

</section>

<!-- FORM -->

<section class="form-section">

    <div class="container">

        <div class="form-card">

            <form method="POST">


<div class="input-box">

    <label>Nama Lengkap</label>

    <input
    type="text"
    name="nama"
    placeholder="Masukkan nama lengkap"
    required>

</div>

<div class="input-box">

    <label>NPM</label>

    <input
    type="text"
    name="npm"
    placeholder="Masukkan NPM"
    required>

</div>

<div class="input-box">

    <label>Jurusan</label>

    <input
    type="text"
    name="jurusan"
    placeholder="Masukkan jurusan"
    required>

</div>

<div class="input-box">

    <label>No HP</label>

    <input
    type="text"
    name="nohp"
    placeholder="Masukkan nomor HP"
    required>

</div>

<div class="input-box">

    <label>Region</label>

    <textarea
    name="alamat"
    placeholder="Masukkan alamat"
    required></textarea>

</div>

<button
type="submit"
name="daftar"
class="btn-submit">

    Daftar Sekarang

</button>
```

</form>


        </div>

    </div>

</section>

<!-- FOOTER -->

<?php include '../includes/footer.php'; ?>

<!-- Javascript -->
<script src="../assets/js/script.js"></script>
<script src="../assets/js/chatbot.js"></script>

</body>
</html>