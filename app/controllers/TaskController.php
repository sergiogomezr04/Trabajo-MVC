<?php

namespace Sergiogomez\App\controllers;

use Sergiogomez\App\models\TaskModel;
use Sergiogomez\Lib\Helpers;
use Sergiogomez\Lib\SesionManager;

class TaskController
{
    // Mostrar todas las tareas
    public static function mostrarTareas()
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }

        $usuario = SesionManager::get("usuario");

        try {
            $tareas = TaskModel::mostrarTareas($usuario);
        } catch (\Exception $e) {
            SesionManager::set("error", "Error al obtener tareas.");
            $tareas = [];
        }

        // Obtener mensajes de sesión
        $error = SesionManager::get("error");
        $mensaje = SesionManager::get("mensaje");

        // Eliminar los mensajes de la sesión después de mostrarlos
        SesionManager::eliminarSesion("error");
        SesionManager::eliminarSesion("mensaje");

        require __DIR__ . '/../views/tasks/TasksListView.php';
    }

    // Mostrar una tarea específica por ID
    public static function mostrarTareaId($id)
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }

        $usuario = SesionManager::get("usuario");
        $tareas = TaskModel::mostrarTareaId($id, $usuario);
        
        require __DIR__ . '/../views/tasks/detalleTarea.php';
    }

    public static function crearTarea()
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }
        $usuario = SesionManager::get("usuario");
        $error = SesionManager::get("error");
        SesionManager::eliminarSesion("error");
        $form_data = SesionManager::get("form_data");
        SesionManager::eliminarSesion("form_data");

        require __DIR__ . '/../views/tasks/tasksInsertView.php';
    }

    // Crear una nueva tarea
    public static function insertar()
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }
        
        $usuario = SesionManager::get("usuario");
    
        try {
            if (empty($_POST['titulo']) || empty($_POST['descripcion'])) {
                SesionManager::set("error", "Todos los campos obligatorios deben estar llenos.");
                SesionManager::set("form_data", $_POST); 
                header('Location: /crearTarea');
                exit;
            }
    
            $titulo = Helpers::limpiarEntrada($_POST['titulo']);
            $descripcion = Helpers::limpiarEntrada($_POST['descripcion']);
            $fecha_fin = !empty($_POST['fecha_fin']) ? Helpers::limpiarEntrada($_POST['fecha_fin']) : null;
            $estado = !empty($_POST['estado']) ? Helpers::limpiarEntrada($_POST['estado']) : 'pendiente';
    
            if (!TaskModel::crearTarea($titulo, $descripcion, $fecha_fin, $estado, $usuario)) {
                throw new \Exception("No se pudo registrar la tarea la FECHA no es valida.");
            }
            
            SesionManager::eliminarSesion("form_data");
            header('Location: /tareas');
            exit;
        } catch (\Exception $e) {
            SesionManager::set("error", $e->getMessage());
            SesionManager::set("form_data", $_POST);
            header('Location: /crearTarea');
            exit;
        }
    }
    

    // Actualizar una tarea
    public static function actualizarTarea()
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }

        $usuario = SesionManager::get("usuario");

        try {
            if (empty($_POST['id']) || empty($_POST['titulo']) || empty($_POST['descripcion']) || empty($_POST['estado'])) {
                SesionManager::set("error", "Todos los campos son obligatorios.");
                header('Location: /editarTarea/' . $_POST['id']);
                exit;
            }

            $id = Helpers::limpiarEntrada($_POST['id']);
            $titulo = Helpers::limpiarEntrada($_POST['titulo']);
            $descripcion = Helpers::limpiarEntrada($_POST['descripcion']);
            $estado = Helpers::limpiarEntrada($_POST['estado']);
            $fecha_fin = !empty($_POST['fecha_fin']) ? Helpers::limpiarEntrada($_POST['fecha_fin']) : null;

            if (!TaskModel::actualizarTarea($id, $titulo, $descripcion, $fecha_fin, $estado, $usuario)) {
                throw new \Exception("No se pudo actualizar la tarea.");
            }

            header('Location: /tareas');
            exit;
        } catch (\Exception $e) {
            SesionManager::set("error", $e->getMessage());
            header('Location: /editarTarea/' . $_POST['id']);
            exit;
        }
    }

    public static function editarTarea($id)
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }

        $usuario = SesionManager::get("usuario");
        $error = SesionManager::get("error");
        SesionManager::eliminarSesion("error");

        $tarea = TaskModel::mostrarTareaId($id, $usuario);
        if (!$tarea || empty($tarea)) {
            header('Location: /tareas');
            exit;
        }

        $tarea = $tarea[0];

        // Asegurar que la fecha esté en formato YYYY-MM-DD sin la hora
        if (!empty($tarea['fecha_fin'])) {
            $tarea['fecha_fin'] = date('Y-m-d', strtotime($tarea['fecha_fin']));
        }

        require __DIR__ . '/../views/tasks/tasksUpdateView.php';
    }

    // Eliminar una tarea
    public static function eliminarTarea($id)
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }

        $usuario = SesionManager::get("usuario");

        // Obtener el nombre de la tarea antes de eliminarla
        $tarea = TaskModel::mostrarTareaId($id, $usuario);
        if ($tarea) {
            $nombreTarea = $tarea[0]['titulo'];
        } else {
            $nombreTarea = "desconocida";
        }

        // Eliminar la tarea
        if (TaskModel::eliminarTarea($id, $usuario)) {
            SesionManager::set("mensaje", "Se ha eliminado la tarea: " . htmlspecialchars($nombreTarea));
        } else {
            SesionManager::set("error", "No se pudo eliminar la tarea.");
        }

        header('Location: /tareas');
        exit;
    }
    
}
?>
