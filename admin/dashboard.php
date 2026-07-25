<?php
include '../config/database.php';
include '../config/session.php';

/* TOTAL */

$totalAnggota =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM anggota")
);

$totalPengumuman =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM pengumuman")
);

$totalBerkas =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM berkas")
);

/* CHART DATA */

$anggotaTI =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM anggota
WHERE jurusan='Teknik Informatika'")
);

$anggotaSI =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM anggota
WHERE jurusan='Sistem Informasi'")
);

$anggotaDKV =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM anggota
WHERE jurusan='DKV'")
);

$anggotaLain =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM anggota
WHERE jurusan NOT IN
('Teknik Informatika',
'Sistem Informasi',
'DKV')")
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link rel="stylesheet"
href="../assets/css/style.css?v=<?php echo time(); ?>">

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

                <a href="dashboard.php"
                class="active">

                    <i class="fa fa-home"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="anggota/index.php">

                    <i class="fa fa-users"></i>

                    Anggota

                </a>

            </li>

            <li>

                <a href="pengumuman/index.php">

                    <i class="fa fa-bullhorn"></i>

                    Pengumuman

                </a>

            </li>

            <li>

                <a href="berkas/index.php">

                    <i class="fa fa-folder"></i>

                    Berkas

                </a>

            </li>

            <li>

                <a href="galeri/index.php">

                    <i class="fa fa-image"></i>

                    Galeri

                </a>

            </li>

            <li>

                <a href="logout.php">

                    <i class="fa fa-sign-out-alt"></i>

                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>

                    Dashboard Admin

                </h1>

                <p>

                    Selamat datang di panel admin UKM Pencak Silat

                </p>

            </div>

            <div class="admin-user">

                <i class="fa fa-user-circle"></i>

                Admin

            </div>

        </div>

        <!-- CARDS -->

        <div class="dashboard-cards">

            <!-- CARD -->

            <div class="card-box">

                <div>

                    <h3>

                        Total Anggota

                    </h3>

                    <h2>

                        <?= $totalAnggota; ?>

                    </h2>

                </div>

                <i class="fa fa-users"></i>

            </div>

            <!-- CARD -->

            <div class="card-box">

                <div>

                    <h3>

                        Pengumuman

                    </h3>

                    <h2>

                        <?= $totalPengumuman; ?>

                    </h2>

                </div>

                <i class="fa fa-bullhorn"></i>

            </div>

            <!-- CARD -->

            <div class="card-box">

                <div>

                    <h3>

                        Berkas

                    </h3>

                    <h2>

                        <?= $totalBerkas; ?>

                    </h2>

                </div>

                <i class="fa fa-folder"></i>

            </div>

        </div>

        <!-- CHART -->

        

        <!-- QUICK ACTION -->



        <!-- TABLE -->

        <div class="table-box">

            <div class="table-header">

                <h2>

                    Anggota Terbaru

                </h2>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Jurusan</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $data = mysqli_query($conn,
                "SELECT * FROM anggota
                ORDER BY id DESC
                LIMIT 5");

                while($d = mysqli_fetch_array($data)){

                ?>

                <tr>

                    <td>

                        <?= $no++; ?>

                    </td>

                    <td>

                        <?= $d['nama']; ?>

                    </td>

                    <td>

                        <?= $d['npm']; ?>

                    </td>

                    <td>

                        <?= $d['jurusan']; ?>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- CHART JS -->

<script>

/* DOUGHNUT */

const jurusanChart =
document.getElementById('jurusanChart');

new Chart(jurusanChart, {

    type:'doughnut',

    data:{

        labels:[
            'Teknik Informatika',
            'Sistem Informasi',
            'DKV',
            'Lainnya'
        ],

        datasets:[{

            data:[

                <?= $anggotaTI; ?>,
                <?= $anggotaSI; ?>,
                <?= $anggotaDKV; ?>,
                <?= $anggotaLain; ?>

            ],

            backgroundColor:[

                '#17004d',
                '#5b21b6',
                '#f0c75e',
                '#d61d1d'

            ],

            borderWidth:0

        }]

    },

    options:{

        responsive:true,

        plugins:{

            legend:{
                position:'bottom'
            }

        }

    }

});

/* BAR */

const statistikChart =
document.getElementById('statistikChart');

new Chart(statistikChart, {

    type:'bar',

    data:{

        labels:[
            'Anggota',
            'Pengumuman',
            'Berkas'
        ],

        datasets:[{

            data:[

                <?= $totalAnggota; ?>,
                <?= $totalPengumuman; ?>,
                <?= $totalBerkas; ?>

            ],

            backgroundColor:[

                '#17004d',
                '#f0c75e',
                '#d61d1d'

            ],

            borderRadius:12

        }]

    },

    options:{

        responsive:true,

        plugins:{

            legend:{
                display:false
            }

        }

    }

});

</script>

</body>
</html>