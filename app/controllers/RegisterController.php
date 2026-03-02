<?php

namespace Sergiogomez\App\controllers;

use Sergiogomez\App\models\RegisterModel;
use Sergiogomez\Lib\Helpers;
use Sergiogomez\Lib\SesionManager;

class RegisterController
{
    public static function mostrarFormularioRegistro()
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

        require __DIR__ . '/../views/registerView.php';
    }

    public static function registrarUsuario()
    {
        SesionManager::startSession();

        try {
            if (empty($_POST['usuario']) || empty($_POST['contrasenna']) || empty($_POST['confirmar_contrasenna'])) {
                SesionManager::set("error", "Todos los campos son obligatorios.");
                SesionManager::set("form_data", $_POST);
                header('Location: /registro');
                exit;
            }

            $usuario = Helpers::limpiarEntrada($_POST['usuario']);
            $contrasenna = Helpers::limpiarEntrada($_POST['contrasenna']);
            $confirmar_contrasenna = Helpers::limpiarEntrada($_POST['confirmar_contrasenna']);

            if ($contrasenna !== $confirmar_contrasenna) {
                SesionManager::set("error", "Las contraseñas no coinciden.");
                SesionManager::set("form_data", $_POST);
                header('Location: /registro');
                exit;
            }

            // Intentar registrar al usuario en la base de datos
            $resultado = RegisterModel::registrarUsuario($usuario, $contrasenna);

            if ($resultado === true) {
                SesionManager::set("mensaje", "Registro exitoso, ahora puedes iniciar sesión.");
                header('Location: /login');
                exit;
            } else {
                SesionManager::set("error", $resultado);
                SesionManager::set("form_data", $_POST);
                header('Location: /registro');
                exit;
            }
        } catch (\Exception $e) {
            SesionManager::set("error", "Error inesperado: " . $e->getMessage());
            SesionManager::set("form_data", $_POST);
            header('Location: /registro');
            exit;
        }
    }
}
?>
