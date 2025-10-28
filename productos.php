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

// Consulta para obtener los productos
$query = "SELECT p.*, cp.nombre as categoria_nombre 
          FROM productos p 
          LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
          ORDER BY p.id_producto DESC";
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
  <title>Inventario de la Moda</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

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
      max-width: 1200px;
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
    button,
    .btn {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 20px;
    }

    button:hover,
    .btn:hover {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(39, 174, 96, 0.6);
      color: white;
    }

    /* Tablas */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    th {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      padding: 15px;
      text-align: left;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 0.9rem;
    }

    td {
      padding: 12px 15px;
      border-bottom: 1px solid rgba(52, 152, 219, 0.1);
      color: #2c3e50;
      font-weight: 500;
    }

    tr:hover {
      background: rgba(52, 152, 219, 0.05);
    }

    /* Enlaces de acciones */
    td a {
      color: #3498db;
      text-decoration: none;
      font-weight: 600;
      margin-right: 10px;
      padding: 5px 10px;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    td a:hover {
      background: #3498db;
      color: white;
      transform: translateY(-1px);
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
      box-shadow: 5px 0 25px rgba(0, 0, 0, 0.3);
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

    /* Responsive */
    @media (max-width: 768px) {
      .wrapper {
        padding: 10px;
      }

      .formulario-humo {
        padding: 25px;
        margin: 10px;
      }

      body h1 {
        font-size: 1.8rem;
      }

      .menu-btn {
        top: 10px;
        left: 10px;
        padding: 10px 15px;
        font-size: 16px;
      }

      table {
        font-size: 0.9rem;
      }

      th,
      td {
        padding: 10px 8px;
      }
    }

    /* Efectos adicionales */
    .formulario-humo::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      animation: shine 3s infinite;
      pointer-events: none;
    }

    @keyframes shine {
      0% {
        left: -100%;
      }

      100% {
        left: 100%;
      }
    }

    /* Mensaje cuando no hay productos */
    p {
      color: #34495e;
      font-size: 1.1rem;
      text-align: center;
      font-weight: 500;
      margin: 30px 0;
    }

    /* Asegurar que el modal y el backdrop queden por encima y reciban clics */
    .modal-backdrop.show { z-index: 9998 !important; }
    .modal { z-index: 9999 !important; pointer-events: auto; }
    .modal-dialog, .modal-content, .modal * { pointer-events: auto; }
  </style>
</head>

<body>

  <?php include 'menu.php'; ?>

  <!-- Contenido centrado -->
  <div class="wrapper">
    <div class="container formulario-humo">
      <h1>Inventario de Almacén</h1>

      <a href="registroprod.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Agregar Producto
      </a>

      <?php
      // Mostrar mensajes de éxito o error
      if (isset($_GET['mensaje'])) {
        switch ($_GET['mensaje']) {
          case 'actualizado':
            echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Producto actualizado correctamente.</div>';
            break;
          case 'eliminado':
            $producto = isset($_GET['producto']) ? htmlspecialchars($_GET['producto']) : '';
            echo '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Producto eliminado: ' . $producto . '</div>';
            break;
        }
      }

      ?>

      <?php if (count($productos) > 0): ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover" id="tablaProductos">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Valor Compra</th>
                <th>Valor Venta</th>
                <th>Categoría</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($productos as $producto): ?>
                <tr id="producto-<?php echo $producto['id_producto']; ?>">
                  <td><?php echo htmlspecialchars($producto['id_producto']); ?></td>
                  <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                  <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                  <td>$<?php echo number_format($producto['valor_de_compra'], 2); ?></td>
                  <td>$<?php echo number_format($producto['valor_de_venta'], 2); ?></td>
                  <td><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarProductoModal" data-id="<?php echo $producto['id_producto']; ?>" onclick="document.getElementById('edit_id').value=<?php echo $producto['id_producto']; ?>;">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(<?php echo $producto['id_producto']; ?>, '<?php echo addslashes($producto['nombre']); ?>')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class='alert alert-info'><i class='fas fa-info-circle'></i> No hay productos disponibles en el inventario.</div>
      <?php endif; ?>

      <!-- Modal de Edición -->
      <div class="modal fade" id="editarProductoModal" tabindex="-1" aria-labelledby="editarProductoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title" id="editarProductoModalLabel">Editar Producto</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <form id="formEditarProducto">
                <input type="hidden" id="edit_id" name="id">

                <div class="mb-3">
                  <label for="edit_nombre" class="form-label">Nombre</label>
                  <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                </div>

                <div class="mb-3">
                  <label for="edit_descripcion" class="form-label">Descripción</label>
                  <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="2" required></textarea>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="edit_cantidad" class="form-label">Cantidad</label>
                      <input type="number" class="form-control" id="edit_cantidad" name="cantidad" min="0" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="edit_valor_compra" class="form-label">Valor Compra</label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="edit_valor_compra" name="valor_de_compra" step="0.01" min="0" required>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="edit_valor_venta" class="form-label">Valor Venta</label>
                      <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="edit_valor_venta" name="valor_de_venta" step="0.01" min="0" required>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="edit_categoria" class="form-label">Categoría</label>
                      <select class="form-select" id="edit_categoria" name="id_categoriaproducto" required>
                        <?php
                        $conexion = conexion();
                        $categorias = mysqli_query($conexion, "SELECT * FROM categoriaproducto ORDER BY nombre");
                        while ($categoria = mysqli_fetch_assoc($categorias)) {
                          echo "<option value='{$categoria['id_categoriaproducto']}'>{$categoria['nombre']}</option>";
                        }
                        mysqli_close($conexion);
                        ?>
                      </select>
                    </div>
                  </div>
                </div>

              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="button" class="btn btn-primary" id="btnGuardarCambios">Guardar Cambios</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


 <!-- jQuery -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
  <!-- DataTables Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.min.css">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables -->
  <script src="https://cdn.datatables.net/2.0.7/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.min.js"></script>

  <script>
    // Variable global para almacenar el ID del producto que se está editando
    let productoActualId = null;
    
    // Al abrir el modal: moverlo al body para evitar stacking/contextos que bloqueen inputs,
    // cargar los datos del producto y enfocar el primer input
    document.addEventListener('show.bs.modal', function (event) {
      const modal = event.target;
      if (modal && modal.id === 'editarProductoModal') {
        // Reubicar dentro de <body> si no lo está ya
        if (modal.parentElement !== document.body) {
          document.body.appendChild(modal);
        }

        // ID desde el botón que abrió el modal (más confiable)
        const trigger = event.relatedTarget;
        const triggerId = trigger ? trigger.getAttribute('data-id') : null;
        if (triggerId) {
          const hidden = document.getElementById('edit_id');
          if (hidden) hidden.value = triggerId;
          productoActualId = parseInt(triggerId, 10);
        }
        console.log('[MODAL] show -> id:', triggerId || document.getElementById('edit_id')?.value);

        // Referencias al formulario y campos
        const form = document.getElementById('formEditarProducto');
        if (form) {
          const fields = form.querySelectorAll('input, textarea, select');
          // Deshabilitar mientras carga
          fields.forEach(el => {
            el.disabled = true;
            el.readOnly = false;
            el.style.pointerEvents = 'auto';
          });

          // Obtener ID y cargar datos
          const id = (triggerId || document.getElementById('edit_id')?.value || '').trim();
          if (id) {
            const url = `./productos/obtenerProducto.php?id=${encodeURIComponent(id)}`;
            console.log('[MODAL] Fetch:', url);
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
              .then(resp => {
                if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
                return resp.json();
              })
              .then(data => {
                console.log('[MODAL] Datos recibidos:', data);
                if (data && data.success && data.producto) {
                  const p = data.producto;
                  document.getElementById('edit_nombre').value = p.nombre || '';
                  document.getElementById('edit_descripcion').value = p.descripcion || '';
                  document.getElementById('edit_cantidad').value = (p.cantidad ?? 0);
                  document.getElementById('edit_valor_compra').value = (p.valor_de_compra ?? 0);
                  document.getElementById('edit_valor_venta').value = (p.valor_de_venta ?? 0);
                  if (p.id_categoriaproducto) {
                    document.getElementById('edit_categoria').value = p.id_categoriaproducto;
                  }
                } else {
                  const msg = (data && data.message) ? data.message : 'No se pudo cargar el producto.';
                  Swal.fire({ icon: 'warning', title: 'Aviso', text: msg });
                }
              })
              .catch(err => {
                console.error('[MODAL] Error cargando producto:', err);
                Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cargar el producto: ' + err.message });
              })
              .finally(() => {
                // Habilitar campos al finalizar
                fields.forEach(el => { el.disabled = false; });
                // Enfocar primer campo
                const input = document.getElementById('edit_nombre');
                if (input) setTimeout(() => input.focus(), 30);
              });
          } else {
            // Si no hay ID, solo habilitar y enfocar
            fields.forEach(el => { el.disabled = false; });
            const input = document.getElementById('edit_nombre');
            if (input) setTimeout(() => input.focus(), 30);
          }
        }
      }
    });

    // Limpiar formulario al cerrar
    document.addEventListener('hidden.bs.modal', function (event) {
      if (event.target && event.target.id === 'editarProductoModal') {
        const form = document.getElementById('formEditarProducto');
        if (form) form.reset();
      }
    });

    // Guardar cambios: ejecutar UPDATE con los valores del formulario
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('#btnGuardarCambios');
      if (!btn) return;

      const form = document.getElementById('formEditarProducto');
      if (!form) return;

      // Validación HTML5
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        Swal.fire({ icon: 'warning', title: 'Campos incompletos', text: 'Por favor complete los campos requeridos.' });
        return;
      }

      const fd = new FormData(form);
      // Asegurar que el id vaya correcto
      const id = document.getElementById('edit_id')?.value;
      if (id) fd.set('id', id);

      Swal.fire({
        title: 'Guardando...',
        html: 'Actualizando información del producto',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
      });

      fetch('productos/actualizarProducto.php', {
        method: 'POST',
        body: fd
      })
      .then(resp => resp.json())
      .then(data => {
        if (data && data.success) {
          Swal.fire({ icon: 'success', title: 'Actualizado', timer: 1200, showConfirmButton: false });
          // Cerrar modal
          const modalEl = document.getElementById('editarProductoModal');
          const instance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
          instance.hide();
          // Opcional: refrescar la página o la fila
          setTimeout(() => { window.location.reload(); }, 1300);
        } else {
          const msg = (data && data.message) ? data.message : 'No se pudo actualizar el producto.';
          Swal.fire({ icon: 'error', title: 'Error', text: msg });
        }
      })
      .catch(err => {
        console.error('[UPDATE] Error:', err);
        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo actualizar: ' + err.message });
      });
    });

    // Confirmar y eliminar producto
    function confirmarEliminar(idProducto, nombreProducto) {
      Swal.fire({
        title: '¿Eliminar producto?',
        html: `¿Desea eliminar <strong>${nombreProducto}</strong>? Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        showLoaderOnConfirm: true,
        preConfirm: async () => {
          try {
            const url = `./productos/eliminarProducto.php?id=${encodeURIComponent(idProducto)}`;
            console.log('Eliminando producto:', idProducto, 'URL:', url);
            
            const response = await fetch(url, {
              method: 'GET',
              credentials: 'include',
              headers: { 
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
              }
            });
            
            console.log('Respuesta recibida:', response.status, response.statusText);
            
            // Verificar si la respuesta es JSON
            const contentType = response.headers.get('content-type');
            console.log('Content-Type:', contentType);
            
            let data;
            
            if (contentType && contentType.includes('application/json')) {
              data = await response.json();
              console.log('Datos JSON:', data);
            } else {
              // Si la respuesta no es JSON, obtener el texto para mostrar el error
              const text = await response.text();
              console.error('Respuesta no JSON:', text);
              throw new Error('La respuesta del servidor no es un JSON válido. Revise la consola para más detalles.');
            }
            
            if (!response.ok || !data.success) {
              throw new Error(data.message || data.error || `Error HTTP ${response.status}`);
            }
            
            return data;
          } catch (error) {
            console.error('Error al eliminar el producto:', error);
            let errorMessage = 'Error al eliminar el producto';
            
            if (error.message.includes('JSON')) {
              errorMessage = 'Error en el formato de la respuesta del servidor. Revise la consola del navegador para más detalles.';
            } else {
              errorMessage = error.message || errorMessage;
            }
            
            Swal.showValidationMessage(errorMessage);
            throw error;
          }
        },
        allowOutsideClick: () => !Swal.isLoading()
      }).then((result) => {
        if (result.isConfirmed && result.value && result.value.success) {
          console.log('Producto eliminado exitosamente:', result.value);
          const fila = document.getElementById(`producto-${idProducto}`);
          if (fila) {
            fila.style.transition = 'opacity .3s ease';
            fila.style.opacity = '0';
            setTimeout(() => fila.remove(), 300);
          }
          Swal.fire({ 
            icon: 'success', 
            title: '¡Eliminado!', 
            text: 'El producto ha sido eliminado correctamente.',
            timer: 1400, 
            showConfirmButton: false 
          }).then(() => {
            // Recargar la página para actualizar la lista
            window.location.reload();
          });
        }
      }).catch(error => {
        console.error('Error en el proceso de eliminación:', error);
        if (error && !error.message.includes('dismiss')) {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Ocurrió un error al intentar eliminar el producto. Por favor, intente nuevamente.'
          });
        }
      });
    }
  </script>
</body>

</html>