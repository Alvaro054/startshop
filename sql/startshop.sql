-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 20:04:00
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
-- Base de datos: `startshop`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Electrónica', 'Cámaras, sonido y tecnología'),
(2, 'Moda', 'Ropa y complementos'),
(3, 'Deporte', 'Material deportivo y aire libre'),
(4, 'Camisetas y tops', 'Camisetas, polos, tops y prendas ligeras para el día a día.'),
(5, 'Camisas y blusas', 'Camisas y blusas de distintos cortes y tejidos para ocasiones casuales y formales.'),
(6, 'Pantalones', 'Vaqueros, chinos, joggers y pantalones para diferentes estilos y ocasiones.'),
(7, 'Vestidos y monos', 'Vestidos y monos para looks diarios, celebraciones y ocasiones especiales.'),
(8, 'Faldas', 'Faldas cortas, largas y plisadas para combinar en cualquier temporada.'),
(9, 'Sudaderas y chándales', 'Sudaderas y conjuntos cómodos para el tiempo libre y el uso diario.'),
(10, 'Jerséis y cárdigans', 'Prendas de punto y abrigo ligero para los días más frescos.'),
(11, 'Chaquetas y abrigos', 'Chaquetas, cazadoras, chalecos y abrigos para protegerte del frío y la lluvia.'),
(12, 'Ropa deportiva', 'Prendas cómodas, transpirables y flexibles para entrenar y moverte.'),
(13, 'Ropa de baño', 'Bañadores y bikinis para disfrutar de la piscina y la playa.'),
(14, 'Ropa de dormir', 'Pijamas y prendas suaves diseñadas para descansar con comodidad.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(150) NOT NULL,
  `email` varchar(254) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_recepcion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id`, `nombre`, `apellidos`, `email`, `mensaje`, `fecha_recepcion`) VALUES
(1, 'prueba', 'prueba', 'prueba@example.com', 'comentario de prueba', '2026-12-03 16:55:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `estado` enum('pendiente','pagado','enviado','cancelado','entregado') NOT NULL DEFAULT 'pendiente',
  `direccion` varchar(255) NOT NULL,
  `telefono` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `fecha`, `total`, `estado`, `direccion`, `telefono`) VALUES
(1, 2, '2026-11-02 11:11:27', 141.00, 'enviado', 'Paseo de los Estudiantes s/n, 02071 Albacete', '600000000'),
(2, 2, '2026-12-03 18:50:07', 42.50, 'entregado', 'calle falsa 123', '123456789');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_lineas`
--

CREATE TABLE `pedido_lineas` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `producto_id` int(10) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_unitario` decimal(10,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_lineas`
--

INSERT INTO `pedido_lineas` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 1, 1, 110.50),
(2, 1, 2, 1, 30.50),
(3, 2, 6, 1, 42.50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(10) UNSIGNED NOT NULL,
  `referencia` varchar(50) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(10,2) UNSIGNED NOT NULL,
  `precio_rebajado` decimal(10,2) UNSIGNED DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `valoracion` decimal(2,1) UNSIGNED NOT NULL DEFAULT 0.0,
  `imagen` varchar(255) DEFAULT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `categoria_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `referencia`, `nombre`, `precio`, `precio_rebajado`, `descripcion`, `valoracion`, `imagen`, `stock`, `activo`, `categoria_id`) VALUES
(1, 'SKU: BST-001', 'Cámara fotográfica Canon', 150.50, 110.50, 'La cámara Canon EOS R50 es uno de nuestros productos destacados por estas características: Cámara mirrorless Canon EOS R50 compacta y ligera; Sensor APS-C de 24,2 MP para fotos nítidas; Vídeo 4K UHD 30p con sobremuestreo de 6K; Enfoque automático rápido con Dual Pixel CMOS; Pantalla táctil flexible de ángulo variable; y Conectividad WiFi y Bluetooth para compartir fácil.', 4.5, 'product-1.jpg', 10, 1, 1),
(2, 'SKU: BST-002', 'Sudadera NIKE', 40.50, 30.50, 'Este modelo de sudadera de la marca Nike es ideal para los días más casual o deportivos. Modelo diseñado con un tejido suave y agradable que favorece la comodidad. Cuenta con acabados elásticos para un ajuste perfecto.', 5.0, 'product-2.jpg', 25, 1, 2),
(3, 'SKU: BST-003', 'Botas treking Quechua', 60.00, NULL, 'Esta bota ligera cuenta con un preciso sistema de cordones que proporciona comodidad y sujeción en todo tipo de terrenos con poca pendiente.', 3.5, NULL, 8, 1, 3),
(4, 'SKU: BST-004', 'Pala de pádel Kuikma', 40.00, NULL, 'La Kuikma PR190 tiene forma redonda para un mayor control, peso entre 301-320 gramos y balance bajo para ganar en manejabilidad. Composición en fibra de vidrio y espuma Eva que aumenta el punto dulce.', 3.0, NULL, 15, 1, 3),
(5, 'ROP-0000', 'Sudadera con capucha', 34.95, 29.95, 'Sudadera de algodón con capucha y bolsillo delantero', 4.6, 'p0.png', 10, 1, 9),
(6, 'ROP-0001', 'Vaqueros slim fit', 42.50, NULL, 'Vaqueros de corte ajustado y tejido elástico', 4.4, 'p1.png', 2, 1, 6),
(7, 'ROP-0002', 'Camisa de lino', 32.90, 27.90, 'Camisa de lino de manga larga con botones', 4.2, 'p2.png', 10, 1, 5),
(8, 'ROP-0003', 'Abrigo acolchado', 89.99, 74.99, 'Abrigo de invierno con forro térmico', 4.8, 'p3.png', 10, 1, 11),
(9, 'ROP-0004', 'Vestido midi', 45.00, 39.00, 'Vestido de largo midi y tejido fluido', 4.5, 'p4.png', 10, 1, 7),
(10, 'ROP-0005', 'Falda plisada', 29.99, NULL, 'Falda de cintura elástica y pliegues', 4.0, 'p5.png', 10, 1, 8),
(11, 'ROP-0006', 'Polo de algodón', 21.95, 17.95, 'Polo de manga corta con cuello clásico', 4.3, 'p6.png', 10, 1, 4),
(12, 'ROP-0007', 'Pantalón chino', 38.00, NULL, 'Pantalón chino recto con bolsillos', 4.1, 'p7.png', 10, 1, 6),
(13, 'ROP-0008', 'Jersey de punto', 36.50, 30.00, 'Jersey de punto fino con cuello redondo', 4.7, 'p8.png', 10, 1, 10),
(14, 'ROP-0009', 'Blusa floral', 26.90, NULL, 'Blusa ligera con estampado floral', 4.1, 'p9.png', 10, 1, 5),
(15, 'ROP-0010', 'Cardigan largo', 39.95, 34.95, 'Cárdigan abierto de punto y manga larga', 4.4, 'p10.png', 10, 1, 10),
(16, 'ROP-0011', 'Pantalón palazzo', 35.90, NULL, 'Pantalón ancho de caída fluida', 4.3, 'p11.png', 10, 1, 6),
(17, 'ROP-0012', 'Camisa de cuadros', 31.90, 26.90, 'Camisa de franela con estampado de cuadros', 4.2, 'p12.png', 10, 1, 5),
(18, 'ROP-0013', 'Vestido camisero', 49.90, NULL, 'Vestido con botones y cinturón ajustable', 4.5, 'p13.png', 10, 1, 7),
(19, 'ROP-0014', 'Falda vaquera', 28.95, 23.95, 'Falda corta de tejido denim', 4.0, 'p14.png', 10, 1, 8),
(20, 'ROP-0015', 'Jersey de cuello alto', 41.00, NULL, 'Jersey cálido de cuello alto', 4.6, 'p15.png', 10, 1, 10),
(21, 'ROP-0016', 'Blazer entallada', 69.95, 59.95, 'Americana de corte entallado y solapas', 4.7, 'p16.png', 10, 1, 11),
(22, 'ROP-0017', 'Camiseta estampada', 16.95, NULL, 'Camiseta de algodón con estampado frontal', 4.1, 'p17.png', 10, 1, 4),
(23, 'ROP-0018', 'Camiseta de tirantes', 11.50, 8.99, 'Top de tirantes para el verano', 3.7, 'p18.png', 10, 1, 4),
(24, 'ROP-0019', 'Bermudas cargo', 27.99, 23.99, 'Bermudas con bolsillos laterales', 4.3, 'p19.png', 10, 1, 6),
(25, 'ROP-0020', 'Leggings deportivos', 25.90, NULL, 'Leggings elásticos de cintura alta', 4.6, 'p20.png', 10, 1, 12),
(26, 'ROP-0021', 'Chándal completo', 55.00, 45.00, 'Conjunto de sudadera y pantalón deportivo', 4.4, 'p21.png', 10, 1, 9),
(27, 'ROP-0022', 'Chaqueta vaquera', 54.95, 47.95, 'Cazadora denim con botones metálicos', 4.7, 'p22.png', 10, 1, 11),
(28, 'ROP-0023', 'Chaleco acolchado', 44.90, NULL, 'Chaleco ligero con relleno térmico', 4.2, 'p23.png', 10, 1, 11),
(29, 'ROP-0024', 'Pijama de algodón', 29.50, 24.50, 'Pijama de dos piezas de tacto suave', 4.5, 'p24.png', 10, 1, 14),
(30, 'ROP-0025', 'Bañador de hombre', 23.95, NULL, 'Bañador de secado rápido con cintura ajustable', 4.0, 'p25.png', 10, 1, 13),
(31, 'ROP-0026', 'Bikini de dos piezas', 34.90, 28.90, 'Bikini con tirantes regulables', 4.1, 'p26.png', 10, 1, 13),
(32, 'ROP-0027', 'Top corto', 19.99, NULL, 'Top corto de manga corta y algodón', 4.0, 'p27.png', 10, 1, 4),
(33, 'ROP-0028', 'Mono largo', 58.90, 49.90, 'Mono de pantalón largo con cintura marcada', 4.6, 'p28.png', 10, 1, 7),
(34, 'ROP-0029', 'Pantalón jogger', 32.50, NULL, 'Pantalón de felpa con puños elásticos', 4.5, 'p29.png', 10, 1, 6),
(35, 'ROP-0030', 'Sudadera sin capucha', 30.00, 24.99, 'Sudadera de cuello redondo y tejido suave', 4.3, 'p30.png', 10, 1, 9),
(36, 'ROP-0031', 'Vestido de fiesta', 79.90, 69.90, 'Vestido elegante de corte recto', 4.7, 'p31.png', 10, 1, 7),
(37, 'ROP-0032', 'Camisa de manga corta', 24.90, NULL, 'Camisa ligera con cuello y botones', 4.0, 'p32.png', 10, 1, 5),
(38, 'ROP-0033', 'Falda larga', 34.50, 28.50, 'Falda larga de tejido vaporoso', 4.2, 'p33.png', 10, 1, 8),
(39, 'ROP-0034', 'Pantalón de vestir', 46.90, NULL, 'Pantalón formal de pinzas y corte recto', 4.5, 'p34.png', 10, 1, 6),
(40, 'ROP-0035', 'Cazadora impermeable', 79.90, 69.90, 'Cazadora con capucha resistente a la lluvia', 4.7, 'p35.png', 10, 1, 11),
(41, 'ROP-0036', 'Vestido de punto', 44.90, NULL, 'Vestido de punto elástico con manga larga', 4.4, 'p36.png', 10, 1, 7),
(42, 'ROP-0037', 'Short deportivo', 20.90, 16.90, 'Pantalón corto transpirable para entrenar', 4.2, 'p37.png', 10, 1, 12),
(43, 'ROP-0038', 'Gabardina clásica', 85.00, 75.00, 'Gabardina ligera con cinturón y botones', 4.8, 'p38.png', 10, 1, 11),
(44, 'ROP-0039', 'Cuerpo de encaje', 27.50, NULL, 'Body de encaje con cierre inferior', 4.1, 'p39.png', 10, 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `created_at`) VALUES
(1, 'Administrador', 'admin@startshop.com', '$2y$10$ZsBi/E.Pwv/fYuiM8L.DZus41tNAxFoNmrDHfcp6fLoDuGFrU3YK6', 'admin', '2026-12-02 11:11:27'),
(2, 'Cliente Demo', 'cliente@startshop.com', '$2y$10$BA.n4hTgxa8HbKBDzDYTveUuggu8itkCfcNJMigg2nScXFwchn6bm', 'cliente', '2026-12-02 11:11:27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_categorias_nombre` (`nombre`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `pedido_lineas`
--
ALTER TABLE `pedido_lineas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_lineas_pedido` (`pedido_id`),
  ADD KEY `ix_lineas_producto` (`producto_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_productos_referencia` (`referencia`),
  ADD KEY `ix_productos_categoria` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_usuarios_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pedido_lineas`
--
ALTER TABLE `pedido_lineas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedido_lineas`
--
ALTER TABLE `pedido_lineas`
  ADD CONSTRAINT `fk_lineas_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lineas_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
