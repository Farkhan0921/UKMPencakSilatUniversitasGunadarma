<?php
include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM berkas
WHERE id='$id'");

$d = mysqli_fetch_array($data);

unlink("../../assets/upload/".$d['file']);

mysqli_query($conn,
"DELETE FROM berkas
WHERE id='$id'");

echo "
<script>
    alert('Berkas berhasil dihapus');
    window.location='index.php';
</script>
";
?>