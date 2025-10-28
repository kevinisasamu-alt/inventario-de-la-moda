<?php
include 'proteger.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Producto registrado</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('imagenes/imagen de inicio.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
    }

    .wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .formulario-humo {
      background-color: rgba(240, 240, 240, 0.85);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 9999;
      font-size: 24px;
      background: transparent;
      color: white;
      border: none;
      cursor: pointer;
    }

    #mySidebar {
      background-color: rgba(0, 0, 0, 0.8);
      color: #fffaf0;
    }

    #mySidebar a,
    #mySidebar button {
      background-color: transparent !important;
      color: #fffaf0 !important;
    }

    #mySidebar a:hover,
    #mySidebar button:hover {
      background-color: rgba(255, 255, 255, 0.1) !important;
    }
  </style>
</head>
<body>

<?php include '../menu.php'; ?>

<div class="wrapper">
  <div class="container formulario-humo">
    <h2>Resultado del Registro</h2>

    <?php
    // Agregar manejo de errores para debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    include '../conexion/conexion.php';
    
    if (!function_exists('conexion')) {
        die("<div class='alert alert-danger'>❌ Error: No se pudo cargar la función de conexión.</div>");
    }
    
    $conexion = conexion();
    
    if (!$conexion) {
        die("<div class='alert alert-danger'>❌ Error: No se pudo conectar a la base de datos.</div>");
    }

    // Validar que se recibieron datos POST
    if (empty($_POST)) {
        die("<div class='alert alert-danger'>❌ Error: No se recibieron datos del formulario.</div>");
    }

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
        echo "<div class='alert alert-danger'>❌ Error: Nombre, descripción y categoría son obligatorios.</div>";
        echo "<a href='registroprod.php' class='btn btn-outline-danger'>Volver al formulario</a>";
        echo "</div></div></body></html>";
        exit;
    }

    // Verificar si la categoría es de accesorios
    $query_categoria = "SELECT nombre FROM categoriaproducto WHERE id_categoriaproducto = ?";
    $stmt_categoria = mysqli_prepare($conexion, $query_categoria);
    
    if (!$stmt_categoria) {
        echo "<div class='alert alert-danger'>❌ Error en la consulta de categoría: " . mysqli_error($conexion) . "</div>";
        echo "<a href='registroprod.php' class='btn btn-outline-danger'>Volver al formulario</a>";
        echo "</div></div></body></html>";
        exit;
    }
    
    mysqli_stmt_bind_param($stmt_categoria, "i", $id_categoriaproducto);
    mysqli_stmt_execute($stmt_categoria);
    $result_categoria = mysqli_stmt_get_result($stmt_categoria);
    $categoria = mysqli_fetch_assoc($result_categoria);
    
    $es_accesorio = false;
    if ($categoria) {
        $nombre_categoria = strtolower($categoria['nombre']);
        $es_accesorio = strpos($nombre_categoria, 'accesorios') !== false || 
                       strpos($nombre_categoria, 'collares') !== false || 
                       strpos($nombre_categoria, 'pulseras') !== false || 
                       strpos($nombre_categoria, 'anillos') !== false ||
                       strpos($nombre_categoria, 'dijes') !== false;
    }
    
    mysqli_stmt_close($stmt_categoria);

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

    $query = "INSERT INTO productos (nombre, descripcion, cantidad, valor_de_compra, valor_de_venta, id_categoriaproducto, id_categoriaedad, id_estilo, id_tallas) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $query);
    
    if (!$stmt) {
        echo "<div class='alert alert-danger'>❌ Error en la preparación de la consulta: " . mysqli_error($conexion) . "</div>";
        mysqli_close($conexion);
        echo "<a href='registroprod.php' class='btn btn-outline-danger'>Volver al formulario</a>";
        echo "</div></div></body></html>";
        exit;
    }
    
    // Usar el mismo tipo de binding para todos los casos
    mysqli_stmt_bind_param($stmt, "ssiddiiii", $nombre, $descripcion, $cantidad, $valor_de_compra, $valor_de_venta, $id_categoriaproducto, $id_categoriaedad, $id_estilo, $id_tallas);

    if (mysqli_stmt_execute($stmt)) {
      echo "<div class='alert alert-success'>✅ Producto registrado con éxito en la categoría: " . ($categoria['nombre'] ?? 'Desconocida') . "</div>";
    } else {
      echo "<div class='alert alert-danger'>❌ Error al registrar producto: " . mysqli_stmt_error($stmt) . "</div>";
      echo "<div class='alert alert-info'>Datos recibidos: Nombre: $nombre, Categoría ID: $id_categoriaproducto, Es accesorio: " . ($es_accesorio ? 'Sí' : 'No') . "</div>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
    ?>

    <a href="registroprod.php" class="btn btn-outline-success">Registrar otro producto</a>
    <a href="index.php" class="btn btn-outline-secondary mt-3">Volver al inicio</a>
  </div>
</div>

<!-- Script sidebar -->
<script>
  function w3_open() {
    document.getElementById("mySidebar").style.display = "block";
    document.querySelector(".menu-btn").style.display = "none";
  }
  function w3_close() {
    document.getElementById("mySidebar").style.display = "none";
    document.querySelector(".menu-btn").style.display = "block";
  }
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
