<?php
include '../../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM pengumuman
WHERE id='$id'");

echo "
<script>
    alert('Pengumuman berhasil dihapus');
    window.location='index.php';
</script>
";
?>