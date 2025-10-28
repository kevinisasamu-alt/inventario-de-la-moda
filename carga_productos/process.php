<?php
// modules/carga_productos/process.php

require __DIR__ . '/db.php';

// Autoload de Composer (PhpSpreadsheet)
$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    $msg = "Falta la dependencia PhpSpreadsheet. Ejecuta en la raíz del proyecto: \n"
         . "composer require phpoffice/phpspreadsheet";
    header('Location: upload.php?status=err&summary=' . urlencode($msg));
    exit;
}
require $autoloadPath;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

function normalize_bool($value) {
    $v = trim(strtolower((string)$value));
    return in_array($v, ['1','si','sí','true','activo','yes','y'], true) ? 1 : 0;
}

function validate_headers(array $headers) {
    $expected = ['sku','nombre','descripcion','precio','stock','categoria','activo'];
    $normalized = array_map(function($h){ return strtolower(trim($h)); }, $headers);
    return $normalized === $expected;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload.php');
    exit;
}

if (!isset($_FILES['xlsx_file']) || $_FILES['xlsx_file']['error'] !== UPLOAD_ERR_OK) {
    $summary = "No se recibió archivo .xlsx o hubo error de carga.";
    header('Location: upload.php?status=err&summary=' . urlencode($summary));
    exit;
}

$tmpPath = $_FILES['xlsx_file']['tmp_name'];
$maxSize = 8 * 1024 * 1024; // 8MB
if ($_FILES['xlsx_file']['size'] > $maxSize) {
    $summary = "El archivo excede el tamaño máximo permitido (8MB).";
    header('Location: upload.php?status=err&summary=' . urlencode($summary));
    exit;
}

try {
    $spreadsheet = IOFactory::load($tmpPath);
} catch (Throwable $e) {
    $summary = "No se pudo leer el Excel (.xlsx): " . $e->getMessage();
    header('Location: upload.php?status=err&summary=' . urlencode($summary));
    exit;
}

$sheet = $spreadsheet->getSheet(0);
$highestRow = $sheet->getHighestDataRow();
$highestColumn = $sheet->getHighestDataColumn();
$highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

// Leer encabezados (fila 1)
$headers = [];
for ($col = 1; $col <= $highestColumnIndex; $col++) {
    $colLetter = Coordinate::stringFromColumnIndex($col);
    $headers[] = (string)$sheet->getCell($colLetter . '1')->getValue();
}
if (!validate_headers($headers)) {
    $summary = "Encabezados inválidos. Se espera exactamente: sku,nombre,descripcion,precio,stock,categoria,activo";
    header('Location: upload.php?status=err&summary=' . urlencode($summary));
    exit;
}

$inserted = 0; $updated = 0; $skipped = 0; $errors = [];

$pdo->beginTransaction();
try {
    $sql = "INSERT INTO productos (sku, nombre, descripcion, precio, stock, categoria, activo)
            VALUES (:sku, :nombre, :descripcion, :precio, :stock, :categoria, :activo)
            ON DUPLICATE KEY UPDATE
              nombre = VALUES(nombre),
              descripcion = VALUES(descripcion),
              precio = VALUES(precio),
              stock = VALUES(stock),
              categoria = VALUES(categoria),
              activo = VALUES(activo)";
    $stmt = $pdo->prepare($sql);

    for ($row = 2; $row <= $highestRow; $row++) {
        $rowValues = [];
        for ($col = 1; $col <= 7; $col++) {
            $colLetter = Coordinate::stringFromColumnIndex($col);
            $rowValues[] = $sheet->getCell($colLetter . $row)->getFormattedValue();
        }

        // Detectar fila vacía
        if (count(array_filter($rowValues, function($v){ return $v !== null && $v !== ''; })) === 0) {
            continue;
        }

        list($sku, $nombre, $descripcion, $precio, $stock, $categoria, $activoRaw) = $rowValues;

        $sku = trim((string)$sku);
        $nombre = trim((string)$nombre);
        $descripcion = trim((string)$descripcion);
        $categoria = trim((string)$categoria);
        $activo = normalize_bool($activoRaw);

        // Validaciones
        $rowErrors = [];
        if ($sku === '') { $rowErrors[] = 'sku requerido'; }
        if ($nombre === '') { $rowErrors[] = 'nombre requerido'; }
        if ($precio === '' || !is_numeric($precio)) { $rowErrors[] = 'precio inválido'; }
        if ($stock === '' || !is_numeric($stock) || (int)$stock < 0) { $rowErrors[] = 'stock inválido'; }

        if (!empty($rowErrors)) {
            $skipped++;
            $errors[] = "Fila {$row}: " . implode(', ', $rowErrors);
            continue;
        }

        // Tipos
        $precio = number_format((float)$precio, 2, '.', '');
        $stock = (int)$stock;

        try {
            $stmt->execute([
                ':sku' => $sku,
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio,
                ':stock' => $stock,
                ':categoria' => $categoria,
                ':activo' => $activo,
            ]);
            if ($stmt->rowCount() === 1) {
                $inserted++;
            } else {
                $updated++;
            }
        } catch (PDOException $e) {
            $skipped++;
            $errors[] = "Fila {$row}: " . $e->getMessage();
        }
    }

    $pdo->commit();
} catch (Throwable $t) {
    $pdo->rollBack();
    $summary = "Error general: " . $t->getMessage();
    header('Location: upload.php?status=err&summary=' . urlencode($summary));
    exit;
}

$summaryLines = [];
$summaryLines[] = "Filas insertadas: {$inserted}";
$summaryLines[] = "Filas actualizadas: {$updated}";
$summaryLines[] = "Filas omitidas: {$skipped}";
if (!empty($errors)) {
    $summaryLines[] = "\nErrores:";
    foreach ($errors as $e) {
        $summaryLines[] = " - " . $e;
    }
}
$summaryText = implode("\n", $summaryLines);

header('Location: upload.php?status=' . ($skipped > 0 && $inserted === 0 && $updated === 0 ? 'err' : 'ok') . '&summary=' . urlencode($summaryText));
exit;
