<?php
include 'conexion/conexion.php';
$conexion = conexion();

// Consultar productos de la categoría accesorios (collares y dijes)
$query = "SELECT p.*, cp.nombre as categoria_nombre, ce.nombre as edad_nombre, e.nombre as estilo_nombre, t.nombre as talla_nombre 
          FROM productos p 
          INNER JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
          INNER JOIN categoriaedad ce ON p.id_categoriaedad = ce.id_categoriaedad 
          INNER JOIN estilo e ON p.id_estilo = e.id_estilo 
          INNER JOIN tallas t ON p.id_tallas = t.id_tallas 
          WHERE cp.nombre LIKE '%accesorio%' OR cp.nombre LIKE '%collar%' OR cp.nombre LIKE '%dije%'
          ORDER BY p.valor_de_venta ASC";

$resultado = mysqli_query($conexion, $query) or die("Error en la consulta: " . mysqli_error($conexion));

$productos = [];
while ($row = mysqli_fetch_assoc($resultado)) {
    $productos[] = $row;
}

mysqli_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colección de Collares y Dijes - Inventario de la Moda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            z-index: 1000;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        

        .filters {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .filter-group {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-input {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
        }

        .filter-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }

        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .producto-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .producto-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .producto-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .producto-image img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Ajusta imagen al tamaño sin recortarla */
            display: block;
            margin: 0 auto;
            background-color: transparent;
        }

        .producto-info {
            padding: 20px;
        }

        .producto-nombre {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .producto-descripcion {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .producto-precio {
            font-size: 1.5rem;
            font-weight: 700;
            color: #27ae60;
            margin-bottom: 15px;
        }

        .producto-detalles {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }

        .detalle-item {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 15px;
            font-size: 0.9rem;
            color: #555;
            text-align: center;
        }

        .producto-stock {
            background: #e8f5e8;
            color: #27ae60;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 15px;
        }

        .no-productos {
            text-align: center;
            color: white;
            font-size: 1.2rem;
            padding: 50px;
        }

        .filter-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            .filter-group {
                flex-direction: column;
                align-items: stretch;
            }
        }

        .loading {
            display: none;
            text-align: center;
            padding: 40px;
            color: white;
        }

        .loading.show {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Botón para volver al inicio -->
    <a href="index.php" class="back-button">
        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>Volver al Inicio
    </a>

    <div class="header">
        <h1><i class="fas fa-gem"></i> Colección de Collares y Dijes</h1>
        <p>Descubre nuestra exclusiva selección de accesorios del inventario</p>
    </div>

    <div class="container">
        <div class="filters">
            <div class="filter-group">
                <input type="text" class="filter-input" id="searchInput" placeholder="Buscar collares y dijes...">
                <input type="number" class="filter-input" id="minPrice" placeholder="Precio mínimo (COP)">
                <input type="number" class="filter-input" id="maxPrice" placeholder="Precio máximo (COP)">
                <button class="filter-btn" onclick="filterProductos()">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                
            </div>
        </div>

        <div class="loading" id="loading">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
            <p>Cargando collares y dijes...</p>
        </div>

        <?php if (empty($productos)): ?>
            <div class="no-productos">
                <h3>No hay productos disponibles en esta categoría</h3>
                <p>Los productos aparecerán aquí una vez que sean registrados en el inventario</p>
            </div>
        <?php else: ?>
            <div class="productos-grid" id="productosGrid">
                <?php foreach ($productos as $producto): ?>
                    <div class="producto-card" data-id="<?php echo $producto['id_producto']; ?>" data-price="<?php echo $producto['valor_de_venta']; ?>">
                        <div class="producto-image">
                            <?php if (!empty($producto['url_foto'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['url_foto']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <i class="fas fa-gem" style="font-size: 3rem; color: #ccc;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="producto-info">
                            <h3 class="producto-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            <p class="producto-descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            <div class="producto-precio">$<?php echo number_format($producto['valor_de_venta'], 0, ',', '.'); ?> COP</div>
                            <div class="producto-detalles">
                                <div class="detalle-item">
                                    <strong>Categoría:</strong><br>
                                    <?php echo htmlspecialchars($producto['categoria_nombre']); ?>
                                </div>
                                <div class="detalle-item">
                                    <strong>Edad:</strong><br>
                                    <?php echo htmlspecialchars($producto['edad_nombre']); ?>
                                </div>
                                <div class="detalle-item">
                                    <strong>Estilo:</strong><br>
                                    <?php echo htmlspecialchars($producto['estilo_nombre']); ?>
                                </div>
                                <div class="detalle-item">
                                    <strong>Talla:</strong><br>
                                    <?php echo htmlspecialchars($producto['talla_nombre']); ?>
                                </div>
                            </div>
                            <div class="producto-stock">
                                Stock disponible: <?php echo $producto['cantidad']; ?> unidades
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Función para filtrar productos
        function filterProductos() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
            const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;

            const productos = document.querySelectorAll('.producto-card');
            
            productos.forEach(producto => {
                const nombre = producto.querySelector('.producto-nombre').textContent.toLowerCase();
                const precio = parseFloat(producto.getAttribute('data-price'));
                
                const matchesSearch = nombre.includes(searchTerm);
                const matchesPrice = precio >= minPrice && precio <= maxPrice;
                
                if (matchesSearch && matchesPrice) {
                    producto.style.display = 'block';
                } else {
                    producto.style.display = 'none';
                }
            });
        }

        // Event listeners para filtros en tiempo real
        document.getElementById('searchInput').addEventListener('input', filterProductos);
        document.getElementById('minPrice').addEventListener('input', filterProductos);
        document.getElementById('maxPrice').addEventListener('input', filterProductos);

        // Mostrar loading al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const loading = document.getElementById('loading');
            if (loading) {
                loading.style.display = 'block';
                setTimeout(() => {
                    loading.style.display = 'none';
                }, 1000);
            }
        });
    </script>
</body>
</html>
