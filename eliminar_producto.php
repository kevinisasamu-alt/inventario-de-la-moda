<?php
include 'proteger.php';
include 'conexion/conexion.php';

$conexion = conexion();
$error = '';
$success = '';

// Verificar si se recibió un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ver_productos.php');
    exit;
}

$id = intval($_GET['id']);

// Obtener información del producto antes de eliminarlo
$query = "SELECT nombre, url_foto FROM productos WHERE id_producto = ?";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$producto = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$producto) {
    header('Location: ver_productos.php');
    exit;
}

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_eliminar'])) {
    // Eliminar archivo de imagen si existe
    if (!empty($producto['url_foto']) && file_exists($producto['url_foto'])) {
        unlink($producto['url_foto']);
    }
    
    // Eliminar producto de la base de datos
    $query = "DELETE FROM productos WHERE id_producto = ?";
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Producto eliminado exitosamente";
        $producto_eliminado = true;
    } else {
        $error = "Error al eliminar el producto: " . mysqli_error($conexion);
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Producto - Inventario de la Moda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
      body {
        margin: 0; padding: 0;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
        min-height: 100vh; font-family: Arial, sans-serif;
      }
      .wrapper { padding: 20px; min-height: 100vh; }
      .contenido-principal {
        background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
        padding: 40px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        border: 2px solid rgba(52, 152, 219, 0.3); backdrop-filter: blur(10px);
        margin-top: 20px; position: relative; overflow: hidden;
      }
      h1 {
        color: #2c3e50; text-align: center; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 30px; font-size: 2.2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
      }
      .form-control, .form-select {
        border: 2px solid rgba(52, 152, 219, 0.3); border-radius: 10px; padding: 12px 15px; font-size: 14px;
        transition: all 0.3s ease; background: rgba(255, 255, 255, 0.9); color: #2c3e50; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      }
      .form-control:focus, .form-select:focus { border-color: #3498db; box-shadow: 0 0 0 0.2rem rgba(52,152,219,0.25); background: white; transform: translateY(-1px); }
      .btn-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); border: none; color: #fff; box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4); }
      .btn-danger:hover { background: linear-gradient(135deg, #c0392b, #e74c3c); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(231, 76, 60, 0.6); }
      .btn-secondary { background: linear-gradient(135deg, #6c757d, #5a6268); border: none; color: #fff; box-shadow: 0 4px 15px rgba(108,117,125,0.4); }
      .btn-secondary:hover { background: linear-gradient(135deg, #5a6268, #6c757d); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(108,117,125,0.6); }
      .contenido-principal::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent); animation: shine 3s infinite; pointer-events: none; }
      @keyframes shine { 0% { left: -100%; } 100% { left: 100%; } }
      @media (max-width: 768px) { .wrapper { padding: 10px; } .contenido-principal { padding: 25px; margin: 10px; } h1 { font-size: 1.8rem; } }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="wrapper">
    <div class="container contenido-principal">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-trash"></i> Eliminar Producto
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
                <div class="mt-3">
                    <a href="ver_productos.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Volver a la Lista de Productos
                    </a>
                </div>
            </div>
        <?php elseif (!isset($producto_eliminado)): ?>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <strong>¡Atención!</strong> Esta acción no se puede deshacer.
                            </div>
                            
                            <p class="mb-3">¿Estás seguro de que quieres eliminar el siguiente producto?</p>
                            
                            <div class="product-info bg-light p-3 rounded mb-4">
                                <div class="row">
                                    <?php if (!empty($producto['foto']) && file_exists($producto['foto'])): ?>
                                    <div class="col-md-4 text-center">
                                        <img src="<?php echo $producto['foto']; ?>" 
                                             alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                             class="img-fluid rounded" 
                                             style="max-height: 150px;">
                                    </div>
                                    <div class="col-md-8">
                                    <?php else: ?>
                                    <div class="col-12">
                                    <?php endif; ?>
                                        <h5 class="text-primary">
                                            <i class="fas fa-box"></i> <?php echo htmlspecialchars($producto['nombre']); ?>
                                        </h5>
                                        <p class="text-muted mb-0">
                                            <strong>ID:</strong> <?php echo $id; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <form method="POST" class="d-inline">
                                    <button type="submit" name="confirmar_eliminar" class="btn btn-danger me-2">
                                        <i class="fas fa-trash"></i> Sí, Eliminar Producto
                                    </button>
                                </form>
                                <a href="ver_productos.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
