<div class="jh-container jh-menu-section">
    <div class="jh-header-content" style="margin-bottom: 2rem;">
        <h2>Panel de Administración</h2>
        <a href="index.php?controller=admin&action=crear" class="jh-btn jh-btn-primary">
            + Nuevo Producto
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table
            style="width: 100%; border-collapse: collapse; background: white; box-shadow: var(--jh-shadow);">
            <thead>
                <tr style="background-color: var(--jh-secondary); color: white;">
                    <th style="padding: 1rem; text-align: left;">Imagen</th>
                    <th style="padding: 1rem; text-align: left;">Nombre</th>
                    <th style="padding: 1rem; text-align: left;">Categoría</th>
                    <th style="padding: 1rem; text-align: left;">Precio</th>
                    <th style="padding: 1rem; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $prod): ?>
                    <tr style="border-bottom: 1px solid var(--jh-gray);">
                        <td style="padding: 0.5rem;">
                            <img src="img/<?php echo htmlspecialchars($prod['imagen']); ?>" alt="img"
                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td style="padding: 0.5rem;"><?php echo htmlspecialchars($prod['nombre']); ?>
                        </td>
                        <td style="padding: 0.5rem;">
                            <?php echo htmlspecialchars($prod['nombre_categoria']); ?></td>
                        <td style="padding: 0.5rem;">$<?php echo number_format($prod['precio'], 2); ?>
                        </td>
                        <td style="padding: 0.5rem; text-align: center;">
                            <a href="index.php?controller=admin&action=eliminar&id=<?php echo $prod['id']; ?>"
                                class="jh-link" style="color: red; margin-left: 10px;"
                                onclick="return confirm('¿Estás seguro de eliminar este producto?');">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>