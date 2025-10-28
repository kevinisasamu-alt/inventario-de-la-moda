-- Script para crear triggers de sincronización automática
-- Ejecutar en la base de datos: inventario_de_la_moda

-- Trigger para INSERT en la tabla productos
DELIMITER //
CREATE TRIGGER trigger_sincronizar_insert_productos
AFTER INSERT ON productos
FOR EACH ROW
BEGIN
    -- Insertar en la segunda base de datos (inventariodelamoda)
    INSERT INTO inventariodelamoda.inventario (
        nombre, 
        descripcion, 
        referencia, 
        cantidad, 
        valor, 
        id_categoria, 
        id_usuario
    ) VALUES (
        NEW.nombre,
        NEW.descripcion,
        CONCAT('REF', NEW.id_productos),
        NEW.cantidad,
        NEW.valor_de_venta,
        CASE 
            WHEN NEW.id_categoriaproducto IN (1,2,3) THEN 4  -- Accesorios
            WHEN NEW.id_categoriaproducto IN (4,5,6,7) THEN 1  -- Ropa 
            WHEN NEW.id_categoriaproducto IN (8,9,10,11) THEN 3  -- Calzado
            ELSE 4
        END,
        1  -- ID de usuario por defecto
    );
END//
DELIMITER ;

-- Trigger para UPDATE en la tabla productos
DELIMITER //
CREATE TRIGGER trigger_sincronizar_update_productos
AFTER UPDATE ON productos
FOR EACH ROW
BEGIN
    -- Actualizar en la segunda base de datos
    UPDATE inventariodelamoda.inventario 
    SET 
        nombre = NEW.nombre,
        descripcion = NEW.descripcion,
        cantidad = NEW.cantidad,
        valor = NEW.valor_de_venta,
        id_categoria = CASE 
            WHEN NEW.id_categoriaproducto IN (1,2,3) THEN 4  -- Accesorios
            WHEN NEW.id_categoriaproducto IN (4,5,6,7) THEN 1  -- Ropa 
            WHEN NEW.id_categoriaproducto IN (8,9,10,11) THEN 3  -- Calzado
            ELSE 4
        END
    WHERE referencia = CONCAT('REF', NEW.id_productos);
END//
DELIMITER ;

-- Trigger para DELETE en la tabla productos
DELIMITER //
CREATE TRIGGER trigger_sincronizar_delete_productos
AFTER DELETE ON productos
FOR EACH ROW
BEGIN
    -- Eliminar de la segunda base de datos
    DELETE FROM inventariodelamoda.inventario 
    WHERE referencia = CONCAT('REF', OLD.id_productos);
END//
DELIMITER ;
