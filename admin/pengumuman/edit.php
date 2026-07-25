<?php
include '../../config/database.php';
include '../../config/session.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM pengumuman
WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['submit'])){

    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    mysqli_query($conn,
    "UPDATE pengumuman SET

    judul='$judul',
    isi='$isi'

    WHERE id='$id'
    ");

    echo "
    <script>
        alert('Pengumuman berhasil diupdate');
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

<title>Edit Pengumuman</title>

<link rel="stylesheet"
href="../../assets/css/admin.css?v=<?php echo time(); ?>">

</head>
<body>

<div class="form-container">

    <div class="form-box">

        <h1>

            Edit Pengumuman

        </h1>

        <form method="POST">

            <input type="text"
            name="judul"
            value="<?= $d['judul']; ?>"
            required>

            <textarea
            name="isi"
            required><?= $d['isi']; ?></textarea>

            <button
            type="submit"
            name="submit">

                Update

            </button>

        </form>

    </div>

</div>

</body>
</html>