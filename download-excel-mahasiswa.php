<?php

session_start();

// membatasi halaman login
if (!isset($_SESSION['login'])) {
    echo "<script>
    alert('Harap login terlebih dahulu');
    document.location.href = 'login.php';
    </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
    alert('Anda tidak punya hak akses');
    document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

require 'config/app.php';
require 'config/controller.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();

$activeWorksheet->setCellValue('A2', 'No');
$activeWorksheet->setCellValue('B2', 'Nama');
$activeWorksheet->setCellValue('C2', 'Program Studi');
$activeWorksheet->setCellValue('D2', 'Jenis Kelamin');
$activeWorksheet->setCellValue('E2', 'Telepon');
$activeWorksheet->setCellValue('F2', 'Email');
$activeWorksheet->setCellValue('G2', 'Foto');

$data_mahasiswa = select("SELECT * FROM mahasiswa");

$no = 1;
$start = 3;

foreach ($data_mahasiswa as $mahasiswa) {

    $activeWorksheet->setCellValue('A' . $start, $no++);
    $activeWorksheet->setCellValue('B' . $start, $mahasiswa['nama']);
    $activeWorksheet->setCellValue('C' . $start, $mahasiswa['prodi']);
    $activeWorksheet->setCellValue('D' . $start, $mahasiswa['jk']);
    $activeWorksheet->setCellValue('E' . $start, $mahasiswa['telepon']);
    $activeWorksheet->setCellValue('F' . $start, $mahasiswa['email']);
    $activeWorksheet->setCellValue('G' . $start, 'http://localhost/crud-php/assets/img/' . $mahasiswa['foto']);

    $start++;
}

// Auto Size
foreach (range('A', 'G') as $column) {
    $activeWorksheet->getColumnDimension($column)->setAutoSize(true);
}

// Border
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];

$border = $start - 1;

$activeWorksheet->getStyle("A2:G{$border}")
    ->applyFromArray($styleArray);

$writer = new Xlsx($spreadsheet);
$writer->save('Laporan Data Mahasiswa.xlsx');

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheet.sheet');
header('Content-Disposition: attachment; filename="Laporan Data Mahasiswa.xlsx"');

readfile('Laporan Data Mahasiswa.xlsx');
unlink('Laporan Data Mahasiswa.xlsx');
exit;