<?php
include 'proteger.php';
include 'conexion/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Configurar Sincronización Automática</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
      background-color: rgba(240, 240, 240, 0.95);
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
    <h2><i class="fas fa-cogs"></i> Configurar Sincronización Automática</h2>
    <p class="text-muted">Este script configurará los triggers para sincronización automática entre bases de datos.</p>

    <?php
    if (isset($_POST['configurar'])) {
        echo "<div class='log-container'>";
        echo "<h4>Configurando sincronización automática...</h4>";
        
        $conexion = conexion();
        
        // Verificar si los triggers ya existen
        $check_triggers = "SHOW TRIGGERS LIKE 'productos'";
        $result = mysqli_query($conexion, $check_triggers);
        $existing_triggers = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $existing_triggers[] = $row['Trigger'];
        }
        
        echo "<p>Triggers existentes: " . implode(', ', $existing_triggers) . "</p>";
        
        // Eliminar triggers existentes si los hay
        if (!empty($existing_triggers)) {
            echo "<p>Eliminando triggers existentes...</p>";
            foreach ($existing_triggers as $trigger) {
                $drop_query = "DROP TRIGGER IF EXISTS $trigger";
                if (mysqli_query($conexion, $drop_query)) {
                    echo "<p class='text-success'>✅ Trigger '$trigger' eliminado</p>";
                } else {
                    echo "<p class='text-danger'>❌ Error al eliminar trigger '$trigger': " . mysqli_error($conexion) . "</p>";
                }
            }
        }
        
        // Crear trigger para INSERT
        echo "<p>Creando trigger para INSERT...</p>";
        $trigger_insert = "
        CREATE TRIGGER trigger_sincronizar_insert_productos
        AFTER INSERT ON productos
        FOR EACH ROW
        BEGIN
            INSERT INTO inventariodelamoda.inventario (
                nombre, 
                descripcion, 
                referencia, 
                cantidad, 
                valor, 
                id_categoria, 
                id_usuario
            ) VALUES (
                NEW.nombre,
                NEW.descripcion,
                CONCAT('REF', NEW.id_productos),
                NEW.cantidad,
                NEW.valor_de_venta,
                CASE 
                    WHEN NEW.id_categoriaproducto IN (1,2,3) THEN 4
                    WHEN NEW.id_categoriaproducto IN (4,5,6,7) THEN 1
                    WHEN NEW.id_categoriaproducto IN (8,9,10,11) THEN 3
                    ELSE 4
                END,
                1
            );
        END";
        
        if (mysqli_query($conexion, $trigger_insert)) {
            echo "<p class='text-success'>✅ Trigger INSERT creado exitosamente</p>";
        } else {
            echo "<p class='text-danger'>❌ Error al crear trigger INSERT: " . mysqli_error($conexion) . "</p>";
        }
        
        // Crear trigger para UPDATE
        echo "<p>Creando trigger para UPDATE...</p>";
        $trigger_update = "
        CREATE TRIGGER trigger_sincronizar_update_productos
        AFTER UPDATE ON productos
        FOR EACH ROW
        BEGIN
            UPDATE inventariodelamoda.inventario 
            SET 
                nombre = NEW.nombre,
                descripcion = NEW.descripcion,
                cantidad = NEW.cantidad,
                valor = NEW.valor_de_venta,
                id_categoria = CASE 
                    WHEN NEW.id_categoriaproducto IN (1,2,3) THEN 4
                    WHEN NEW.id_categoriaproducto IN (4,5,6,7) THEN 1
                    WHEN NEW.id_categoriaproducto IN (8,9,10,11) THEN 3
                    ELSE 4
                END
            WHERE referencia = CONCAT('REF', NEW.id_productos);
        END";
        
        if (mysqli_query($conexion, $trigger_update)) {
            echo "<p class='text-success'>✅ Trigger UPDATE creado exitosamente</p>";
        } else {
            echo "<p class='text-danger'>❌ Error al crear trigger UPDATE: " . mysqli_error($conexion) . "</p>";
        }
        
        // Crear trigger para DELETE
        echo "<p>Creando trigger para DELETE...</p>";
        $trigger_delete = "
        CREATE TRIGGER trigger_sincronizar_delete_productos
        AFTER DELETE ON productos
        FOR EACH ROW
        BEGIN
            DELETE FROM inventariodelamoda.inventario 
            WHERE referencia = CONCAT('REF', OLD.id_productos);
        END";
        
        if (mysqli_query($conexion, $trigger_delete)) {
            echo "<p class='text-success'>✅ Trigger DELETE creado exitosamente</p>";
        } else {
            echo "<p class='text-danger'>❌ Error al crear trigger DELETE: " . mysqli_error($conexion) . "</p>";
        }
        
        // Verificar triggers creados
        echo "<hr>";
        echo "<h4>Verificando triggers creados:</h4>";
        $check_final = "SHOW TRIGGERS LIKE 'productos'";
        $result_final = mysqli_query($conexion, $check_final);
        
        while ($row = mysqli_fetch_assoc($result_final)) {
            echo "<p class='text-success'>✅ Trigger: " . $row['Trigger'] . " (" . $row['Timing'] . " " . $row['Event'] . ")</p>";
        }
        
        echo "<hr>";
        echo "<h4>Configuración completada</h4>";
        echo "<p><strong>Ahora la sincronización es automática:</strong></p>";
        echo "<ul>";
        echo "<li>✅ Al agregar un producto → Se sincroniza automáticamente</li>";
        echo "<li>✅ Al modificar un producto → Se actualiza automáticamente</li>";
        echo "<li>✅ Al eliminar un producto → Se elimina automáticamente</li>";
        echo "</ul>";
        
        mysqli_close($conexion);
        echo "</div>";
    }
    ?>

    <form method="POST">
      <div class="alert alert-info">
        <strong>ℹ️ Información:</strong> Los triggers permitirán que la sincronización sea completamente automática.
        Cada vez que se agregue, modifique o elimine un producto en la tabla 'productos', 
        se sincronizará automáticamente con la segunda base de datos.
      </div>
      
      <button type="submit" name="configurar" class="btn btn-primary" onclick="return confirm('¿Estás seguro de que quieres configurar la sincronización automática?')">
        <i class="fas fa-magic"></i> Configurar Sincronización Automática
      </button>
    </form>

    <div class="mt-4">
      <a href="registroprod.php" class="btn btn-outline-success">
        <i class="fas fa-plus"></i> Agregar Producto
      </a>
      <a href="ver_productos.php" class="btn btn-outline-info">
        <i class="fas fa-eye"></i> Ver Productos
      </a>
      <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-home"></i> Volver al Inicio
      </a>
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
