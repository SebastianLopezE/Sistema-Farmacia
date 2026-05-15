-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2023 a las 07:19:38
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `farmacia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalleticket`
--

CREATE TABLE `detalleticket` (
  `foliot` int(11) NOT NULL,
  `foliot_detalle` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(9,2) NOT NULL,
  `subtotal` decimal(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `detalleticket`
--

INSERT INTO `detalleticket` (`foliot`, `foliot_detalle`, `id`, `cantidad`, `precio`, `subtotal`) VALUES
(1, 0, 2, 1, 50.00, 50.00),
(2, 2, 2, 1, 50.00, 50.00),
(3, 3, 6, 10, 37.00, 370.00),
(4, 3, 5, 20, 45.00, 900.00),
(5, 4, 3, 2, 10.50, 21.00),
(6, 5, 5, 1, 45.00, 45.00),
(7, 6, 2, 1, 50.00, 50.00),
(8, 7, 3, 2, 10.50, 21.00),
(9, 8, 4, 3, 11.00, 33.00),
(10, 8, 6, 2, 37.00, 74.00),
(11, 8, 5, 1, 45.00, 45.00),
(12, 9, 2, 10, 50.00, 500.00),
(13, 9, 3, 1, 10.50, 10.50),
(14, 9, 4, 2, 11.00, 22.00),
(15, 9, 5, 3, 45.00, 135.00),
(16, 9, 6, 4, 37.00, 148.00),
(17, 10, 3, 1, 10.50, 10.50),
(18, 10, 2, 1, 50.00, 50.00),
(19, 10, 4, 1, 11.00, 11.00),
(20, 10, 5, 1, 45.00, 45.00),
(21, 10, 6, 1, 37.00, 37.00),
(22, 11, 2, 89, 50.00, 4450.00),
(23, 12, 2, 1, 50.00, 50.00),
(24, 13, 3, 1, 10.50, 10.50),
(25, 14, 3, 1, 10.50, 10.50),
(26, 15, 3, 1, 10.50, 10.50),
(27, 15, 4, 2, 11.00, 22.00),
(28, 15, 5, 2, 45.00, 90.00),
(29, 16, 3, 3, 10.50, 31.50),
(30, 17, 2, 101, 50.00, 5050.00),
(31, 18, 2, 79, 50.00, 3950.00),
(32, 19, 2, 1, 50.00, 50.00),
(33, 20, 2, 1, 50.00, 50.00),
(34, 21, 2, 80, 50.00, 4000.00);

--
-- Disparadores `detalleticket`
--
DELIMITER $$
CREATE TRIGGER `1` AFTER INSERT ON `detalleticket` FOR EACH ROW BEGIN
	DECLARE stock INT;
	SELECT cantidad INTO stock FROM producto WHERE id = new.id;
	IF (new.cantidad <= stock) THEN
		UPDATE producto SET cantidad=cantidad-new.cantidad WHERE id=new.id;
	END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `numempleado` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `apellidopat` varchar(60) NOT NULL,
  `apellidomat` varchar(60) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`numempleado`, `nombre`, `apellidopat`, `apellidomat`, `correo`, `telefono`) VALUES
(7, 'jesus', 'Lopez', 'Estrada', 'jesus@gmailcom', '6671229025');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` decimal(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id`, `descripcion`, `cantidad`, `precio`) VALUES
(2, 'Aspirina ', 100, 50.00),
(3, 'Paracetamol', 100, 10.50),
(4, 'Loratadina', 100, 11.00),
(5, 'Naproxeno', 100, 45.00),
(6, 'Ampicilina', 100, 37.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ticketfolio`
--

CREATE TABLE `ticketfolio` (
  `foliot` int(11) NOT NULL,
  `fecha` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `ticketfolio`
--

INSERT INTO `ticketfolio` (`foliot`, `fecha`) VALUES
(1, '2023-12-04 22:40:27'),
(2, '2023-12-04 22:46:15'),
(3, '2023-12-04 22:59:18'),
(4, '2023-12-09 10:39:27'),
(5, '2023-12-09 10:40:17'),
(6, '2023-12-09 11:05:27'),
(7, '2023-12-09 11:08:58'),
(8, '2023-12-09 11:22:30'),
(9, '2023-12-09 11:49:39'),
(10, '2023-12-09 12:03:37'),
(11, '2023-12-09 15:03:04'),
(12, '2023-12-09 15:03:40'),
(13, '2023-12-10 11:46:35'),
(14, '2023-12-10 11:48:22'),
(15, '2023-12-10 11:49:59'),
(16, '2023-12-10 22:39:20'),
(17, '2023-12-10 22:48:40'),
(18, '2023-12-10 23:12:17'),
(19, '2023-12-10 23:13:27'),
(20, '2023-12-10 23:14:18'),
(21, '2023-12-10 23:16:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `correo` varchar(60) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `contrasena` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`correo`, `nombre`, `contrasena`) VALUES
('prueba', 'ernesto', '123'),
('admin', 'Sebastian ', '123');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalleticket`
--
ALTER TABLE `detalleticket`
  ADD PRIMARY KEY (`foliot`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD UNIQUE KEY `numempleado` (`numempleado`);

--
-- Indices de la tabla `ticketfolio`
--
ALTER TABLE `ticketfolio`
  ADD PRIMARY KEY (`foliot`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalleticket`
--
ALTER TABLE `detalleticket`
  MODIFY `foliot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `numempleado` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ticketfolio`
--
ALTER TABLE `ticketfolio`
  MODIFY `foliot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
