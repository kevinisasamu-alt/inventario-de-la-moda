# Módulo: Carga masiva de productos (Excel .xlsx)

Ubicación: `modules/carga_productos/`

## Requisitos
- PHP 7.4+ con PDO MySQL habilitado
- Composer
- Paquete `phpoffice/phpspreadsheet`
- Base de datos MySQL/MariaDB con tabla `productos` (ver SQL sugerido más abajo)

## Archivos
- `db.php`: conexión PDO (ajusta credenciales mediante variables de entorno `APP_DB_*` o edita el archivo).
- `upload.php`: interfaz para cargar Excel y ver el resultado.
- `process.php`: procesa el `.xlsx`, valida columnas y hace upsert por `sku`.
- `template.php`: genera y descarga la plantilla Excel `.xlsx`.

## Instalación de dependencias
En la raíz del proyecto (donde esté `composer.json` o donde quieras crearlo):

```bash
composer require phpoffice/phpspreadsheet
```

Esto creará la carpeta `vendor/` y el autoload que usa el módulo.

## Cómo usar
1. Asegura que existe la BD y la tabla `productos` con `sku` único.
2. Instala la dependencia (ver arriba).
3. Abre en el navegador: `http://localhost/proyectos_app_banco/modules/carga_productos/upload.php`.
4. Descarga la plantilla Excel, llénala y súbela.
5. El sistema insertará nuevos productos y actualizará existentes por `sku`.

## Encabezados requeridos (hoja 1)
```
sku,nombre, descripcion,precio,stock,categoria,activo
```
- `precio`: decimal con punto, ej. `19.99`.
- `stock`: entero >= 0.

## SQL de ejemplo para la tabla
```sql
CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(100) NOT NULL,
  nombre VARCHAR(255) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  categoria VARCHAR(100) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_productos_sku (sku),
  KEY idx_productos_nombre (nombre),
  KEY idx_productos_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Notas
- Si usas XAMPP por defecto: host `localhost`, usuario `root`, contraseña vacía, DB `proyectos_app_banco`.
- Personaliza credenciales en `db.php` o con variables de entorno (`APP_DB_HOST`, `APP_DB_NAME`, `APP_DB_USER`, `APP_DB_PASS`).
