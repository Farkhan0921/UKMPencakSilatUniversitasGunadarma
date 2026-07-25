<?php
include '../../config/database.php';
include '../../config/session.php';

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d');

    mysqli_query($conn,"
    INSERT INTO pengumuman
    (
        judul,
        isi,
        gambar,
        tanggal
    )
    VALUES
    (
        '$judul',
        '$isi',
        '',
        '$tanggal'
    )
    ");

    echo "
    <script>

        alert('Pengumuman berhasil ditambah');

        window.location='index.php';

    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Pengumuman</title>

<link rel="stylesheet"
href="../../assets/css/style.css?v=<?php echo time(); ?>">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="admin-container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="sidebar-logo">

            <h2>
                Universitas Gunadarma
            </h2>

            <p>
                Admin Panel
            </p>

        </div>

        <ul>

            <li>

                <a href="../dashboard.php">

                    <i class="fa fa-home"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="../anggota/index.php">

                    <i class="fa fa-users"></i>

                    Anggota

                </a>

            </li>

            <li>

                <a href="index.php"
                class="active">

                    <i class="fa fa-bullhorn"></i>

                    Pengumuman

                </a>

            </li>

            <li>

                <a href="../berkas/index.php">

                    <i class="fa fa-folder"></i>

                    Berkas

                </a>

            </li>

            <li>

                <a href="../galeri/index.php">

                    <i class="fa fa-image"></i>

                    Galeri

                </a>

            </li>

            <li>

                <a href="../logout.php">

                    <i class="fa fa-sign-out-alt"></i>

                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>
                    Tambah Pengumuman
                </h1>

                <p>
                    Tambahkan informasi terbaru UKM
                </p>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-container">

            <form method="POST">

                <div class="form-group">

                    <label>
                        Judul Pengumuman
                    </label>

                    <input
                    type="text"
                    name="judul"
                    placeholder="Masukkan judul pengumuman"
                    required>

                </div>

                <div class="form-group">

                    <label>
                        Isi Pengumuman
                    </label>

                    <textarea
                    name="isi"
                    rows="8"
                    placeholder="Tulis isi pengumuman..."
                    required></textarea>

                </div>

                <button
                type="submit"
                name="simpan"
                class="btn-simpan">

                    <i class="fa fa-save"></i>

                    Simpan Pengumuman

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>