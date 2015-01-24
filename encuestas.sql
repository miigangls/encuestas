-- phpMyAdmin SQL Dump
-- version 4.3.8
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 31-01-2015 a las 15:26:33
-- Versión del servidor: 5.6.22
-- Versión de PHP: 5.6.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `encuestasdb`
--
CREATE DATABASE IF NOT EXISTS `encuestasdb` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `encuestasdb`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuestas`
--

DROP TABLE IF EXISTS `encuestas`;
CREATE TABLE `encuestas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pregunta` varchar(255) NOT NULL,
  `creada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `encuestas`
--

INSERT INTO `encuestas` (`id`, `pregunta`, `creada`) VALUES
(1, 'Cual es tu lenguaje de programacion favorito?', '2015-01-17 10:00:00'),
(2, 'Que framework CSS prefieres?', '2015-01-24 11:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones`
--

DROP TABLE IF EXISTS `opciones`;
CREATE TABLE `opciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `encuesta_id` int(11) NOT NULL,
  `texto` varchar(150) NOT NULL,
  `votos` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `encuesta_id` (`encuesta_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `opciones`
--

INSERT INTO `opciones` (`id`, `encuesta_id`, `texto`, `votos`) VALUES
(1, 1, 'PHP', 12),
(2, 1, 'JavaScript', 8),
(3, 1, 'Python', 5),
(4, 1, 'Java', 3),
(5, 2, 'Bootstrap', 15),
(6, 2, 'Foundation', 6),
(7, 2, 'Otro', 2);

--
-- Restricciones para las tablas volcadas
--

--
-- Filtros para la tabla `opciones`
--
ALTER TABLE `opciones`
  ADD CONSTRAINT `opciones_ibfk_1` FOREIGN KEY (`encuesta_id`) REFERENCES `encuestas` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
