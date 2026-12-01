SET NAMES utf8mb4;

DROP TABLE IF EXISTS detalle_prestamo;
DROP TABLE IF EXISTS prestamos;
DROP TABLE IF EXISTS libros;
DROP TABLE IF EXISTS generos;
DROP TABLE IF EXISTS lectores;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE `generos` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(60) UNIQUE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `autores` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `biografia` varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `libros` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `titulo` varchar(120) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT 0,
  `autor_id` int NOT NULL,
  `genero_id` int NOT NULL,
  `portada` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `lectores` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) UNIQUE NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `usuarios` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) UNIQUE NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `prestamos` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `lector_id` int NOT NULL,
  `fecha_prestamo` datetime NOT NULL DEFAULT (CURRENT_TIMESTAMP),
  `fecha_devolucion` datetime,
  `estado` ENUM ('activo', 'devuelto', 'vencido', 'cancelado') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `detalles_prestamo` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `prestamo_id` int NOT NULL,
  `libro_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `libros` ADD FOREIGN KEY (`autor_id`) REFERENCES `autores` (`id`);

ALTER TABLE `libros` ADD FOREIGN KEY (`genero_id`) REFERENCES `generos` (`id`);

ALTER TABLE `prestamos` ADD FOREIGN KEY (`lector_id`) REFERENCES `lectores` (`id`);

ALTER TABLE `detalles_prestamo` ADD FOREIGN KEY (`prestamo_id`) REFERENCES `prestamos` (`id`) ON DELETE CASCADE;

ALTER TABLE `detalles_prestamo` ADD FOREIGN KEY (`libro_id`) REFERENCES `libros` (`id`);
