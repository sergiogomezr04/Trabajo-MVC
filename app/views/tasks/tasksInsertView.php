<?php
    $title = "Crear Tarea";
    require __DIR__ . '/../layout/header.php';
?>

<main class="contenedor-formulario">
    <h1 class="titulo-formulario">Insertar Nueva Tarea</h1>
    <form action="/insertar" method="POST" class="formulario-tarea">
        <label for="titulo" class="etiqueta-formulario">Título:</label>
        <input type="text" id="titulo" name="titulo" class="input-formulario"
               value="<?= htmlspecialchars($form_data['titulo'] ?? '') ?>" required>

        <label for="descripcion" class="etiqueta-formulario">Descripción:</label>
        <textarea id="descripcion" name="descripcion" class="textarea-formulario" required><?= htmlspecialchars($form_data['descripcion'] ?? '') ?></textarea>

        <label for="fecha_fin" class="etiqueta-formulario">Fecha de Finalización:</label>
        <input type="date" id="fecha_fin" name="fecha_fin" class="input-formulario"
               value="<?= htmlspecialchars($form_data['fecha_fin'] ?? '') ?>">

        <label for="estado" class="etiqueta-formulario">Estado:</label>
        <select id="estado" name="estado" class="select-formulario">
            <option value="pendiente" <?= (isset($form_data['estado']) && $form_data['estado'] === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
            <option value="en_progreso" <?= (isset($form_data['estado']) && $form_data['estado'] === 'en_progreso') ? 'selected' : '' ?>>En Progreso</option>
            <option value="completada" <?= (isset($form_data['estado']) && $form_data['estado'] === 'completada') ? 'selected' : '' ?>>Completada</option>
            <option value="archivada" <?= (isset($form_data['estado']) && $form_data['estado'] === 'archivada') ? 'selected' : '' ?>>Archivada</option>
        </select>

        <?php if (!empty($error)): ?>
            <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <button type="submit" class="boton-enviar">Guardar Tarea</button>
    </form>
</main>

<?php require __DIR__ . "/../layout/footer.php"; ?>
