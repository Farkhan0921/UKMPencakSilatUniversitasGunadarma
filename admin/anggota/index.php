<?php
include '../../config/database.php';
include '../../config/session.php';

$data = mysqli_query($conn,
"SELECT * FROM anggota
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Anggota</title>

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

                <a href="index.php"
                class="active">

                    <i class="fa fa-users"></i>

                    Anggota

                </a>

            </li>

            <li>

                <a href="../pengumuman/index.php">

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

                    Data Anggota

                </h1>

                <p>

                    Kelola data anggota UKM Pencak Silat

                </p>

            </div>

            <a href="tambah.php"
            class="btn-tambah">

                <i class="fa fa-plus"></i>

                Tambah Anggota

            </a>

        </div>

        <!-- SEARCH -->

        <div class="search-box-admin">

            <i class="fa fa-search"></i>

            <input
            type="text"
            placeholder="Cari anggota...">

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table id="anggotaTable">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Jurusan</th>
                        <th>No HP</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($d = mysqli_fetch_array($data)){
                ?>

                <tr class="anggota-row">

                    <td>

                        <?= $no++; ?>

                    </td>

                    <td>

                        <?= $d['nama']; ?>

                    </td>

                    <td>

                        <?= $d['npm']; ?>

                    </td>

                    <td>

                        <?= $d['jurusan']; ?>

                    </td>

                    <td>

                        <?= $d['no_hp']; ?>

                    </td>

                    <td class="aksi-btn">

                        <a href="edit.php?id=<?= $d['id']; ?>"
                        class="btn-edit">

                            <i class="fa fa-edit"></i>

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $d['id']; ?>"
                        class="btn-hapus"
                        onclick="return confirm('Hapus data anggota?')">

                            <i class="fa fa-trash"></i>

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

            <!-- EMPTY -->

            <div id="emptyState"
            class="empty-state"
            style="display:none;">

                <i class="fa fa-users"></i>

                <h3>

                    Data tidak ditemukan

                </h3>

            </div>

        </div>

    </div>

</div>

<!-- SEARCH SCRIPT -->

<script>

const searchInput =
document.getElementById("searchInput");

const rows =
document.querySelectorAll(".anggota-row");

const emptyState =
document.getElementById("emptyState");

searchInput.addEventListener("keyup", function(){

    let filter =
    searchInput.value.toLowerCase();

    let visible = 0;

    rows.forEach(row => {

        let text =
        row.innerText.toLowerCase();

        if(text.includes(filter)){

            row.style.display = "";

            visible++;

        }else{

            row.style.display = "none";

        }

    });

    if(visible == 0){

        emptyState.style.display = "block";

    }else{

        emptyState.style.display = "none";

    }

});

</script>

</body>
</html>