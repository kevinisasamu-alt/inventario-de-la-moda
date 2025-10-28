<?php
// Incluir el archivo de conexión
include_once("conexion/conexion.php");

try {
    $mysqli = conexion();

    $query = "
    SELECT p.*, c.nombre AS categoria_nombre
    FROM productos p
    INNER JOIN categoriaproducto c ON p.id_categoriaproducto = c.id_categoriaproducto
    WHERE p.id_categoriaproducto IN (1, 2, 4)
    ORDER BY p.valor_de_venta ASC";

    $result = $mysqli->query($query);

    $productos = [];
    while ($producto = $result->fetch_assoc()) {
        $productos[] = $producto;
    }

} catch (Exception $e) {
    echo "Error en la conexión: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos en Inventario</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 1rem;
            opacity: 0.9;
        }

        .back-button {
            position: fixed;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
            text-decoration: none;
            z-index: 1000;
        }

        .back-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.5);
        }

        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .producto-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: all 0.2s ease;
        }

        .producto-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }

        .producto-image {
            width: 100%;
            height: 250px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 10px;
            box-sizing: border-box;
        }

        .producto-image img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .producto-card:hover .producto-image img {
            transform: scale(1.05);
        }

        .producto-info {
            padding: 15px;
        }

        .producto-nombre {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .producto-descripcion {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 10px;
        }

        .producto-precio {
            font-size: 1.1rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 10px;
        }

        .producto-stock {
            font-size: 0.8rem;
            background: #e8f5e8;
            color: #28a745;
            padding: 6px 12px;
            border-radius: 15px;
            display: inline-block;
        }

        .no-productos {
            text-align: center;
            font-size: 1rem;
            color: white;
            background-color: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 10px;
        }

        /* Filtros */
        .filters { background: white; padding: 15px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .filter-group { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .filter-input { padding: 8px 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem; }
        .filter-input:focus { outline: none; border-color: #28a745; box-shadow: 0 0 8px rgba(40, 167, 69, 0.25); }
        .filter-btn { padding: 8px 16px; background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .filter-btn:hover { background: linear-gradient(135deg, #20c997, #28a745); }
        .loading { display: none; text-align: center; padding: 20px; color: white; }

        @media (max-width: 500px) {
            .producto-image {
                height: 150px;
            }

            .producto-nombre {
                font-size: 0.95rem;
            }

            .producto-precio {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-button">Volver</a>

    <div class="header">
        <h1>Productos en Inventario</h1>
        <p>Categorías 1, 2 y 4</p>
    </div>

    <div class="filters">
        <div class="filter-group">
            <input type="text" class="filter-input" id="searchInput" placeholder="Buscar productos...">
            <input type="number" class="filter-input" id="minPrice" placeholder="Precio mínimo (COP)">
            <input type="number" class="filter-input" id="maxPrice" placeholder="Precio máximo (COP)">
            <button class="filter-btn" onclick="filterProductos()">Filtrar</button>
        </div>
    </div>

    <div class="loading" id="loading">
        <i class="fas fa-spinner fa-spin"></i>
        <p>Cargando productos...</p>
    </div>

    <?php if (isset($productos) && count($productos) > 0): ?>
        <div class="productos-grid" id="productosGrid">
            <?php foreach ($productos as $producto): ?>
                <div class="producto-card" data-id="<?php echo $producto['id_producto']; ?>" data-price="<?php echo $producto['valor_de_venta']; ?>">
                    <div class="producto-image">
                        <?php if (!empty($producto['url_foto'])): ?>
                            <img src="<?php echo htmlspecialchars($producto['url_foto']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                        <?php else: ?>
                            <i class="fas fa-tag" style="font-size:2rem;color:#bbb;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="producto-info">
                        <div class="producto-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                        <div class="producto-descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></div>
                        <div class="producto-precio">$<?php echo number_format($producto['valor_de_venta'], 0, ',', '.'); ?> COP</div>
                        <div class="producto-stock"><?php echo ($producto['cantidad'] > 0) ? "En stock" : "Agotado"; ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-productos">
            <p>No se encontraron productos en las categorías seleccionadas.</p>
        </div>
    <?php endif; ?>

    <script>
        function filterProductos() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
            const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;

            const cards = document.querySelectorAll('.producto-card');
            cards.forEach(card => {
                const nombre = card.querySelector('.producto-nombre').textContent.toLowerCase();
                const precio = parseFloat(card.getAttribute('data-price'));
                const matchesSearch = nombre.includes(searchTerm);
                const matchesPrice = precio >= minPrice && precio <= maxPrice;
                card.style.display = (matchesSearch && matchesPrice) ? 'block' : 'none';
            });
        }

        document.getElementById('searchInput').addEventListener('input', filterProductos);
        document.getElementById('minPrice').addEventListener('input', filterProductos);
        document.getElementById('maxPrice').addEventListener('input', filterProductos);

        document.addEventListener('DOMContentLoaded', function() {
            const loading = document.getElementById('loading');
            if (loading) {
                loading.style.display = 'block';
                setTimeout(() => { loading.style.display = 'none'; }, 800);
            }
        });
    </script>
</body>
</html>
