<?php

namespace Sergiogomez\Lib;

class SesionManager
{
    // Iniciar sesión
    public static function startSession()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Obtener valor de sesión con validación
    public static function get($clave)
    {
        self::startSession();
        return isset($_SESSION[$clave]) ? $_SESSION[$clave] : null;
    }

    // Agregar una variable de sesión
    public static function set($clave, $valor)
    {
        self::startSession();
        $_SESSION[$clave] = $valor;
    }

    // Verificar si el usuario está autenticado
    public static function usuarioAutenticado()
    {
        self::startSession();
        return isset($_SESSION['usuario']);
    }

    // Eliminar una variable de sesión
    public static function eliminarSesion($clave)
    {
        self::startSession();
        if (isset($_SESSION[$clave])) {
            unset($_SESSION[$clave]);
        }
    }

    // Cerrar sesión
    public static function cerrarSesion()
    {
        self::startSession();
        session_unset();
        session_destroy();
    }
}
