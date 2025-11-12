<?php
require 'vendor/autoload.php'; // pastikan sudah install phpspreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil data dari form
$nama = $_POST['nama'] ?? 'Anonim';
$umur = $_POST['umur'] ?? '0';
$kota = $_POST['kota'] ?? 'Tidak diketahui';

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Isi data
$sheet->setCellValue('A1', 'Nama');
$sheet->setCellValue('B1', 'Umur');
$sheet->setCellValue('C1', 'Kota');

$sheet->setCellValue('A2', $nama);
$sheet->setCellValue('B2', $umur);
$sheet->setCellValue('C2', $kota);

// Set judul sheet
$sheet->setTitle('Data');

// Tulis ke file Excel (langsung ke output browser)
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data.xlsx"');
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit;
?>
