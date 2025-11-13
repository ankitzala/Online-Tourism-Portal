<?php
// establish database connection
$conn = mysqli_connect("localhost","root","","tourism_db");

// check connection
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

// fetch data from the database
$sql = "SELECT id, email, package ,members ,journey ,amount ,date ,status FROM bookings";
$result = mysqli_query($conn, $sql);

// create a new PHPExcel object
require_once '..\PHPExcel-1.8\Classes\PHPExcel.php';
$objPHPExcel = new PHPExcel();

// set the active sheet
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

// set the column headers
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Email');
$sheet->setCellValue('C1', 'Package');
$sheet->setCellValue('D1', 'Members');
$sheet->setCellValue('E1', 'Journey');
$sheet->setCellValue('F1', 'Amount');
$sheet->setCellValue('G1', 'Date');
$sheet->setCellValue('H1', 'Status');
// populate the data
$i = 2;
while ($row = mysqli_fetch_assoc($result)) {
  $sheet->setCellValue('A' . $i, $row['id']);
  $sheet->setCellValue('B' . $i, $row['email']);
  $sheet->setCellValue('C' . $i, $row['package']);
  $sheet->setCellValue('D' . $i, $row['members']);
  $sheet->setCellValue('E' . $i, $row['journey']);
  $sheet->setCellValue('F' . $i, $row['amount']);
  $sheet->setCellValue('G' . $i, $row['date']);
  $sheet->setCellValue('H' . $i, $row['status']);
  $i++;
}

// set the filename and mime type
$filename = 'booking_report.xlsx';
$mime_type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

// create a writer and save the file
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Type: ' . $mime_type);
$objWriter->save('php://output');

// close database connection
mysqli_close($conn);
?>