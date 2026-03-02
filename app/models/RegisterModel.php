<?php
namespace Sergiogomez\App\models;

use Sergiogomez\Lib\Database;

class RegisterModel
{
    public static function registrarUsuario($usuario, $password)
    {
        try {
            $db = new Database();

            // Verificar si el usuario ya existe
            $query = "SELECT * FROM usuarios WHERE usuario = ?";
            $existeUsuario = $db->ejecutarSentencia($query, [$usuario]);

            if (!empty($existeUsuario)) {
                return "El usuario ya está registrado.";
            }

            // Encriptar la contraseña
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            // Insertar usuario en la base de datos
            $query = "INSERT INTO usuarios (usuario, password) VALUES (?, ?)";
            $resultado = $db->ejecutarSentencia($query, [$usuario, $passwordHash]);

            return $resultado ? true : "Error al registrar el usuario.";
        } catch (\Exception $e) {
            return "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>
