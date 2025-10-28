<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verificar permisos (solo admin puede editar productos)
$auth->checkRoleAccess(ROLE_ADMIN);

// Verificar que se haya proporcionado un ID de producto válido
if (!isset($_GET['id'])) {
    header('Location: ../inventory/view_inventory.php');
    exit();
}

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($productId === false || $productId === null) {
    header('Location: ../inventory/view_inventory.php');
    exit();
}

$error = '';
$success = '';

// Obtener información del producto a editar
try {
    $sql = "SELECT i.*, c.nombre as categoria_nombre 
            FROM inventario i 
            JOIN categoria c ON i.id_categoria = c.id 
            WHERE i.id = ?";
    $result = $db->executeQuery($sql, [$productId], 'i');
    $product = $result->fetch_assoc();
    
    if (!$product) {
        header('Location: ../inventory/view_inventory.php');
        exit();
    }
} catch (Exception $e) {
    error_log("Error al obtener producto: " . $e->getMessage());
    header('Location: ../inventory/view_inventory.php');
    exit();
}

// Obtener categorías disponibles
$categories = [];
$result = $db->executeQuery("SELECT id, nombre FROM categoria ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $categories[$row['id']] = $row['nombre'];
}

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING));
    $descripcion = trim(filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING));
    $referencia = trim(filter_input(INPUT_POST, 'referencia', FILTER_SANITIZE_STRING));
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
    $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
    $id_categoria = filter_input(INPUT_POST, 'categoria', FILTER_VALIDATE_INT);
    
    // Validaciones
    if (empty($nombre) || empty($referencia) || $cantidad === false || 
        $valor === false || $id_categoria === false) {
        $error = 'Por favor complete todos los campos requeridos correctamente';
    } elseif ($cantidad < 0) {
        $error = 'La cantidad no puede ser negativa';
    } elseif ($valor <= 0) {
        $error = 'El valor debe ser mayor que cero';
    } elseif (!array_key_exists($id_categoria, $categories)) {
        $error = 'Categoría seleccionada no válida';
    } else {
        try {
            // Verificar si la referencia ya existe (excluyendo el producto actual)
            $sql = "SELECT id FROM inventario WHERE referencia = ? AND id != ?";
            $result = $db->executeQuery($sql, [$referencia, $productId], 'si');
            
            if ($result->num_rows > 0) {
                $error = 'La referencia ya está en uso por otro producto';
            } else {
                // Actualizar producto
                $sql = "UPDATE inventario SET 
                        nombre = ?, 
                        descripcion = ?, 
                        referencia = ?, 
                        cantidad = ?, 
                        valor = ?, 
                        id_categoria = ? 
                        WHERE id = ?";
                
                $db->executeQuery($sql, [
                    $nombre, 
                    $descripcion, 
                    $referencia, 
                    $cantidad, 
                    $valor, 
                    $id_categoria, 
                    $productId
                ], 'sssidii');
                
                $success = 'Producto actualizado exitosamente';
                
                // Actualizar datos del producto en la variable
                $product['nombre'] = $nombre;
                $product['descripcion'] = $descripcion;
                $product['referencia'] = $referencia;
                $product['cantidad'] = $cantidad;
                $product['valor'] = $valor;
                $product['id_categoria'] = $id_categoria;
                $product['categoria_nombre'] = $categories[$id_categoria];
            }
        } catch (Exception $e) {
            error_log("Error al actualizar producto: " . $e->getMessage());
            $error = 'Ocurrió un error al actualizar el producto';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <div class="card">
      <h1 class="page-title"><i class="fas fa-edit"></i> Editar Producto</h1>
      
      <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>
      
      <?php if ($success): ?>
      <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
      </div>
      <?php endif; ?>
      
      <form method="POST" class="product-form">
        <div class="form-row">
          <div class="form-group">
            <label for="nombre"><i class="fas fa-tag"></i> Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre" class="form-control" 
                   value="<?php echo htmlspecialchars($product['nombre']); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="referencia"><i class="fas fa-barcode"></i> Referencia</label>
            <input type="text" id="referencia" name="referencia" class="form-control" 
                   value="<?php echo htmlspecialchars($product['referencia']); ?>" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="descripcion"><i class="fas fa-align-left"></i> Descripción</label>
          <textarea id="descripcion" name="descripcion" class="form-control" rows="3"><?php 
              echo htmlspecialchars($product['descripcion']); 
          ?></textarea>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="cantidad"><i class="fas fa-boxes"></i> Cantidad</label>
            <input type="number" id="cantidad" name="cantidad" class="form-control" 
                   min="0" value="<?php echo htmlspecialchars($product['cantidad']); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="valor"><i class="fas fa-dollar-sign"></i> Valor Unitario</label>
            <input type="number" id="valor" name="valor" class="form-control" 
                   min="0.01" step="0.01" value="<?php echo htmlspecialchars($product['valor']); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="categoria"><i class="fas fa-list"></i> Categoría</label>
            <select id="categoria" name="categoria" class="form-control" required>
              <option value="">Seleccione una categoría...</option>
              <?php foreach ($categories as $id => $nombre): ?>
                <option value="<?php echo $id; ?>" 
                  <?php echo ($product['id_categoria'] == $id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($nombre); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Cambios
          </button>
          <a href="../inventory/view_inventory.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Validación de formulario del lado del cliente
    document.querySelector('.product-form').addEventListener('submit', function(e) {
      const cantidad = document.getElementById('cantidad').value;
      const valor = document.getElementById('valor').value;
      
      if (cantidad < 0) {
        e.preventDefault();
        alert('La cantidad no puede ser negativa');
        return false;
      }
      
      if (valor <= 0) {
        e.preventDefault();
        alert('El valor debe ser mayor que cero');
        return false;
      }
      
      return true;
    });
  </script>
</body>
</html>