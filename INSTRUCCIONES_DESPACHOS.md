# 📦 Sistema de Despachos - Instrucciones de Instalación

## 🗄️ Crear Tablas en la Base de Datos

Para que el sistema de despachos funcione correctamente, necesitas crear las siguientes tablas en tu base de datos.

### Opción 1: Usando phpMyAdmin

1. Abre **phpMyAdmin** en tu navegador: `http://localhost/phpmyadmin`
2. Selecciona tu base de datos (la que usa tu proyecto)
3. Ve a la pestaña **SQL**
4. Copia y pega el siguiente código SQL:

```sql
-- Tabla para almacenar los despachos
CREATE TABLE IF NOT EXISTS despachos (
    id_despacho INT AUTO_INCREMENT PRIMARY KEY,
    fecha_despacho DATETIME DEFAULT CURRENT_TIMESTAMP,
    direccion_entrega VARCHAR(500) NOT NULL,
    observaciones TEXT,
    total_productos INT NOT NULL,
    total_unidades INT NOT NULL,
    valor_total DECIMAL(10, 2) NOT NULL,
    usuario VARCHAR(100),
    estado VARCHAR(50) DEFAULT 'Pendiente',
    fecha_entrega DATE,
    INDEX idx_fecha (fecha_despacho),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla para almacenar los detalles de cada despacho
CREATE TABLE IF NOT EXISTS despacho_detalle (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_despacho INT NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(255) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_despacho) REFERENCES despachos(id_despacho) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE RESTRICT,
    INDEX idx_despacho (id_despacho),
    INDEX idx_producto (id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

5. Haz clic en el botón **Continuar** o **Ejecutar**

### Opción 2: Usando el archivo SQL incluido

1. Navega a la carpeta: `c:\xampp\htdocs\proyecto2.0\sql\`
2. Abre el archivo: `crear_tabla_despachos.sql`
3. Copia todo el contenido
4. Pégalo en phpMyAdmin como se indicó en la Opción 1

## ✅ Verificar la Instalación

Después de crear las tablas, verifica que se crearon correctamente:

1. En phpMyAdmin, selecciona tu base de datos
2. Deberías ver dos nuevas tablas:
   - `despachos`
   - `despacho_detalle`

## 🚀 Funcionalidades del Sistema

### 1. **Página de Despachos** (`despachos.php`)
- Ver productos disponibles con stock
- Buscar productos en tiempo real
- Agregar productos a la lista de despacho
- Ajustar cantidades
- Confirmar despacho con dirección y observaciones
- El stock se actualiza automáticamente

### 2. **Historial de Despachos** (`historial_despachos.php`)
- Ver todos los despachos realizados
- Tabla con DataTables (búsqueda, ordenamiento, paginación)
- Ver detalle completo de cada despacho
- Cambiar estado del despacho:
  - Pendiente
  - En Camino
  - Entregado
  - Cancelado
- Exportar datos (PDF, Excel, CSV)

### 3. **Accesos Rápidos**
- Botón en el **Sidebar**: "Despachar Productos"
- Botón en el **Dashboard** (index.php): "Despachar Productos"
- Botón en **Despachos**: "Ver Historial de Despachos"

## 📊 Estructura de las Tablas

### Tabla: `despachos`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id_despacho | INT | ID único del despacho |
| fecha_despacho | DATETIME | Fecha y hora del despacho |
| direccion_entrega | VARCHAR(500) | Dirección de entrega |
| observaciones | TEXT | Observaciones adicionales |
| total_productos | INT | Cantidad de productos diferentes |
| total_unidades | INT | Cantidad total de unidades |
| valor_total | DECIMAL(10,2) | Valor total del despacho |
| usuario | VARCHAR(100) | Usuario que realizó el despacho |
| estado | VARCHAR(50) | Estado del despacho |
| fecha_entrega | DATE | Fecha de entrega |

### Tabla: `despacho_detalle`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id_detalle | INT | ID único del detalle |
| id_despacho | INT | ID del despacho (FK) |
| id_producto | INT | ID del producto (FK) |
| nombre_producto | VARCHAR(255) | Nombre del producto |
| cantidad | INT | Cantidad despachada |
| precio_unitario | DECIMAL(10,2) | Precio unitario |
| subtotal | DECIMAL(10,2) | Subtotal (cantidad × precio) |

## 🔧 Archivos Creados

1. **despachos.php** - Página principal de despachos
2. **historial_despachos.php** - Historial de despachos
3. **procesar_despacho.php** - Procesa y guarda despachos
4. **obtener_detalle_despacho.php** - Obtiene detalle de un despacho
5. **actualizar_estado_despacho.php** - Actualiza el estado
6. **sql/crear_tabla_despachos.sql** - Script SQL para crear tablas

## 🎨 Características Visuales

- ✨ Diseño moderno con gradientes
- 📱 Responsive (funciona en móviles)
- 🔔 Notificaciones con SweetAlert2
- 📊 Tablas con DataTables
- 🎯 Efectos hover y animaciones suaves
- 🌈 Badges de colores según el estado

## ⚠️ Notas Importantes

1. **Stock Automático**: Al confirmar un despacho, el stock de los productos se reduce automáticamente.
2. **Validación**: El sistema valida que no se despachen más unidades de las disponibles.
3. **Transacciones**: Se usan transacciones SQL para garantizar la integridad de los datos.
4. **Estados**: Los estados se pueden cambiar desde el historial.
5. **Fecha de Entrega**: Se registra automáticamente cuando el estado cambia a "Entregado".

## 🆘 Solución de Problemas

### Error: "Table 'despachos' doesn't exist"
- **Solución**: Ejecuta el script SQL para crear las tablas.

### Error: "Cannot add foreign key constraint"
- **Solución**: Verifica que la tabla `productos` tenga el campo `id_producto`.

### No se actualiza el stock
- **Solución**: Verifica que la tabla `productos` tenga el campo `cantidad`.

### Error al guardar despacho
- **Solución**: Revisa la consola del navegador (F12) para ver el error específico.

## 📞 Soporte

Si tienes algún problema, revisa:
1. Los logs de error de PHP
2. La consola del navegador (F12)
3. Los logs de MySQL/MariaDB

---

**¡Sistema de Despachos listo para usar! 🚀**
