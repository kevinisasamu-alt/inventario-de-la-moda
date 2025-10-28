<?php
include 'proteger.php';
include 'conexion/conexion.php';

$conexion = conexion();
$error = '';
$success = '';

// Obtener categorías, estilos, tallas, etc.
$categorias = [];
$result = mysqli_query($conexion, "SELECT * FROM categoriaproducto ORDER BY nombre");
while ($row = mysqli_fetch_assoc($result)) {
    $categorias[] = $row;
}

$categorias_edad = [];
$result = mysqli_query($conexion, "SELECT * FROM categoriaedad ORDER BY nombre");
while ($row = mysqli_fetch_assoc($result)) {
    $categorias_edad[] = $row;
}

$estilos = [];
$result = mysqli_query($conexion, "SELECT * FROM estilo ORDER BY nombre");
while ($row = mysqli_fetch_assoc($result)) {
    $estilos[] = $row;
}

$tallas = [];
$result = mysqli_query($conexion, "SELECT * FROM tallas ORDER BY nombre");
while ($row = mysqli_fetch_assoc($result)) {
    $tallas[] = $row;
}

// Obtener producto a editar
$producto = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT p.*, cp.nombre as categoria_nombre 
              FROM productos p 
              LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto
              WHERE p.id_producto = ?";
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $producto = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $cantidad = intval($_POST['cantidad']);
    $valor_compra = floatval($_POST['valor_compra']);
    $valor_venta = floatval($_POST['valor_venta']);
    $id_categoriaproducto = intval($_POST['id_categoriaproducto']);
    $id_categoriaedad = intval($_POST['id_categoriaedad']);
    $id_estilo = intval($_POST['id_estilo']);
    $id_tallas = intval($_POST['id_tallas']);

    // Validaciones básicas
    if (empty($nombre) || empty($descripcion) || $cantidad < 0 || $valor_compra < 0 || $valor_venta < 0) {
        $error = 'Por favor complete todos los campos correctamente';
    } else {
        // Verificar si es accesorio para manejar campos opcionales
        $categoria_result = mysqli_query($conexion, "SELECT nombre FROM categoriaproducto WHERE id_categoriaproducto = $id_categoriaproducto");
        $categoria_row = mysqli_fetch_assoc($categoria_result);
        $categoria_nombre = strtolower($categoria_row['nombre'] ?? '');
        
        $es_accesorio = strpos($categoria_nombre, 'accesorios') !== false ||
                       strpos($categoria_nombre, 'collares') !== false ||
                       strpos($categoria_nombre, 'pulseras') !== false ||
                       strpos($categoria_nombre, 'anillos') !== false ||
                       strpos($categoria_nombre, 'dijes') !== false;

        // Para accesorios, usar valores por defecto si están vacíos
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

        // Actualizar producto
        $query = "UPDATE productos SET 
                  nombre = ?, 
                  descripcion = ?, 
                  cantidad = ?, 
                  valor_de_compra = ?, 
                  valor_de_venta = ?, 
                  id_categoriaproducto = ?, 
                  id_categoriaedad = ?, 
                  id_estilo = ?, 
                  id_tallas = ?
                  WHERE id_producto = ?";
        
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "ssiddiiiii", $nombre, $descripcion, $cantidad, $valor_compra, $valor_venta, $id_categoriaproducto, $id_categoriaedad, $id_estilo, $id_tallas, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Producto actualizado exitosamente";
            // Recargar datos del producto
            $query = "SELECT p.*, cp.nombre as categoria_nombre 
                      FROM productos p 
                      LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto
                      WHERE p.id_producto = ?";
            $stmt2 = mysqli_prepare($conexion, $query);
            mysqli_stmt_bind_param($stmt2, "i", $id);
            mysqli_stmt_execute($stmt2);
            $result = mysqli_stmt_get_result($stmt2);
            $producto = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt2);
        } else {
            $error = "Error al actualizar el producto: " . mysqli_error($conexion);
        }
        mysqli_stmt_close($stmt);
    }
}

