-- Versión simplificada sin foreign keys (usar si hay problemas con las relaciones)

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
    fecha_entrega DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para almacenar los detalles de cada despacho
CREATE TABLE IF NOT EXISTS despacho_detalle (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_despacho INT NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(255) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_fecha ON despachos(fecha_despacho);
CREATE INDEX idx_estado ON despachos(estado);
CREATE INDEX idx_despacho ON despacho_detalle(id_despacho);
CREATE INDEX idx_producto ON despacho_detalle(id_producto);
