```html
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKM Pencak Silat Universitas Gunadarma</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->
 <header class="navbar">

    <div class="container nav-wrapper">

        <div class="logo">
            <img src="../assets/img/mp.png">

            <div class="logo-text">
                UKM Pencak Silat
                <span>Universitas Gunadarma</span>
            </div>
        </div>

        <!-- Tombol Hamburger -->
        <div class="menu-toggle" id="menu-toggle">
            <i class="fa-solid fa-bars"></i>
        </div>

        <nav class="menu" id="menu">

            <a href="index.php">Home</a>
            <a href="profil.php">Profil</a>
            <a href="pengumuman.php">Pengumuman</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="galeri.php">Galeri</a>
            <a href="upload_berkas.php">Upload Berkas</a>

            <a href="../admin/login.php" class="login-btn">
                <i class="fa fa-user"></i>
                Login
            </a>

        </nav>

    </div>

</header>

    <!-- =========================
         HERO SECTION
    ========================== -->
    <section class="hero">

        <div class="overlay"></div>

        <div class="container hero-content">

            <small>UNIVERSITAS GUNADARMA</small>

            <h1>
                UKM Pencak Silat 
            </h1>
            <p>
                Disiplin Tradisi, Prestasi Modern.
                Bergabunglah dengan komunitas bela diri
                warisan budaya bangsa yang membentuk
                karakter unggul dan fisik yang tangguh.
            </p>

            <div class="hero-btn">

                <a href="pendaftaran.php" class="btn1">
                    Daftar Sekarang
                </a>

                

            </div>

        </div>

    </section>

    

    <!-- =========================
         CHATBOT
    ========================== -->
    <div class="chatbot-btn" onclick="toggleChat()">
        💬
    </div>

    <div class="chatbot-box" id="chatbot">

        <div class="chat-header">
            Chat UKM Pencak Silat
        </div>

        <div class="chat-body" id="chatBody">

            <div class="bot-msg">
                Halo 👋 Ada yang bisa saya bantu?
            </div>

        </div>

        <div class="chat-input">

            <input type="text"
                id="userInput"
                placeholder="Tulis pertanyaan...">

            <button onclick="sendMessage()">
                Kirim
            </button>

        </div>

    </div>

    <!-- =========================
         FOOTER
    ========================== -->
    <?php include '../includes/footer.php'; ?>

    <!-- JS Navbar -->
<script src="../assets/js/script.js"></script>

    <!-- JS -->
    <script src="../assets/js/chatbot.js"></script>


</body>

</html>
```
