-- Script SQL para crear la base de datos del Panel Operativo Klase A
-- Ejecutar este script en MySQL para configurar la base de datos

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS klasea_clients;
USE klasea_clients;

-- Crear la tabla de usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `modelo_barco` varchar(50) NOT NULL,
  `imagen_unidad` varchar(255) NOT NULL,
  `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuarios de prueba
INSERT INTO `usuarios` (`nombre_completo`, `email`, `password`, `modelo_barco`, `imagen_unidad`) VALUES
('Juan Pérez', 'juan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'K42', 'assets/img/k42.jpg'),
('Ana García', 'ana@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'K77', 'assets/img/k77.jpg'),
('Carlos Rodríguez', 'carlos@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'K42', 'assets/img/k42.jpg'),
('María López', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'K64', 'assets/img/k77.jpg');

-- La contraseña para todos los usuarios de prueba es 'password'

-- Verificar que los usuarios se crearon correctamente
SELECT id, nombre_completo, email, modelo_barco, fecha_creacion FROM usuarios;

-- Mostrar información de la base de datos
SHOW TABLES;
DESCRIBE usuarios;
