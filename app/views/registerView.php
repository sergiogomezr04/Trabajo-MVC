<?php
    $title = "Registro de Usuario";
    require __DIR__ . '/layout/header.php';
?>

<main class="login-main">
    <form class="form-login" action="/registrar" method="POST" onsubmit="return validarPassword();">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($form_data['usuario'] ?? '') ?>" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="contrasenna" required>

        <label for="confirmar_password">Confirmar Contraseña:</label>
        <input type="password" id="confirmar_password" name="confirmar_contrasenna" required>

        <?php if (!empty($error)): ?>
            <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <button type="submit">Registrarse</button>
        <p>¿Ya tienes cuenta? <a href="/login">Inicia sesión aquí</a></p>
    </form>
</main>

<?php require "layout/footer.php"; ?>
