<?php

session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
    alert('Login terlebih dahulu');
    document.location.href='login.php';
    </script>";
    exit;
}


if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
    alert('Anda tidak punya hak akses');
    document.location.href='crud-modal.php';
    </script>";
    exit;
}


require_once 'config/app.php';
require_once 'config/controller.php';
require_once 'layout/header.php';


$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");

?>


<div class="container mt-5">

    <h1>Data Barang</h1>


    <a href="tambah-barang.php" class="btn btn-primary mb-3">
        <i class="fa-solid fa-circle-plus"></i>
        Tambah
    </a>


    <table id="dataTable" class="table table-bordered table-striped">


        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Barcode</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>


        <tbody>


        <?php $no = 1; ?>


        <?php if (!empty($data_barang)) : ?>


            <?php foreach ($data_barang as $barang) : ?>


            <tr>


                <td>
                    <?= $no++; ?>
                </td>


                <td>
                    <?= $barang['nama']; ?>
                </td>


                <td>
                    <?= $barang['jumlah']; ?>
                </td>


                <td>
                    Rp <?= number_format($barang['harga'], 0, ',', '.'); ?>
                </td>



                <!-- BARCODE -->

                <td class="text-center">

                    <?php
                    $kode_barcode = rand(1000, 999999);
                    ?>

                    <img
                    src="barcode.php?codetype=Code128&size=25&text=<?= $kode_barcode; ?>&print=true"
                    alt="barcode">

                </td>



                <!-- TANGGAL -->

                <td>
                    <?= date('d/m/Y | H:i:s', strtotime($barang['tanggal'])); ?>
                </td>



                <!-- AKSI -->

                <td>

                    <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                    class="btn btn-success btn-sm">
                        Ubah
                    </a>


                    <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data?');">
                        Hapus
                    </a>

                </td>


            </tr>


            <?php endforeach; ?>


        <?php else : ?>


            <tr>
                <td colspan="7" class="text-center">
                    Data kosong
                </td>
            </tr>


        <?php endif; ?>


        </tbody>


    </table>


</div>


<?php require_once 'layout/footer.php'; ?>