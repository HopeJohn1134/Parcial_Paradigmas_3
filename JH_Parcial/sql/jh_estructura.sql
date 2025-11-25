CREATE DATABASE IF NOT EXISTS jh_recuperatorio;
USE jh_recuperatorio;
-- Tabla de Usuarios
CREATE TABLE
    jh_usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        usuario VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL, -- hash o encriptado
        rol ENUM ('cliente', 'admin') DEFAULT 'cliente',
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
-- Tabla de Categorías
CREATE TABLE
    jh_categorias (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(50) NOT NULL);
-- Tabla de Productos
CREATE TABLE
    jh_productos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        descripcion TEXT,
        precio DECIMAL(10, 2) NOT NULL,
        imagen VARCHAR(255), -- ruta imagen
        categoria_id INT,
        FOREIGN KEY (categoria_id) REFERENCES jh_categorias (id) ON DELETE SET NULL
    );
-- Tabla de Pedidos
CREATE TABLE
    jh_pedidos (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, fecha DATETIME DEFAULT CURRENT_TIMESTAMP, total DECIMAL(10, 2) NOT NULL, estado ENUM ('pendiente', 'completado', 'cancelado') DEFAULT 'pendiente', FOREIGN KEY (usuario_id) REFERENCES jh_usuarios (id));
-- 5. Detalles del Pedido (Que se compró exactamente)
CREATE TABLE
    jh_detalles_pedido (id INT AUTO_INCREMENT PRIMARY KEY, pedido_id INT NOT NULL, producto_id INT NOT NULL, cantidad INT NOT NULL, precio_unitario DECIMAL(10, 2) NOT NULL, FOREIGN KEY (pedido_id) REFERENCES jh_pedidos (id) ON DELETE CASCADE, FOREIGN KEY (producto_id) REFERENCES jh_productos (id));