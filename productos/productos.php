<?php
include '../proteger.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Producto registrado</title>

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
      max-width: 1200px;
      width: 100%;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f8f9fa;
      font-weight: bold;
    }

    tr:hover {
      background-color: #f5f5f5;
    }

    .editable-field {
      cursor: pointer;
      position: relative;
    }

    .editable-field:hover {
      background-color: #e8f4fd;
    }

    .editable-field input {
      width: 100%;
      border: 2px solid #007bff;
      padding: 5px;
      font-size: 14px;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .editing-row {
      background-color: #fff3cd !important;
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
  </style>
</head>
<body>

<?php include '../menu.php'; ?>

<div class="wrapper">
  <div class="container formulario-humo">
    <a href="../registroprod.php"><button class="btn btn-primary mb-3">Agregar Producto</button></a>
    
    <?php
    // Mostrar mensajes de éxito o error
    if (isset($_GET['mensaje'])) {
        if ($_GET['mensaje'] == 'eliminado' && isset($_GET['producto'])) {
            echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> El producto "' . htmlspecialchars($_GET['producto']) . '" ha sido eliminado exitosamente.</div>';
        }
    }
    if (isset($_GET['error'])) {
        switch ($_GET['error']) {
            case 'no_eliminado':
                echo '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Error al eliminar el producto.</div>';
                break;
            case 'no_encontrado':
                echo '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Producto no encontrado.</div>';
                break;
            case 'id_requerido':
                echo '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> ID de producto requerido.</div>';
                break;
        }
    }
    
    // Verificar si existe consultaProducto.php
    if (file_exists('consultaProducto.php')) {
        include 'consultaProducto.php';
        $productos = consultaProductos();
    } else {
        // Crear consulta directa si no existe el archivo
        include '../conexion/conexion.php';
        $conexion = conexion();
        $query = "SELECT id_productos as id, nombre as Nombre, descripcion as Descripcion, cantidad as Cantidad, valor_de_venta as Valor FROM productos";
        $result = mysqli_query($conexion, $query);
        $productos = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $productos[] = $row;
            }
        }
        mysqli_close($conexion);
    }
    if (count($productos) > 0) {
        echo "<h1>Lista de Productos</h1>";
        echo "<table class='table table-striped'>
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Valor</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>";
        foreach ($productos as $producto) {
            echo "<tr id='producto-" . htmlspecialchars($producto['id']) . "'>
                    <td class='editable-field' data-field='nombre' data-id='" . htmlspecialchars($producto['id']) . "'>" . htmlspecialchars($producto['Nombre']) . "</td>
                    <td class='editable-field' data-field='descripcion' data-id='" . htmlspecialchars($producto['id']) . "'>" . htmlspecialchars($producto['Descripcion']) . "</td>
                    <td class='editable-field' data-field='cantidad' data-id='" . htmlspecialchars($producto['id']) . "'>" . htmlspecialchars($producto['Cantidad']) . "</td>
                    <td class='editable-field' data-field='valor' data-id='" . htmlspecialchars($producto['id']) . "'>$" . htmlspecialchars($producto['Valor']) . "</td>
                    <td>
                        <button onclick='editarProducto(" . htmlspecialchars($producto['id']) . ")' class='btn btn-sm btn-warning me-1 edit-btn'>
                            <i class='fas fa-edit'></i> Editar
                        </button>
                        <button onclick='guardarProducto(" . htmlspecialchars($producto['id']) . ")' class='btn btn-sm btn-success me-1 save-btn' style='display:none;'>
                            <i class='fas fa-save'></i> Guardar
                        </button>
                        <button onclick='cancelarEdicion(" . htmlspecialchars($producto['id']) . ")' class='btn btn-sm btn-secondary me-1 cancel-btn' style='display:none;'>
                            <i class='fas fa-times'></i> Cancelar
                        </button>
                        <button onclick='confirmarEliminar(" . htmlspecialchars($producto['id']) . ", \"" . addslashes($producto['Nombre']) . "\")' class='btn btn-sm btn-danger delete-btn'>
                            <i class='fas fa-trash'></i> Eliminar
                        </button>
                    </td>
                  </tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No hay productos disponibles.</p>";
    }
    ?>

<script>
// Variables globales
let productoActualId = null;

// Inicialización cuando el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    // Configurar el manejador para el botón de guardar cambios
    document.getElementById('btnGuardarCambios').addEventListener('click', guardarCambiosProducto);
    
    // Configurar el evento para cuando se cierre el modal
    const modal = document.getElementById('editarProductoModal');
    modal.addEventListener('hidden.bs.modal', function() {
        // Limpiar el formulario cuando se cierre el modal
        document.getElementById('formEditarProducto').reset();
    });
});

