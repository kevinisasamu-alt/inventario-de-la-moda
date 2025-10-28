<?php
// modules/carga_productos/upload.php
// UI de carga masiva de productos (CSV)
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Carga Masiva de Productos</title>
  <link rel="stylesheet" href="../../css/estilos.css" />
  <style>
    .card { background:#fff; padding:16px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.1); max-width:720px; margin:24px auto; }
    .muted { color:#666; font-size:.9rem; }
    .ok { color: #0a7c3c; }
    .err { color: #b00020; }
    table { width:100%; border-collapse:collapse; margin-top:12px; }
    th, td { border:1px solid #ddd; padding:8px; }
    th { background:#f5f5f5; text-align:left; }
    .actions { margin-top:16px; display:flex; gap:12px; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Carga masiva de productos</h1>
    <p class="muted">Formato esperado: archivo Excel <strong>.xlsx</strong> con hoja 1 y encabezados exactos: <code>sku,nombre,descripcion,precio,stock,categoria,activo</code>.</p>
    <p>
      Descarga la plantilla Excel: <a href="template.php">productos_template.xlsx</a>
    </p>

    <form action="process.php" method="post" enctype="multipart/form-data">
      <label for="xlsx_file">Archivo Excel (.xlsx)</label><br />
      <input type="file" id="xlsx_file" name="xlsx_file" accept=".xlsx" required />

      <div class="actions">
        <button type="submit">Subir e importar</button>
        <a href="../../admin/index.php"><button type="button">Volver</button></a>
      </div>
    </form>

    <?php if (isset($_GET['status'])): ?>
      <hr />
      <?php if ($_GET['status'] === 'ok'): ?>
        <p class="ok">Importación completada.</p>
      <?php else: ?>
        <p class="err">Ocurrieron errores durante la importación.</p>
      <?php endif; ?>

      <?php if (!empty($_GET['summary'])): ?>
        <pre><?php echo htmlspecialchars($_GET['summary']); ?></pre>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
