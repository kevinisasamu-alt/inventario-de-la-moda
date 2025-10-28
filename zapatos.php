<?php
include 'conexion/conexion.php';
$conexion = conexion();

// Consultar productos de la categoría calzado (id 8)
$query = "SELECT p.*, cp.nombre as categoria_nombre, ce.nombre as edad_nombre, e.nombre as estilo_nombre, t.nombre as talla_nombre 
          FROM productos p 
          INNER JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
          INNER JOIN categoriaedad ce ON p.id_categoriaedad = ce.id_categoriaedad 
          INNER JOIN estilo e ON p.id_estilo = e.id_estilo 
          INNER JOIN tallas t ON p.id_tallas = t.id_tallas 
          WHERE p.id_categoriaproducto = 8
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
    <title>Calzado - Inventario de la Moda</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            z-index: 1000;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .zapatos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .zapato-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .zapato-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .zapato-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .zapato-image img {
            width: 80%;
            height: 80%;
            object-fit: contain;
            transition: transform 0.3s ease;
            margin: auto;
            display: block;
        }

        .zapato-card:hover .zapato-image img {
            transform: scale(1.05);
        }

        .placeholder-icon {
            font-size: 4rem;
            color: #ccc;
        }

        .zapato-info {
            padding: 25px;
        }

        .zapato-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .zapato-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        .zapato-description {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .zapato-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #7f8c8d, #95a5a6);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.4);
        }

        .image-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 5px;
        }

        .image-upload, .image-remove {
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .image-upload:hover {
            background: rgba(0,0,0,0.9);
            transform: scale(1.1);
        }

        .image-remove {
            background: rgba(231, 76, 60, 0.8);
        }

        .image-remove:hover {
            background: rgba(231, 76, 60, 1);
            transform: scale(1.1);
        }

        .price-edit {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .price-input {
            padding: 8px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            width: 120px;
        }

        .price-input:focus {
            outline: none;
            border-color: #3498db;
        }

        .save-price {
            padding: 8px 16px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .save-price:hover {
            background: #229954;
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
            border-color: #28a745;
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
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
            object-fit: cover;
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
            color: #28a745;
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
            color: #28a745;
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

        .filter-select {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            cursor: pointer;
        }

        .filter-select:focus {
            outline: none;
            border-color: #3498db;
        }

        .filter-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .filter-btn:hover {
            background: linear-gradient(135deg, #20c997, #28a745);
        }

        .reset-images-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .reset-images-btn:hover {
            background: linear-gradient(135deg, #d35400, #e67e22);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(230, 126, 34, 0.4);
        }

        .gender-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 10;
        }

        .gender-masculino {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .gender-femenino {
            background: linear-gradient(135deg, #e91e63, #c2185b);
            color: white;
        }

        .category-badge {
            position: absolute;
            top: 40px;
            left: 10px;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 10;
        }

        .category-sneakers {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }

        .category-botas {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .category-formal {
            background: linear-gradient(135deg, #8e44ad, #6c3483);
            color: white;
        }

        @media (max-width: 768px) {
            .zapatos-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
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
        <h1><i class="fas fa-shoe-prints"></i> Calzado</h1>
        <p>Descubre nuestra colección de calzado del inventario</p>
    </div>

    <div class="container">
        <div class="filters">
            <div class="filter-group">
                <input type="text" class="filter-input" id="searchInput" placeholder="Buscar zapatos...">
                <input type="number" class="filter-input" id="minPrice" placeholder="Precio mínimo (COP)">
                <input type="number" class="filter-input" id="maxPrice" placeholder="Precio máximo (COP)">
                <button class="filter-btn" onclick="filterProductos()">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
        </div>

        <div class="loading" id="loading">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
            <p>Cargando zapatos...</p>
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
                                <i class="fas fa-shoe-prints" style="font-size: 3rem; color: #ccc;"></i>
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
        // Filtro simple sobre tarjetas renderizadas por PHP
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

