<?php
// Incluir archivos necesarios
require_once 'proteger.php';
require_once 'conexion/conexion.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Iniciar sesión para mensajes (evitar notice si ya está activa)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Verificar que se haya subido un archivo
if (!isset($_FILES['archivo_excel']) || $_FILES['archivo_excel']['error'] !== UPLOAD_ERR_OK) {
    header('Location: cargar_productos_excel.php?status=error&mensaje=No se recibió ningún archivo o hubo un error en la carga');
    exit;
}

$archivo = $_FILES['archivo_excel'];
$nombreArchivo = $archivo['name'];
$rutaTemporal = $archivo['tmp_name'];
$extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

// Validar extensión
if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
    header('Location: cargar_productos_excel.php?status=error&mensaje=Formato de archivo no válido. Solo se aceptan .xlsx, .xls o .csv');
    exit;
}

// Validar tamaño (5MB máximo)
$maxSize = 5 * 1024 * 1024;
if ($archivo['size'] > $maxSize) {
    header('Location: cargar_productos_excel.php?status=error&mensaje=El archivo excede el tamaño máximo permitido (5MB)');
    exit;
}

try {
    // Procesar archivo
    if ($extension === 'csv') {
        $result = procesarCSV($rutaTemporal);
    } else {
        $result = procesarExcel($rutaTemporal);
    }
    
    // Redirigir con resultados
    $params = [
        'status' => ($result['errores'] > 0) ? 'warning' : 'success',
        'insertados' => $result['insertados'],
        'actualizados' => $result['actualizados'],
        'errores' => $result['errores']
    ];
    
    if (!empty($result['errores_detalle'])) {
        $_SESSION['import_errors'] = $result['errores_detalle'];
    }
    
    header('Location: ver_productos.php?' . http_build_query($params));
    exit;
    
} catch (Exception $e) {
    // En caso de error, redirigir con mensaje de error
    header('Location: cargar_productos_excel.php?status=error&mensaje=' . urlencode('Error al procesar el archivo: ' . $e->getMessage()));
    exit;
}

