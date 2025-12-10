-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-12-2025 a las 19:57:28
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
-- Base de datos: `gestion_centros_de_belleza`
--

-- --------------------------------------------------------



CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `clientes` (`id`, `nombre`, `telefono`, `email`, `fecha_registro`) VALUES
(1, 'Lucia Guerrero', '8097808183', 'luciaguerrero45@gmail.com', '2025-10-11 20:09:17'),
(2, 'Julio Cedano', '8296753456', 'juliocedano@gmail.com', '2025-10-12 20:33:52'),
(3, 'Jose Pereyra', '8095546789', 'josepereyra@gmail.com', '2025-10-13 18:16:41'),
(4, 'Rosanny', '8097654876', 'rosannyruiz34@gmail.com', '2025-11-22 22:28:00'),
(5, 'Jeury Mercedes', '8097653456', 'jeurymercedes23@gmail.com', '2025-11-24 01:02:36'),
(6, 'Maria Cedano', '8096753421', 'mariacedano899@gmail.com', '2025-11-24 20:45:32'),
(7, 'Berenirdaaaaaaa', '8097808183', 'aaaberenirdaruizcedano@gmail.com', '2025-11-29 03:11:59'),
(8, 'Cumpleaños de Rosannyrrrr', '8296753456', 'hjherenirdaruizcedano@gmail.com', '2025-11-29 03:13:32'),
(9, 'Berenirdappppppppp', '8097800000', 'ytujyurterenirdaruizcedano@gmail.com', '2025-11-29 04:02:57'),
(10, 'Jose Guerrero', '8097653489', 'joseguerrero34@gmail.com', '2025-12-01 19:36:14');



CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `servicio_id` int(11) NOT NULL,
  `monto` decimal(10,2) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp(),
  `reservacion_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `pagos` (`id`, `cliente_id`, `servicio_id`, `monto`, `metodo_pago`, `fecha_pago`, `reservacion_id`) VALUES
(1, 2, 0, 500.00, 'Transferencia', '2025-10-13 18:24:46', NULL),
(2, 1, 0, 500.00, 'Efectivo', '2025-10-20 02:47:13', NULL),
(3, 1, 0, 33333.00, 'Tarjeta', '2025-10-20 03:37:13', NULL),
(4, 1, 0, 0.00, 'Efectivo', '2025-11-22 21:59:14', NULL),
(5, 1, 0, 0.00, 'Efectivo', '2025-11-22 21:59:22', NULL),
(6, 2, 0, 0.00, 'Transferencia', '2025-11-22 22:00:45', NULL),
(7, 3, 0, 0.00, 'Tarjeta', '2025-11-22 22:02:33', NULL),
(8, 2, 0, 0.00, 'Efectivo', '2025-11-22 22:05:04', NULL),
(9, 3, 0, 0.00, 'Efectivo', '2025-11-22 22:08:26', NULL),
(10, 1, 38, 500.00, 'Efectivo', '2025-11-22 22:19:27', NULL),
(11, 2, 13, 350.00, 'Tarjeta', '2025-11-22 22:19:44', NULL),
(12, 4, 14, 200.00, 'Efectivo', '2025-11-22 22:28:46', NULL),
(13, 1, 13, 350.00, 'Tarjeta', '2025-11-24 19:39:39', NULL),
(14, 1, 12, 600.00, 'Efectivo', '2025-11-24 20:32:10', NULL),
(15, 1, 10, 400.00, 'Efectivo', '2025-11-29 03:08:44', NULL),
(16, 3, 10, 400.00, 'Transferencia', '2025-11-29 03:09:00', NULL),
(17, 1, 13, 350.00, 'Tarjeta', '2025-11-29 04:01:48', NULL),
(18, 1, 38, 500.00, 'Tarjeta', '2025-12-01 19:34:12', NULL),
(19, 2, 0, 1550.00, 'Efectivo', '2025-12-08 01:24:29', NULL),
(20, 4, 0, 2000.00, 'Efectivo', '2025-12-08 02:52:01', NULL),
(21, 3, 0, 1200.00, 'Efectivo', '2025-12-08 03:41:28', NULL),
(22, 4, 0, 1700.00, 'Tarjeta', '2025-12-08 18:36:00', NULL);





CREATE TABLE `pago_servicios` (
  `id` int(11) NOT NULL,
  `pago_id` int(11) NOT NULL,
  `servicio_id` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `reservaciones` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `servicio_id` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `reservaciones` (`id`, `cliente_id`, `servicio_id`, `fecha`, `hora`) VALUES
(1, 1, 18, '2025-10-14', '13:00:00'),
(2, 1, 38, '2025-10-14', '02:00:00'),
(3, 1, 36, '2025-10-20', '10:00:00'),
(4, 2, 10, '2025-10-20', '11:00:00'),
(5, 1, 33, '2025-10-15', '02:15:00'),
(6, 1, 11, '2025-10-23', '03:20:00'),
(7, 1, 34, '2025-10-27', '04:20:00'),
(8, 2, 35, '2025-10-08', '05:20:00'),
(9, 2, 35, '2025-10-08', '05:20:00'),
(10, 1, 35, '2025-10-06', '01:20:00'),
(11, 1, 10, '2025-10-06', '03:24:00'),
(12, 1, 34, '2025-10-16', '02:22:00'),
(13, 1, 34, '2025-10-02', '01:22:00'),
(14, 4, 14, '2025-11-23', '19:28:00'),
(15, 1, 11, '2025-11-25', '03:00:00'),
(16, 1, 11, '2025-11-25', '03:00:00'),
(17, 1, 11, '2025-11-25', '03:00:00'),
(18, 2, 11, '2025-11-26', '05:00:00'),
(19, 1, 18, '2025-11-29', '04:00:00'),
(20, 3, 15, '2025-11-27', '10:00:00'),
(21, 1, 14, '2025-11-25', '11:00:00'),
(22, 1, 38, '2025-12-02', '10:00:00'),
(23, 2, NULL, '2025-12-08', '12:00:00'),
(24, 2, NULL, '2025-12-08', '12:00:00'),
(25, 4, NULL, '2025-12-09', '02:00:00'),
(26, 4, NULL, '2025-12-17', '01:35:00'),
(27, 3, NULL, '2025-12-15', '01:44:00'),
(28, 4, NULL, '2025-12-08', '16:00:00'),
(29, 4, NULL, '2025-12-08', '16:00:00');



CREATE TABLE `reservacion_servicios` (
  `id` int(11) NOT NULL,
  `reservacion_id` int(11) NOT NULL,
  `servicio_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `reservacion_servicios` (`id`, `reservacion_id`, `servicio_id`) VALUES
(1, 23, 17),
(2, 23, 16),
(3, 23, 15),
(4, 24, 11),
(5, 24, 18),
(6, 24, 17),
(7, 25, 32),
(8, 25, 27),
(9, 25, 28),
(10, 25, 31),
(11, 26, 44),
(12, 26, 45),
(13, 27, 33),
(14, 27, 12),
(15, 27, 14),
(16, 28, 33),
(17, 28, 35),
(18, 28, 38),
(19, 29, 33),
(20, 29, 35),
(21, 29, 38);



CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `nombre_servicio` varchar(100) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `servicios` (`id`, `nombre_servicio`, `tipo`, `precio`) VALUES
(1, 'Corte de cabello femenino', 'Salón', 600.00),
(2, 'Coloración completa', 'Salón', 1200.00),
(3, 'Mechas o reflejos', 'Salón', 1400.00),
(4, 'Peinado y secado profesional', 'Salón', 500.00),
(5, 'Tratamiento capilar hidratante', 'Salón', 900.00),
(6, 'Lavado de cabello con líneas', 'Salón', 700.00),
(7, 'Alisado permanente', 'Salón', 1800.00),
(8, 'Botox capilar', 'Salón', 1500.00),
(9, 'Keratina', 'Salón', 1700.00),
(10, 'Corte clásico masculino', 'Barbería', 400.00),
(11, 'Corte degradado (Fade)', 'Barbería', 500.00),
(12, 'Corte con diseño o líneas', 'Barbería', 600.00),
(13, 'Afeitado con vapor y toalla caliente', 'Barbería', 350.00),
(14, 'Perfilado de cejas', 'Barbería', 200.00),
(15, 'Tinte de barba o cabello', 'Barbería', 300.00),
(16, 'Mascarilla facial negra', 'Barbería', 250.00),
(17, 'Tratamiento capilar para hombres', 'Barbería', 600.00),
(18, 'Limpieza facial básica', 'Barbería', 450.00),
(19, 'Masaje relajante', 'Spa', 1500.00),
(20, 'Masaje descontracturante', 'Spa', 1800.00),
(21, 'Exfoliación corporal completa', 'Spa', 1300.00),
(22, 'Baño de vapor o sauna', 'Spa', 800.00),
(23, 'Terapia con piedras calientes', 'Spa', 1600.00),
(24, 'Tratamiento facial hidratante', 'Spa', 1000.00),
(25, 'Terapia aromática', 'Spa', 900.00),
(26, 'Masaje de pies y piernas', 'Spa', 700.00),
(27, 'Depilación de cejas con pinza', 'Depilación', 300.00),
(28, 'Depilación con cera en axilas', 'Depilación', 400.00),
(29, 'Depilación de brazos', 'Depilación', 500.00),
(30, 'Depilación de piernas completas', 'Depilación', 800.00),
(31, 'Depilación de bikini', 'Depilación', 700.00),
(32, 'Depilación de rostro completo', 'Depilación', 600.00),
(33, 'Tintado de cejas', 'Cejas y pestañas', 400.00),
(34, 'Diseño de cejas con hilo', 'Cejas y pestañas', 350.00),
(35, 'Lifting de pestañas', 'Cejas y pestañas', 800.00),
(36, 'Colocación de pestañas pelo a pelo', 'Cejas y pestañas', 1200.00),
(37, 'Colocación de pestañas en tira', 'Cejas y pestañas', 600.00),
(38, 'Retoque de pestañas', 'Cejas y pestañas', 500.00),
(39, 'Manicura clásica', 'Centro de uñas', 400.00),
(40, 'Pedicura spa', 'Centro de uñas', 500.00),
(41, 'Aplicación de acrílico', 'Centro de uñas', 900.00),
(42, 'Relleno de acrílico', 'Centro de uñas', 700.00),
(43, 'Uñas gelish', 'Centro de uñas', 800.00),
(44, 'Decoración artística de uñas', 'Centro de uñas', 500.00),
(45, 'Retiro de acrílico', 'Centro de uñas', 300.00),
(46, 'Esmaltado semipermanente', 'Centro de uñas', 400.00),
(47, 'Manicura rusa', 'Centro de uñas', 600.00);



CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(50) DEFAULT NULL,
  `contrasena` varchar(255) DEFAULT NULL,
  `rol` varchar(20) DEFAULT 'empleado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `usuarios` (`id`, `nombre_usuario`, `contrasena`, `rol`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b', 'administrador'),
(3, 'luz', '827ccb0eea8a706c4c34a16891f84e7b', 'empleado');


ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`);


ALTER TABLE `pago_servicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pago_id` (`pago_id`),
  ADD KEY `servicio_id` (`servicio_id`);


ALTER TABLE `reservaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `servicio_id` (`servicio_id`);


ALTER TABLE `reservacion_servicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservacion_id` (`reservacion_id`),
  ADD KEY `servicio_id` (`servicio_id`);


ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);


ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;


ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;



ALTER TABLE `pago_servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `reservaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;


ALTER TABLE `reservacion_servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;


ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;


ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;



ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);



ALTER TABLE `pago_servicios`
  ADD CONSTRAINT `pago_servicios_ibfk_1` FOREIGN KEY (`pago_id`) REFERENCES `pagos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pago_servicios_ibfk_2` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`) ON DELETE CASCADE;


ALTER TABLE `reservaciones`
  ADD CONSTRAINT `reservaciones_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `reservaciones_ibfk_2` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`);



ALTER TABLE `reservacion_servicios`
  ADD CONSTRAINT `reservacion_servicios_ibfk_1` FOREIGN KEY (`reservacion_id`) REFERENCES `reservaciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservacion_servicios_ibfk_2` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
