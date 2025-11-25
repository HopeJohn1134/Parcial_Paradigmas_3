USE jh_recuperatorio;
-- Categorías
INSERT INTO
    jh_categorias (nombre)
VALUES
    ('Hamburguesas'),
    ('Pizzas'),
    ('Bebidas'),
    ('Postres');
-- Usuarios
INSERT INTO
    jh_usuarios (nombre, usuario, email, password, rol)
VALUES
    ('Administrador', 'admin', 'admin@foodexpress.com', '$2y$12$XgKJ2qea5ZAuiXqTaFCBLeZtXLe7UKhasRaNnJpPq39tzb1pR1YA2', 'admin'), -- pass: admin123
    ('Pepito Fernandez', 'PepitoF', 'pepitof@email.com', '$2y$12$luT1vRDGm8JFndwRxCIuIeDjJbhk2jRT4RwJxflPMZKowzg/qvin.', 'cliente');
-- pass: pepitof
-- cliente
-- Productos
INSERT INTO
    jh_productos (nombre, descripcion, precio, categoria_id, imagen)
VALUES
    ('Hamburguesa Clásica', 'Carne, lechuga, tomate y queso', 8500.00, 1, 'burger_clasica.jpg'),
    ('Hamburguesa Doble', 'Doble carne, bacon y cheddar', 10500.00, 1, 'burger_doble.jpg'),
    ('Pizza Muzzarella', 'Salsa de tomate y mucha muzzarella', 9000.00, 2, 'pizza_muzza.jpg'),
    ('Pizza Napolitana', 'Con rodajas de tomate y ajo', 9500.00, 2, 'pizza_napo.jpg'),
    ('Pizza Especial', 'Jamón, morrones y aceitunas', 11000.00, 2, 'pizza_esp.jpg'),
    ('Coca Cola 1.5L', 'Botella de 1.5 litros', 2500.00, 3, 'coca.jpg'),
    ('Cerveza Artesanal', 'Pinta de cerveza rubia', 3000.00, 3, 'cerveza.jpg'),
    ('Agua Mineral', 'Sin gas 500ml', 1500.00, 3, 'agua.jpg'),
    ('Helado de Chocolate', '2 bochas de helado premium', 4000.00, 4, 'helado.jpg'),
    ('Flan Casero', 'Con dulce de leche y crema', 3500.00, 4, 'flan.jpg');