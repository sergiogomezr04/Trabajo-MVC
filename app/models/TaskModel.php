<?php
namespace Sergiogomez\App\models;
use Sergiogomez\Lib\Database;

class TaskModel
{
    // Obtener todas las tareas del usuario autenticado
    public static function mostrarTareas($usuario)
    {
        try {
            $db = new Database();
            $query = "SELECT * FROM tareas WHERE usuario = ?";
            return $db->ejecutarSentencia($query, [$usuario]);
        } catch (\Exception $e) {
            return [];
        }
    }

    // Obtener una tarea por ID (solo si pertenece al usuario autenticado)
    public static function mostrarTareaId($id, $usuario)
    {
        $db = new Database();
        $query = "SELECT * FROM tareas WHERE id = ? AND usuario = ?";
        return $db->ejecutarSentencia($query, [$id, $usuario]);
    }

    // Crear una nueva tarea
    public static function crearTarea($titulo, $descripcion, $fecha_fin, $estado, $usuario)
    {
        try {
            $db = new Database();
            $query = "INSERT INTO tareas (titulo, descripcion, fecha_fin, estado, usuario) VALUES (?, ?, ?, ?, ?)";
            return $db->ejecutarSentencia($query, [$titulo, $descripcion, $fecha_fin, $estado, $usuario]);
        } catch (\Exception $e) {
            return false;
        }
    }
    
    // Obtener tareas completadas
    public static function obtenerTareasCompletadas($usuario)
    {
        return self::obtenerTareasPorEstado($usuario, "completada");
    }

    // Obtener tareas pendientes
    public static function obtenerTareasPendientes($usuario)
    {
        return self::obtenerTareasPorEstado($usuario, "pendiente");
    }

    // Obtener tareas en progreso
    public static function obtenerTareasEnProgreso($usuario)
    {
        return self::obtenerTareasPorEstado($usuario, "en_progreso");
    }

    // Obtener tareas archivadas
    public static function obtenerTareasArchivadas($usuario)
    {
        return self::obtenerTareasPorEstado($usuario, "archivada");
    }

    // Obtener tareas atrasadas (pendientes o en progreso donde fecha de fin ya ha pasado)
    public static function obtenerTareasRetrasadas($usuario)
    {
        try {
            $db = new Database();
            $fecha_actual = date('Y-m-d');
            $query = "SELECT * FROM tareas WHERE usuario = ? AND (estado = 'pendiente' OR estado = 'en_progreso') AND fecha_fin < ?";
            return $db->ejecutarSentencia($query, [$usuario, $fecha_actual]);
        } catch (\Exception $e) {
            return [];
        }
    }

    // Método genérico para obtener tareas según el estado
    public static function obtenerTareasPorEstado($usuario, $estado)
    {
        try {
            $db = new Database();
            $query = "SELECT * FROM tareas WHERE usuario = ? AND estado = ?";
            return $db->ejecutarSentencia($query, [$usuario, $estado]);
        } catch (\Exception $e) {
            return [];
        }
    }

    // Actualizar una tarea
    public static function actualizarTarea($id, $titulo, $descripcion, $fecha_fin, $estado, $usuario)
    {
        try {
            $db = new Database();
            $query = "UPDATE tareas SET titulo = ?, descripcion = ?, fecha_fin = ?, estado = ? WHERE id = ? AND usuario = ?";
            return $db->ejecutarSentencia($query, [$titulo, $descripcion, $fecha_fin, $estado, $id, $usuario]);
        } catch (\Exception $e) {
            return false;
        }
    }

    // Eliminar una tarea
    public static function eliminarTarea($id, $usuario)
    {
        try {
            $db = new Database();
            $query = "DELETE FROM tareas WHERE id = ? AND usuario = ?";
            return $db->ejecutarSentencia($query, [$id, $usuario]);
        } catch (\Exception $e) {
            return false;
        }
    }
}
?>
