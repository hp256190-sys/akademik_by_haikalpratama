<?php 
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .nav-link {
            font-weight: 500;
        }
        .nav-link:hover {
            opacity: 0.85;
        }
        .card {
            border-radius: 14px;
        }
        .btn {
            border-radius: 8px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Sistem Akademik
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto gap-2">

                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=datamahasiswa">Data Mahasiswa</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=dataprodi">Data Prodi</a>
                </li>



            </ul>

<div class="d-flex align-items-center gap-2">


    <a href="index.php?page=editprofil"
       class="btn btn-light btn-sm d-flex align-items-center"
       title="Profil">
        <i class="bi bi-person-circle fs-5"></i>
    </a>

    <a href="logout.php"
       class="btn btn-outline-light btn-sm"
       onclick="return confirm('Apakah anda ingin keluar?')">
        Logout
    </a>

</div>


        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <?php
                $page = $_GET['page'] ?? 'home';

                if ($page == 'home') include 'home.php';


                if ($page == 'datamahasiswa') include 'akademik/mahasiswa/list.php';
                if ($page == 'create') include 'akademik/mahasiswa/create.php';
                if ($page == 'edit') include 'akademik/mahasiswa/edit.php';


                if ($page == 'dataprodi') include 'akademik/prodi/listp.php';
                if ($page == 'createp') include 'akademik/prodi/createp.php';
                if ($page == 'editp') include 'akademik/prodi/editp.php';


                if ($page == 'profil') include 'profil.php';
                if ($page == 'editprofil') include 'edit_profil.php';
            ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
