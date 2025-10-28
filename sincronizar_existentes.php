<?php
include 'proteger.php';
include 'conexion/conexion_dual.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sincronizar Productos Existentes</title>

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
      min-height: 100vh;
    }

    .wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }

    .formulario-humo {
      background-color: rgba(240, 240, 240, 0.85);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      text-align: center;
      max-width: 800px;
      width: 100%;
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

    .log-container {
      max-height: 400px;
      overflow-y: auto;
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 5px;
      padding: 15px;
      margin: 20px 0;
      text-align: left;
    }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="wrapper">
  <div class="container formulario-humo">
    <h2>Sincronizar Productos Existentes</h2>
    <p class="text-muted">Este script sincronizará todos los productos de la base de datos principal a la secundaria.</p>

    <?php
    if (isset($_POST['sincronizar'])) {
        echo "<div class='log-container'>";
        echo "<h4>Iniciando sincronización...</h4>";
        
        $conexiones = conexion_dual();
        
        // Obtener todos los productos de la primera base de datos
        $query = "SELECT * FROM productos";
        $result = mysqli_query($conexiones['db1'], $query);
        
        $total_productos = mysqli_num_rows($result);
        $sincronizados = 0;
        $errores = 0;
        
        echo "<p>Total de productos encontrados: <strong>$total_productos</strong></p>";
        
        while ($producto = mysqli_fetch_assoc($result)) {
            echo "<hr>";
            echo "<p><strong>Procesando:</strong> " . $producto['nombre'] . "</p>";
            
            // Verificar si ya existe en la segunda base de datos
            $check_query = "SELECT id FROM inventario WHERE nombre = ? AND descripcion = ?";
            $check_stmt = mysqli_prepare($conexiones['db2'], $check_query);
            mysqli_stmt_bind_param($check_stmt, "ss", $producto['nombre'], $producto['descripcion']);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            
            if (mysqli_num_rows($check_result) > 0) {
                echo "<p class='text-warning'>⚠️ Producto ya existe en la segunda base de datos</p>";
                continue;
            }
            
            // Insertar en la segunda base de datos
            $id_usuario = 1;
            $id_categoria = mapear_categorias($producto['id_categoriaproducto']);
            $referencia = "REF" . uniqid();
            
            $insert_query = "INSERT INTO inventario (nombre, descripcion, referencia, cantidad, valor, id_categoria, id_usuario) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = mysqli_prepare($conexiones['db2'], $insert_query);
            
            mysqli_stmt_bind_param($insert_stmt, "sssiiii", 
                $producto['nombre'], 
                $producto['descripcion'], 
                $referencia, 
                $producto['cantidad'], 
                $producto['valor_de_venta'], 
                $id_categoria, 
                $id_usuario
            );
            
            if (mysqli_stmt_execute($insert_stmt)) {
                echo "<p class='text-success'>✅ Sincronizado exitosamente</p>";
                $sincronizados++;
            } else {
                echo "<p class='text-danger'>❌ Error: " . mysqli_error($conexiones['db2']) . "</p>";
                $errores++;
            }
            
            mysqli_stmt_close($insert_stmt);
            mysqli_stmt_close($check_stmt);
        }
        
        echo "<hr>";
        echo "<h4>Resumen de sincronización:</h4>";
        echo "<p><strong>Total procesados:</strong> $total_productos</p>";
        echo "<p><strong>Sincronizados:</strong> $sincronizados</p>";
        echo "<p><strong>Errores:</strong> $errores</p>";
        
        mysqli_close($conexiones['db1']);
        mysqli_close($conexiones['db2']);
        
        echo "</div>";
    }
    ?>

    <form method="POST">
      <div class="alert alert-warning">
        <strong>⚠️ Advertencia:</strong> Este proceso sincronizará todos los productos existentes. 
        Los productos que ya existan en la segunda base de datos serán omitidos.
      </div>
      
      <button type="submit" name="sincronizar" class="btn btn-primary" onclick="return confirm('¿Estás seguro de que quieres sincronizar todos los productos?')">
        🔄 Sincronizar Productos Existentes
      </button>
    </form>

    <div class="mt-4">
      <a href="registroprod.php" class="btn btn-outline-success">Registrar nuevo producto</a>
      <a href="index.php" class="btn btn-outline-secondary">Volver al inicio</a>
    </div>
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
