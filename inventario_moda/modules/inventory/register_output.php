<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Solo despachadores y admin pueden registrar salidas
$auth->checkRoleAccess(ROLE_DESPACHADOR);

$error = '';
$success = '';

// Obtener productos con stock disponible
$products = [];
$result = $db->executeQuery("SELECT id, nombre, referencia, cantidad FROM inventario WHERE cantidad > 0 ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $products[$row['id']] = "{$row['nombre']} ({$row['referencia']}) - Stock: {$row['cantidad']}";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    
    // Validaciones
    if ($productId === false || $quantity === false || empty($description)) {
        $error = 'Por favor complete todos los campos correctamente';
    } elseif ($quantity <= 0) {
        $error = 'La cantidad debe ser mayor que cero';
    } else {
        try {
            // Iniciar transacción
            $db->getConnection()->begin_transaction();
            
            // 1. Verificar stock disponible
            $sql = "SELECT cantidad FROM inventario WHERE id = ? FOR UPDATE";
            $result = $db->executeQuery($sql, [$productId], 'i');
            $product = $result->fetch_assoc();
            
            if ($product['cantidad'] < $quantity) {
                throw new Exception("No hay suficiente stock. Disponible: {$product['cantidad']}");
            }
            
            // 2. Registrar la salida (sin cantidad)
            $sql = "INSERT INTO salidas (fecha, Descripcion, id_inventario, id_usuario) 
                    VALUES (CURDATE(), ?, ?, ?)";
            $db->executeQuery($sql, [$description, $productId, $_SESSION['usuario_id']], 'sii');
            
            // 3. Actualizar inventario
            $sql = "UPDATE inventario SET cantidad = cantidad - ? WHERE id = ?";
            $db->executeQuery($sql, [$quantity, $productId], 'ii');
            
            // Confirmar transacción
            $db->getConnection()->commit();
            
            $success = "Salida registrada exitosamente. Se despacharon $quantity unidades";
        } catch (Exception $e) {
            $db->getConnection()->rollback();
            $error = 'Error al registrar la salida: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Salida - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <h1><i class="fas fa-truck"></i> Registrar Salida de Producto</h1>
    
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
    
    <form method="POST" class="output-form">
      <div class="form-group">
        <label for="product_id"><i class="fas fa-box"></i> Producto</label>
        <select id="product_id" name="product_id" class="form-control" required>
          <option value="">Seleccione un producto...</option>
          <?php foreach ($products as $id => $name): ?>
            <option value="<?php echo $id; ?>" <?php echo (isset($productId) && $productId == $id) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($name); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      
      <div class="form-group">
        <label for="quantity"><i class="fas fa-hashtag"></i> Cantidad a Despachar</label>
        <input type="number" id="quantity" name="quantity" min="1" class="form-control" required>
      </div>
      
      <div class="form-group">
        <label for="description"><i class="fas fa-clipboard"></i> Motivo/Descripción</label>
        <textarea id="description" name="description" rows="3" class="form-control" required></textarea>
      </div>
      
      <div class="form-group">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> Registrar Salida
        </button>
      </div>
    </form>
    
    <h2 style="margin-top: 40px;"><i class="fas fa-history"></i> Historial Reciente</h2>
    
    <?php
    $sql = "SELECT s.fecha, s.Descripcion, i.nombre as producto, i.cantidad as stock_actual, u.nombre as usuario 
            FROM salidas s
            JOIN inventario i ON s.id_inventario = i.id
            JOIN usuarios u ON s.id_usuario = u.id
            ORDER BY s.fecha DESC, s.id DESC
            LIMIT 5";
    $result = $db->executeQuery($sql);
    $outputs = $result->fetch_all(MYSQLI_ASSOC);
    ?>
    
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Producto</th>
            <th class="text-right">Stock Actual</th>
            <th>Descripción</th>
            <th>Registrado por</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($outputs)): ?>
            <tr>
              <td colspan="5" class="text-center">No hay registros de salidas</td>
            </tr>
          <?php else: ?>
            <?php foreach ($outputs as $output): ?>
              <tr>
                <td><?php echo htmlspecialchars($output['fecha']); ?></td>
                <td><?php echo htmlspecialchars($output['producto']); ?></td>
                <td class="text-right"><?php echo number_format($output['stock_actual']); ?></td>
                <td><?php echo htmlspecialchars($output['Descripcion']); ?></td>
                <td><?php echo htmlspecialchars($output['usuario']); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Actualizar cantidad máxima según producto seleccionado
    document.getElementById('product_id').addEventListener('change', function() {
      const productText = this.options[this.selectedIndex].text;
      const stockMatch = productText.match(/Stock: (\d+)/);
      
      if (stockMatch) {
        const maxStock = parseInt(stockMatch[1]);
        document.getElementById('quantity').max = maxStock;
      }
    });
  </script>
</body>
</html>