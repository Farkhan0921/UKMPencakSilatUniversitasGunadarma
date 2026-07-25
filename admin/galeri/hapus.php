<?php
include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM galeri
WHERE id='$id'");

$d = mysqli_fetch_array($data);

unlink("../../assets/img/galeri/".$d['foto']);

mysqli_query($conn,
"DELETE FROM galeri
WHERE id='$id'");

echo "
<script>
alert('Foto berhasil dihapus');
window.location='index.php';
</script>
";
?>