function procesarCSV($rutaArchivo) {
    $resultado = [
        'insertados' => 0,
        'actualizados' => 0,
        'errores' => 0,
        'errores_detalle' => []
    ];
    
    $contenido = file_get_contents($rutaArchivo);
    $delimitador = detectarDelimitador($contenido);
    
    if (($handle = fopen($rutaArchivo, 'r')) === FALSE) {
        throw new Exception("No se pudo abrir el archivo CSV");
    }

    // Leer encabezados (asegurar delimitador de un solo carácter y fallback a coma)
    $delim = (is_string($delimitador) && strlen($delimitador) === 1) ? $delimitador : ',';
    $encabezados = fgetcsv($handle, 0, $delim);
    if (!$encabezados) {
        throw new Exception("El archivo CSV está vacío o tiene un formato incorrecto");
    }
    
    // Limpiar el BOM (Byte Order Mark) del primer encabezado si existe
    if (isset($encabezados[0])) {
        $encabezados[0] = preg_replace('/^\x{FEFF}/u', '', $encabezados[0]);
        $encabezados[0] = ltrim($encabezados[0], '﻿');
    }
    
    // Normalizar nombres de columnas
    $encabezados = array_map('trim', $encabezados);
    $encabezados = array_map('strtolower', $encabezados);
    
    $fila = 0;
    $conexion = conexion();
    mysqli_begin_transaction($conexion);
    
    try {
        while (($datos = fgetcsv($handle, 0, $delim)) !== FALSE) {
            $fila++;
            
            // Saltar filas vacías
            if (empty(array_filter($datos, function($valor) { return $valor !== ''; }))) {
                continue;
            }
            
            // Alinear cantidad de columnas con encabezados
            $headersCount = count($encabezados);
            $valuesCount = count($datos);
            if ($valuesCount < $headersCount) {
                // Rellenar con strings vacíos
                $datos = array_pad($datos, $headersCount, '');
            } elseif ($valuesCount > $headersCount) {
                // Recortar valores extra (o podríamos concatenar al último campo)
                $datos = array_slice($datos, 0, $headersCount);
            }

            // Combinar encabezados con datos
            $producto = array_combine($encabezados, $datos);
            
            // Validar campos obligatorios
            $errores_fila = [];
            
            // Validar nombre
            if (empty($producto['nombre'])) {
                $errores_fila[] = "El campo 'nombre' es obligatorio";
            }
            
            // Normalizar y validar cantidad
            if (!isset($producto['cantidad']) || $producto['cantidad'] === '') {
                $errores_fila[] = "El campo 'cantidad' es obligatorio";
            } else {
                $producto['cantidad'] = normalizarNumero($producto['cantidad']);
                if (!is_numeric($producto['cantidad'])) {
                    $errores_fila[] = "El campo 'cantidad' debe ser un número";
                }
            }
            
            // Normalizar y validar valor_de_compra
            if (!isset($producto['valor_de_compra']) || $producto['valor_de_compra'] === '') {
                $errores_fila[] = "El campo 'valor_de_compra' es obligatorio";
            } else {
                $producto['valor_de_compra'] = normalizarNumero($producto['valor_de_compra']);
                if (!is_numeric($producto['valor_de_compra'])) {
                    $errores_fila[] = "El campo 'valor_de_compra' debe ser un número";
                }
            }
            
            // Normalizar y validar valor_de_venta
            if (!isset($producto['valor_de_venta']) || $producto['valor_de_venta'] === '') {
                $errores_fila[] = "El campo 'valor_de_venta' es obligatorio";
            } else {
                $producto['valor_de_venta'] = normalizarNumero($producto['valor_de_venta']);
                if (!is_numeric($producto['valor_de_venta'])) {
                    $errores_fila[] = "El campo 'valor_de_venta' debe ser un número";
                }
            }
            
            // Si hay errores, registrarlos y continuar con la siguiente fila
            if (!empty($errores_fila)) {
                $resultado['errores']++;
                $resultado['errores_detalle'][] = "Fila $fila: " . implode(", ", $errores_fila);
                continue;
            }
            
            // Validar que los IDs de las tablas relacionadas existan
            $id_tallas = !empty($producto['id_tallas']) ? intval($producto['id_tallas']) : null;
            $id_categoriaproducto = !empty($producto['id_categoriaproducto']) ? intval($producto['id_categoriaproducto']) : null;
            $id_categoriaedad = !empty($producto['id_categoriaedad']) ? intval($producto['id_categoriaedad']) : null;
            $id_estilo = !empty($producto['id_estilo']) ? intval($producto['id_estilo']) : null;
            
            // Validar id_tallas
            if ($id_tallas !== null) {
                $check_talla = mysqli_query($conexion, "SELECT id_tallas FROM tallas WHERE id_tallas = $id_tallas");
                if (!$check_talla || mysqli_num_rows($check_talla) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de talla '$id_tallas' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            
            // Validar id_categoriaproducto
            if ($id_categoriaproducto !== null) {
                $check_cat = mysqli_query($conexion, "SELECT id_categoriaproducto FROM categoriaproducto WHERE id_categoriaproducto = $id_categoriaproducto");
                if (!$check_cat || mysqli_num_rows($check_cat) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de categoría de producto '$id_categoriaproducto' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            
            // Validar id_categoriaedad
            if ($id_categoriaedad !== null) {
                $check_edad = mysqli_query($conexion, "SELECT id_categoriaedad FROM categoriaedad WHERE id_categoriaedad = $id_categoriaedad");
                if (!$check_edad || mysqli_num_rows($check_edad) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de categoría de edad '$id_categoriaedad' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            
            // Validar id_estilo
            if ($id_estilo !== null) {
                $check_estilo = mysqli_query($conexion, "SELECT id_estilo FROM estilo WHERE id_estilo = $id_estilo");
                if (!$check_estilo || mysqli_num_rows($check_estilo) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de estilo '$id_estilo' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            
            // Escapar valores para SQL
            $nombre = mysqli_real_escape_string($conexion, $producto['nombre']);
            $url_foto = !empty($producto['url_foto']) ? mysqli_real_escape_string($conexion, $producto['url_foto']) : '';
            $descripcion = !empty($producto['descripcion']) ? mysqli_real_escape_string($conexion, $producto['descripcion']) : '';
            $cantidad = intval($producto['cantidad']);
            $valor_compra = (float)$producto['valor_de_compra'];
            $valor_venta = (float)$producto['valor_de_venta'];
            
            // Verificar si el producto ya existe
            $query_check = "SELECT id_producto FROM productos WHERE nombre = '$nombre' LIMIT 1";
            $result_check = mysqli_query($conexion, $query_check);
            
            if (mysqli_num_rows($result_check) > 0) {
                // Actualizar producto existente
                $row = mysqli_fetch_assoc($result_check);
                $id_producto = $row['id_producto'];
                
                $query = "UPDATE productos SET 
                          url_foto = " . (!empty($url_foto) ? "'$url_foto'" : "NULL") . ",
                          descripcion = " . (!empty($descripcion) ? "'$descripcion'" : "NULL") . ",
                          cantidad = cantidad + $cantidad,
                          valor_de_compra = $valor_compra,
                          valor_de_venta = $valor_venta,
                          id_categoriaproducto = " . ($id_categoriaproducto ?: 'NULL') . ",
                          id_categoriaedad = " . ($id_categoriaedad ?: 'NULL') . ",
                          id_estilo = " . ($id_estilo ?: 'NULL') . ",
                          id_tallas = " . ($id_tallas ?: 'NULL') . "
                          WHERE id_producto = $id_producto";
                
                if (mysqli_query($conexion, $query)) {
                    $resultado['actualizados']++;
                } else {
                    throw new Exception("Error al actualizar producto: " . mysqli_error($conexion));
                }
            } else {
                // Insertar nuevo producto
                $query = "INSERT INTO productos (
                          nombre, url_foto, descripcion, cantidad, 
                          valor_de_compra, valor_de_venta, id_categoriaproducto, 
                          id_categoriaedad, id_estilo, id_tallas
                          ) VALUES (
                          '$nombre', 
                          " . (!empty($url_foto) ? "'$url_foto'" : "NULL") . ", 
                          " . (!empty($descripcion) ? "'$descripcion'" : "NULL") . ", 
                          $cantidad, 
                          $valor_compra, 
                          $valor_venta, 
                          " . ($id_categoriaproducto ?: 'NULL') . ", 
                          " . ($id_categoriaedad ?: 'NULL') . ", 
                          " . ($id_estilo ?: 'NULL') . ", 
                          " . ($id_tallas ?: 'NULL') . "
                          )";
                
                if (mysqli_query($conexion, $query)) {
                    $resultado['insertados']++;
                } else {
                    throw new Exception("Error al insertar producto: " . mysqli_error($conexion));
                }
            }
        }
        
        // Confirmar transacción
        mysqli_commit($conexion);
        
    } catch (Exception $e) {
        // Revertir en caso de error
        mysqli_rollback($conexion);
        throw $e;
    } finally {
        // Cerrar recursos
        if (isset($handle)) fclose($handle);
        if (isset($conexion)) mysqli_close($conexion);
    }
    
    return $resultado;
}

function procesarExcel($rutaArchivo) {
    $resultado = [
        'insertados' => 0,
        'actualizados' => 0,
        'errores' => 0,
        'errores_detalle' => []
    ];

    // Cargar con PhpSpreadsheet
    $spreadsheet = IOFactory::load($rutaArchivo);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray(null, true, true, false); // [ [encabezados], [fila1], ... ]

    if (!$rows || count($rows) < 2) {
        throw new Exception("El archivo Excel no contiene datos suficientes");
    }

    // Encabezados
    $encabezados = $rows[0];
    $encabezados = array_map('trim', $encabezados);
    $encabezados = array_map('strtolower', $encabezados);

    $conexion = conexion();
    mysqli_begin_transaction($conexion);

    try {
        for ($i = 1; $i < count($rows); $i++) {
            $fila = $i; // para mensajes
            $datos = $rows[$i];

            // Saltar filas completamente vacías
            if (empty(array_filter($datos, function($v) { return (string)$v !== '' && $v !== null; }))) {
                continue;
            }

            // Alinear columnas
            $headersCount = count($encabezados);
            $valuesCount = count($datos);
            if ($valuesCount < $headersCount) {
                $datos = array_pad($datos, $headersCount, '');
            } elseif ($valuesCount > $headersCount) {
                $datos = array_slice($datos, 0, $headersCount);
            }

            $producto = array_combine($encabezados, $datos);

            // Validaciones
            $errores_fila = [];
            if (empty($producto['nombre'])) {
                $errores_fila[] = "El campo 'nombre' es obligatorio";
            }
            if (!isset($producto['cantidad']) || $producto['cantidad'] === '') {
                $errores_fila[] = "El campo 'cantidad' es obligatorio";
            } else {
                $producto['cantidad'] = normalizarNumero($producto['cantidad']);
                if (!is_numeric($producto['cantidad'])) {
                    $errores_fila[] = "El campo 'cantidad' debe ser un número";
                }
            }
            if (!isset($producto['valor_de_compra']) || $producto['valor_de_compra'] === '') {
                $errores_fila[] = "El campo 'valor_de_compra' es obligatorio";
            } else {
                $producto['valor_de_compra'] = normalizarNumero($producto['valor_de_compra']);
                if (!is_numeric($producto['valor_de_compra'])) {
                    $errores_fila[] = "El campo 'valor_de_compra' debe ser un número";
                }
            }
            if (!isset($producto['valor_de_venta']) || $producto['valor_de_venta'] === '') {
                $errores_fila[] = "El campo 'valor_de_venta' es obligatorio";
            } else {
                $producto['valor_de_venta'] = normalizarNumero($producto['valor_de_venta']);
                if (!is_numeric($producto['valor_de_venta'])) {
                    $errores_fila[] = "El campo 'valor_de_venta' debe ser un número";
                }
            }

            if (!empty($errores_fila)) {
                $resultado['errores']++;
                $resultado['errores_detalle'][] = "Fila $fila: " . implode(", ", $errores_fila);
                continue;
            }

            // Validar FKs si vienen
            $id_tallas = !empty($producto['id_tallas']) ? intval($producto['id_tallas']) : null;
            $id_categoriaproducto = !empty($producto['id_categoriaproducto']) ? intval($producto['id_categoriaproducto']) : null;
            $id_categoriaedad = !empty($producto['id_categoriaedad']) ? intval($producto['id_categoriaedad']) : null;
            $id_estilo = !empty($producto['id_estilo']) ? intval($producto['id_estilo']) : null;

            if ($id_tallas !== null) {
                $check_talla = mysqli_query($conexion, "SELECT id_tallas FROM tallas WHERE id_tallas = $id_tallas");
                if (!$check_talla || mysqli_num_rows($check_talla) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de talla '$id_tallas' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            if ($id_categoriaproducto !== null) {
                $check_cat = mysqli_query($conexion, "SELECT id_categoriaproducto FROM categoriaproducto WHERE id_categoriaproducto = $id_categoriaproducto");
                if (!$check_cat || mysqli_num_rows($check_cat) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de categoría de producto '$id_categoriaproducto' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            if ($id_categoriaedad !== null) {
                $check_edad = mysqli_query($conexion, "SELECT id_categoriaedad FROM categoriaedad WHERE id_categoriaedad = $id_categoriaedad");
                if (!$check_edad || mysqli_num_rows($check_edad) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de categoría de edad '$id_categoriaedad' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }
            if ($id_estilo !== null) {
                $check_estilo = mysqli_query($conexion, "SELECT id_estilo FROM estilo WHERE id_estilo = $id_estilo");
                if (!$check_estilo || mysqli_num_rows($check_estilo) === 0) {
                    $resultado['errores_detalle'][] = "Fila $fila: El ID de estilo '$id_estilo' no existe";
                    $resultado['errores']++;
                    continue;
                }
            }

            // Escapar y castear
            $nombre = mysqli_real_escape_string($conexion, $producto['nombre']);
            $url_foto = !empty($producto['url_foto']) ? mysqli_real_escape_string($conexion, $producto['url_foto']) : '';
            $descripcion = !empty($producto['descripcion']) ? mysqli_real_escape_string($conexion, $producto['descripcion']) : '';
            $cantidad = intval($producto['cantidad']);
            $valor_compra = (float)$producto['valor_de_compra'];
            $valor_venta = (float)$producto['valor_de_venta'];

            // Upsert por nombre
            $query_check = "SELECT id_producto FROM productos WHERE nombre = '$nombre' LIMIT 1";
            $result_check = mysqli_query($conexion, $query_check);
            if ($result_check && mysqli_num_rows($result_check) > 0) {
                $row = mysqli_fetch_assoc($result_check);
                $id_producto = (int)$row['id_producto'];
                $query = "UPDATE productos SET 
                          url_foto = " . (!empty($url_foto) ? "'$url_foto'" : "NULL") . ",
                          descripcion = " . (!empty($descripcion) ? "'$descripcion'" : "NULL") . ",
                          cantidad = cantidad + $cantidad,
                          valor_de_compra = $valor_compra,
                          valor_de_venta = $valor_venta,
                          id_categoriaproducto = " . ($id_categoriaproducto ?: 'NULL') . ",
                          id_categoriaedad = " . ($id_categoriaedad ?: 'NULL') . ",
                          id_estilo = " . ($id_estilo ?: 'NULL') . ",
                          id_tallas = " . ($id_tallas ?: 'NULL') . "
                          WHERE id_producto = $id_producto";
                if (mysqli_query($conexion, $query)) {
                    $resultado['actualizados']++;
                } else {
                    throw new Exception("Error al actualizar producto: " . mysqli_error($conexion));
                }
            } else {
                $query = "INSERT INTO productos (
                          nombre, url_foto, descripcion, cantidad, 
                          valor_de_compra, valor_de_venta, id_categoriaproducto, 
                          id_categoriaedad, id_estilo, id_tallas
                          ) VALUES (
                          '$nombre', 
                          " . (!empty($url_foto) ? "'$url_foto'" : "NULL") . ", 
                          " . (!empty($descripcion) ? "'$descripcion'" : "NULL") . ", 
                          $cantidad, 
                          $valor_compra, 
                          $valor_venta, 
                          " . ($id_categoriaproducto ?: 'NULL') . ", 
                          " . ($id_categoriaedad ?: 'NULL') . ", 
                          " . ($id_estilo ?: 'NULL') . ", 
                          " . ($id_tallas ?: 'NULL') . "
                          )";
                if (mysqli_query($conexion, $query)) {
                    $resultado['insertados']++;
                } else {
                    throw new Exception("Error al insertar producto: " . mysqli_error($conexion));
                }
            }
        }

        mysqli_commit($conexion);
    } catch (Exception $e) {
        mysqli_rollback($conexion);
        throw $e;
    } finally {
        if (isset($conexion)) mysqli_close($conexion);
    }

    return $resultado;
}

function detectarDelimitador($csvText) {
    // Probar delimitadores comunes: coma, punto y coma, tab y barra
    $delims = [',', ';', "\t", '|'];
    $bestDelim = ',';
    $bestCount = 0;
    foreach ($delims as $d) {
        // Tomar primera línea para evaluación (mejor rendimiento)
        $firstLine = strtok($csvText, "\r\n");
        if ($firstLine === false) $firstLine = $csvText;
        $count = count(str_getcsv($firstLine, $d));
        if ($count > $bestCount) { $bestCount = $count; $bestDelim = $d; }
    }
    return $bestDelim;
}

// Normaliza números con posibles separadores de miles y decimales en formatos mixtos (., ,)
function normalizarNumero($valor) {
    if ($valor === null) return '';
    $s = trim((string)$valor);
    if ($s === '') return '';
    // Quitar espacios normales y no separables
    $s = str_replace(["\xC2\xA0", ' '], '', $s); // nbsp y espacio
    $hasComma = strpos($s, ',') !== false;
    $hasDot   = strpos($s, '.') !== false;
    if ($hasComma && $hasDot) {
        // Usar el último separador como decimal
        $lastComma = strrpos($s, ',');
        $lastDot   = strrpos($s, '.');
        if ($lastComma > $lastDot) {
            // Coma como decimal: quitar puntos (miles) y cambiar coma por punto
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
        } else {
            // Punto como decimal: quitar comas (miles)
            $s = str_replace(',', '', $s);
        }
    } elseif ($hasComma && !$hasDot) {
        // Solo coma, tomarla como decimal
        $s = str_replace(',', '.', $s);
    } else {
        // Solo punto o ninguno: dejar tal cual (ya sin espacios)
    }
    // Mantener solo dígitos, signo y punto decimal
    $s = preg_replace('/[^0-9.\-]/', '', $s);
    return $s;
}
