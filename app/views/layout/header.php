<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href= "../css/style.css">
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <title><?php print($title) ?></title>
</head>
<header>
    <h1><?= $title ?? "Gestión de Eventos" ?></h1>
    <?php if (!isset($title) || $title !== "Iniciar Sesión" && $title !== "Registro de Usuario" && $title !== "Error 404" ): ?>
        <div>
            <?php if ($usuario): ?>
                <span>Bienvenido, <?php echo($usuario) ?></span>
            <?php endif ?>
        </div>
        <nav>
            <a href="/">Inicio</a>
            <a href="/tareas">Tareas</a>
            <a href="/sobre-mi">Sobre mi</a>
            <a href="/contacto">Contacto</a>
            <a href="/cerrarSesion">Cerrar Sesión</a>
        </nav>
    <?php endif; ?>
</header>
<body>
