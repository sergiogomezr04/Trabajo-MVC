<?php
    $title = "Editar Tarea";
    require __DIR__ . '/../layout/header.php';
?>

<main class="contenedor-formulario">
    <h1 class="titulo-formulario">Editar Tarea</h1>
    <form action="/actualizarTarea" method="POST" class="formulario-tarea">
        <input type="hidden" name="id" value="<?= htmlspecialchars($tarea['id']) ?>">

        <label for="titulo" class="etiqueta-formulario">Título:</label>
        <input type="text" id="titulo" name="titulo" class="input-formulario"
               value="<?= htmlspecialchars($tarea['titulo']) ?>" required>

        <label for="descripcion" class="etiqueta-formulario">Descripción:</label>
        <textarea id="descripcion" name="descripcion" class="textarea-formulario" required><?= htmlspecialchars($tarea['descripcion']) ?></textarea>

        <label for="fecha_fin" class="etiqueta-formulario">Fecha de Finalización:</label>
        <input type="date" id="fecha_fin" name="fecha_fin" class="input-formulario"
               value="<?= isset($tarea['fecha_fin']) ? htmlspecialchars($tarea['fecha_fin']) : '' ?>">

        <label for="estado" class="etiqueta-formulario">Estado:</label>
        <select id="estado" name="estado" class="select-formulario">
            <option value="pendiente" <?= ($tarea['estado'] === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
            <option value="en_progreso" <?= ($tarea['estado'] === 'en_progreso') ? 'selected' : '' ?>>En Progreso</option>
            <option value="completada" <?= ($tarea['estado'] === 'completada') ? 'selected' : '' ?>>Completada</option>
            <option value="archivada" <?= ($tarea['estado'] === 'archivada') ? 'selected' : '' ?>>Archivada</option>
        </select>
        <?php if (!empty($error)): ?>
            <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <button type="submit" class="boton-enviar">Actualizar Tarea</button>
    </form>
</main>

<?php require __DIR__. '/../layout/footer.php'; ?>
