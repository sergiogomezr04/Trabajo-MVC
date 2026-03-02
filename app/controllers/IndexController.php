<?php

namespace Sergiogomez\App\controllers;

use Sergiogomez\Lib\SesionManager;
use Sergiogomez\Lib\Helpers;
use Sergiogomez\App\models\TaskModel;
use SessionHandler;

class IndexController
{
    public static function mostrarIndex()
    {
        SesionManager::startSession();
        if (!SesionManager::usuarioAutenticado()) {
            header('Location: /login');
            exit;
        }
        $usuario = SesionManager::get("usuario");
        try {
            $tareasCompletadas = TaskModel::obtenerTareasCompletadas($usuario);
            $tareasPendientes = TaskModel::obtenerTareasPendientes($usuario);
            $tareasRetrasadas = TaskModel::obtenerTareasRetrasadas($usuario);
            $tareasArchivadas = TaskModel::obtenerTareasArchivadas($usuario);
            $tareasEnProgreso = TaskModel::obtenerTareasEnProgreso($usuario);

            // Formatear fechas para eliminar la hora (si existe)
            $tareasCompletadas = Helpers::formatearFechas($tareasCompletadas);
            $tareasPendientes = Helpers::formatearFechas($tareasPendientes);
            $tareasRetrasadas = Helpers::formatearFechas($tareasRetrasadas);
            $tareasArchivadas = Helpers::formatearFechas($tareasArchivadas);
            $tareasEnProgreso = Helpers::formatearFechas($tareasEnProgreso);
            
        } catch (\Exception $e) {
            SesionManager::set("error", "Error al cargar las tareas: " . $e->getMessage());
            $tareasCompletadas = $tareasPendientes = $tareasRetrasadas = $tareasArchivadas = $tareasEnProgreso = [];
        }
    
        $usuario = SesionManager::get("usuario");
        $error = SesionManager::get("error");
        SesionManager::eliminarSesion("error"); // Limpiar error después de mostrarlo
    
        require __DIR__ . '/../views/indexView.php';
    }
}
