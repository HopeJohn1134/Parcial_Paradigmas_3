<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodExpress - Pedidos Online</title>
    <link rel="stylesheet" href="css/jh_estilos.css">
</head>
<body>

    <header class="jh-header">
        <div class="jh-container jh-header-content">
            <a href="index.php" class="jh-logo">🍕 FoodExpress</a>

            <button class="jh-menu-toggle" id="menuToggle" aria-label="Abrir menú">
                ☰
            </button>

            <nav id="jh-nav" class="jh-nav-menu">
                <ul>
                    <li><a href="index.php?controller=menu">Menú</a></li>

                    <li>
                        <a href="index.php?controller=carrito" class="jh-cart-link">
                            Carrito <span id="cart-count" class="jh-badge">
                                <?php
                                echo isset($_SESSION['jh_carrito']) ? array_sum(array_column($_SESSION['jh_carrito'], 'cantidad')) : 0;
                                ?>
                            </span>
                        </a>
                    </li>

                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
                            <li><a href="index.php?controller=admin"
                                    style="color: var(--jh-accent);">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="index.php?controller=auth&action=logout">Salir</a></li>
                    <?php else: ?>
                        <li><a href="index.php?controller=auth&action=login">Entrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="jh-container">