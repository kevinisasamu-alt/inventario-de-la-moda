<?php
include 'proteger.php';
include 'conexion/conexion.php';

$conexion = conexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 0;
    $valor_de_compra = $_POST['valor_de_compra'] ?? 0;
    $valor_de_venta = $_POST['valor_de_venta'] ?? 0;
    $id_categoriaproducto = $_POST['id_categoriaproducto'] ?? null;
    $id_categoriaedad = !empty($_POST['id_categoriaedad']) ? $_POST['id_categoriaedad'] : null;
    $id_estilo = !empty($_POST['id_estilo']) ? $_POST['id_estilo'] : null;
    $id_tallas = !empty($_POST['id_tallas']) ? $_POST['id_tallas'] : null;

    // Validación básica de campos obligatorios
    if (empty($nombre) || empty($descripcion) || empty($id_categoriaproducto)) {
        die("<div class='alert alert-danger'>❌ Error: Nombre, descripción y categoría son obligatorios.</div>");
    }

    // Verificar si la categoría es de accesorios
    $es_accesorio = false;
    if ($id_categoriaproducto) {
        $query_categoria = "SELECT nombre FROM categoriaproducto WHERE id_categoriaproducto = ?";
        $stmt_categoria = mysqli_prepare($conexion, $query_categoria);
        
        if ($stmt_categoria) {
            mysqli_stmt_bind_param($stmt_categoria, "i", $id_categoriaproducto);
            mysqli_stmt_execute($stmt_categoria);
            $result_categoria = mysqli_stmt_get_result($stmt_categoria);
            $categoria = mysqli_fetch_assoc($result_categoria);
            
            if ($categoria) {
                $nombre_categoria = strtolower($categoria['nombre']);
                $es_accesorio = strpos($nombre_categoria, 'accesorios') !== false || 
                               strpos($nombre_categoria, 'collares') !== false || 
                               strpos($nombre_categoria, 'pulseras') !== false || 
                               strpos($nombre_categoria, 'anillos') !== false ||
                               strpos($nombre_categoria, 'dijes') !== false;
            }
            mysqli_stmt_close($stmt_categoria);
        }
    }

    // Subida de imagen sin validación de tipo/extension (solo verifica presencia y mueve el archivo)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $archivoTmp = $_FILES['foto']['tmp_name'];
        $nombreOriginal = basename($_FILES['foto']['name']);

        // Carpeta destino
        $carpetaDestino = "imagenes/";
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0755, true);
        }

        // Nombre único para evitar sobreescritura
        $nombreArchivoFinal = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $nombreOriginal);
        $rutaFinal = $carpetaDestino . $nombreArchivoFinal;

        if (!move_uploaded_file($archivoTmp, $rutaFinal)) {
            die("<div class='alert alert-danger'>❌ Error al mover la imagen al servidor.</div>");
        }
    } else {
        die("<div class='alert alert-danger'>❌ No se subió ninguna imagen.</div>");
    }

    // Para accesorios, obtener valores por defecto válidos de la base de datos
    if ($es_accesorio) {
        if (empty($id_categoriaedad)) {
            $result = mysqli_query($conexion, "SELECT MIN(id_categoriaedad) as min_id FROM categoriaedad");
            $row = mysqli_fetch_assoc($result);
            $id_categoriaedad = $row['min_id'] ?? 1;
        }
        if (empty($id_estilo)) {
            $result = mysqli_query($conexion, "SELECT MIN(id_estilo) as min_id FROM estilo");
            $row = mysqli_fetch_assoc($result);
            $id_estilo = $row['min_id'] ?? 1;
        }
        if (empty($id_tallas)) {
            $result = mysqli_query($conexion, "SELECT MIN(id_tallas) as min_id FROM tallas");
            $row = mysqli_fetch_assoc($result);
            $id_tallas = $row['min_id'] ?? 1;
        }
    }

    // Preparar y ejecutar inserción en BD
    $query = "INSERT INTO productos (nombre, url_foto, descripcion, cantidad, valor_de_compra, valor_de_venta, id_categoriaproducto, id_categoriaedad, id_estilo, id_tallas) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $query);
    if (!$stmt) {
        die("<div class='alert alert-danger'>❌ Error en la preparación de la consulta: " . mysqli_error($conexion) . "</div>");
    }

    mysqli_stmt_bind_param($stmt, "sssiddiiii", $nombre, $rutaFinal, $descripcion, $cantidad, $valor_de_compra, $valor_de_venta, $id_categoriaproducto, $id_categoriaedad, $id_estilo, $id_tallas);

    if (mysqli_stmt_execute($stmt)) {
        $id_producto = mysqli_insert_id($conexion);
        $categoria_nombre = isset($categoria) ? $categoria['nombre'] : 'Desconocida';
        echo "<!DOCTYPE html><html lang='es'><head>
                <meta charset='UTF-8' />
                <meta name='viewport' content='width=device-width, initial-scale=1' />
                <title>Registro exitoso</title>
                <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet' />
              </head><body>
              <div class='container mt-5'>
                <div class='alert alert-success'>✔ Producto registrado correctamente en la categoría: $categoria_nombre</div>
                <div class='alert alert-info'>ID del producto: $id_producto</div>
                <a href='registroprod.php' class='btn btn-primary'>Registrar otro producto</a>
                <a href='index.php' class='btn btn-secondary ms-2'>Volver al inicio</a>
              </div></body></html>";
    } else {
        echo "<div class='alert alert-danger'>❌ Error al registrar el producto: " . mysqli_stmt_error($stmt) . "</div>";
        echo "<div class='alert alert-info'>Datos: Nombre: $nombre, Categoría ID: $id_categoriaproducto</div>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    header('Location: registroprod.php');
    exit;
}
?>
