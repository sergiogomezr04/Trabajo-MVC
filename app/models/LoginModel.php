<?php
namespace Sergiogomez\App\models;

use Sergiogomez\Lib\Database;

class LoginModel
{
    public static function validarCredenciales($username, $password)
    {
        try {
            $db = new Database();

            // Consulta para obtener las credenciales del usuario
            $query = "SELECT * FROM usuarios WHERE usuario = ?";
            $result = $db->ejecutarSentencia($query, [$username]);

            if (!empty($result)) {
                $user = $result[0];

                // Verificar la contraseña encriptada
                if (password_verify($password, $user['password'])) {
                    return $user;
                }
            }

            // Si no pasa la verificación, retornamos false
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
?>
