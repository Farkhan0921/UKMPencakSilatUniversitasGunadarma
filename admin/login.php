<?php
session_start();
include '../config/database.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'");

    if(mysqli_num_rows($cek) > 0){

        $_SESSION['login'] = true;

        header("Location: dashboard.php");

    }else{

        echo "
        <script>
        alert('Login gagal Email atau Password salah');
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link rel="stylesheet"
href="../assets/css/style.css?v=<?php echo time(); ?>">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>
<body>

<div class="login-page">

    <div class="login-box">

        <div class="login-logo">

            <i class="fa-solid fa-hand-fist"></i>

        </div>

        <h1>

            Admin Login

        </h1>

        <p>

            UKM Pencak Silat Universitas Gunadarma

        </p>

        <form method="POST">

            <div class="input-group">

                <label>Email</label>

                <input type="email"
                name="email"
                placeholder="Masukkan email"
                required>

            </div>

            <div class="input-group">

                <label>Password</label>

                <input type="password"
                name="password"
                placeholder="Masukkan password"
                required>

            </div>

            <button
            type="submit"
            name="login"
            class="login-button">

                Login Sekarang

            </button>
            
            <a href="../public/index.php"
              class="back-home-btn">
            
              <i class="fa fa-arrow-left"></i>
            
               Kembali ke Home
             </a>

        </form>

        <div class="login-footer">

            © 2026 UKM Pencak Silat

        </div>

    </div>

</div>

</body>
</html>