<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (isset($_POST['upload'])) {

    $nama = $_POST['nama_berkas'];
    $upload_by = "Mahasiswa";

    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../assets/upload/" . $file
    );

    mysqli_query($conn, "
        INSERT INTO berkas
        VALUES (
            NULL,
            '$nama',
            '$file',
            '$upload_by',
            NOW()
        )
    ");

    echo "
    <script>
        alert('Dokumen berhasil diupload');
        window.location='upload_berkas.php';
    </script>
    ";
}
?>
<link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
<!-- =========================
     HEADER
========================= -->

<section class="page-header">

    <div class="container">

        <h1>Upload Berkas</h1>

        <p>
            Upload dokumen persyaratan pertandingan,
            sertifikat, maupun berkas kegiatan
            UKM Pencak Silat Universitas Gunadarma.
        </p>

    </div>

</section>

<!-- =========================
     FORM UPLOAD
========================= -->

<section class="upload-section">

    <div class="container">

        <!-- Tombol Kembali -->
        <div class="back-btn-area">

            <a href="javascript:history.back()" class="btn-back">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <!-- Card Upload -->
        <div class="upload-card">

            <h2>Form Upload Berkas</h2>

            <form method="POST" enctype="multipart/form-data">

                <div class="input-group">

                    <label for="nama_berkas">
                        Nama Berkas
                    </label>

                    <input
                        type="text"
                        id="nama_berkas"
                        name="nama_berkas"
                        placeholder="Masukkan nama dokumen"
                        required>

                </div>

                <div class="input-group">

                    <label for="file">
                        Pilih File
                    </label>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        required>

                </div>

                <button
                    type="submit"
                    name="upload"
                    class="btn-upload">

                    <i class="fa fa-upload"></i>
                    Upload Berkas

                </button>

            </form>

        </div>

    </div>

</section>

<!-- =========================
     FOOTER
========================= -->

<?php include '../includes/footer.php'; ?>

<!-- =========================
     JAVASCRIPT
========================= -->

<script src="../assets/js/script.js"></script>
<script src="../assets/js/chatbot.js"></script>