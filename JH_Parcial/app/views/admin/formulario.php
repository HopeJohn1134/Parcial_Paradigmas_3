<div class="jh-auth-container" style="max-width: 600px;">
    <h2 class="jh-text-center">Nuevo Producto</h2>

    <?php if (isset($error)): ?>
        <div class="jh-alert jh-alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=admin&action=crear"
        enctype="multipart/form-data">

        <div class="jh-form-group">
            <label>Nombre del Producto</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="jh-form-group">
            <label>Categoría</label>
            <select name="categoria_id" required>
                <option value="">Seleccione una opción...</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="jh-form-group">
            <label>Descripción</label>
            <input type="text" name="descripcion" required>
        </div>

        <div class="jh-form-group">
            <label>Precio ($)</label>
            <input type="number" step="0.01" name="precio" required>
        </div>

        <div class="jh-form-group">
            <label>Imagen</label>
            <input type="file" name="imagen" accept="image/*">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 1rem;">
            <button type="submit" class="jh-btn jh-btn-primary" style="flex: 1;">Guardar
                Producto</button>
            <a href="index.php?controller=admin" class="jh-btn"
                style="background: var(--jh-gray); text-decoration: none; color: black;">Cancelar</a>
        </div>
    </form>
</div>