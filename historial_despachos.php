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

// Consulta para obtener los despachos
$query = "SELECT * FROM despachos ORDER BY fecha_despacho DESC";
$result = mysqli_query($conexion, $query);

if (!$result) {
  die("Error en la consulta: " . mysqli_error($conexion));
}

$despachos = [];
while ($row = mysqli_fetch_assoc($result)) {
  $despachos[] = $row;
}

// Cerrar la conexión
mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Historial de Despachos</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.min.css">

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

    .btn-info {
      background: linear-gradient(135deg, #3498db, #2980b9);
    }

    .btn-warning {
      background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    .btn-danger {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
    }

    .table-container {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
    }

    table.dataTable {
      border-collapse: collapse !important;
    }

    table.dataTable thead th {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      font-weight: 600;
      padding: 15px;
      border: none;
    }

    table.dataTable tbody tr {
      transition: all 0.3s ease;
    }

    table.dataTable tbody tr:hover {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
      transform: scale(1.01);
    }

    table.dataTable tbody td {
      padding: 12px;
      vertical-align: middle;
    }

    .badge {
      padding: 8px 15px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.85rem;
    }

    .badge-pendiente {
      background: linear-gradient(135deg, #f39c12, #e67e22);
      color: white;
    }

    .badge-entregado {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
    }

    .badge-cancelado {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
    }

    .btn-action {
      padding: 8px 15px;
      font-size: 0.9rem;
      margin: 2px;
    }

    .header-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    @media (max-width: 768px) {
      .header-actions {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>

<body>

  <?php include 'menu.php'; ?>

  <div class="wrapper">
    <div class="container formulario-humo">
      <div class="header-actions">
        <h1 style="margin: 0;"><i class="fas fa-history"></i> Historial de Despachos</h1>
        <a href="despachos.php" class="btn btn-primary">
          <i class="fas fa-arrow-left"></i> Volver a Despachos
        </a>
      </div>

      <div class="table-container">
        <table id="tablaDespachos" class="table table-striped table-hover" style="width:100%">
          <thead>
            <tr>
              <th>N° Despacho</th>
              <th>Fecha</th>
              <th>Dirección</th>
              <th>Total Productos</th>
              <th>Total Unidades</th>
              <th>Valor Total</th>
              <th>Estado</th>
              <th>Usuario</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($despachos as $despacho): ?>
              <tr>
                <td><strong>#<?php echo $despacho['id_despacho']; ?></strong></td>
                <td><?php echo date('d/m/Y H:i', strtotime($despacho['fecha_despacho'])); ?></td>
                <td><?php echo htmlspecialchars($despacho['direccion_entrega']); ?></td>
                <td><span class="badge bg-primary"><?php echo $despacho['total_productos']; ?></span></td>
                <td><span class="badge bg-info"><?php echo $despacho['total_unidades']; ?></span></td>
                <td><strong>$<?php echo number_format($despacho['valor_total'], 2); ?></strong></td>
                <td>
                  <?php
                  $estado = $despacho['estado'];
                  $badgeClass = 'badge-pendiente';
                  if ($estado === 'Entregado') {
                    $badgeClass = 'badge-entregado';
                  } elseif ($estado === 'Cancelado') {
                    $badgeClass = 'badge-cancelado';
                  }
                  ?>
                  <span class="badge <?php echo $badgeClass; ?>"><?php echo $estado; ?></span>
                </td>
                <td><?php echo htmlspecialchars($despacho['usuario']); ?></td>
                <td>
                  <button class="btn btn-info btn-action" onclick="verDetalle(<?php echo $despacho['id_despacho']; ?>)">
                    <i class="fas fa-eye"></i> Ver
                  </button>
                  <button class="btn btn-warning btn-action" onclick="cambiarEstado(<?php echo $despacho['id_despacho']; ?>, '<?php echo $estado; ?>')">
                    <i class="fas fa-edit"></i> Estado
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables -->
  <script src="https://cdn.datatables.net/2.0.7/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Inicializar DataTable
    $(document).ready(function() {
      $('#tablaDespachos').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
        },
        order: [[0, 'desc']],
        pageLength: 25,
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
          'copy', 'csv', 'excel', 'pdf', 'print'
        ]
      });
    });

    // Función para ver detalle del despacho
    async function verDetalle(idDespacho) {
      try {
        const response = await fetch(`obtener_detalle_despacho.php?id=${idDespacho}`);
        const data = await response.json();

        if (data.success) {
          let detalleHTML = `
            <div style="text-align: left;">
              <h4>Información del Despacho #${data.despacho.id_despacho}</h4>
              <hr>
              <p><strong>Fecha:</strong> ${new Date(data.despacho.fecha_despacho).toLocaleString('es-ES')}</p>
              <p><strong>Dirección:</strong> ${data.despacho.direccion_entrega}</p>
              ${data.despacho.observaciones ? `<p><strong>Observaciones:</strong> ${data.despacho.observaciones}</p>` : ''}
              <p><strong>Usuario:</strong> ${data.despacho.usuario}</p>
              <p><strong>Estado:</strong> <span class="badge badge-${data.despacho.estado.toLowerCase()}">${data.despacho.estado}</span></p>
              <hr>
              <h5>Productos Despachados:</h5>
              <table class="table table-sm table-bordered">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unit.</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
          `;

          data.productos.forEach(producto => {
            detalleHTML += `
              <tr>
                <td>${producto.nombre_producto}</td>
                <td>${producto.cantidad}</td>
                <td>$${parseFloat(producto.precio_unitario).toFixed(2)}</td>
                <td>$${parseFloat(producto.subtotal).toFixed(2)}</td>
              </tr>
            `;
          });

          detalleHTML += `
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th>$${parseFloat(data.despacho.valor_total).toFixed(2)}</th>
                  </tr>
                </tfoot>
              </table>
            </div>
          `;

          Swal.fire({
            title: 'Detalle del Despacho',
            html: detalleHTML,
            width: '800px',
            confirmButtonText: 'Cerrar',
            customClass: {
              popup: 'swal-wide'
            }
          });
        } else {
          throw new Error(data.message || 'Error al obtener el detalle');
        }
      } catch (error) {
        console.error('Error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'No se pudo obtener el detalle del despacho'
        });
      }
    }

    // Función para cambiar estado del despacho
    function cambiarEstado(idDespacho, estadoActual) {
      Swal.fire({
        title: 'Cambiar Estado',
        html: `
          <p>Estado actual: <strong>${estadoActual}</strong></p>
          <select id="nuevoEstado" class="swal2-select">
            <option value="Pendiente" ${estadoActual === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
            <option value="En Camino" ${estadoActual === 'En Camino' ? 'selected' : ''}>En Camino</option>
            <option value="Entregado" ${estadoActual === 'Entregado' ? 'selected' : ''}>Entregado</option>
            <option value="Cancelado" ${estadoActual === 'Cancelado' ? 'selected' : ''}>Cancelado</option>
          </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Actualizar',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
          const nuevoEstado = document.getElementById('nuevoEstado').value;
          if (nuevoEstado === estadoActual) {
            Swal.showValidationMessage('Debe seleccionar un estado diferente');
            return false;
          }
          return nuevoEstado;
        }
      }).then(async (result) => {
        if (result.isConfirmed) {
          try {
            const response = await fetch('actualizar_estado_despacho.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({
                id_despacho: idDespacho,
                estado: result.value
              })
            });

            const data = await response.json();

            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: 'Estado Actualizado',
                text: `El estado ha sido cambiado a: ${result.value}`,
                timer: 2000,
                showConfirmButton: false
              }).then(() => {
                window.location.reload();
              });
            } else {
              throw new Error(data.message || 'Error al actualizar el estado');
            }
          } catch (error) {
            console.error('Error:', error);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'No se pudo actualizar el estado'
            });
          }
        }
      });
    }
  </script>

  <style>
    .swal-wide {
      max-width: 900px !important;
    }
  </style>
</body>

</html>
