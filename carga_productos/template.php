<?php
// modules/carga_productos/template.php

$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Falta la dependencia PhpSpreadsheet. Instala primero:\n";
    echo "composer require phpoffice/phpspreadsheet\n";
    exit;
}
require $autoloadPath;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$headers = ['sku','nombre','descripcion','precio','stock','categoria','activo'];
$sample = [
    ['SKU-001','Producto de ejemplo 1','Descripción opcional', '19.99', '10', 'General', '1'],
    ['SKU-002','Producto de ejemplo 2','Otra descripción',     '29.90', '5',  'Accesorios', '1'],
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('productos');

// Encabezados
$col = 1;
foreach ($headers as $h) {
    $colLetter = Coordinate::stringFromColumnIndex($col);
    $sheet->setCellValue($colLetter . '1', $h);
    $col++;
}

// Datos de ejemplo
$row = 2;
foreach ($sample as $r) {
    $col = 1;
    foreach ($r as $value) {
        $colLetter = Coordinate::stringFromColumnIndex($col);
        $sheet->setCellValue($colLetter . $row, $value);
        $col++;
    }
    $row++;
}

// Ancho automático simple para primeras 7 columnas
for ($c = 1; $c <= 7; $c++) {
    $colLetter = Coordinate::stringFromColumnIndex($c);
    $sheet->getColumnDimension($colLetter)->setAutoSize(true);
}

// Descargar
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="productos_template.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
