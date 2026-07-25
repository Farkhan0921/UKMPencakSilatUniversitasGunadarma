<?php
include '../../config/database.php';
include '../../config/session.php';

$data = mysqli_query($conn,
"SELECT * FROM pengumuman
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Pengumuman</title>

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
                    Data Pengumuman
                </h1>

                <p>
                    Kelola pengumuman UKM Pencak Silat
                </p>

            </div>

            <a href="tambah.php"
            class="btn-tambah">

                <i class="fa fa-plus"></i>

                Tambah Pengumuman

            </a>

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($d = mysqli_fetch_array($data)){
                ?>

                <tr>

                    <td>

                        <?= $no++; ?>

                    </td>

                    <td>

                        <?= $d['judul']; ?>

                    </td>

                    <td>

                        <?= $d['tanggal']; ?>

                    </td>

                    <td>

                        <a href="edit.php?id=<?= $d['id']; ?>"
                        class="btn-edit">

                            <i class="fa fa-edit"></i>

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $d['id']; ?>"
                        class="btn-hapus"
                        onclick="return confirm('Hapus pengumuman?')">

                            <i class="fa fa-trash"></i>

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>