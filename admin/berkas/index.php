<?php
include '../../config/database.php';
include '../../config/session.php';

/* UPLOAD */

if(isset($_POST['upload'])){

    $nama_berkas = $_POST['nama_berkas'];

    $file = $_FILES['file']['name'];

    $tmp = $_FILES['file']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../../assets/upload/".$file
    );

    mysqli_query($conn,
    "INSERT INTO berkas
    VALUES(
    NULL,
    '$nama_berkas',
    '$file',
    'Admin',
    NOW()
    )");

    echo "
    <script>

        alert('Berkas berhasil upload');

        window.location='index.php';

    </script>
    ";
}

/* DATA */

$data = mysqli_query($conn,
"SELECT * FROM berkas
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Berkas</title>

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

                <a href="../pengumuman/index.php">

                    <i class="fa fa-bullhorn"></i>

                    Pengumuman

                </a>

            </li>

            <li>

                <a href="index.php"
                class="active">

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
                    Data Berkas
                </h1>

                <p>
                    Kelola file dan dokumen UKM
                </p>

            </div>

        </div>

        <!-- FORM -->

        <form method="POST"
        enctype="multipart/form-data"
        class="upload-form">

            <input
            type="text"
            name="nama_berkas"
            placeholder="Nama Berkas"
            required>

            <input
            type="file"
            name="file"
            required>

            <button
            type="submit"
            name="upload"
            class="upload-btn">

                <i class="fa fa-upload"></i>

                Upload Berkas

            </button>

        </form>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama Berkas</th>
                        <th>File</th>
                        <th>Upload By</th>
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

                        <?= $d['nama_berkas']; ?>

                    </td>

                    <td>

                        <i class="fa fa-file"></i>

                        <?= $d['file']; ?>

                    </td>

                    <td>

                        <?= $d['upload_by']; ?>

                    </td>

                    <td>

                        <?= date(
                        'd F Y',
                        strtotime($d['tanggal'])
                        ); ?>

                    </td>

                    <td>

                        <a href="download.php?file=<?= $d['file']; ?>"
                        class="btn-edit">

                            <i class="fa fa-download"></i>

                            Download

                        </a>

                        <a href="hapus.php?id=<?= $d['id']; ?>"
                        class="btn-hapus"
                        onclick="return confirm('Hapus berkas?')">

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