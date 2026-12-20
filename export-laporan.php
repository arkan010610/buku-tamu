<?php
session_start();

// Hanya user yang sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'vendor/autoload.php';
require_once('function.php');
include_once('koneksi.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

// Ambil data (sama dengan laporan.php)
if (!empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
    $tgl_awal  = mysqli_real_escape_string($koneksi, $_GET['tgl_awal']);
    $tgl_akhir = mysqli_real_escape_string($koneksi, $_GET['tgl_akhir']);
    $laporan = query("SELECT * FROM bukutamu WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tanggal ASC");
} else {
    $laporan = query("SELECT * FROM bukutamu ORDER BY tanggal ASC");
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'daftar laporan buku tamu');
$sheet->mergeCells('A1:G1');
$sheet->setCellValue('A2', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Tamu');
$sheet->setCellValue('D1', 'Alamat');
$sheet->setCellValue('E1', 'No. HP');
$sheet->setCellValue('F1', 'Bertemu');
$sheet->setCellValue('G1', 'Kepentingan');
$sheet->getStyle('A1:G1')->getFont()->setBold(true);

// Isi data
$baris = 2;
$no = 2;
foreach ($laporan as $row) {
    $sheet->setCellValue('A' . $baris, $no++);
    $sheet->setCellValue('B' . $baris, $row['tanggal']);
    $sheet->setCellValue('C' . $baris, $row['nama_tamu']);
    $sheet->setCellValue('D' . $baris, $row['alamat']);
    // Disimpan sebagai teks supaya angka 0 di depan no HP tidak hilang
    $sheet->setCellValueExplicit('E' . $baris, $row['no_hp'], DataType::TYPE_STRING);
    $sheet->setCellValue('F' . $baris, $row['bertemu']);
    $sheet->setCellValue('G' . $baris, $row['kepentingan']);
    $baris++;
}

// Lebar kolom otomatis
foreach (range('A', 'G') as $kolom) {
    $sheet->getColumnDimension($kolom)->setAutoSize(true);
}

// Kirim sebagai file download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="laporan-buku-tamu.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;