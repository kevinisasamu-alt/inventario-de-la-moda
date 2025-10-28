-- Script para actualizar las categorías de productos
-- Base de datos: inventario_de_la_moda

-- Primero, vamos a ver qué categorías existen actualmente
-- SELECT * FROM categoriaproducto;

-- Actualizar las categorías principales
-- Eliminar las categorías antiguas si existen
DELETE FROM categoriaproducto WHERE nombre IN ('Camisa', 'Camiseta', 'Pantalón', 'Calzado');

-- Insertar las nuevas categorías principales
INSERT INTO categoriaproducto (nombre) VALUES 
('Accesorios'),
('Prendas'),
('Calzado');

-- Crear subcategorías para Accesorios
INSERT INTO categoriaproducto (nombre, categoria_padre) VALUES 
('Collares y Dijes', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Accesorios')),
('Pulseras', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Accesorios')),
('Anillos', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Accesorios'));

-- Crear subcategorías para Prendas
INSERT INTO categoriaproducto (nombre, categoria_padre) VALUES 
('Camisas', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Prendas')),
('Camisetas', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Prendas')),
('Pantalones', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Prendas')),
('Blusas', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Prendas'));

-- Crear subcategorías para Calzado
INSERT INTO categoriaproducto (nombre, categoria_padre) VALUES 
('Zapatos', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Calzado')),
('Tenis', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Calzado')),
('Botas', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Calzado')),
('Sandalias', (SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = 'Calzado'));
