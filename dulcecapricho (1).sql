-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-11-2025 a las 05:36:05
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
-- Base de datos: `dulcecapricho`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(6, 27, 14, 1, 40000.00),
(7, 28, 13, 1, 32000.00),
(8, 29, 7, 1, 60000.00),
(9, 29, 2, 1, 10000.00),
(10, 29, 1, 2, 12000.00),
(11, 30, 2, 1, 10000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id_pago` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id_pago`, `id_pedido`, `metodo_pago`, `monto`, `fecha_pago`) VALUES
(1, 26, 'Visa', 10000.00, '2025-11-12 03:31:50'),
(2, 27, 'MasterCard', 40000.00, '2025-11-12 03:51:42'),
(3, 28, 'MasterCard', 32000.00, '2025-11-12 03:52:49'),
(4, 29, 'Mercado Pago', 94000.00, '2025-11-12 03:58:20'),
(5, 30, 'MasterCard', 10000.00, '2025-11-12 04:19:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `estado` varchar(20) DEFAULT 'pagado',
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_usuario`, `total`, `metodo_pago`, `estado`, `fecha_pedido`) VALUES
(1, 1, 0.00, '', 'Pagado', '2025-11-11 03:03:19'),
(2, 1, 0.00, '', 'Pagado', '2025-11-11 03:03:58'),
(3, 1, 0.00, '', 'Pagado', '2025-11-11 03:04:03'),
(4, 1, 0.00, '', 'Pagado', '2025-11-11 03:05:30'),
(5, 1, 0.00, '', 'Pagado', '2025-11-11 03:05:47'),
(6, 1, 35000.00, '', 'Pagado', '2025-11-11 03:55:48'),
(7, 1, 35000.00, '', 'Pagado', '2025-11-11 03:56:12'),
(8, 1, 35000.00, '', 'Pagado', '2025-11-11 03:56:35'),
(9, 1, 35000.00, '', 'Pagado', '2025-11-11 04:03:14'),
(10, 1, 35000.00, '', 'Pagado', '2025-11-11 04:04:07'),
(11, 1, 35000.00, '', 'Pagado', '2025-11-11 04:04:14'),
(12, 1, 35000.00, '', 'Pagado', '2025-11-11 04:04:38'),
(13, 1, 35000.00, '', 'Pagado', '2025-11-11 18:31:50'),
(14, 1, 35000.00, '', 'Pagado', '2025-11-11 18:39:59'),
(15, 1, 35000.00, '', 'Pagado', '2025-11-11 18:40:05'),
(16, 1, 35000.00, '', 'Pagado', '2025-11-11 18:44:33'),
(17, 1, 35000.00, '', 'Pagado', '2025-11-11 18:44:36'),
(18, 1, 35000.00, '', 'Pagado', '2025-11-11 18:46:40'),
(19, 1, 10000.00, '', 'Pagado', '2025-11-11 18:47:46'),
(20, 1, 10000.00, '', 'Pagado', '2025-11-11 18:48:33'),
(21, 1, 10000.00, '', 'Pagado', '2025-11-11 18:51:35'),
(22, 1, 60000.00, '', 'Pagado', '2025-11-11 18:53:16'),
(23, 1, 35000.00, '', 'Pagado', '2025-11-11 18:55:22'),
(24, 1, 35000.00, '', 'Pagado', '2025-11-12 02:10:28'),
(25, 1, 12000.00, '', 'Pagado', '2025-11-12 03:04:37'),
(26, 1, 10000.00, 'Visa', 'Pagado', '2025-11-12 03:31:50'),
(27, 1, 40000.00, 'MasterCard', 'Pagado', '2025-11-12 03:51:42'),
(28, 1, 32000.00, 'MasterCard', 'Pagado', '2025-11-12 03:52:49'),
(29, 1, 94000.00, 'Mercado Pago', 'Pagado', '2025-11-12 03:58:20'),
(30, 1, 10000.00, 'MasterCard', 'Pagado', '2025-11-12 04:19:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `descripcion`, `precio`, `stock`, `imagen`) VALUES
(1, 'Muffins de Chocolate', 'Tortas y Dulces', 'Esponjosos y llenos de cacao, perfectos para un momento dulce.', 12000.00, 20, 'assets/muffins.jpg'),
(2, 'Cookies con Chispitas', 'Galletas', 'Crujientes por fuera, suaves por dentro. El clásico favorito.', 10000.00, 30, 'assets/cookies.jpg'),
(3, 'Red Velvet', 'Tortas', 'Bizcochuelo rojo aterciopelado con crema de queso. Elegancia en cada bocado.', 35000.00, 8, 'assets/redvelvet.jpg'),
(4, 'Cheesecake de Frutilla', 'Postres', 'Base crocante y cubierta de frutillas frescas. Refrescante y delicioso.', 28000.00, 10, 'assets/chesee.jpg'),
(5, 'Brownies Tentación', 'Brownies', 'Intensos en chocolate con nueces tostadas. Un vicio irresistible.', 15000.00, 15, 'assets/brownies.jpg'),
(6, 'Combo Dulce Capricho', 'Combos', '6 Muffins + 6 Cookies + 4 Brownies', 30000.00, 10, 'assets/combo1.jpg'),
(7, 'Combo Cumpleaños Feliz', 'Combos', '1 Red Velvet + 12 Muffins + 12 Cookies', 60000.00, 5, 'assets/combo2.jpg'),
(8, 'Combo Amor y Dulzura', 'Combos', '1 Cheesecake + 6 Brownies + 6 Muffins', 45000.00, 8, 'assets/combo3.jpg'),
(9, 'Budín de Almendras Sin T.A.C.C', 'Especiales', 'Suave y húmedo, elaborado con harina de almendras y endulzado naturalmente.', 18000.00, 12, 'assets/budin-almendra.jpg'),
(10, 'Tarta de Manzana Light', 'Especiales', 'Base integral sin gluten con manzanas frescas y endulcorante apto para diabéticos.', 20000.00, 10, 'assets/tarta-manzana.jpg'),
(11, 'Cheesecake Light', 'Especiales', 'Versión sin azúcar y sin gluten, con queso descremado y frutillas frescas.', 25000.00, 8, 'assets/cheesecake-light.jpg'),
(12, 'Brownies Saludables', 'Especiales', 'Hechos con cacao amargo, sin harina de trigo y sin azúcar añadida.', 16000.00, 10, 'assets/brownies-saludables.jpg'),
(13, 'Combo Saludable Delicia', 'Combos Especiales', '1 Budín de Almendras + 6 Brownies Saludables', 32000.00, 6, 'assets/combo-salud1.jpg'),
(14, 'Combo Sin Culpa', 'Combos Especiales', '1 Cheesecake Light + 1 Tarta de Manzana Light', 40000.00, 6, 'assets/combo-salud2.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `email`, `contrasena`) VALUES
(1, 'sol', 'solljcq@gmail.com', '$2y$10$sZcE8J0vTw47HmVHFJpA8OTFKkTcbdU4oR53OxWSEeMkALCTOtx.G');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_pedido` (`id_pedido`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
