-- phpMyAdmin SQL Dump
-- version 3.5.1
-- http://www.phpmyadmin.net
--
-- Servidor: localhost
-- Tiempo de generación: 26-08-2016 a las 21:06:34
-- Versión del servidor: 5.5.24-log
-- Versión de PHP: 5.4.3

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `nortravel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transporte`
--

CREATE TABLE IF NOT EXISTS `transporte` (
  `Servicio` varchar(50) DEFAULT NULL,
  `destino` varchar(75) NOT NULL DEFAULT '',
  `costo` double DEFAULT NULL,
  `nombre` varchar(80) DEFAULT NULL,
  `agente` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`destino`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Datos de ejemplo (inventados)
--

INSERT INTO `transporte` (`Servicio`, `destino`, `costo`, `nombre`, `agente`) VALUES
('Viaje', 'Destino Ejemplo A', 200, 'Cliente Ejemplo 1', 'Agente Ejemplo 1'),
('Encomienda', 'Destino Ejemplo B', 125, 'Cliente Ejemplo 2', 'Agente Ejemplo 1'),
('Viaje', 'Destino Ejemplo C', 300, 'Cliente Ejemplo 3', 'Agente Ejemplo 2');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
