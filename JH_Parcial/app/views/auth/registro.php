<div class="jh-auth-container">
    <h2 class="jh-text-center">Crear Cuenta</h2>
    
    <?php if (isset($error)): ?>
        <div class="jh-alert jh-alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=auth&action=registro">
        <div class="jh-form-group">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="jh-form-group">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>

        <div class="jh-form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="jh-form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="jh-btn jh-btn-primary" style="width: 100%;">Registrarse</button>
    </form>

    <p class="jh-text-center" style="margin-top: 1rem;">
        ¿Ya tienes cuenta? <a href="index.php?controller=auth&action=login" class="jh-link">Inicia sesión</a>
    </p>
</div>