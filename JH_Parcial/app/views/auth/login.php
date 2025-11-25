<div class="jh-auth-container">
    <h2 class="jh-text-center">Iniciar Sesión</h2>
    
    <?php if (isset($error)): ?>
        <div class="jh-alert jh-alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=auth&action=login">
        <div class="jh-form-group">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>
        
        <div class="jh-form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="jh-btn jh-btn-primary" style="width: 100%;">Entrar</button>
    </form>
    
    <p class="jh-text-center" style="margin-top: 1rem;">
        ¿No tienes cuenta? <a href="index.php?controller=auth&action=registro" class="jh-link">Regístrate aquí</a>
    </p>
</div>