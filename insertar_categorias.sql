-- Script para insertar las nuevas categorías de productos
-- Ejecutar este script en phpMyAdmin o en tu base de datos

-- Primero, limpiar las categorías existentes (opcional)
-- DELETE FROM categoriaproducto;

-- Insertar las nuevas categorías
INSERT INTO categoriaproducto (id_categoriaproducto, nombre) VALUES
(1, 'Collares y Dijes'),
(2, 'Pulseras'),
(3, 'Anillos'),
(4, 'Camisas'),
(5, 'Camisetas'),
(6, 'Pantalones'),
(7, 'Blusas'),
(8, 'Zapatos'),
(9, 'Tenis'),
(10, 'Botas'),
(11, 'Sandalias');

-- Si la tabla tiene auto_increment, usar este formato:
-- INSERT INTO categoriaproducto (nombre) VALUES
-- ('Collares y Dijes'),
-- ('Pulseras'),
-- ('Anillos'),
-- ('Camisas'),
-- ('Camisetas'),
-- ('Pantalones'),
-- ('Blusas'),
-- ('Zapatos'),
-- ('Tenis'),
-- ('Botas'),
-- ('Sandalias');
