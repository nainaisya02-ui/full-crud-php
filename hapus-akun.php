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

if (!isset($_GET['id_akun'])) {
    header("Location: index.php");
    exit;
}

$id_akun = (int) $_GET['id_akun'];

if (delete_akun($id_akun) > 0) {
    echo "<script>
        alert('Data Akun Berhasil Dihapus');
        document.location.href = 'crud-modal.php';
    </script>";
} else {
    echo "<script>
        alert('Data Akun Gagal Dihapus');
        document.location.href = 'crud-modal.php';
    </script>";
}