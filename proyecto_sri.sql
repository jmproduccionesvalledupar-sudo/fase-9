-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-04-2026 a las 05:54:21
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto_sri`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_bodegas`
--

CREATE TABLE `info_bodegas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_bodegas`
--

INSERT INTO `info_bodegas` (`id`, `nombre`, `direccion`, `telefono`, `correo`) VALUES
(8888, 'Bodega Billy novena', 'calle 56', '3114555578', 'billynovena@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_pdv`
--

CREATE TABLE `info_pdv` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `identificacion_tributaria` varchar(50) NOT NULL,
  `tipo_identificacion` varchar(50) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_pdv`
--

INSERT INTO `info_pdv` (`id`, `nombre`, `direccion`, `telefono`, `correo`, `identificacion_tributaria`, `tipo_identificacion`, `fecha_creacion`) VALUES
(2222, 'Billy novena', 'carrera 6 #7a-48', '3225317010', 'billynovena@gmail.com', '900854785', 'contribuyente', '2026-04-07 03:00:08'),
(856541, 'Billy Guatapuri', 'C.C. Guatapuri segundo piso local 504', '3114555578', 'billyguatapuri@gmail.com', '900854785', 'contribuyente', '2026-04-07 03:21:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_proveedores`
--

CREATE TABLE `info_proveedores` (
  `id` int(11) NOT NULL,
  `nombre_empresa` varchar(150) NOT NULL,
  `tipo_identificacion` varchar(50) NOT NULL,
  `numero_identificacion` varchar(50) NOT NULL,
  `tipo_regimen` varchar(50) NOT NULL,
  `representante_legal` varchar(150) NOT NULL,
  `telefono_compras` varchar(20) DEFAULT NULL,
  `correo_compras` varchar(100) DEFAULT NULL,
  `telefono_contabilidad` varchar(20) DEFAULT NULL,
  `correo_contabilidad` varchar(100) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_proveedores`
--

INSERT INTO `info_proveedores` (`id`, `nombre_empresa`, `tipo_identificacion`, `numero_identificacion`, `tipo_regimen`, `representante_legal`, `telefono_compras`, `correo_compras`, `telefono_contabilidad`, `correo_contabilidad`, `direccion`, `fecha_creacion`) VALUES
(1, 'salsam', 'NIT', '900995445', 'Simplificado', 'Daniel Martinez', '3225317010', 'comprassalsam@gmail.com', '3225317010', 'contabilidadsalsam@gmail.com', 'calle 56', '2026-04-07 03:32:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_puntos_produccion`
--

CREATE TABLE `info_puntos_produccion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_puntos_produccion`
--

INSERT INTO `info_puntos_produccion` (`id`, `nombre`, `direccion`, `telefono`, `correo`) VALUES
(77777, 'Produc. Billy novena', 'calle 56', '3114555578', 'produccionmayales@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `tipo_documento` varchar(50) DEFAULT NULL,
  `numero_documento` varchar(50) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `rol`, `nombres`, `apellidos`, `cargo`, `tipo_documento`, `numero_documento`, `telefono`, `correo`) VALUES
(1, 'Jefferson_Marbello', '$2y$10$jXBFR0sodS6UteZVKrAUIOtkiL5mwMKwGXkcxYxSRJxAwP.Ki/yDq', 'Administrador', 'Jerf', 'Marbello', 'Compras', 'Cédula', '1065613853', '3225317010', 'jmproduccionesvalledupar@gmail.com'),
(2, 'Juan_marbello', '$2y$10$1.dwv6wYulxq1TmCXap4ZuDlmw178bai2Gdn1e9W2NHP8xnOfiInq', 'Administrador', 'Juan', 'Marbelllo Perez', 'Lider compras', 'Cédula', '10656789457', '322587456', 'billynovena@gmail.com');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `info_bodegas`
--
ALTER TABLE `info_bodegas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `info_pdv`
--
ALTER TABLE `info_pdv`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `info_proveedores`
--
ALTER TABLE `info_proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `info_puntos_produccion`
--
ALTER TABLE `info_puntos_produccion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `numero_documento` (`numero_documento`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `info_bodegas`
--
ALTER TABLE `info_bodegas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8889;

--
-- AUTO_INCREMENT de la tabla `info_pdv`
--
ALTER TABLE `info_pdv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=856542;

--
-- AUTO_INCREMENT de la tabla `info_proveedores`
--
ALTER TABLE `info_proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `info_puntos_produccion`
--
ALTER TABLE `info_puntos_produccion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77778;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
