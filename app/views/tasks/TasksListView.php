<?php
    $title = "Tareas";
    require __DIR__ . '/../layout/header.php';
?>

<main class="task-list-container">
    <h1 class="task-list-title">Lista de Tareas</h1>
    <a href="/crearTarea" class="task-add-button">Añadir Tarea</a>

    <table class="task-table">
        <thead>
            <tr>
                <th class="task-header">ID</th>
                <th class="task-header">Título</th>
                <th class="task-header">Descripción</th>
                <th class="task-header">Estado</th>
                <th class="task-header">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tareas)): ?>
                <tr>
                    <td colspan="5" class="task-no-tasks">No existen tareas</td>
                </tr>
            <?php else: ?>
                <?php foreach ($tareas as $tarea): ?>
                    <tr class="task-row">
                        <td class="task-id"><?= htmlspecialchars($tarea['id']) ?></td>
                        <td class="task-title"><?= htmlspecialchars($tarea['titulo']) ?></td>
                        <td class="task-description"><?= htmlspecialchars($tarea['descripcion']) ?></td>
                        <td class="task-status"><?= htmlspecialchars($tarea['estado']) ?></td>
                        <td class="task-actions">
                            <a class="task-edit" href="/editarTarea/<?= $tarea['id'] ?>">Editar</a>
                            <a class="task-delete" href="/eliminarTarea/<?= $tarea['id'] ?>" onclick="return confirm('¿Estás seguro de eliminar esta tarea?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($mensaje)): ?>
        <p class="mensaje-exito"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
