-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS ldb_usuarios (
  ldb_id INT AUTO_INCREMENT PRIMARY KEY,
  ldb_nombre VARCHAR(100) NOT NULL,
  ldb_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 29-10-2025 a las 23:07:06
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
-- Base de datos: `ldb_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ldb_albumes`
--

CREATE TABLE `ldb_albumes` (
  `ldb_id` int(11) NOT NULL,
  `ldb_nombre` varchar(50) NOT NULL,
  `ldb_artista` varchar(50) NOT NULL,
  `ldb_genero` varchar(50) NOT NULL,
  `ldb_portada` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ldb_canciones`
--

CREATE TABLE `ldb_canciones` (
  `ldb_id` int(11) NOT NULL,
  `ldb_titulo` varchar(50) NOT NULL,
  `ldb_album_id` int(11) NOT NULL,
  `ldb_duracion` time NOT NULL,
  `ldb_archivo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ldb_favoritos`
--

CREATE TABLE `ldb_favoritos` (
  `ldb_id` int(11) NOT NULL,
  `ldb_cancion_id` int(11) NOT NULL,
  `ldb_usuario_id` int(11) NOT NULL,
  FOREIGN KEY (`ldb_usuario_id`) REFERENCES ldb_usuarios(ldb_id),
  FOREIGN KEY (`ldb_cancion_id`) REFERENCES ldb_canciones(ldb_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ldb_albumes`
--
ALTER TABLE `ldb_albumes`
  ADD PRIMARY KEY (`ldb_id`);

--
-- Indices de la tabla `ldb_favoritos`
--
ALTER TABLE `ldb_favoritos`
  ADD PRIMARY KEY (`ldb_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ldb_albumes`
--
ALTER TABLE `ldb_albumes`
  MODIFY `ldb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ldb_favoritos`
--
ALTER TABLE `ldb_favoritos`
  MODIFY `ldb_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
