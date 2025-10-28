<?php
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir archivos necesarios
require_once 'proteger.php';
require_once 'conexion/conexion.php';

// Obtener la conexión
$conexion = conexion();
if (!$conexion) {
  die("Error al conectar a la base de datos");
}

// Consulta para obtener los productos disponibles
$query = "SELECT p.*, cp.nombre as categoria_nombre 
          FROM productos p 
          LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
          WHERE p.cantidad > 0
          ORDER BY p.nombre ASC";
$result = mysqli_query($conexion, $query);

if (!$result) {
  die("Error en la consulta: " . mysqli_error($conexion));
}

$productos = [];
while ($row = mysqli_fetch_assoc($result)) {
  $productos[] = $row;
}

// Cerrar la conexión
mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Despacho de Productos</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">

  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }

    .wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }

    .formulario-humo {
      background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      border: 2px solid rgba(52, 152, 219, 0.3);
      backdrop-filter: blur(10px);
      max-width: 1400px;
      width: 100%;
    }

    /* Títulos principales */
    body h1 {
      color: #2c3e50;
      text-align: center;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
      font-size: 2.2rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Botones */
    .btn {
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .btn-success {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .btn-danger {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
    }

    .btn-warning {
      background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    /* Sección de despacho */
    .despacho-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      margin-top: 30px;
    }

    .productos-disponibles,
    .productos-despacho {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .section-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 3px solid #3498db;
    }

    .producto-item {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .producto-item:hover {
      transform: translateX(5px);
      border-color: #3498db;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .producto-info {
      flex-grow: 1;
    }

    .producto-nombre {
      font-weight: 700;
      color: #2c3e50;
      font-size: 1.1rem;
      margin-bottom: 5px;
    }

    .producto-detalles {
      font-size: 0.9rem;
      color: #7f8c8d;
    }

    .producto-cantidad {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: 600;
      margin-right: 10px;
    }

    .producto-actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .btn-add,
    .btn-remove {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 1.2rem;
    }

    .btn-add {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
    }

    .btn-add:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
    }

    .btn-remove {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
    }

    .btn-remove:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
    }

    .cantidad-input {
      width: 70px;
      text-align: center;
      border: 2px solid #3498db;
      border-radius: 10px;
      padding: 5px;
      font-weight: 600;
    }

    .despacho-item {
      background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 2px solid #27ae60;
    }

    .despacho-resumen {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      border-radius: 15px;
      padding: 25px;
      margin-top: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .resumen-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    .resumen-item:last-child {
      border-bottom: none;
      font-size: 1.3rem;
      font-weight: 700;
      padding-top: 15px;
      border-top: 2px solid rgba(255, 255, 255, 0.5);
    }

    .empty-message {
      text-align: center;
      padding: 40px;
      color: #95a5a6;
      font-style: italic;
    }

    .search-box {
      margin-bottom: 20px;
    }

    .search-box input {
      width: 100%;
      padding: 12px 20px;
      border: 2px solid #3498db;
      border-radius: 25px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .search-box input:focus {
      outline: none;
      box-shadow: 0 0 15px rgba(52, 152, 219, 0.3);
      border-color: #2980b9;
    }

    @media (max-width: 992px) {
      .despacho-container {
        grid-template-columns: 1fr;
      }
    }

    .formulario-humo::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      animation: shine 3s infinite;
    }

    @keyframes shine {
      0% {
        left: -100%;
      }

      100% {
        left: 100%;
      }
    }
  </style>
</head>

<body>

  <?php include 'menu.php'; ?>

  <!-- Contenido centrado -->
  <div class="wrapper">
    <div class="container formulario-humo">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0;"><i class="fas fa-truck"></i> Despacho de Productos</h1>
        <a href="historial_despachos.php" class="btn btn-primary">
          <i class="fas fa-history"></i> Ver Historial de Despachos
        </a>
      </div>

      <div class="despacho-container">
        <!-- Productos Disponibles -->
        <div class="productos-disponibles">
          <h2 class="section-title"><i class="fas fa-box"></i> Productos Disponibles</h2>

          <div class="search-box">
            <input type="text" id="searchProducto" placeholder="🔍 Buscar producto..." onkeyup="filtrarProductos()">
          </div>

          <div id="listaProductos">
            <?php if (empty($productos)): ?>
              <div class="empty-message">
                <i class="fas fa-inbox fa-3x"></i>
                <p>No hay productos disponibles</p>
              </div>
            <?php else: ?>
              <?php foreach ($productos as $producto): ?>
                <div class="producto-item" data-nombre="<?php echo strtolower($producto['nombre']); ?>">
                  <div class="producto-info">
                    <div class="producto-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                    <div class="producto-detalles">
                      <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría'); ?></span>
                      <span style="margin-left: 15px;"><i class="fas fa-dollar-sign"></i> $<?php echo number_format($producto['valor_de_venta'], 2); ?></span>
                    </div>
                  </div>
                  <div class="producto-actions">
                    <span class="producto-cantidad">Stock: <?php echo $producto['cantidad']; ?></span>
                    <button class="btn-add" onclick="agregarAlDespacho(<?php echo $producto['id_producto']; ?>, '<?php echo addslashes($producto['nombre']); ?>', <?php echo $producto['valor_de_venta']; ?>, <?php echo $producto['cantidad']; ?>)">
                      <i class="fas fa-plus"></i>
                    </button>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Productos para Despacho -->
        <div class="productos-despacho">
          <h2 class="section-title"><i class="fas fa-clipboard-list"></i> Lista de Despacho</h2>

          <div id="listaDespacho">
            <div class="empty-message">
              <i class="fas fa-truck-loading fa-3x"></i>
              <p>Agregue productos para preparar el despacho</p>
            </div>
          </div>

          <div class="despacho-resumen" id="resumenDespacho" style="display: none;">
            <h3><i class="fas fa-calculator"></i> Resumen del Despacho</h3>
            <div class="resumen-item">
              <span>Total de Productos:</span>
              <span id="totalProductos">0</span>
            </div>
            <div class="resumen-item">
              <span>Total de Unidades:</span>
              <span id="totalUnidades">0</span>
            </div>
            <div class="resumen-item">
              <span>Valor Total:</span>
              <span id="valorTotal">$0.00</span>
            </div>
          </div>

          <div class="mt-4" id="botonesDespacho" style="display: none;">
            <button class="btn btn-success w-100 mb-2" onclick="confirmarDespacho()">
              <i class="fas fa-check-circle"></i> Confirmar Despacho
            </button>
            <button class="btn btn-danger w-100" onclick="limpiarDespacho()">
              <i class="fas fa-trash"></i> Limpiar Lista
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Array para almacenar los productos del despacho
    let productosDespacho = [];

    // Función para filtrar productos
    function filtrarProductos() {
      const searchTerm = document.getElementById('searchProducto').value.toLowerCase();
      const productos = document.querySelectorAll('.producto-item');

      productos.forEach(producto => {
        const nombre = producto.getAttribute('data-nombre');
        if (nombre.includes(searchTerm)) {
          producto.style.display = 'flex';
        } else {
          producto.style.display = 'none';
        }
      });
    }

    // Función para agregar producto al despacho
    function agregarAlDespacho(id, nombre, precio, stockDisponible) {
      // Verificar si el producto ya está en el despacho
      const productoExistente = productosDespacho.find(p => p.id === id);

      if (productoExistente) {
        // Si ya existe, incrementar la cantidad
        if (productoExistente.cantidad < stockDisponible) {
          productoExistente.cantidad++;
          actualizarListaDespacho();
        } else {
          Swal.fire({
            icon: 'warning',
            title: 'Stock insuficiente',
            text: `No hay más unidades disponibles de ${nombre}`,
            timer: 2000,
            showConfirmButton: false
          });
        }
      } else {
        // Si no existe, agregarlo
        productosDespacho.push({
          id: id,
          nombre: nombre,
          precio: precio,
          cantidad: 1,
          stockDisponible: stockDisponible
        });
        actualizarListaDespacho();

        Swal.fire({
          icon: 'success',
          title: 'Producto agregado',
          text: `${nombre} agregado al despacho`,
          timer: 1500,
          showConfirmButton: false,
          toast: true,
          position: 'top-end'
        });
      }
    }

    // Función para actualizar la lista de despacho
    function actualizarListaDespacho() {
      const listaDespacho = document.getElementById('listaDespacho');
      const resumenDespacho = document.getElementById('resumenDespacho');
      const botonesDespacho = document.getElementById('botonesDespacho');

      if (productosDespacho.length === 0) {
        listaDespacho.innerHTML = `
          <div class="empty-message">
            <i class="fas fa-truck-loading fa-3x"></i>
            <p>Agregue productos para preparar el despacho</p>
          </div>
        `;
        resumenDespacho.style.display = 'none';
        botonesDespacho.style.display = 'none';
        return;
      }

      let html = '';
      let totalProductos = productosDespacho.length;
      let totalUnidades = 0;
      let valorTotal = 0;

      productosDespacho.forEach(producto => {
        totalUnidades += producto.cantidad;
        valorTotal += producto.precio * producto.cantidad;

        html += `
          <div class="despacho-item">
            <div class="producto-info">
              <div class="producto-nombre">${producto.nombre}</div>
              <div class="producto-detalles">
                <span><i class="fas fa-dollar-sign"></i> $${producto.precio.toFixed(2)} c/u</span>
              </div>
            </div>
            <div class="producto-actions">
              <button class="btn-remove" onclick="disminuirCantidad(${producto.id})">
                <i class="fas fa-minus"></i>
              </button>
              <input type="number" class="cantidad-input" value="${producto.cantidad}" 
                     min="1" max="${producto.stockDisponible}" 
                     onchange="cambiarCantidad(${producto.id}, this.value)">
              <button class="btn-add" onclick="aumentarCantidad(${producto.id})">
                <i class="fas fa-plus"></i>
              </button>
              <button class="btn-remove" onclick="eliminarDelDespacho(${producto.id})">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </div>
        `;
      });

      listaDespacho.innerHTML = html;

      // Actualizar resumen
      document.getElementById('totalProductos').textContent = totalProductos;
      document.getElementById('totalUnidades').textContent = totalUnidades;
      document.getElementById('valorTotal').textContent = '$' + valorTotal.toFixed(2);

      resumenDespacho.style.display = 'block';
      botonesDespacho.style.display = 'block';
    }

    // Función para aumentar cantidad
    function aumentarCantidad(id) {
      const producto = productosDespacho.find(p => p.id === id);
      if (producto && producto.cantidad < producto.stockDisponible) {
        producto.cantidad++;
        actualizarListaDespacho();
      } else {
        Swal.fire({
          icon: 'warning',
          title: 'Stock insuficiente',
          text: 'No hay más unidades disponibles',
          timer: 2000,
          showConfirmButton: false
        });
      }
    }

    // Función para disminuir cantidad
    function disminuirCantidad(id) {
      const producto = productosDespacho.find(p => p.id === id);
      if (producto) {
        if (producto.cantidad > 1) {
          producto.cantidad--;
          actualizarListaDespacho();
        } else {
          eliminarDelDespacho(id);
        }
      }
    }

    // Función para cambiar cantidad manualmente
    function cambiarCantidad(id, nuevaCantidad) {
      const producto = productosDespacho.find(p => p.id === id);
      if (producto) {
        nuevaCantidad = parseInt(nuevaCantidad);
        if (nuevaCantidad > 0 && nuevaCantidad <= producto.stockDisponible) {
          producto.cantidad = nuevaCantidad;
          actualizarListaDespacho();
        } else if (nuevaCantidad > producto.stockDisponible) {
          Swal.fire({
            icon: 'warning',
            title: 'Stock insuficiente',
            text: `Solo hay ${producto.stockDisponible} unidades disponibles`,
            timer: 2000,
            showConfirmButton: false
          });
          actualizarListaDespacho();
        } else {
          eliminarDelDespacho(id);
        }
      }
    }

    // Función para eliminar producto del despacho
    function eliminarDelDespacho(id) {
      Swal.fire({
        title: '¿Eliminar producto?',
        text: '¿Desea eliminar este producto del despacho?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#3498db',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          productosDespacho = productosDespacho.filter(p => p.id !== id);
          actualizarListaDespacho();
          Swal.fire({
            icon: 'success',
            title: 'Eliminado',
            text: 'Producto eliminado del despacho',
            timer: 1500,
            showConfirmButton: false
          });
        }
      });
    }

    // Función para limpiar todo el despacho
    function limpiarDespacho() {
      Swal.fire({
        title: '¿Limpiar lista?',
        text: '¿Desea eliminar todos los productos del despacho?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#3498db',
        confirmButtonText: 'Sí, limpiar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          productosDespacho = [];
          actualizarListaDespacho();
          Swal.fire({
            icon: 'success',
            title: 'Lista limpiada',
            text: 'Se eliminaron todos los productos',
            timer: 1500,
            showConfirmButton: false
          });
        }
      });
    }

    // Función para confirmar el despacho
    function confirmarDespacho() {
      if (productosDespacho.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Lista vacía',
          text: 'Agregue productos antes de confirmar el despacho',
          timer: 2000,
          showConfirmButton: false
        });
        return;
      }

      Swal.fire({
        title: 'Confirmar Despacho',
        html: `
          <div style="text-align: left;">
            <p><strong>Total de productos:</strong> ${productosDespacho.length}</p>
            <p><strong>Total de unidades:</strong> ${productosDespacho.reduce((sum, p) => sum + p.cantidad, 0)}</p>
            <p><strong>Valor total:</strong> $${productosDespacho.reduce((sum, p) => sum + (p.precio * p.cantidad), 0).toFixed(2)}</p>
            <hr>
            <label for="direccion-despacho" style="display: block; margin-bottom: 10px;">
              <strong>Dirección de entrega:</strong>
            </label>
            <input type="text" id="direccion-despacho" class="swal2-input" placeholder="Ingrese la dirección" style="width: 90%;">
            <label for="observaciones-despacho" style="display: block; margin-top: 15px; margin-bottom: 10px;">
              <strong>Observaciones:</strong>
            </label>
            <textarea id="observaciones-despacho" class="swal2-textarea" placeholder="Observaciones adicionales" style="width: 90%;"></textarea>
          </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#27ae60',
        cancelButtonColor: '#e74c3c',
        confirmButtonText: '<i class="fas fa-check"></i> Confirmar',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
          const direccion = document.getElementById('direccion-despacho').value;
          const observaciones = document.getElementById('observaciones-despacho').value;

          if (!direccion) {
            Swal.showValidationMessage('Por favor ingrese la dirección de entrega');
            return false;
          }

          return {
            direccion: direccion,
            observaciones: observaciones
          };
        }
      }).then(async (result) => {
        if (result.isConfirmed) {
          // Mostrar loading
          Swal.fire({
            title: 'Procesando...',
            html: 'Guardando el despacho',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          try {
            // Enviar datos al servidor
            const response = await fetch('procesar_despacho.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({
                productos: productosDespacho,
                direccion: result.value.direccion,
                observaciones: result.value.observaciones
              })
            });

            const data = await response.json();

            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '¡Despacho Confirmado!',
                html: `
                  <p>El despacho ha sido registrado exitosamente.</p>
                  <p><strong>N° Despacho:</strong> ${data.id_despacho}</p>
                  <p><strong>Dirección:</strong> ${result.value.direccion}</p>
                  ${result.value.observaciones ? `<p><strong>Observaciones:</strong> ${result.value.observaciones}</p>` : ''}
                  <p><strong>Total:</strong> $${data.data.valor_total.toFixed(2)}</p>
                `,
                confirmButtonText: 'Aceptar'
              }).then(() => {
                // Limpiar la lista después de confirmar
                productosDespacho = [];
                actualizarListaDespacho();
                // Recargar la página para actualizar el stock
                window.location.reload();
              });
            } else {
              throw new Error(data.message || 'Error al procesar el despacho');
            }
          } catch (error) {
            console.error('Error:', error);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: error.message || 'No se pudo procesar el despacho. Por favor, intente nuevamente.',
              confirmButtonText: 'Aceptar'
            });
          }
        }
      });
    }
  </script>
</body>

</html>
