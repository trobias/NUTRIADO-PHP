-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-11-2025 a las 21:34:12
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
-- Base de datos: `nutriado`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(120) DEFAULT NULL,
  `stock` int(11) DEFAULT 100,
  `nutrientes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `precio`, `descripcion`, `imagen`, `stock`, `nutrientes`) VALUES
(4, 'Batido Proteico de Vainilla', 'Batidos', 24.99, 'Batido proteico de suero sabor vainilla... ideal post entrenamiento.', 'batido-proteico-vainilla.jpg', 20, 'Proteínas: 30g; Carbohidratos: 5g; Grasas: 2g; Calorías: 150'),
(5, 'Barritas Energéticas de Avena', 'Snacks Saludables', 12.99, 'Barritas naturales hechas con avena, miel y frutos secos.', 'barritas-avena.jpg', 50, 'Proteínas: 10g; Carbohidratos: 20g; Grasas: 5g; Calorías: 200'),
(6, 'Smoothie Verde Detox', 'Bebidas', 18.99, 'Smoothie detox con espinaca, kiwi, limón y jengibre.', 'smoothie-verde-detox.jpg', 30, 'Proteínas: 3g; Carbohidratos: 22g; Grasas: 1g; Calorías: 120'),
(7, 'Mix de Frutos Secos Premium', 'Snacks Saludables', 15.99, 'Mezcla de almendras, nueces, castañas y arándanos secos.', 'mix-frutos-secos.jpg', 40, 'Proteínas: 8g; Carbohidratos: 15g; Grasas: 10g; Calorías: 180'),
(8, 'Ensalada César Fitness', 'Comidas Preparadas', 9.99, 'Ensalada César ligera con aderezo bajo en sodio.', 'ensalada-cesar-fitness.jpg', 15, 'Proteínas: 12g; Carbohidratos: 18g; Grasas: 4g; Calorías: 160'),
(9, 'Bowl de Quinoa y Vegetales', 'Comidas Preparadas', 11.99, 'Bowl vegano con quinoa, zanahoria, maíz y brócoli.', 'bowl-quinoa-vegetales.jpg', 25, 'Proteínas: 14g; Carbohidratos: 30g; Grasas: 3g; Calorías: 200');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
