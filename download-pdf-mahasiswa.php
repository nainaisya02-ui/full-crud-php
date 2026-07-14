<?php

session_start();

// Membatasi halaman login
if (!isset($_SESSION['login'])) {
    echo "<script>
    alert('Harap login terlebih dahulu');
    document.location.href='login.php';
    </script>";
    exit;
}

// Membatasi halaman sesuai level user
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
    alert('Anda tidak punya hak akses');
    document.location.href='crud-modal.php';
    </script>";
    exit;
}

require 'config/app.php';
require 'config/controller.php';
require 'vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;

// Ambil data mahasiswa
$data_barang = select("SELECT * FROM mahasiswa");

// Membuat isi PDF
$content = '';

$content .= '
<style type="text/css">
table{
    border-collapse: collapse;
    width:100%;
}
th, td{
    padding:8px;
    text-align:center;
}
.gambar{
    width:50px;
}
</style>

<page>
<h3 align="center">Laporan Data Mahasiswa</h3>

<table border="1" align="center">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Program Studi</th>
    <th>Jenis Kelamin</th>
    <th>Telepon</th>
    <th>Email</th>
    <th>Foto</th>
</tr>
';

$no = 1;

foreach ($data_barang as $barang) {

    $content .= '
    <tr>
        <td>'.$no++.'</td>
        <td>'.$barang['nama'].'</td>
        <td>'.$barang['prodi'].'</td>
        <td>'.$barang['jk'].'</td>
        <td>'.$barang['telepon'].'</td>
        <td>'.$barang['email'].'</td>
        <td>
            <img src="assets/img/'.$barang['foto'].'" class="gambar">
        </td>
    </tr>
    ';
}

$content .= '
</table>
</page>
';

$html2pdf = new Html2Pdf();

$html2pdf->writeHTML($content);

$html2pdf->output('Laporan-Mahasiswa.pdf');