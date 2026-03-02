<?php
namespace Sergiogomez\Lib;

class Helpers{
    public static function formatearFechas($tareas)
    {
        foreach ($tareas as &$tarea) {
            if (!empty($tarea['fecha_fin'])) {
                $tarea['fecha_fin'] = date('Y-m-d', strtotime($tarea['fecha_fin']));
            }
        }
        return $tareas;
    }

    public static function limpiarEntrada($input) {
        $input = trim($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        $input = strip_tags($input);
        return $input;
    }
}
?>