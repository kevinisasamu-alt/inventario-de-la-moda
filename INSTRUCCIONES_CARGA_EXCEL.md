# 📊 Sistema de Carga Masiva de Productos desde Excel/CSV

## ✅ Sistema Implementado

He integrado un sistema completo de carga masiva de productos que permite importar múltiples productos desde archivos Excel (.xlsx, .xls) o CSV.

## 📁 Archivos Creados

1. **cargar_productos_excel.php** - Interfaz principal de carga
2. **procesar_carga_excel.php** - Procesa y guarda los productos
3. **descargar_plantilla_excel.php** - Descarga plantilla Excel
4. **descargar_plantilla_csv.php** - Descarga plantilla CSV
5. **menu.php** - Actualizado con el nuevo botón

## 🎯 Características

### ✨ Funcionalidades Principales:
- ✅ Carga de archivos Excel (.xlsx, .xls) y CSV
- ✅ Drag & Drop para subir archivos
- ✅ Validación de formato y tamaño (máx 5MB)
- ✅ Plantillas descargables con ejemplos
- ✅ Transacciones SQL para integridad de datos
- ✅ Interfaz moderna y responsive
- ✅ Mensajes de éxito/error detallados

### 📋 Campos Soportados:
1. **nombre** (obligatorio) - Nombre del producto
2. **url_foto** (opcional) - URL de la imagen
3. **descripcion** (opcional) - Descripción del producto
4. **cantidad** (obligatorio) - Stock disponible
5. **valor_de_compra** (obligatorio) - Precio de compra
6. **valor_de_venta** (obligatorio) - Precio de venta
7. **id_categoriaproducto** (opcional) - ID de categoría
8. **id_categoriaedad** (opcional) - ID categoría por edad
9. **id_estilo** (opcional) - ID del estilo
10. **id_tallas** (opcional) - ID de la talla

## 🚀 Cómo Usar

### Paso 1: Acceder al Sistema
1. Inicia sesión en el sistema
2. Ve al menú lateral → **Administración** → **Carga Masiva (Excel)**

### Paso 2: Descargar Plantilla
1. Haz clic en **"Descargar Plantilla Excel"** o **"Descargar Plantilla CSV"**
2. Se descargará un archivo con ejemplos de productos

### Paso 3: Completar la Plantilla
1. Abre el archivo descargado
2. Completa los datos de tus productos
3. **NO modifiques los encabezados** de las columnas
4. Guarda el archivo

### Paso 4: Subir el Archivo
1. Arrastra el archivo a la zona de carga o haz clic para seleccionar
2. Haz clic en **"Cargar Productos"**
3. Espera a que se procese la importación
4. Revisa el resumen de resultados

## 📝 Ejemplo de Datos

```csv
nombre,url_foto,descripcion,cantidad,valor_de_compra,valor_de_venta,id_categoriaproducto,id_categoriaedad,id_estilo,id_tallas
Camisa Casual Azul,https://ejemplo.com/imagen1.jpg,Camisa casual de algodón color azul,50,15000,25000,4,2,1,3
Zapatos Deportivos,https://ejemplo.com/imagen2.jpg,Zapatos deportivos para correr,30,45000,75000,8,1,2,5
Collar de Plata,https://ejemplo.com/imagen3.jpg,Collar elegante de plata 925,20,30000,50000,1,,,
```

## ⚙️ Configuración de la Base de Datos

El sistema está configurado para trabajar con la siguiente estructura de tabla `productos`:

```sql
CREATE TABLE productos (
    id_producto INT(11) AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    url_foto VARCHAR(200),
    descripcion TEXT,
    cantidad INT(11) NOT NULL,
    valor_de_compra DOUBLE NOT NULL,
    valor_de_venta DOUBLE NOT NULL,
    id_categoriaproducto INT(200),
    id_categoriaedad INT(200),
    id_estilo INT(200),
    id_tallas INT(200)
);
```

## 🔧 Requisitos Opcionales

### Para archivos Excel (.xlsx, .xls):
Si quieres procesar archivos Excel nativos (no solo CSV), necesitas instalar PhpSpreadsheet:

```bash
cd c:\xampp\htdocs\proyecto2.0
composer require phpoffice/phpspreadsheet
```

**Nota:** Si no instalas PhpSpreadsheet, el sistema seguirá funcionando pero solo con archivos CSV.

## ✅ Validaciones Implementadas

1. **Formato de archivo**: Solo .xlsx, .xls, .csv
2. **Tamaño máximo**: 5MB
3. **Campos obligatorios**: nombre, cantidad, valor_de_compra, valor_de_venta
4. **Tipos de datos**: Validación de números para cantidad y precios
5. **Transacciones**: Si hay error, no se guarda ningún producto (rollback)

## 🎨 Interfaz de Usuario

- **Diseño moderno** con gradientes y efectos
- **Drag & Drop** para subir archivos
- **Responsive** - funciona en móviles y tablets
- **Iconos Font Awesome** para mejor UX
- **Mensajes claros** de éxito/error
- **Instrucciones detalladas** en pantalla

## 📊 Resultados de Importación

Después de cargar el archivo, verás:
- ✅ **Productos insertados**: Cantidad de nuevos productos
- ✅ **Productos actualizados**: Si el producto ya existía
- ❌ **Errores**: Cantidad de filas con problemas

## 🔍 Solución de Problemas

### Error: "PhpSpreadsheet no está instalado"
**Solución**: El sistema funcionará con CSV. Para Excel, instala PhpSpreadsheet con Composer.

### Error: "El archivo excede el tamaño máximo"
**Solución**: Divide tu archivo en varios más pequeños (máx 5MB cada uno).

### Error: "Formato de archivo no válido"
**Solución**: Asegúrate de usar .xlsx, .xls o .csv

### Error: "Campos obligatorios vacíos"
**Solución**: Verifica que nombre, cantidad, valor_de_compra y valor_de_venta estén completos.

### Error: "No se pudo conectar a la base de datos"
**Solución**: Verifica que XAMPP esté corriendo y la configuración de conexión sea correcta.

## 📍 Ubicación en el Menú

**Menú Lateral** → **Administración** → **Carga Masiva (Excel)**

O accede directamente a: `http://localhost/proyecto2.0/cargar_productos_excel.php`

## 🎯 Ventajas del Sistema

1. **Ahorro de tiempo**: Carga cientos de productos en segundos
2. **Fácil de usar**: Interfaz intuitiva con drag & drop
3. **Plantillas incluidas**: Ejemplos listos para usar
4. **Validación robusta**: Previene errores en la base de datos
5. **Transacciones seguras**: Todo o nada (rollback automático)
6. **Compatible**: Funciona con Excel y CSV
7. **Responsive**: Usa desde cualquier dispositivo

## 📞 Notas Adicionales

- Los IDs de categorías, edad, estilo y tallas deben existir en la base de datos
- Si un campo opcional está vacío, se guardará como NULL
- El sistema usa transacciones para garantizar integridad
- Los errores se muestran de forma detallada para fácil corrección

---

**¡Sistema de Carga Masiva listo para usar! 🚀**
