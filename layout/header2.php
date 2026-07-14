<?php
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $title; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.bootstrap5.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            CRUD PHP
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav">

                <!-- Menu Barang -->
                <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Barang</a>
                    </li>
                <?php endif; ?>

                <!-- Menu Mahasiswa -->
                <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 3) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
                    </li>
                <?php endif; ?>

                <!-- Menu Modal -->
                <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2 || $_SESSION['level'] == 3) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="crud-modal.php">Akun</a>
                    </li>
                <?php endif; ?>

                <!-- Logout -->
                <li class="nav-item">
                    <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
                </li>

            </ul>

        </div>

        <div>
            <a class="navbar-brand" href="#">
                <?= $_SESSION['nama']; ?>
            </a>
        </div>

    </div>
</nav>