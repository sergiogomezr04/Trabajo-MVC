<?php
    $title = "Panel de control";
    require __DIR__ . '/layout/header.php';
?>
<main class="contenedor-panel">
    <?php if (!empty($error)): ?>
        <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <div class="tablas-resumen">
        
        <!-- Tareas Completadas -->
        <section class="resumen-tareas completadas">
            <h3 class="titulo-resumen">Tareas Completadas</h3>
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Finalización</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tareasCompletadas)): ?>
                        <?php foreach ($tareasCompletadas as $tarea): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarea['id']) ?></td>
                                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                <td><?= htmlspecialchars($tarea['fecha_fin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No hay tareas completadas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Tareas Pendientes -->
        <section class="resumen-tareas pendientes">
            <h3 class="titulo-resumen">Tareas Pendientes</h3>
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Límite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tareasPendientes)): ?>
                        <?php foreach ($tareasPendientes as $tarea): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarea['id']) ?></td>
                                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                <td><?= htmlspecialchars($tarea['fecha_fin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No hay tareas pendientes.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Tareas Retrasadas -->
        <section class="resumen-tareas retrasadas">
            <h3 class="titulo-resumen">Tareas Retrasadas</h3>
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Límite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tareasRetrasadas)): ?>
                        <?php foreach ($tareasRetrasadas as $tarea): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarea['id']) ?></td>
                                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                <td><?= htmlspecialchars($tarea['fecha_fin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No hay tareas retrasadas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Tareas En Progreso -->
        <section class="resumen-tareas en-progreso">
            <h3 class="titulo-resumen">Tareas En Progreso</h3>
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Límite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tareasEnProgreso)): ?>
                        <?php foreach ($tareasEnProgreso as $tarea): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarea['id']) ?></td>
                                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                <td><?= htmlspecialchars($tarea['fecha_fin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No hay tareas en progreso.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Tareas Archivadas -->
        <section class="resumen-tareas archivadas">
            <h3 class="titulo-resumen">Tareas Archivadas</h3>
            <table class="tabla-resumen">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Archivado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tareasArchivadas)): ?>
                        <?php foreach ($tareasArchivadas as $tarea): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarea['id']) ?></td>
                                <td><?= htmlspecialchars($tarea['titulo']) ?></td>
                                <td><?= htmlspecialchars($tarea['fecha_fin']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No hay tareas archivadas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </div>
</main>

<?php require "layout/footer.php"; ?>


<?php require "layout/footer.php"; ?>
