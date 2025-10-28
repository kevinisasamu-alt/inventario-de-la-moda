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
      background-image: url('imagenes/imagen de inicio.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
    }

    /* Envuelve solo el contenido que quieres centrar */
    .wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .formulario-humo {
      background-color: rgba(240, 240, 240, 0.85);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    body h1,
    form h5,
    label,
    input,
    select,
    button {
      color: #333;
    }

    /* Sidebar */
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

  <!-- Contenido centrado -->
  <div class="wrapper">
    <div class="container formulario-humo">
      <h1>Inventario de Almacén</h1>

      <form class="row g-4" method="POST" action="registrarproducto.php">
        <!-- Información del producto -->
        <div class="col-12">
          <h5 class="mb-3">Información del producto</h5>
        </div>
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre del producto</label>
          <input type="text" id="nombre" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label for="descripcion" class="form-label">Descripción</label>
          <input type="text" id="descripcion" name="descripcion" class="form-control" required>
        </div>

        <!-- Precios y cantidad -->
        <div class="col-12 mt-4">
          <h5 class="mb-3">Cantidad y precios</h5>
        </div>
        <div class="col-md-4">
          <label for="cantidad" class="form-label">Cantidad</label>
          <input type="number" id="cantidad" name="cantidad" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label for="valor_de_compra" class="form-label">Valor de compra</label>
          <input type="number" id="valor_de_compra" name="valor_de_compra" class="form-control" step="0.01" required>
        </div>
        <div class="col-md-4">
          <label for="valor_de_venta" class="form-label">Valor de venta</label>
          <input type="number" id="valor_de_venta" name="valor_de_venta" class="form-control" step="0.01" required>
        </div>

        <!-- Categorías -->
        <div class="col-12 mt-4">
          <h5 class="mb-3">Categorías</h5>
        </div>
        <div class="col-md-4">
          <label class="form-label">Categoría del producto</label>
          <select class="form-select" name="id_categoriaproducto" id="categoriaProducto" required>
            <option value="">Seleccione una opción</option>
            <?php
            include 'conexion/conexion.php';
            $conexion = conexion();
            $registros = mysqli_query($conexion, "SELECT * FROM categoriaproducto") or
              die("Problemas en el select:" . mysqli_error($conexion));
            while ($reg = mysqli_fetch_array($registros)) {
              echo "<option value='" . $reg['id_categoriaproducto'] . "'>" . $reg['nombre'] . "</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Categoría por edad</label>
          <select class="form-select" name="id_categoriaedad" required>
            <option value="">Seleccione una opción</option>
            <?php
            $registros = mysqli_query($conexion, "SELECT * FROM categoriaedad") or
              die("Problemas en el select:" . mysqli_error($conexion));
            while ($reg = mysqli_fetch_array($registros)) {
              echo "<option value='" . $reg['id_categoriaedad'] . "'>" . $reg['nombre'] . "</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Estilo</label>
          <select class="form-select" name="id_estilo" required>
            <option value="">Seleccione una opción</option>
            <?php
            $registros = mysqli_query($conexion, "SELECT * FROM estilo") or
              die("Problemas en el select:" . mysqli_error($conexion));
            while ($reg = mysqli_fetch_array($registros)) {
              echo "<option value='" . $reg['id_estilo'] . "'>" . $reg['nombre'] . "</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Talla</label>
          <select class="form-select" name="id_tallas" id="selectTallas" required>
            <option value="">Seleccione una opción</option>
            <?php
            $registros = mysqli_query($conexion, "SELECT * FROM tallas") or
              die("Problemas en el select:" . mysqli_error($conexion));
            while ($reg = mysqli_fetch_array($registros)) {
              echo "<option value='" . $reg['id_tallas'] . "'>" . $reg['nombre'] . "</option>";
            }
            ?>
          </select>
        </div>

        <!-- Botón -->
        <div class="col-12 mt-4">
          <button type="submit" class="btn btn-outline-success">Agregar producto</button>
        </div>
      </form>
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

    // Script de tallas dinámicas y categoría edad condicional
    document.getElementById("categoriaProducto").addEventListener("change", function() {
      const idCategoria = this.value;
      const selectTallas = document.getElementById("selectTallas");
      const selectCategoriaEdad = document.querySelector('select[name="id_categoriaedad"]');
      const selectedText = this.options[this.selectedIndex].text;

      selectTallas.innerHTML = '<option value="">Cargando...</option>';

      // Verificar si la categoría seleccionada es "Accesorios" o alguna de sus subcategorías
      const esAccesorio = selectedText.toLowerCase().includes('accesorios') ||
                         selectedText.toLowerCase().includes('collares') ||
                         selectedText.toLowerCase().includes('pulseras') ||
                         selectedText.toLowerCase().includes('anillos') ||
                         selectedText.toLowerCase().includes('dijes');

      // Hacer la categoría edad, tallas y estilo opcionales para accesorios
      const selectEstilo = document.querySelector('select[name="id_estilo"]');
      const selectTallas = document.getElementById("selectTallas");
      
      if (esAccesorio) {
        selectCategoriaEdad.removeAttribute('required');
        selectCategoriaEdad.parentElement.querySelector('label').innerHTML = 'Categoría por edad <span style="color: #666; font-size: 0.9em;">(opcional)</span>';
        
        selectEstilo.removeAttribute('required');
        selectEstilo.parentElement.querySelector('label').innerHTML = 'Estilo <span style="color: #666; font-size: 0.9em;">(opcional)</span>';
        
        selectTallas.removeAttribute('required');
        selectTallas.parentElement.querySelector('label').innerHTML = 'Talla <span style="color: #666; font-size: 0.9em;">(opcional)</span>';
      } else {
        selectCategoriaEdad.setAttribute('required', 'required');
        selectCategoriaEdad.parentElement.querySelector('label').innerHTML = 'Categoría por edad';
        
        selectEstilo.setAttribute('required', 'required');
        selectEstilo.parentElement.querySelector('label').innerHTML = 'Estilo';
        
        selectTallas.setAttribute('required', 'required');
        selectTallas.parentElement.querySelector('label').innerHTML = 'Talla';
      }

      if (idCategoria) {
        fetch("obtener_tallas.php?id_categoriaproducto=" + idCategoria)
          .then(response => response.json())
          .then(data => {
            selectTallas.innerHTML = '<option value="">Seleccione una opción</option>';
            data.forEach(talla => {
              const option = document.createElement("option");
              option.value = talla.id_tallas;
              option.textContent = talla.nombre;
              selectTallas.appendChild(option);
            });
          })
          .catch(error => {
            console.error("Error al obtener tallas:", error);
            selectTallas.innerHTML = '<option value="">Error al cargar</option>';
          });
      } else {
        selectTallas.innerHTML = '<option value="">Seleccione una opción</option>';
      }
    });
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>