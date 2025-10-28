<?php
include 'proteger.php';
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

    /* Envuelve solo el contenido que quieres centrar */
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
      max-width: 1000px;
      width: 100%;
    }

    /* Títulos principales */
    body h1 {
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

    /* Subtítulos de secciones */
    form h5 {
      color: #34495e;
      font-weight: 600;
      margin-bottom: 20px;
      padding: 12px 20px;
      background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(41, 128, 185, 0.1));
      border-left: 4px solid #3498db;
      border-radius: 8px;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 1rem;
    }

    /* Labels */
    label {
      color: #2c3e50;
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 8px;
      display: block;
    }

    /* Inputs y selects */
    input.form-control,
    select.form-select,
    textarea.form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid #e1e8ed;
      border-radius: 8px;
      padding: 12px 15px;
      font-size: 14px;
      font-weight: 500;
      color: #2c3e50;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    input.form-control:focus,
    select.form-select:focus,
    textarea.form-control:focus {
      outline: none;
      border-color: #3498db;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
      transform: translateY(-1px);
      background: rgba(255, 255, 255, 1);
    }

    /* Botón principal */
    .btn-outline-success {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 15px 40px;
      font-weight: 600;
      font-size: 16px;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
      width: 100%;
    }

    .btn-outline-success:hover {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(39, 174, 96, 0.6);
      color: white;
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
    }

    /* Efectos adicionales */
    .formulario-humo::before {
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
  </style>
</head>

<body>
<?php include 'menu.php'; ?>

<div class="wrapper">
  <div class="container formulario-humo">
    <h1>Inventario de Almacén</h1>

    <form class="row g-4" method="POST" action="registrarproducto.php" enctype="multipart/form-data">
      <!-- Información del producto -->
      <div class="col-12"><h5>Información del producto</h5></div>

      <div class="col-md-6">
        <label for="nombre" class="form-label">Nombre del producto</label>
        <input type="text" id="nombre" name="nombre" class="form-control" required />
      </div>

      <div class="col-md-6">
        <label for="foto" class="form-label">Foto</label>
        <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" required />
      </div>

      <div class="col-md-12">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea id="descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
      </div>

      <!-- Cantidad y precios -->
      <div class="col-12 mt-3"><h5>Cantidad y precios</h5></div>

      <div class="col-md-4">
        <label for="cantidad" class="form-label">Cantidad</label>
        <input type="number" id="cantidad" name="cantidad" class="form-control" min="0" required />
      </div>

      <div class="col-md-4">
        <label for="valor_de_compra" class="form-label">Valor de compra</label>
        <input type="number" id="valor_de_compra" name="valor_de_compra" class="form-control" step="0.01" min="0" required />
      </div>

      <div class="col-md-4">
        <label for="valor_de_venta" class="form-label">Valor de venta</label>
        <input type="number" id="valor_de_venta" name="valor_de_venta" class="form-control" step="0.01" min="0" required />
      </div>

      <!-- Categorías -->
      <div class="col-12 mt-3"><h5>Categorías</h5></div>

      <div class="col-md-6">
        <label for="id_categoriaproducto" class="form-label">Categoría Principal</label>
        <select class="form-select" id="id_categoriaproducto" name="id_categoriaproducto" required>
          <option value="">Seleccione una categoría</option>
          <?php
            include 'conexion/conexion.php';
            $conexion = conexion();
            $resCat = mysqli_query($conexion, "SELECT id_categoriaproducto, nombre FROM categoriaproducto ORDER BY id_categoriaproducto");
            while ($fila = mysqli_fetch_assoc($resCat)) {
              $id = (int)$fila['id_categoriaproducto'];
              $nombre = htmlspecialchars($fila['nombre']);
              echo "<option value='{$id}'>{$nombre}</option>";
            }
          ?>
        </select>
      </div>

      <div class="col-md-6">
        <label for="id_categoriaedad" class="form-label">Subcategoría (Edad)</label>
        <select class="form-select" id="id_categoriaedad" name="id_categoriaedad" required>
          <option value="">Seleccione una opción</option>
          <?php
            // cargar edades
            $resEdad = mysqli_query($conexion, "SELECT id_categoriaedad, nombre FROM categoriaedad ORDER BY id_categoriaedad");
            while ($fila = mysqli_fetch_assoc($resEdad)) {
              $id = (int)$fila['id_categoriaedad'];
              $nombre = htmlspecialchars($fila['nombre']);
              echo "<option value='{$id}'>{$nombre}</option>";
            }
          ?>
        </select>
      </div>

      <!-- Eliminado: bloque duplicado de Categoría por edad; ahora se selecciona arriba como Subcategoría (Edad) -->

      <div class="col-md-4">
        <label for="selectEstilo" class="form-label">Estilo</label>
        <select class="form-select" id="selectEstilo" name="id_estilo" required>
          <option value="">Seleccione un estilo</option>
          <?php
            $resEst = mysqli_query($conexion, "SELECT id_estilo, nombre FROM estilo ORDER BY id_estilo");
            while ($fila = mysqli_fetch_assoc($resEst)) {
              $id = (int)$fila['id_estilo'];
              $nombre = htmlspecialchars($fila['nombre']);
              echo "<option value='{$id}'>{$nombre}</option>";
            }
          ?>
        </select>
      </div>

      <div class="col-md-4">
        <label for="selectTallas" class="form-label">Talla</label>
        <select class="form-select" id="selectTallas" name="id_tallas" required>
          <option value="">Seleccione primero una categoría</option>
        </select>
      </div>

      <div class="col-12 mt-4">
        <button type="submit" class="btn btn-outline-success">Agregar producto</button>
      </div>
    </form>
  </div>
</div>

<!-- Scripts para dinámicas de categorías -->
<script>
  // Cargar tallas en función de la categoría seleccionada (id_categoriaproducto)
  document.getElementById('id_categoriaproducto').addEventListener('change', function() {
    const tallasSelect = document.getElementById('selectTallas');
    const categoriaId = this.value;
    if (categoriaId) {
      tallasSelect.innerHTML = '<option value="">Cargando tallas...</option>';
      fetch(`obtener_tallas.php?id_categoriaproducto=${encodeURIComponent(categoriaId)}`)
        .then(r => r.json())
        .then(tallas => {
          tallasSelect.innerHTML = '<option value="">Seleccione una talla</option>';
          tallas.forEach(talla => {
            const opt = document.createElement('option');
            opt.value = talla.id_tallas;
            opt.textContent = talla.nombre;
            tallasSelect.appendChild(opt);
          });
        })
        .catch(err => {
          console.error('Error al cargar tallas:', err);
          tallasSelect.innerHTML = '<option value="">Error al cargar tallas</option>';
        });
    } else {
      tallasSelect.innerHTML = '<option value="">Seleccione primero una categoría</option>';
    }
  });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>