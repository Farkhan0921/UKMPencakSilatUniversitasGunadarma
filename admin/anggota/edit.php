<?php
include '../../config/database.php';
include '../../config/session.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM anggota WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){

    $nama     = $_POST['nama'];
    $npm      = $_POST['npm'];
    $jurusan  = $_POST['jurusan'];
    $no_hp    = $_POST['no_hp'];
    $alamat   = $_POST['alamat'];

    mysqli_query($conn,"
        UPDATE anggota SET
        nama='$nama',
        npm='$npm',
        jurusan='$jurusan',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Anggota</title>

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

            <h2>Universitas Gunadarma</h2>

            <p>Admin Panel</p>

        </div>

        <ul>

            <li>
                <a href="../dashboard.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="index.php" class="active">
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

        <div class="topbar">

            <div>

                <h1>Edit Anggota</h1>

                <p>Ubah data anggota UKM Pencak Silat</p>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-container">

            <form method="POST">

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input
                    type="text"
                    name="nama"
                    value="<?= $d['nama']; ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>NPM</label>

                    <input
                    type="text"
                    name="npm"
                    value="<?= $d['npm']; ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Jurusan</label>

                    <input
                    type="text"
                    name="jurusan"
                    value="<?= $d['jurusan']; ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>No HP</label>

                    <input
                    type="text"
                    name="no_hp"
                    value="<?= $d['no_hp']; ?>"
                    required>

                </div>

                <div class="form-group">

                    <label>Alamat</label>

                    <textarea
                    name="alamat"
                    rows="5"
                    required><?= $d['alamat']; ?></textarea>

                </div>

                <button
                type="submit"
                name="submit"
                class="btn-simpan">

                    <i class="fa fa-save"></i>

                    Update Data

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>