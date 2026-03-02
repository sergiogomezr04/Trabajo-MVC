<?php

namespace Sergiogomez\App\controllers;

use Sergiogomez\App\models\LoginModel;
use Sergiogomez\Lib\Helpers;
use Sergiogomez\Lib\SesionManager;

class LoginController
{
    public static function mostrarFormulario()
    {
        SesionManager::startSession();

        if (SesionManager::usuarioAutenticado()) {
            header('Location: /');
            exit;
        }

        $error = SesionManager::get("error");
        SesionManager::eliminarSesion("error");

        // Recuperar los valores del formulario si hubo un error
        $form_data = SesionManager::get("form_data");
        SesionManager::eliminarSesion("form_data");

        require __DIR__ . '/../views/loginView.php';
    }

    public static function login()
    {
        SesionManager::startSession();

        try {
            if (empty($_POST['usuario']) || empty($_POST['contrasenna'])) {
                SesionManager::set("error", "Por favor, rellena todos los campos.");
                SesionManager::set("form_data", $_POST);
                header('Location: /login');
                exit;
            }

            $usuario = Helpers::limpiarEntrada($_POST['usuario']);
            $contrasenna = Helpers::limpiarEntrada($_POST['contrasenna']);

            // Verificar credenciales a través del modelo
            $user = LoginModel::validarCredenciales($usuario, $contrasenna);

            if ($user) {
                SesionManager::set("usuario", $user['usuario']);
                SesionManager::eliminarSesion("form_data"); // Limpiar datos previos
                header('Location: /');
                exit;
            } else {
                SesionManager::set("error", "Usuario o contraseña incorrectos.");
                SesionManager::set("form_data", $_POST);
                header('Location: /login');
                exit;
            }

        } catch (\Exception $e) {
            SesionManager::set("error", "Error inesperado: " . $e->getMessage());
            SesionManager::set("form_data", $_POST);
            header('Location: /login');
            exit;
        }
    }

    public static function cerrarSesion()
    {
        SesionManager::startSession();
        SesionManager::cerrarSesion();
        header('Location: /login');
        exit;
    }
}
?>
