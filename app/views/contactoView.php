<?php
    $title = "Contacto";
    require __DIR__ . '/layout/header.php';
?>
<main class="contenedor-contacto">
    <h2 class="titulo-contacto">Contáctanos</h2>
    <p class="descripcion-contacto">Si tienes alguna consulta, completa el siguiente formulario y nos pondremos en contacto contigo.</p>
    
    <form class="formulario-contacto" action="/" method="post">
        <label for="nombre" class="etiqueta-contacto">Nombre:</label>
        <input type="text" id="nombre" name="nombre" class="input-contacto" required>
        
        <label for="email" class="etiqueta-contacto">Correo Electrónico:</label>
        <input type="email" id="email" name="email" class="input-contacto" required>
        
        <label for="mensaje" class="etiqueta-contacto">Mensaje:</label>
        <textarea id="mensaje" name="mensaje" class="textarea-contacto" rows="5" required></textarea>
        
        <button type="submit" class="boton-contacto">Enviar Mensaje</button>
    </form>
</main>
<?php
    require "layout/footer.php";
?>