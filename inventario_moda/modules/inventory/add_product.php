<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

$auth->checkRoleAccess([ROLE_ADMIN, ROLE_RECEPTOR]);

$error = '';
$success = '';

// Obtener categorías para el select
$categories = [];
$result = $db->executeQuery("SELECT id_categoriaproducto as id, nombre FROM categoriaproducto");
while ($row = $result->fetch_assoc()) {
    $categories[$row['id']] = $row['nombre'];
}

// Obtener categorías de edad
$categorias_edad = [];
$result_edad = $db->executeQuery("SELECT id_categoriaedad as id, nombre FROM categoriaedad");
while ($row = $result_edad->fetch_assoc()) {
    $categorias_edad[$row['id']] = $row['nombre'];
}

// Obtener estilos
$estilos = [];
$result_estilos = $db->executeQuery("SELECT id_estilo as id, nombre FROM estilo");
while ($row = $result_estilos->fetch_assoc()) {
    $estilos[$row['id']] = $row['nombre'];
}

// Obtener tallas
$tallas = [];
$result_tallas = $db->executeQuery("SELECT id_tallas as id, nombre FROM tallas");
while ($row = $result_tallas->fetch_assoc()) {
    $tallas[$row['id']] = $row['nombre'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $referencia = filter_input(INPUT_POST, 'referencia', FILTER_SANITIZE_STRING);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
    $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
    $id_categoria = filter_input(INPUT_POST, 'categoria', FILTER_VALIDATE_INT);
    $id_categoria_edad = filter_input(INPUT_POST, 'categoria_edad', FILTER_VALIDATE_INT);
    $id_estilo = filter_input(INPUT_POST, 'estilo', FILTER_VALIDATE_INT);
    $id_talla = filter_input(INPUT_POST, 'talla', FILTER_VALIDATE_INT);
    
    // Validaciones básicas
    if (empty($nombre) || empty($referencia) || $cantidad === false || $valor === false || $id_categoria === false) {
        $error = 'Por favor complete todos los campos correctamente';
    } else {
        // Verificar si es accesorio para validaciones condicionales
        $categoria_result = $db->executeQuery("SELECT nombre FROM categoriaproducto WHERE id_categoriaproducto = ?", [$id_categoria], 'i');
        $categoria_row = $categoria_result->fetch_assoc();
        $categoria_nombre = strtolower($categoria_row['nombre'] ?? '');
        
        $es_accesorio = strpos($categoria_nombre, 'accesorios') !== false ||
                       strpos($categoria_nombre, 'collares') !== false ||
                       strpos($categoria_nombre, 'pulseras') !== false ||
                       strpos($categoria_nombre, 'anillos') !== false ||
                       strpos($categoria_nombre, 'dijes') !== false;
        
        // Para accesorios, asignar valores por defecto si están vacíos
        if ($es_accesorio) {
            $id_categoria_edad = $id_categoria_edad ?: 1;
            $id_estilo = $id_estilo ?: 1;
            $id_talla = $id_talla ?: 1;
        } else {
            // Para otras categorías, validar que los campos estén completos
            if (!$id_categoria_edad || !$id_estilo || !$id_talla) {
                $error = 'Para esta categoría, todos los campos son obligatorios';
            }
        }
        
        if (!$error) {
            try {
                $sql = "INSERT INTO productos (nombre, descripcion, referencia, cantidad, valor_de_compra, valor_de_venta, id_categoriaproducto, id_categoriaedad, id_estilo, id_tallas) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $db->executeQuery($sql, [
                    $nombre, 
                    $descripcion, 
                    $referencia, 
                    $cantidad, 
                    $valor,
                    $valor, 
                    $id_categoria,
                    $id_categoria_edad,
                    $id_estilo,
                    $id_talla
                ], 'sssiiddiiii');
                
                $success = "Producto agregado exitosamente en la categoría: " . $categoria_row['nombre'];
            } catch (Exception $e) {
                $error = 'Error al agregar el producto: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Producto - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="contenedor">
    <h1>Agregar Nuevo Producto</h1>
    
    <?php if ($error): ?>
    <div class="error-message" style="color: #e74c3c; margin-bottom: 15px; padding: 10px; background: #fadbd8; border-radius: 5px;">
      <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="success-message" style="color: #28a745; margin-bottom: 15px; padding: 10px; background: #d4edda; border-radius: 5px;">
      <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" class="product-form" style="max-width: 600px; margin: 0 auto;">
      <div class="form-group">
        <label for="nombre">Nombre del Producto</label>
        <input type="text" id="nombre" name="nombre" required>
      </div>
      
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"></textarea>
      </div>
      
      <div class="form-row" style="display: flex; gap: 20px;">
        <div class="form-group" style="flex: 1;">
          <label for="referencia">Referencia</label>
          <input type="text" id="referencia" name="referencia" required>
        </div>
        
        <div class="form-group" style="flex: 1;">
          <label for="categoria">Categoría</label>
          <select id="categoria" name="categoria" required>
            <option value="">Seleccione...</option>
            <?php foreach ($categories as $id => $name): ?>
              <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      
      <div class="form-row" style="display: flex; gap: 20px;">
        <div class="form-group" style="flex: 1;">
          <label for="cantidad">Cantidad</label>
          <input type="number" id="cantidad" name="cantidad" min="0" required>
        </div>
        
        <div class="form-group" style="flex: 1;">
          <label for="valor">Valor Unitario</label>
          <input type="number" id="valor" name="valor" min="0" step="0.01" required>
        </div>
      </div>

      <!-- Campos adicionales que se ocultan para accesorios -->
      <div class="form-row" style="display: flex; gap: 20px;">
        <div class="form-group" style="flex: 1;" id="categoria-edad-group">
          <label for="categoria_edad">Categoría por edad</label>
          <select id="categoria_edad" name="categoria_edad" required>
            <option value="">Seleccione...</option>
            <?php foreach ($categorias_edad as $id => $name): ?>
              <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group" style="flex: 1;" id="estilo-group">
          <label for="estilo">Estilo</label>
          <select id="estilo" name="estilo" required>
            <option value="">Seleccione...</option>
            <?php foreach ($estilos as $id => $name): ?>
              <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group" id="talla-group">
        <label for="talla">Talla</label>
        <select id="talla" name="talla" required>
          <option value="">Seleccione...</option>
          <?php foreach ($tallas as $id => $name): ?>
            <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      
      <div class="form-group">
        <input type="submit" value="Guardar Producto">
      </div>
    </form>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Deshabilitar y ocultar campos para accesorios
    document.getElementById('categoria').addEventListener('change', function() {
      const categoriaEdadGroup = document.getElementById('categoria-edad-group');
      const estiloGroup = document.getElementById('estilo-group');
      const tallaGroup = document.getElementById('talla-group');
      const categoriaEdadSelect = document.getElementById('categoria_edad');
      const estiloSelect = document.getElementById('estilo');
      const tallaSelect = document.getElementById('talla');
      const selectedText = this.options[this.selectedIndex].text.toLowerCase();
      
      // Verificar si es accesorio
      const esAccesorio = selectedText.includes('accesorios') ||
                         selectedText.includes('collares') ||
                         selectedText.includes('pulseras') ||
                         selectedText.includes('anillos') ||
                         selectedText.includes('dijes');
      
      if (esAccesorio) {
        // Deshabilitar y ocultar campos para accesorios
        categoriaEdadSelect.disabled = true;
        categoriaEdadSelect.value = '';
        categoriaEdadSelect.removeAttribute('required');
        categoriaEdadGroup.style.display = 'none';
        
        estiloSelect.disabled = true;
        estiloSelect.value = '';
        estiloSelect.removeAttribute('required');
        estiloGroup.style.display = 'none';
        
        tallaSelect.disabled = true;
        tallaSelect.value = '';
        tallaSelect.removeAttribute('required');
        tallaGroup.style.display = 'none';
      } else {
        // Habilitar y mostrar campos para otras categorías
        categoriaEdadSelect.disabled = false;
        categoriaEdadSelect.setAttribute('required', 'required');
        categoriaEdadGroup.style.display = 'block';
        
        estiloSelect.disabled = false;
        estiloSelect.setAttribute('required', 'required');
        estiloGroup.style.display = 'block';
        
        tallaSelect.disabled = false;
        tallaSelect.setAttribute('required', 'required');
        tallaGroup.style.display = 'block';
      }
    });
  </script>

</body>
</html>