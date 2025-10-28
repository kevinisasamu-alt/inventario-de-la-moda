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
