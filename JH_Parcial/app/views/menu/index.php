<section class="jh-menu-section">
    <div class="jh-menu-header">
        <h1>Nuestro Menú</h1>
        
        <div class="jh-filters">
            <a href="index.php?controller=menu" class="jh-btn jh-btn-primary">Todos</a>
            <a href="index.php?controller=menu&categoria=1" class="jh-btn jh-btn-primary">Hamburguesas</a>
            <a href="index.php?controller=menu&categoria=2" class="jh-btn jh-btn-primary">Pizzas</a>
            <a href="index.php?controller=menu&categoria=3" class="jh-btn jh-btn-primary">Bebidas</a>
            <a href="index.php?controller=menu&categoria=4" class="jh-btn jh-btn-primary">Postres</a>
        </div>
    </div>

    <div class="jh-product-grid">
        <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $prod): ?>
                <article class="jh-product-card">
                    <div class="jh-card-image">
                        <img src="img/<?php echo htmlspecialchars($prod['imagen'] ?? 'placeholder.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($prod['nombre']); ?>">
                    </div>
                    
                    <div class="jh-card-body">
                        <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                        <p class="jh-category-tag"><?php echo htmlspecialchars($prod['nombre_categoria'] ?? 'General'); ?></p>
                        <p class="jh-description"><?php echo htmlspecialchars($prod['descripcion']); ?></p>
                        <div class="jh-price-row">
                            <span class="jh-price">$<?php echo number_format($prod['precio'], 2); ?></span>
                            
                            <button class="jh-btn jh-btn-primary" 
                                    onclick="jh_agregarAlCarrito(<?php echo $prod['id']; ?>, '<?php echo htmlspecialchars($prod['nombre']); ?>', <?php echo $prod['precio']; ?>)">
                                Agregar
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="jh-no-results">No hay productos disponibles en esta categoría.</p>
        <?php endif; ?>
    </div>
</section>