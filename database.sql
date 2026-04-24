-- =============================================
-- Sistema de Inventario - Railway MySQL
-- Ejecuta esto en el Query Editor de Railway
-- =============================================

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categoria VARCHAR(50) NOT NULL,
    fecha DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dato de ejemplo
INSERT INTO productos (nombre, precio, stock, categoria, fecha)
VALUES ('Arroz Extra', 4.50, 30, 'Granos', '2026-04-10');
