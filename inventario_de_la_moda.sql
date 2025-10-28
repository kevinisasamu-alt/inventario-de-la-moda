-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-10-2025 a las 00:29:09
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inventario_de_la_moda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caract_produc`
--

CREATE TABLE `caract_produc` (
  `id_caract_produc` int(11) NOT NULL,
  `tipo_de_tela` varchar(150) NOT NULL,
  `precio` double NOT NULL,
  `color` varchar(150) NOT NULL,
  `genero` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoriaedad`
--

CREATE TABLE `categoriaedad` (
  `id_categoriaedad` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categoriaedad`
--

INSERT INTO `categoriaedad` (`id_categoriaedad`, `nombre`) VALUES
(2, 'Niños');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoriaproducto`
--

CREATE TABLE `categoriaproducto` (
  `id_categoriaproducto` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categoriaproducto`
--

INSERT INTO `categoriaproducto` (`id_categoriaproducto`, `nombre`) VALUES
(1, 'camisa'),
(2, 'camisetas'),
(3, 'Pantalones'),
(4, 'Blusas'),
(5, 'Collares y dijes'),
(6, 'Pulseras'),
(7, 'Anillos'),
(8, 'Zapatos'),
(9, 'Tenis'),
(10, 'Botas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `despachos`
--

CREATE TABLE `despachos` (
  `id_despacho` int(11) NOT NULL,
  `fecha_despacho` datetime DEFAULT current_timestamp(),
  `direccion_entrega` varchar(500) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `total_productos` int(11) NOT NULL,
  `total_unidades` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'Pendiente',
  `fecha_entrega` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `despachos`
--

INSERT INTO `despachos` (`id_despacho`, `fecha_despacho`, `direccion_entrega`, `observaciones`, `total_productos`, `total_unidades`, `valor_total`, `usuario`, `estado`, `fecha_entrega`) VALUES
(1, '2025-09-30 14:42:49', 'casa mia', '', 1, 2, 10000.00, 'kevinf19', 'Pendiente', NULL),
(2, '2025-09-30 14:53:12', 'casa mia', '', 1, 2, 502.00, 'kevinf19', 'Pendiente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `despacho_detalle`
--

CREATE TABLE `despacho_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_despacho` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `despacho_detalle`
--

INSERT INTO `despacho_detalle` (`id_detalle`, `id_despacho`, `id_producto`, `nombre_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 18, 'dije', 2, 5000.00, 10000.00),
(2, 2, 23, 'arbol de la vida', 2, 251.00, 502.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estilo`
--

CREATE TABLE `estilo` (
  `id_estilo` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `estilo`
--

INSERT INTO `estilo` (`id_estilo`, `nombre`) VALUES
(1, 'Blusa Clasica'),
(2, 'Blusa oversize'),
(5, 'Unico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inicio_ciudad`
--

CREATE TABLE `inicio_ciudad` (
  `idCiudad` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `codigoPostal` varchar(15) NOT NULL,
  `idDepartamento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `inicio_ciudad`
--

INSERT INTO `inicio_ciudad` (`idCiudad`, `nombre`, `codigoPostal`, `idDepartamento`) VALUES
(1, 'Rionegro', '2222222', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inicio_departamento`
--

CREATE TABLE `inicio_departamento` (
  `idDepartamento` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `codigoPostal` varchar(15) NOT NULL,
  `idPais` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `inicio_departamento`
--

INSERT INTO `inicio_departamento` (`idDepartamento`, `nombre`, `codigoPostal`, `idPais`) VALUES
(1, 'Antioquia', '2222222', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inicio_pais`
--

CREATE TABLE `inicio_pais` (
  `idPais` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `codigoPostal` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `inicio_pais`
--

INSERT INTO `inicio_pais` (`idPais`, `nombre`, `codigoPostal`) VALUES
(1, 'Colombia', '50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inicio_usuario`
--

CREATE TABLE `inicio_usuario` (
  `id` int(11) NOT NULL,
  `nombreApellido` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_ciudad` int(11) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `rol` varchar(20) NOT NULL,
  `login` varchar(20) NOT NULL,
  `clave` text NOT NULL,
  `fechaCreacion` datetime NOT NULL,
  `fechaModificacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `inicio_usuario`
--

INSERT INTO `inicio_usuario` (`id`, `nombreApellido`, `email`, `id_ciudad`, `telefono`, `rol`, `login`, `clave`, `fechaCreacion`, `fechaModificacion`) VALUES
(1, 'Administrador General', 'admin@example.com', 1, '0000000000', 'admin', 'admin', '$2y$10$wKaMXXq9rdwBob5rRoU2FeggbgyYBV1Vy36h/qM46Guah7FJjZt4K', '2025-06-10 22:18:54', '2025-06-10 22:18:54'),
(5, 'Isabel Zuluaga', 'izlo@gmail.com', 1, '3126076387', 'admin', 'isabel', '$2y$10$fE2y6hgMPWvYnJcPeskhSuNjQqhKvoy5hJcNIFs5Qg4a0E4S2nXb6', '2025-06-11 00:08:59', '2025-06-11 00:08:59'),
(6, 'Kevin Yesid Fernández Marulanda', 'k270409f@gmail.com', 1, '3235086552', 'admin', 'kevinf19', '$2y$10$BXIbmAciOpz7R4v5Op9GjeyW2oLZFOzCzh4Bs9tsZ80wogIKMfyZO', '2025-06-11 00:12:35', '2025-06-11 00:12:35'),
(7, 'Samuel Castro Tabares', 'samu98castro@gmail.com', 1, '3147286684', 'admin', 'samu25', '$2y$10$/bdGjnxFU8FP4tl.LnKMLeB9Hvd/oxLi9AbH7Q0ny8ViMQZLrmJC2', '2025-06-11 00:16:00', '2025-06-11 00:16:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `url_foto` varchar(200) NOT NULL,
  `descripcion` text NOT NULL,
  `cantidad` int(11) NOT NULL,
  `valor_de_compra` double NOT NULL,
  `valor_de_venta` double NOT NULL,
  `id_categoriaproducto` int(200) NOT NULL,
  `id_categoriaedad` int(200) NOT NULL,
  `id_estilo` int(200) NOT NULL,
  `id_tallas` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `url_foto`, `descripcion`, `cantidad`, `valor_de_compra`, `valor_de_venta`, `id_categoriaproducto`, `id_categoriaedad`, `id_estilo`, `id_tallas`) VALUES
(18, 'dije', 'imagenes/68c08c7c7c0a7_CollarAmandoelHalo.png', 'nada', 3, 2000, 5000, 5, 2, 1, 26),
(19, 'producto2', 'imagenes/68c0a2f1dd741_CollarCoraznElevado.png', 'fdfdf', 3, 23233, 4343434, 1, 2, 1, 25),
(20, 'producto3', 'imagenes/68c0a352cc9e7_CollarconPendienteCrculosEntrelazadosFamiliaPorSiempre.png', 'wdsds', 2, 323232, 32323, 1, 2, 1, 25),
(23, 'arbol de la vida', 'imagenes/68d59160e4630_rboldelaVidaPandora.png', 'dije', 18, 200, 251, 5, 2, 1, 6),
(25, 'Camisa Casual Azul', 'https://ejemplo.com/imagen1.jpg', 'Camisa casual de algodón color azul 2', 150, 15000, 25000, 4, 2, 1, 6),
(26, 'Zapatos Deportivos', 'https://ejemplo.com/imagen2.jpg', 'Zapatos deportivos para correr', 30, 45000, 75000, 4, 2, 1, 6),
(27, 'Zapatos Deportivos 2', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 3', 90, 45000, 75000, 4, 2, 1, 6),
(28, 'Zapatos Deportivos 3', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 4', 90, 45001, 75001, 4, 2, 1, 6),
(29, 'Zapatos Deportivos 4', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 5', 90, 45002, 75002, 4, 2, 1, 6),
(30, 'Zapatos Deportivos 5', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 6', 90, 45003, 75003, 4, 2, 1, 6),
(31, 'Zapatos Deportivos 6', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 7', 90, 45004, 75004, 4, 2, 1, 6),
(32, 'Zapatos Deportivos 7', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 8', 90, 45005, 75005, 4, 2, 1, 6),
(33, 'Zapatos Deportivos 8', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 9', 90, 45006, 75006, 4, 2, 1, 6),
(34, 'Zapatos Deportivos 9', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 10', 90, 45007, 75007, 4, 2, 1, 6),
(35, 'Zapatos Deportivos 10', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 11', 90, 45008, 75008, 4, 2, 1, 6),
(36, 'Zapatos Deportivos 11', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 12', 90, 45009, 75009, 4, 2, 1, 6),
(37, 'Zapatos Deportivos 12', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 13', 90, 45010, 75010, 4, 2, 1, 6),
(38, 'Zapatos Deportivos 13', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 14', 90, 45011, 75011, 4, 2, 1, 6),
(39, 'Zapatos Deportivos 14', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 15', 90, 45012, 75012, 4, 2, 1, 6),
(40, 'Zapatos Deportivos 15', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 16', 90, 45013, 75013, 4, 2, 1, 6),
(41, 'Zapatos Deportivos 16', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 17', 90, 45014, 75014, 4, 2, 1, 6),
(42, 'Zapatos Deportivos 17', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 18', 90, 45015, 75015, 4, 2, 1, 6),
(43, 'Zapatos Deportivos 18', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 19', 90, 45016, 75016, 4, 2, 1, 6),
(44, 'Zapatos Deportivos 19', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 20', 90, 45017, 75017, 4, 2, 1, 6),
(45, 'Zapatos Deportivos 20', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 21', 90, 45018, 75018, 4, 2, 1, 6),
(46, 'Zapatos Deportivos 21', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 22', 90, 45019, 75019, 4, 2, 1, 6),
(47, 'Zapatos Deportivos 22', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 23', 90, 45020, 75020, 4, 2, 1, 6),
(48, 'Zapatos Deportivos 23', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 24', 90, 45021, 75021, 4, 2, 1, 6),
(49, 'Zapatos Deportivos 24', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 25', 90, 45022, 75022, 4, 2, 1, 6),
(50, 'Zapatos Deportivos 25', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 26', 90, 45023, 75023, 4, 2, 1, 6),
(51, 'Zapatos Deportivos 26', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 27', 90, 45024, 75024, 4, 2, 1, 6),
(52, 'Zapatos Deportivos 27', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 28', 90, 45025, 75025, 4, 2, 1, 6),
(53, 'Zapatos Deportivos 28', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 29', 90, 45026, 75026, 4, 2, 1, 6),
(54, 'Zapatos Deportivos 29', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 30', 90, 45027, 75027, 4, 2, 1, 6),
(55, 'Zapatos Deportivos 30', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 31', 90, 45028, 75028, 4, 2, 1, 6),
(56, 'Zapatos Deportivos 31', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 32', 90, 45029, 75029, 4, 2, 1, 6),
(57, 'Zapatos Deportivos 32', 'https://ejemplo.com/imagen2.jpg', 'Camisa casual de algodón color azul 33', 90, 45030, 75030, 4, 2, 1, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tallas`
--

CREATE TABLE `tallas` (
  `id_tallas` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `id_categoriaproducto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tallas`
--

INSERT INTO `tallas` (`id_tallas`, `nombre`, `id_categoriaproducto`) VALUES
(6, '4', 2),
(7, '6', 2),
(8, '8', 2),
(9, '10', 2),
(10, '12', 2),
(11, '14', 2),
(12, '16', 2),
(20, '26', 2),
(21, '28', 2),
(22, '30', 1),
(23, '32', 2),
(24, '34', 2),
(25, '36', 2),
(26, '38', 2),
(27, '40', 2),
(28, '42', 2),
(29, '44', 8),
(30, 'Unico', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caract_produc`
--
ALTER TABLE `caract_produc`
  ADD PRIMARY KEY (`id_caract_produc`);

--
-- Indices de la tabla `categoriaedad`
--
ALTER TABLE `categoriaedad`
  ADD PRIMARY KEY (`id_categoriaedad`);

--
-- Indices de la tabla `categoriaproducto`
--
ALTER TABLE `categoriaproducto`
  ADD PRIMARY KEY (`id_categoriaproducto`);

--
-- Indices de la tabla `despachos`
--
ALTER TABLE `despachos`
  ADD PRIMARY KEY (`id_despacho`),
  ADD KEY `idx_fecha` (`fecha_despacho`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `despacho_detalle`
--
ALTER TABLE `despacho_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `idx_despacho` (`id_despacho`),
  ADD KEY `idx_producto` (`id_producto`);

--
-- Indices de la tabla `estilo`
--
ALTER TABLE `estilo`
  ADD PRIMARY KEY (`id_estilo`);

--
-- Indices de la tabla `inicio_ciudad`
--
ALTER TABLE `inicio_ciudad`
  ADD PRIMARY KEY (`idCiudad`),
  ADD KEY `idDepartamento` (`idDepartamento`);

--
-- Indices de la tabla `inicio_departamento`
--
ALTER TABLE `inicio_departamento`
  ADD PRIMARY KEY (`idDepartamento`),
  ADD KEY `idPais` (`idPais`);

--
-- Indices de la tabla `inicio_pais`
--
ALTER TABLE `inicio_pais`
  ADD PRIMARY KEY (`idPais`);

--
-- Indices de la tabla `inicio_usuario`
--
ALTER TABLE `inicio_usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ciudad` (`id_ciudad`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoriaproducto` (`id_categoriaproducto`),
  ADD KEY `id_categoriaedad` (`id_categoriaedad`),
  ADD KEY `id_estilo` (`id_estilo`),
  ADD KEY `id_tallas` (`id_tallas`);

--
-- Indices de la tabla `tallas`
--
ALTER TABLE `tallas`
  ADD PRIMARY KEY (`id_tallas`),
  ADD KEY `id_categoriaproducto` (`id_categoriaproducto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caract_produc`
--
ALTER TABLE `caract_produc`
  MODIFY `id_caract_produc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categoriaedad`
--
ALTER TABLE `categoriaedad`
  MODIFY `id_categoriaedad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `categoriaproducto`
--
ALTER TABLE `categoriaproducto`
  MODIFY `id_categoriaproducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `despachos`
--
ALTER TABLE `despachos`
  MODIFY `id_despacho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `despacho_detalle`
--
ALTER TABLE `despacho_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estilo`
--
ALTER TABLE `estilo`
  MODIFY `id_estilo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `inicio_ciudad`
--
ALTER TABLE `inicio_ciudad`
  MODIFY `idCiudad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `inicio_departamento`
--
ALTER TABLE `inicio_departamento`
  MODIFY `idDepartamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `inicio_pais`
--
ALTER TABLE `inicio_pais`
  MODIFY `idPais` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `inicio_usuario`
--
ALTER TABLE `inicio_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT de la tabla `tallas`
--
ALTER TABLE `tallas`
  MODIFY `id_tallas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `inicio_ciudad`
--
ALTER TABLE `inicio_ciudad`
  ADD CONSTRAINT `inicio_ciudad_ibfk_1` FOREIGN KEY (`idDepartamento`) REFERENCES `inicio_departamento` (`idDepartamento`);

--
-- Filtros para la tabla `inicio_departamento`
--
ALTER TABLE `inicio_departamento`
  ADD CONSTRAINT `inicio_departamento_ibfk_1` FOREIGN KEY (`idPais`) REFERENCES `inicio_pais` (`idPais`);

--
-- Filtros para la tabla `inicio_usuario`
--
ALTER TABLE `inicio_usuario`
  ADD CONSTRAINT `inicio_usuario_ibfk_1` FOREIGN KEY (`id_ciudad`) REFERENCES `inicio_ciudad` (`idCiudad`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_categoriaedad`) REFERENCES `categoriaedad` (`id_categoriaedad`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`id_estilo`) REFERENCES `estilo` (`id_estilo`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `productos_ibfk_4` FOREIGN KEY (`id_tallas`) REFERENCES `tallas` (`id_tallas`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `productos_ibfk_5` FOREIGN KEY (`id_categoriaproducto`) REFERENCES `categoriaproducto` (`id_categoriaproducto`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `tallas`
--
ALTER TABLE `tallas`
  ADD CONSTRAINT `tallas_ibfk_1` FOREIGN KEY (`id_categoriaproducto`) REFERENCES `categoriaproducto` (`id_categoriaproducto`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
