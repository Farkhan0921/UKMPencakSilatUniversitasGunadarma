<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

/* CEK ID */

if(!isset($_GET['id'])){

    echo "
    <script>
        alert('Pengumuman tidak ditemukan');
        window.location='pengumuman.php';
    </script>
    ";

    exit;
}

$id = $_GET['id'];

/* AMBIL DATA */

$query = mysqli_query(
    $conn,
    "SELECT * FROM pengumuman WHERE id='$id'"
);

$d = mysqli_fetch_assoc($query);

/* CEK DATA */

if(!$d){

    echo "
    <script>
        alert('Data pengumuman tidak ditemukan');
        window.location='pengumuman.php';
    </script>
    ";

    exit;
}
?>

<section class="detail-section">

    <div class="container">

        <div class="detail-card">

            <small>
                <?= date('d F Y', strtotime($d['tanggal'])); ?>
            </small>

            <h1>
                <?= $d['judul']; ?>
            </h1>

            <p>
                <?= nl2br($d['isi']); ?>
            </p>

            <a href="pengumuman.php"
            class="btn-kembali">

                ← Kembali ke Pengumuman

            </a>

        </div>

    </div>

</section>

<?php include '../includes/footer.php'; ?>