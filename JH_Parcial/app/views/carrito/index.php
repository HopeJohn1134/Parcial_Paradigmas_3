<div class="jh-container jh-menu-section">
    <h2 class="jh-text-center" style="margin-bottom: 2rem;">Tu Carrito de Compras</h2>

    <?php if (empty($carrito)): ?>
        <div class="jh-alert" style="text-align: center;">
            <p>Tu carrito está vacío.</p>
            <a href="index.php" class="jh-btn jh-btn-primary"
                style="margin-top: 1rem; display: inline-block;">Ir al Menú</a>
        </div>
    <?php else: ?>

        <div style="overflow-x: auto;">
            <table
                style="width: 100%; border-collapse: collapse; background: white; box-shadow: var(--jh-shadow);">
                <thead>
                    <tr style="background-color: var(--jh-secondary); color: white;">
                        <th style="padding: 1rem;">Producto</th>
                        <th style="padding: 1rem;">Precio Unit.</th>
                        <th style="padding: 1rem;">Cantidad</th>
                        <th style="padding: 1rem;">Subtotal</th>
                        <th style="padding: 1rem;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carrito as $item): ?>
                        <tr style="border-bottom: 1px solid var(--jh-gray); text-align: center;">
                            <td style="padding: 1rem; text-align: left;">
                                <?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td style="padding: 1rem;">$<?php echo number_format($item['precio'], 2); ?>
                            </td>
                            <td style="padding: 1rem; font-weight: bold;"><?php echo $item['cantidad']; ?>
                            </td>
                            <td style="padding: 1rem;">
                                $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></td>
                            <td style="padding: 1rem;">
                                <a href="index.php?controller=carrito&action=delete&id=<?php echo $item['id']; ?>"
                                    style="color: red; text-decoration: none; font-weight: bold;">
                                    X
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; flex-wrap: wrap;">

            <a href="index.php?controller=carrito&action=clear" class="jh-link"
                style="color: red;">Vaciar Carrito</a>

            <div style="text-align: right;">
                <h3>Total: <span
                        style="color: var(--jh-primary);">$<?php echo number_format($totalPagar, 2); ?></span>
                </h3>

                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <form action="index.php?controller=carrito&action=finalizar" method="POST">
                        <button type="submit" class="jh-btn jh-btn-primary"
                            style="margin-top: 1rem; font-size: 1.1rem;">
                            Confirmar Pedido
                        </button>
                    </form>
                <?php else: ?>
                    <p style="margin-top: 1rem;">
                        <a href="index.php?controller=auth&action=login" class="jh-link">Inicia sesión</a>
                        para finalizar la compra.
                    </p>
                <?php endif; ?>
            </div>
        </div>

    <?php endif; ?>
</div>