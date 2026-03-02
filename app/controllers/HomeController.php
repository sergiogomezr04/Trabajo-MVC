<?php

namespace Sergiogomez\App\controllers;
use Sergiogomez\Lib\SesionManager;
class HomeController
{
    // Método para mostrar la página de contacto
    public static function contacto()
    {
        $usuario = SesionManager::get("usuario");

        if(SesionManager::usuarioAutenticado()){
            require_once __DIR__ . '/../views/contactoView.php';
        }else{
            header('Location: /login');
        };
        
    }

    // Método para mostrar la página de sobreMi
    public static function sobreMi()
    {
        $usuario = SesionManager::get("usuario");
        if(SesionManager::usuarioAutenticado()){
            require_once __DIR__ . '/../views/sobreMiView.php';
        }else{
            header('Location: /login');
        };
        
    }

    // Método para manejar errores 404
    public static function error404()
    {
        require_once __DIR__ . '/../views/errors/404.php';
    }
}
