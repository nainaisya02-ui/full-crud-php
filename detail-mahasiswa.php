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

$title = 'Detail Mahasiswa';

require_once __DIR__ . '/config/controller.php';
require_once __DIR__ . '/layout/header.php';

$id_mahasiswa = $_GET['id_mahasiswa'];

// mengambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");

if (count($mahasiswa) == 0) {
    die("Data mahasiswa tidak ditemukan");
}

$mahasiswa = $mahasiswa[0];
?>

<div class="container mt-5">

    <h1>Data <?= $mahasiswa['nama']; ?></h1>
    <hr>

    <table class="table table-bordered table-striped">

        <tr>
            <td>Nama</td>
            <td>: <?= $mahasiswa['nama']; ?></td>
        </tr>

        <tr>
            <td>Program Studi</td>
            <td>: <?= $mahasiswa['prodi']; ?></td>
        </tr>

        <tr>
            <td>Jenis Kelamin</td>
            <td>: <?= $mahasiswa['jk']; ?></td>
        </tr>

        <tr>
            <td>Telepon</td>
            <td>: <?= $mahasiswa['telepon']; ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>: <?= $mahasiswa['alamat']; ?></td>
        </tr>


        <tr>
            <td>Email</td>
            <td>: <?= $mahasiswa['email']; ?></td>
        </tr>

        <tr>
            <td>Foto</td>
            <td>
            
                <img src="assets/img/<?= $mahasiswa['foto']; ?>" width="200">
</a>
            </td>
        </tr>

    </table>

    <a href="mahasiswa.php" class="btn btn-secondary float-end mt-3">
        Kembali
    </a>

</div>

<?php include 'layout/footer.php'; ?>