<?php

namespace Sergiogomez\App\controllers;
use Sergiogomez\Lib\SesionManager;


if(SesionManager::usuarioAutenticado()){
    require __DIR__ .'/../views/contactoView.php';
}else{
    header('Location: /login');
};