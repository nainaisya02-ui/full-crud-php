<?php

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
    alert('login dulu');
    document.location.href = 'login.php';
    </script>";
    exit;
}

require_once __DIR__ . '/config/controller.php';

if (!isset($_GET['id_barang'])) {
    header("Location: index.php");
    exit;
}

$id_barang = (int) $_GET['id_barang'];

if (delete_barang($id_barang) > 0) {
    echo "<script>
        alert('Data Barang Berhasil Dihapus');
        document.location.href = 'index.php';
    </script>";
} else {
    echo "<script>
        alert('Data Barang Gagal Dihapus');
        document.location.href = 'index.php';
    </script>";
}