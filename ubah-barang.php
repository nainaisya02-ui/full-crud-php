<?php
session_start();

require_once __DIR__ . '/config/controller.php';
include 'layout/header.php';

if (!isset($_GET['id_barang'])) {
    header("Location: index.php");
    exit;
}

$id_barang = $_GET['id_barang'];

$result = select("SELECT * FROM barang WHERE id_barang = $id_barang");
$barang = $result[0]; // INI YANG KAMU LUPA

// update
if (isset($_POST['ubah'])) {
    if (update_barang($_POST) > 0) {
        echo "<script>
        alert('Data Barang Berhasil Diubah');
        document.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
        alert('Data Barang Gagal Diubah');
        document.location.href = 'index.php';
        </script>";
    }
}

?>

<div class="container mt-5">

    <h1>Ubah Barang</h1>
    <hr>

    <form action="" method="post">

        <input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control"
                   value="<?= $barang['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control"
                   value="<?= $barang['jumlah']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control"
                   value="<?= $barang['harga']; ?>" required>
        </div>

        <button type="submit" name="ubah" class="btn btn-primary">Ubah</button>

    </form>

</div>

<?php include 'layout/footer.php'; ?>