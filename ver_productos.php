<?php
include 'proteger.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ver Productos - Inventario de la Moda</title>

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
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }

    .wrapper {
      padding: 20px;
      min-height: 100vh;
    }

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

    /* Títulos principales */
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

    /* Sidebar styles */
    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 9999;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      padding: 12px 18px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 25px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
      font-weight: 600;
    }

    .menu-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    #mySidebar {
      background: linear-gradient(180deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      color: #ecf0f1;
      box-shadow: 5px 0 25px rgba(0,0,0,0.3);
      border-right: 3px solid #3498db;
    }

    #mySidebar a,
    #mySidebar button {
      background-color: transparent !important;
      color: #ecf0f1 !important;
      transition: all 0.3s ease;
    }

    #mySidebar a:hover,
    #mySidebar button:hover {
      background: linear-gradient(90deg, rgba(52, 152, 219, 0.8), rgba(52, 152, 219, 0.6)) !important;
      color: white !important;
      transform: translateX(10px);
      box-shadow: inset 0 0 20px rgba(52, 152, 219, 0.3);
    }

    /* Cards de productos */
    .producto-card {
      transition: all 0.3s ease;
      height: 100%;
      background: rgba(255, 255, 255, 0.95);
      border: 2px solid rgba(52, 152, 219, 0.2);
      border-radius: 15px;
      overflow: hidden;
    }

    .producto-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(52, 152, 219, 0.4);
      border-color: #3498db;
    }

    .producto-imagen {
      height: 200px;
      object-fit: cover;
      width: 100%;
      transition: transform 0.3s ease;
    }

    .producto-card:hover .producto-imagen {
      transform: scale(1.05);
    }

    /* Filtros */
    .filtros {
      background: rgba(255, 255, 255, 0.95);
      padding: 25px;
      border-radius: 15px;
      margin-bottom: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: 2px solid rgba(52, 152, 219, 0.2);
    }

    /* Estadísticas */
    .estadisticas {
      background: rgba(255, 255, 255, 0.95);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: 2px solid rgba(52, 152, 219, 0.2);
    }

    .estadisticas h4 {
      color: #3498db;
      font-size: 1.8rem;
    }

    .estadisticas h5 {
      color: #2c3e50;
      font-weight: 700;
      font-size: 1.4rem;
    }

    /* Formularios */
    .form-control, .form-select {
      border: 2px solid rgba(52, 152, 219, 0.3);
      border-radius: 10px;
      padding: 12px 15px;
      font-size: 14px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      color: #2c3e50;
    }

    .form-control:focus, .form-select:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      background: white;
    }

    .form-label {
      color: #2c3e50;
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 0.95rem;
    }

    /* Botones */
    .btn {
      border-radius: 25px;
      padding: 12px 25px;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin: 5px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #3498db, #2980b9);
      border: none;
      color: white;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #2980b9, #3498db);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
      color: white;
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

    .btn-info {
      background: linear-gradient(135deg, #17a2b8, #138496);
      border: none;
      color: white;
      box-shadow: 0 4px 15px rgba(23, 162, 184, 0.4);
    }

    .btn-info:hover {
      background: linear-gradient(135deg, #138496, #17a2b8);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(23, 162, 184, 0.6);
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

    .btn-outline-primary {
      border: 2px solid #3498db;
      color: #3498db;
      background: transparent;
    }

    .btn-outline-primary:hover {
      background: #3498db;
      color: white;
      transform: translateY(-2px);
    }

    /* Badges */
    .badge-categoria {
      font-size: 0.8em;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
    }

    .bg-warning {
      background: linear-gradient(135deg, #f39c12, #e67e22) !important;
    }

    .bg-primary {
      background: linear-gradient(135deg, #3498db, #2980b9) !important;
    }

    .bg-success {
      background: linear-gradient(135deg, #27ae60, #2ecc71) !important;
    }

    /* Alertas */
    .alert {
      border-radius: 15px;
      border: none;
      padding: 20px;
      margin-bottom: 20px;
      font-weight: 500;
    }

    .alert-info {
      background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(41, 128, 185, 0.1));
      color: #3498db;
      border-left: 4px solid #3498db;
    }

    /* Modal */
    .modal-content {
      border-radius: 15px;
      border: none;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      border-radius: 15px 15px 0 0;
    }

    /* Efectos adicionales */
    .contenido-principal::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
      animation: shine 3s infinite;
      pointer-events: none;
    }

    @keyframes shine {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .wrapper {
        padding: 10px;
      }
      
      .contenido-principal {
        padding: 25px;
        margin: 10px;
      }
      
      h1 {
        font-size: 1.8rem;
      }
      
      .menu-btn {
        top: 10px;
        left: 10px;
        padding: 10px 15px;
        font-size: 16px;
      }

      .filtros, .estadisticas {
        padding: 15px;
      }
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
            <i class="fas fa-boxes"></i> Inventario de Productos
          </h1>
        </div>
      </div>

      <?php
      include 'conexion/conexion.php';
      $conexion = conexion();

      // Obtener estadísticas
      $total_productos = mysqli_fetch_array(mysqli_query($conexion, "SELECT COUNT(*) as total FROM productos"))['total'];
      $valor_total = mysqli_fetch_array(mysqli_query($conexion, "SELECT SUM(valor_de_venta * cantidad) as total FROM productos"))['total'];
      $categorias_count = mysqli_fetch_array(mysqli_query($conexion, "SELECT COUNT(DISTINCT id_categoriaproducto) as total FROM productos"))['total'];
      ?>

      <!-- Estadísticas -->
      <div class="row estadisticas">
        <div class="col-md-3 text-center">
          <h4><i class="fas fa-box"></i></h4>
          <h5><?php echo $total_productos; ?></h5>
          <small class="text-muted">Total Productos</small>
        </div>
        <div class="col-md-3 text-center">
          <h4><i class="fas fa-dollar-sign"></i></h4>
          <h5>$<?php echo number_format($valor_total, 2); ?></h5>
          <small class="text-muted">Valor Total</small>
        </div>
        <div class="col-md-3 text-center">
          <h4><i class="fas fa-tags"></i></h4>
          <h5><?php echo $categorias_count; ?></h5>
          <small class="text-muted">Categorías</small>
        </div>
        <div class="col-md-3 text-center">
          <h4><i class="fas fa-sync-alt"></i></h4>
          <h5>Auto</h5>
          <small class="text-muted">Sincronización</small>
        </div>
      </div>

      <!-- Filtros -->
      <div class="row filtros">
        <div class="col-md-3">
          <label for="filtroCategoria" class="form-label">Filtrar por Categoría:</label>
          <select class="form-select" id="filtroCategoria">
            <option value="">Todas las categorías</option>
            <option value="Accesorios">Accesorios</option>
            <option value="Prendas">Prendas</option>
            <option value="Calzado">Calzado</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="ordenarPor" class="form-label">Ordenar por:</label>
          <select class="form-select" id="ordenarPor">
            <option value="nombre">Nombre</option>
            <option value="precio">Precio</option>
            <option value="cantidad">Cantidad</option>
            <option value="fecha">Fecha</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="buscarProducto" class="form-label">Buscar:</label>
          <input type="text" class="form-control" id="buscarProducto" placeholder="Nombre del producto...">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-primary w-100" onclick="aplicarFiltros()">
            <i class="fas fa-search"></i> Aplicar Filtros
          </button>
        </div>
      </div>

      <!-- Productos -->
      <div class="row" id="productosContainer">
        <?php
        // Consulta para obtener productos con información de categorías
        $query = "SELECT p.*, cp.nombre as categoria_nombre, ce.nombre as edad_nombre, e.nombre as estilo_nombre, t.nombre as talla_nombre 
                  FROM productos p 
                  LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto
                  LEFT JOIN categoriaedad ce ON p.id_categoriaedad = ce.id_categoriaedad
                  LEFT JOIN estilo e ON p.id_estilo = e.id_estilo
                  LEFT JOIN tallas t ON p.id_tallas = t.id_tallas
                  ORDER BY p.id_producto DESC";
        
        $result = mysqli_query($conexion, $query);
        
        if (mysqli_num_rows($result) > 0) {
          while ($producto = mysqli_fetch_assoc($result)) {
            $categoria_clase = '';
            $categoria_icono = '';
            
            // Determinar clase CSS y icono según categoría
            if (in_array($producto['id_categoriaproducto'], [1,2,3])) {
              $categoria_clase = 'bg-warning';
              $categoria_icono = 'fas fa-gem';
            } elseif (in_array($producto['id_categoriaproducto'], [4,5,6,7])) {
              $categoria_clase = 'bg-primary';
              $categoria_icono = 'fas fa-tshirt';
            } elseif (in_array($producto['id_categoriaproducto'], [8,9,10,11])) {
              $categoria_clase = 'bg-success';
              $categoria_icono = 'fas fa-shoe-prints';
            }
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 producto-item" 
                 data-categoria="<?php echo $producto['categoria_nombre']; ?>"
                 data-nombre="<?php echo strtolower($producto['nombre']); ?>"
                 data-precio="<?php echo $producto['valor_de_venta']; ?>"
                 data-cantidad="<?php echo $producto['cantidad']; ?>">
              <div class="card producto-card h-100">
                <?php 
                  // Usar url_foto si está disponible; aceptar rutas locales o URLs http(s)
                  if (!empty($producto['url_foto'])) {
                    $path = $producto['url_foto'];
                    if (preg_match('/^https?:\\/\\//i', $path) || file_exists($path)) {
                      $foto = $path;
                    } else {
                      // Fallback a placeholder si el archivo local no existe
                      $color = '667eea';
                      if ($categoria_clase == 'bg-warning') { $color = 'f39c12'; }
                      elseif ($categoria_clase == 'bg-primary') { $color = '3498db'; }
                      elseif ($categoria_clase == 'bg-success') { $color = '27ae60'; }
                      $foto = 'https://via.placeholder.com/300x200/' . $color . '/ffffff?text=' . urlencode(substr($producto['nombre'], 0, 20));
                    }
                  } else {
                    // Sin url_foto: usar placeholder
                    $color = '667eea';
                    if ($categoria_clase == 'bg-warning') { $color = 'f39c12'; }
                    elseif ($categoria_clase == 'bg-primary') { $color = '3498db'; }
                    elseif ($categoria_clase == 'bg-success') { $color = '27ae60'; }
                    $foto = 'https://via.placeholder.com/300x200/' . $color . '/ffffff?text=' . urlencode(substr($producto['nombre'], 0, 20));
                  }
                ?>
                <img src="<?php echo htmlspecialchars($foto); ?>" class="card-img-top producto-imagen" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" style="height: 200px; object-fit: cover;" loading="lazy">
                <div class="card-body">
                  <h6 class="card-title"><?php echo $producto['nombre']; ?></h6>
                  <p class="card-text small"><?php echo substr($producto['descripcion'], 0, 50) . '...'; ?></p>
                  
                  <div class="mb-2">
                    <span class="badge <?php echo $categoria_clase; ?> badge-categoria">
                      <i class="<?php echo $categoria_icono; ?>"></i> <?php echo $producto['categoria_nombre']; ?>
                    </span>
                  </div>
                  
                  <div class="row text-center">
                    <div class="col-6">
                      <small class="text-muted">Precio</small><br>
                      <strong class="text-success">$<?php echo number_format($producto['valor_de_venta'], 2); ?></strong>
                    </div>
                    <div class="col-6">
                      <small class="text-muted">Stock</small><br>
                      <strong class="<?php echo $producto['cantidad'] > 0 ? 'text-primary' : 'text-danger'; ?>">
                        <?php echo $producto['cantidad']; ?>
                      </strong>
                    </div>
                  </div>
                </div>
                <div class="card-footer bg-transparent">
                  <div class="row text-center">
                    <div class="col-4">
                      <small class="text-muted">ID: <?php echo $producto['id_producto']; ?></small>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-sm btn-outline-primary mb-1"
                              onclick="verDetalles(this)"
                              data-id="<?php echo $producto['id_producto']; ?>"
                              data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                              data-descripcion="<?php echo htmlspecialchars($producto['descripcion']); ?>"
                              data-url="<?php echo htmlspecialchars($foto); ?>"
                              data-categoria="<?php echo htmlspecialchars($producto['categoria_nombre']); ?>"
                              data-edad="<?php echo htmlspecialchars($producto['edad_nombre']); ?>"
                              data-estilo="<?php echo htmlspecialchars($producto['estilo_nombre']); ?>"
                              data-talla="<?php echo htmlspecialchars($producto['talla_nombre']); ?>"
                              data-cantidad="<?php echo (int)$producto['cantidad']; ?>"
                              data-valorcompra="<?php echo number_format($producto['valor_de_compra'], 2, ',', '.'); ?>"
                              data-valorventa="<?php echo number_format($producto['valor_de_venta'], 2, ',', '.'); ?>">
                        <i class="fas fa-eye"></i> Ver
                      </button>
                      <a href="editar_producto.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-sm btn-outline-warning mb-1">
                        <i class="fas fa-edit"></i> Editar
                      </a>
                      <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(<?php echo $producto['id_producto']; ?>, '<?php echo addslashes($producto['nombre']); ?>')">
                        <i class="fas fa-trash"></i> Eliminar
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php
          }
        } else {
          echo '<div class="col-12 text-center">';
          echo '<div class="alert alert-info">';
          echo '<i class="fas fa-info-circle"></i> No hay productos registrados aún.';
          echo '</div>';
          echo '</div>';
        }
        
        mysqli_close($conexion);
        ?>
      </div>

      <!-- Botones de acción -->
      <div class="row mt-4">
        <div class="col-12 text-center">
          <a href="registroprod.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Agregar Nuevo Producto
          </a>
          <a href="sincronizar_existentes.php" class="btn btn-info">
            <i class="fas fa-sync-alt"></i> Sincronizar Existentes
          </a>
          <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-home"></i> Volver al Inicio
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para detalles del producto -->
  <div class="modal fade" id="modalDetalles" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detalles del Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modalDetallesBody">
          <!-- Contenido dinámico -->
        </div>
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

    // Función para aplicar filtros
    function aplicarFiltros() {
      const categoria = document.getElementById('filtroCategoria').value;
      const ordenar = document.getElementById('ordenarPor').value;
      const buscar = document.getElementById('buscarProducto').value.toLowerCase();
      
      const productos = document.querySelectorAll('.producto-item');
      
      productos.forEach(producto => {
        let mostrar = true;
        
        // Filtro por categoría
        if (categoria && producto.dataset.categoria !== categoria) {
          mostrar = false;
        }
        
        // Filtro por búsqueda
        if (buscar && !producto.dataset.nombre.includes(buscar)) {
          mostrar = false;
        }
        
        producto.style.display = mostrar ? 'block' : 'none';
      });
    }

    // Función para ver detalles del producto
    function verDetalles(buttonEl) {
      const d = buttonEl.dataset;
      const campos = [
        { label: 'ID', value: d.id },
        { label: 'Nombre', value: d.nombre },
        { label: 'Descripción', value: d.descripcion },
        { label: 'Categoría', value: d.categoria },
        { label: 'Edad', value: d.edad || 'N/A' },
        { label: 'Estilo', value: d.estilo || 'N/A' },
        { label: 'Talla', value: d.talla || 'N/A' },
        { label: 'Cantidad', value: d.cantidad },
        { label: 'Valor de compra', value: `$ ${d.valorcompra} COP` },
        { label: 'Valor de venta', value: `$ ${d.valorventa} COP` },
      ];

      const detallesHtml = `
        <div class="container-fluid">
          <div class="row g-3">
            <div class="col-md-5 text-center">
              <img src="${d.url}" alt="${d.nombre}" class="img-fluid rounded" style="max-height:260px; object-fit:cover;"/>
              <div class="mt-3">
                <span class="badge bg-primary me-1">${d.categoria || ''}</span>
                ${d.edad ? `<span class=\"badge bg-success me-1\">${d.edad}</span>` : ''}
                ${d.estilo ? `<span class=\"badge bg-info me-1\">${d.estilo}</span>` : ''}
                ${d.talla ? `<span class=\"badge bg-secondary\">${d.talla}</span>` : ''}
              </div>
            </div>
            <div class="col-md-7">
              <h5 class="mb-3">Información del producto</h5>
              <div class="list-group">
                ${campos.map(c => `
                  <div class='list-group-item d-flex justify-content-between align-items-center'>
                    <strong>${c.label}</strong>
                    <span>${c.value}</span>
                  </div>
                `).join('')}
              </div>
            </div>
          </div>
        </div>`;

      document.getElementById('modalDetallesBody').innerHTML = detallesHtml;
      const modal = new bootstrap.Modal(document.getElementById('modalDetalles'));
      modal.show();
    }

    // Función para confirmar eliminación
    function confirmarEliminar(idProducto, nombreProducto) {
      if (confirm(`¿Estás seguro de que quieres eliminar el producto "${nombreProducto}"?\n\nEsta acción no se puede deshacer.`)) {
        window.location.href = `eliminar_producto.php?id=${idProducto}`;
      }
    }

    // Event listeners para filtros
    document.getElementById('buscarProducto').addEventListener('keyup', aplicarFiltros);
    document.getElementById('filtroCategoria').addEventListener('change', aplicarFiltros);
    document.getElementById('ordenarPor').addEventListener('change', aplicarFiltros);
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
