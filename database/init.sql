-- Crear base de datos
CREATE DATABASE IF NOT EXISTS inventario;
USE inventario;

-- Crear tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    cantidad INT NOT NULL DEFAULT 0,
    precio DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(50),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo
INSERT INTO productos (nombre, descripcion, cantidad, precio, categoria) VALUES
('Laptop HP', 'Laptop HP 15.6 pulgadas', 5, 599.99, 'Electrónica'),
('Monitor LG', 'Monitor LG 24 pulgadas 1080p', 8, 199.99, 'Electrónica'),
('Teclado Mecánico', 'Teclado mecánico RGB', 15, 89.99, 'Accesorios'),
('Mouse Logitech', 'Mouse inalámbrico', 20, 29.99, 'Accesorios'),
('Cable USB', 'Cable USB 3.0 tipo C', 50, 9.99, 'Cables');
