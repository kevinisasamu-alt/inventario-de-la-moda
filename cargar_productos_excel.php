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
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Carga Masiva de Productos</title>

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
      max-width: 900px;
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

    .upload-area {
      border: 3px dashed #3498db;
      border-radius: 15px;
      padding: 40px;
      text-align: center;
      background: rgba(52, 152, 219, 0.05);
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .upload-area:hover {
      border-color: #2980b9;
      background: rgba(52, 152, 219, 0.1);
    }

    .upload-area.dragover {
      border-color: #27ae60;
      background: rgba(39, 174, 96, 0.1);
    }

    .info-box {
      background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
      border-left: 4px solid #27ae60;
      padding: 20px;
      border-radius: 10px;
      margin: 20px 0;
    }

    .warning-box {
      background: linear-gradient(135deg, #fff3cd, #ffeaa7);
      border-left: 4px solid #f39c12;
      padding: 20px;
      border-radius: 10px;
      margin: 20px 0;
    }

    .template-btn {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      padding: 15px 30px;
      border-radius: 25px;
      text-decoration: none;
      display: inline-block;
      margin: 10px;
      transition: all 0.3s ease;
      font-weight: 600;
    }

    .template-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
      color: white;
    }

    .instructions {
      background: white;
      padding: 20px;
      border-radius: 10px;
      margin: 20px 0;
    }

    .instructions ol {
      padding-left: 20px;
    }

    .instructions li {
      margin: 10px 0;
      line-height: 1.6;
    }
  </style>
</head>

<body>

  <?php include 'menu.php'; ?>

  <div class="wrapper">
    <div class="container formulario-humo">
      <h1><i class="fas fa-file-excel"></i> Carga Masiva de Productos</h1>

      <div class="info-box">
        <h5><i class="fas fa-info-circle"></i> Información</h5>
        <p>Esta herramienta te permite cargar múltiples productos a la vez desde un archivo Excel (.xlsx o .xls) o CSV.</p>
      </div>

      <!-- Botones de descarga de plantillas -->
      <div class="text-center mb-4">
        <h5>Descarga la plantilla:</h5>
        <a href="descargar_plantilla_excel.php" class="template-btn">
          <i class="fas fa-download"></i> Descargar Plantilla Excel
        </a>
        <a href="descargar_plantilla_csv.php" class="template-btn">
          <i class="fas fa-download"></i> Descargar Plantilla CSV
        </a>
      </div>

      <!-- Instrucciones -->
      <div class="instructions">
        <h5><i class="fas fa-list-ol"></i> Instrucciones:</h5>
        <ol>
          <li><strong>Descarga la plantilla</strong> Excel o CSV haciendo clic en los botones de arriba</li>
          <li><strong>Completa los datos</strong> de los productos en la plantilla:
            <ul>
              <li><code>nombre</code>: Nombre del producto (obligatorio)</li>
              <li><code>url_foto</code>: URL de la imagen del producto</li>
              <li><code>descripcion</code>: Descripción del producto</li>
              <li><code>cantidad</code>: Stock disponible (número)</li>
              <li><code>valor_de_compra</code>: Precio de compra (número)</li>
              <li><code>valor_de_venta</code>: Precio de venta (número)</li>
              <li><code>id_categoriaproducto</code>: ID de la categoría (número)</li>
              <li><code>id_categoriaedad</code>: ID de categoría por edad (número, opcional)</li>
              <li><code>id_estilo</code>: ID del estilo (número, opcional)</li>
              <li><code>id_tallas</code>: ID de la talla (número, opcional)</li>
            </ul>
          </li>
          <li><strong>Guarda el archivo</strong> en formato Excel (.xlsx) o CSV</li>
          <li><strong>Sube el archivo</strong> usando el formulario de abajo</li>
          <li><strong>Revisa los resultados</strong> de la importación</li>
        </ol>
      </div>

      <div class="warning-box">
        <h5><i class="fas fa-exclamation-triangle"></i> Importante:</h5>
        <ul>
          <li>No modifiques los encabezados de las columnas</li>
          <li>Los campos <strong>nombre, cantidad, valor_de_compra y valor_de_venta</strong> son obligatorios</li>
          <li>Los IDs de categorías deben existir en la base de datos</li>
          <li>El archivo no debe exceder 5MB</li>
        </ul>
      </div>

      <!-- Formulario de carga -->
      <form action="procesar_carga_excel.php" method="post" enctype="multipart/form-data" id="uploadForm">
        <div class="upload-area" id="uploadArea">
          <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-3"></i>
          <h4>Arrastra tu archivo aquí o haz clic para seleccionar</h4>
          <p class="text-muted">Formatos aceptados: .xlsx, .xls, .csv (máximo 5MB)</p>
          <input type="file" name="archivo_excel" id="archivo_excel" accept=".xlsx,.xls,.csv" required style="display: none;">
          <div id="fileName" class="mt-3"></div>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-success btn-lg">
            <i class="fas fa-upload"></i> Cargar Productos
          </button>
          <a href="productos.php" class="btn btn-secondary btn-lg">
            <i class="fas fa-arrow-left"></i> Volver
          </a>
        </div>
      </form>

      <?php if (isset($_GET['status'])): ?>
        <div class="mt-4">
          <?php if ($_GET['status'] === 'success'): ?>
            <div class="alert alert-success">
              <h5><i class="fas fa-check-circle"></i> ¡Importación Exitosa!</h5>
              <?php if (isset($_GET['insertados'])): ?>
                <p>Productos insertados: <strong><?php echo htmlspecialchars($_GET['insertados']); ?></strong></p>
              <?php endif; ?>
              <?php if (isset($_GET['actualizados'])): ?>
                <p>Productos actualizados: <strong><?php echo htmlspecialchars($_GET['actualizados']); ?></strong></p>
              <?php endif; ?>
              <?php if (isset($_GET['errores'])): ?>
                <p>Errores: <strong><?php echo htmlspecialchars($_GET['errores']); ?></strong></p>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-danger">
              <h5><i class="fas fa-times-circle"></i> Error en la Importación</h5>
              <?php if (isset($_GET['mensaje'])): ?>
                <p><?php echo htmlspecialchars($_GET['mensaje']); ?></p>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Manejo de drag & drop
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('archivo_excel');
    const fileName = document.getElementById('fileName');

    uploadArea.addEventListener('click', () => fileInput.click());

    uploadArea.addEventListener('dragover', (e) => {
      e.preventDefault();
      uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
      uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      uploadArea.classList.remove('dragover');
      
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        fileInput.files = files;
        updateFileName(files[0]);
      }
    });

    fileInput.addEventListener('change', (e) => {
      if (e.target.files.length > 0) {
        updateFileName(e.target.files[0]);
      }
    });

    function updateFileName(file) {
      const fileSize = (file.size / 1024 / 1024).toFixed(2);
      fileName.innerHTML = `
        <div class="alert alert-info">
          <i class="fas fa-file-excel"></i> 
          <strong>${file.name}</strong> (${fileSize} MB)
        </div>
      `;
    }

    // Validación del formulario
    document.getElementById('uploadForm').addEventListener('submit', function(e) {
      const file = fileInput.files[0];
      if (!file) {
        e.preventDefault();
        alert('Por favor selecciona un archivo');
        return false;
      }

      const maxSize = 5 * 1024 * 1024; // 5MB
      if (file.size > maxSize) {
        e.preventDefault();
        alert('El archivo excede el tamaño máximo permitido (5MB)');
        return false;
      }

      const validExtensions = ['.xlsx', '.xls', '.csv'];
      const fileExtension = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
      if (!validExtensions.includes(fileExtension)) {
        e.preventDefault();
        alert('Formato de archivo no válido. Solo se aceptan archivos .xlsx, .xls o .csv');
        return false;
      }
    });
  </script>
</body>

</html>
