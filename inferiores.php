<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colección de Inferiores - Moda Exclusiva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .inferiores-grid {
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

        .placeholder-icon {
            font-size: 4rem;
            color: #dee2e6;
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

        .filters { background: white; padding: 15px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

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

        .filter-input:focus { outline: none; border-color: #28a745; box-shadow: 0 0 8px rgba(40, 167, 69, 0.25); }

        .filter-btn { padding: 8px 16px; background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .filter-btn:hover { background: linear-gradient(135deg, #20c997, #28a745); }

        .loading { display: none; text-align: center; padding: 20px; color: white; }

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
        <h1><i class="fas fa-tshirt"></i> Colección de Inferiores</h1>
        <p>Descubre nuestra exclusiva selección de jeans y pantalones</p>
    </div>

    <div class="container">
        <div class="filters">
            <div class="filter-group">
                <input type="text" class="filter-input" id="searchInput" placeholder="Buscar inferiores...">
                <input type="number" class="filter-input" id="minPrice" placeholder="Precio mínimo (COP)">
                <input type="number" class="filter-input" id="maxPrice" placeholder="Precio máximo (COP)">
                <button class="filter-btn" onclick="filterProductos()">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
        </div>

        <div class="loading" id="loading">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
            <p>Cargando inferiores...</p>
        </div>

        <?php
        include 'conexion/conexion.php';
        $conexion = conexion();

        // Consultar solo productos de la categoría de inferiores (ID 3)
        $query = "SELECT p.*, cp.nombre as categoria_nombre, ce.nombre as edad_nombre, e.nombre as estilo_nombre, t.nombre as talla_nombre 
                  FROM productos p 
                  INNER JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
                  INNER JOIN categoriaedad ce ON p.id_categoriaedad = ce.id_categoriaedad 
                  INNER JOIN estilo e ON p.id_estilo = e.id_estilo 
                  INNER JOIN tallas t ON p.id_tallas = t.id_tallas 
                  WHERE p.id_categoriaproducto = 3 
                  ORDER BY p.valor_de_venta ASC";

        $resultado = mysqli_query($conexion, $query) or die("Error en la consulta: " . mysqli_error($conexion));

        $productos = [];
        while ($row = mysqli_fetch_assoc($resultado)) {
            $productos[] = $row;
        }

        mysqli_close($conexion);
        ?>

        <?php if (empty($productos)): ?>
            <div class="no-productos">
                <p>No se encontraron productos en las categorías seleccionadas.</p>
            </div>
        <?php else: ?>
            <div class="inferiores-grid productos-grid" id="productosGrid">
                <?php foreach ($productos as $producto): ?>
                    <div class="producto-card" data-id="<?php echo $producto['id_producto']; ?>" data-price="<?php echo $producto['valor_de_venta']; ?>">
                        <div class="producto-image">
                            <?php if (!empty($producto['url_foto'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['url_foto']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <i class="fas fa-tshirt placeholder-icon"></i>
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
        <?php endif; ?>
    </div>

    <script>
        // Función para filtrar productos renderizados por PHP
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
                loading.classList.add('show');
                setTimeout(() => { loading.classList.remove('show'); }, 800);
            }
        });
    </script>
</body>
</html>