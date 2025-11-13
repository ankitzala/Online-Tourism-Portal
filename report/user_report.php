<?php
// establish database connection
$conn = mysqli_connect("localhost","root","","tourism_db");

// check connection
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

// fetch data from the database
$sql = "SELECT id, name, email ,contact FROM customers";
$result = mysqli_query($conn, $sql);

// create a new PHPExcel object
require_once '..\PHPExcel-1.8\Classes\PHPExcel.php';
$objPHPExcel = new PHPExcel();

// set the active sheet
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

// set the column headers
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Name');
$sheet->setCellValue('C1', 'Email');
$sheet->setCellValue('D1', 'Contact');
// populate the data
$i = 2;
while ($row = mysqli_fetch_assoc($result)) {
  $sheet->setCellValue('A' . $i, $row['id']);
  $sheet->setCellValue('B' . $i, $row['name']);
  $sheet->setCellValue('C' . $i, $row['email']);
  $sheet->setCellValue('D' . $i, $row['contact']);
  $i++;
}

// set the filename and mime type
$filename = 'user_report.xlsx';
$mime_type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

// create a writer and save the file
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Type: ' . $mime_type);
$objWriter->save('php://output');

// close database connection
mysqli_close($conn);
?>