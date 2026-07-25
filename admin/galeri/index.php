<?php
include '../../config/database.php';
include '../../config/session.php';

/* UPLOAD */

if(isset($_POST['upload'])){

    $judul = $_POST['judul'];

    $foto = $_FILES['foto']['name'];

    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../../assets/img/galeri/".$foto
    );

    mysqli_query($conn,
    "INSERT INTO galeri
    VALUES(
    NULL,
    '$judul',
    '$foto',
    NOW()
    )");

    echo "
    <script>
        alert('Foto berhasil upload');
        window.location='index.php';
    </script>
    ";
}

/* DATA */

$data = mysqli_query($conn,
"SELECT * FROM galeri
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Galeri Admin</title>

<link rel="stylesheet"
href="../../assets/css/style.css?v=<?php echo time(); ?>">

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
Dashboard
</a>
</li>

<li>
<a href="../anggota/index.php">
Anggota
</a>
</li>

<li>
<a href="../pengumuman/index.php">
Pengumuman
</a>
</li>

<li>
<a href="../berkas/index.php">
Berkas
</a>
</li>

<li>
<a href="index.php"
class="active">
<i class="fa fa-image"></i>
Galeri
</a>
</li>

<li>
<a href="../logout.php">
Logout
</a>
</li>

</ul>

</div>

<!-- CONTENT -->

<div class="main-content">

<div class="topbar">

<h1>

Galeri Foto

</h1>

</div>

<!-- FORM -->

<div class="form-box">

<form method="POST"
enctype="multipart/form-data">

<input
type="text"
name="judul"
placeholder="Judul Foto"
required>

<input
type="file"
name="foto"
required>

<button
type="submit"
name="upload">

Upload Foto

</button>

</form>

</div>

<!-- GRID -->

<div class="galeri-grid-admin">

<?php while($d = mysqli_fetch_array($data)){ ?>

<div class="galeri-card-admin">

<img
   src="../../assets/img/galeri/<?php echo $d['file']; ?>"
   alt="<?php echo $d['judul']; ?>">

<div class="galeri-content-admin">

<h3>

<?= $d['judul']; ?>

</h3>

<a href="hapus.php?id=<?= $d['id']; ?>"
class="btn-hapus"
onclick="return confirm('Hapus foto?')">

Hapus

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>