if (!$producto) {
    header('Location: ver_productos.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Inventario de la Moda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
      body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
        min-height: 100vh;
        font-family: Arial, sans-serif;
      }

      .wrapper { padding: 20px; min-height: 100vh; }

      .contenido-principal {
        background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        border: 2px solid rgba(52, 152, 219, 0.3);
        backdrop-filter: blur(10px);
        margin-top: 20px;
        position: relative;
        overflow: hidden;
      }

      h1 {
        color: #2c3e50;
        text-align: center;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        font-size: 2.2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }

      label.form-label { color: #2c3e50; font-weight: 600; font-size: 0.95rem; margin-bottom: 8px; }

      .form-control, .form-select {
        border: 2px solid rgba(52, 152, 219, 0.3);
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
        color: #2c3e50;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      }

      .form-control:focus, .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        background: white;
        transform: translateY(-1px);
      }

      .btn-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        color: white;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
      }

      .btn-success:hover {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.6);
        color: white;
      }

      .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        border: none;
        color: white;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.4);
      }

      .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268, #6c757d);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.6);
        color: white;
      }

      .contenido-principal::before {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        animation: shine 3s infinite;
        pointer-events: none;
      }
      @keyframes shine { 0% { left: -100%; } 100% { left: 100%; } }

      @media (max-width: 768px) {
        .wrapper { padding: 10px; }
        .contenido-principal { padding: 25px; margin: 10px; }
        h1 { font-size: 1.8rem; }
      }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="wrapper">
    <div class="container contenido-principal">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-edit"></i> Editar Producto
                </h1>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?php echo $producto['id_producto']; ?>">
            
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>

            <div class="col-md-6">
                <label for="id_categoriaproducto" class="form-label">Categoría</label>
                <select class="form-select" id="id_categoriaproducto" name="id_categoriaproducto" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo $categoria['id_categoriaproducto']; ?>" 
                                <?php echo ($categoria['id_categoriaproducto'] == $producto['id_categoriaproducto']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
            </div>

            <div class="col-md-4">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" value="<?php echo $producto['cantidad']; ?>" min="0" required>
            </div>

            <div class="col-md-4">
                <label for="valor_compra" class="form-label">Valor de Compra</label>
                <input type="number" class="form-control" id="valor_compra" name="valor_compra" value="<?php echo $producto['valor_de_compra']; ?>" min="0" step="0.01" required>
            </div>

            <div class="col-md-4">
                <label for="valor_venta" class="form-label">Valor de Venta</label>
                <input type="number" class="form-control" id="valor_venta" name="valor_venta" value="<?php echo $producto['valor_de_venta']; ?>" min="0" step="0.01" required>
            </div>

            <!-- Campos condicionales -->
            <div class="col-md-4" id="categoria-edad-group">
                <label for="id_categoriaedad" class="form-label">Categoría por Edad</label>
                <select class="form-select" id="id_categoriaedad" name="id_categoriaedad" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($categorias_edad as $categoria_edad): ?>
                        <option value="<?php echo $categoria_edad['id_categoriaedad']; ?>" 
                                <?php echo ($categoria_edad['id_categoriaedad'] == $producto['id_categoriaedad']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria_edad['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4" id="estilo-group">
                <label for="id_estilo" class="form-label">Estilo</label>
                <select class="form-select" id="id_estilo" name="id_estilo" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($estilos as $estilo): ?>
                        <option value="<?php echo $estilo['id_estilo']; ?>" 
                                <?php echo ($estilo['id_estilo'] == $producto['id_estilo']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($estilo['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4" id="talla-group">
                <label for="id_tallas" class="form-label">Talla</label>
                <select class="form-select" id="id_tallas" name="id_tallas" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($tallas as $talla): ?>
                        <option value="<?php echo $talla['id_tallas']; ?>" 
                                <?php echo ($talla['id_tallas'] == $producto['id_tallas']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($talla['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 text-center">
                <button type="submit" name="actualizar" class="btn btn-success">
                    <i class="fas fa-save"></i> Actualizar Producto
                </button>
                <a href="ver_productos.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a la Lista
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Funcionalidad para ocultar campos en accesorios
document.getElementById('id_categoriaproducto').addEventListener('change', function() {
    const categoriaEdadGroup = document.getElementById('categoria-edad-group');
    const estiloGroup = document.getElementById('estilo-group');
    const tallaGroup = document.getElementById('talla-group');
    const categoriaEdadSelect = document.getElementById('id_categoriaedad');
    const estiloSelect = document.getElementById('id_estilo');
    const tallaSelect = document.getElementById('id_tallas');
    const selectedText = this.options[this.selectedIndex].text.toLowerCase();
    
    const esAccesorio = selectedText.includes('accesorios') ||
                       selectedText.includes('collares') ||
                       selectedText.includes('pulseras') ||
                       selectedText.includes('anillos') ||
                       selectedText.includes('dijes');
    
    if (esAccesorio) {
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

// Ejecutar al cargar la página para configurar campos según categoría actual
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('id_categoriaproducto').dispatchEvent(new Event('change'));
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
