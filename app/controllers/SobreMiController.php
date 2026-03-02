<?php

namespace Sergiogomez\App\controllers;
use Sergiogomez\Lib\SesionManager;

$usuario = SesionManager::get("usuario");

if(SesionManager::usuarioAutenticado()){
    require __DIR__ .'/../views/sobreMiView.php';
}else{
    header('Location: /login');
};