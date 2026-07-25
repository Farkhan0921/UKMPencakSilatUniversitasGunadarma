<?php
include '../../config/database.php';
include '../../config/session.php';

if(isset($_POST['simpan'])){

    $nama     = $_POST['nama'];
    $npm      = $_POST['npm'];
    $jurusan  = $_POST['jurusan'];
    $no_hp    = $_POST['no_hp'];
    $alamat   = $_POST['alamat'];

    $query = mysqli_query($conn,"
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
            '$no_hp',
            '$alamat',
            '',
            NOW()
        )
    ");

    if($query){

        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location='index.php';
        </script>
        ";

    }else{

        echo mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Anggota</title>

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

                <h1>
                    Tambah Anggota
                </h1>

                <p>
                    Tambahkan data anggota baru
                </p>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-container">

            <form method="POST">

                <div class="form-group">

                    <label>
                        Nama Lengkap
                    </label>

                    <input type="text"
                    name="nama"
                    placeholder="Masukkan nama"
                    required>

                </div>

                <div class="form-group">

                    <label>
                        NPM
                    </label>

                    <input type="text"
                    name="npm"
                    placeholder="Masukkan NPM"
                    required>

                </div>

                <div class="form-group">

                    <label>
                        Jurusan
                    </label>

                    <input type="text"
                    name="jurusan"
                    placeholder="Masukkan jurusan"
                    required>

                </div>

                <div class="form-group">

                    <label>
                        No HP
                    </label>

                    <input type="text"
                    name="no_hp"
                    placeholder="Masukkan nomor HP"
                    required>

                </div>

                <div class="form-group">

                    <label>
                        Alamat
                    </label>

                    <textarea
                    name="alamat"
                    rows="5"
                    placeholder="Masukkan alamat"
                    required></textarea>

                </div>

                <button
                type="submit"
                name="simpan"
                class="btn-simpan">

                    <i class="fa fa-save"></i>

                    Simpan Data

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>