// Función para abrir el modal de edición
function editarProducto(idProducto) {
    productoActualId = idProducto;
    
    // Obtener los datos del producto
    fetch(`./obtenerProducto.php?id=${idProducto}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar los datos del producto');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const producto = data.producto;
                
                // Llenar el formulario con los datos del producto
                document.getElementById('edit_id').value = producto.id_productos;
                document.getElementById('edit_nombre').value = producto.nombre || '';
                document.getElementById('edit_descripcion').value = producto.descripcion || '';
                document.getElementById('edit_cantidad').value = producto.cantidad || 0;
                document.getElementById('edit_valor').value = producto.valor_de_venta || 0;
                
                // Establecer la categoría si está disponible
                if (producto.id_categoriaproducto) {
                    document.getElementById('edit_categoria').value = producto.id_categoriaproducto;
                }
                
                // Mostrar el modal
                const modal = new bootstrap.Modal(document.getElementById('editarProductoModal'));
                modal.show();
            } else {
                mostrarMensaje('Error al cargar los datos del producto', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarMensaje('Error al cargar los datos del producto', 'danger');
        });
}

// Función para guardar los cambios del producto
function guardarCambiosProducto() {
    const form = document.getElementById('formEditarProducto');
    const formData = new FormData(form);
    
    // Validar el formulario
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }
    
    // Agregar el ID del producto actual
    formData.append('id', productoActualId);
    
    // Mostrar indicador de carga
    const btnGuardar = document.getElementById('btnGuardarCambios');
    const btnOriginalText = btnGuardar.innerHTML;
    btnGuardar.disabled = true;
    btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...';
    
    // Enviar los datos al servidor
    fetch('./actualizarProducto.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Cerrar el modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('editarProductoModal'));
            modal.hide();
            
            // Mostrar mensaje de éxito
            mostrarMensaje('Producto actualizado exitosamente', 'success');
            
            // Recargar la página para ver los cambios
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            mostrarMensaje('Error al actualizar el producto: ' + (data.message || 'Error desconocido'), 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarMensaje('Error al actualizar el producto', 'danger');
    })
    .finally(() => {
        // Restaurar el botón
        btnGuardar.disabled = false;
        btnGuardar.innerHTML = btnOriginalText;
    });
}

// Función para confirmar eliminación
function confirmarEliminar(idProducto, nombreProducto) {
    if (confirm(`¿Estás seguro de que quieres eliminar el producto "${nombreProducto}"?\n\nEsta acción no se puede deshacer.`)) {
        // Mostrar indicador de carga
        const btnEliminar = document.querySelector(`button[onclick*="${idProducto}"][onclick*="eliminar"]`);
        if (btnEliminar) {
            const originalHtml = btnEliminar.innerHTML;
            btnEliminar.disabled = true;
            btnEliminar.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Eliminando...';
            
            // Realizar la eliminación
            fetch(`./eliminarProducto.php?id=${idProducto}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarMensaje(`Producto "${nombreProducto}" eliminado exitosamente`, 'success');
                    // Eliminar la fila de la tabla
                    const fila = document.getElementById(`producto-${idProducto}`);
                    if (fila) {
                        fila.remove();
                    }
                } else {
                    mostrarMensaje('Error al eliminar el producto: ' + (data.message || 'Error desconocido'), 'danger');
                    btnEliminar.disabled = false;
                    btnEliminar.innerHTML = originalHtml;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarMensaje('Error al eliminar el producto', 'danger');
                btnEliminar.disabled = false;
                btnEliminar.innerHTML = originalHtml;
            });
        }
    }
}

// Función para mostrar mensajes
function mostrarMensaje(mensaje, tipo) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container.formulario-humo');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        if (alertDiv.parentNode) {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }
    }, 5000);
}
</script>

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
                <label for="edit_valor" class="form-label">Valor</label>
                <div class="input-group">
                  <span class="input-group-text">$</span>
                  <input type="number" class="form-control" id="edit_valor" name="valor_venta" step="0.01" min="0" required>
                </div>
              </div>
            </div>
          </div>
          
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
          
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarCambios">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
