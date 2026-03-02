<?php
    $title = "Iniciar Sesión";
    require __DIR__ . '/layout/header.php';
?>

<main class="login-main">
    <form class="form-login" action="submit" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($form_data['usuario'] ?? '') ?>">

        <label for="contrasenna">Contraseña:</label>
        <input type="password" id="contrasenna" name="contrasenna">

        <?php if (!empty($error)): ?>
            <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <button type="submit">Entrar</button>

        <p>¿No tienes cuenta? <a href="/registro">Regístrate aquí</a></p>
    </form>
</main>

<?php require "layout/footer.php"; ?>
