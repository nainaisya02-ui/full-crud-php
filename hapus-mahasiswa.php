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

if (!isset($_GET['id_mahasiswa'])) {
    header("Location: index.php");
    exit;
}

$id_mahasiswa = (int) $_GET['id_mahasiswa'];

if (delete_mahasiswa($id_mahasiswa) > 0) {
    echo "<script>
        alert('Data Mahasiswa Berhasil Dihapus');
        document.location.href = 'mahasiswa.php';
    </script>";
} else {
    echo "<script>
        alert('Data Mahasiswa Gagal Dihapus');
        document.location.href = 'mahasiswa.php';
    </script>";
}