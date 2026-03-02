<?php

use Sergiogomez\App\controllers\LoginController;
use Sergiogomez\App\controllers\HomeController;
use Sergiogomez\App\controllers\IndexController;
use Sergiogomez\App\controllers\TaskController;
use Sergiogomez\App\controllers\RegisterController;

use Sergiogomez\Lib\Route;
use Sergiogomez\Lib\SesionManager;

// Definir las rutas utilizando los métodos estáticos get y post
// Metodos GET
Route::get('/', [IndexController::class, "mostrarIndex"]);

Route::get('/login', [LoginController::class, "mostrarFormulario"]);

Route::get('/sobre-mi', [HomeController::class, "sobreMi"]);

Route::get('/contacto', [HomeController::class, "contacto"]);

Route::get('/cerrarSesion', [LoginController::class, "cerrarSesion"]);

Route::get('/tareas', [TaskController::class, "mostrarTareas"]);

Route::get('/crearTarea', [TaskController::class, "crearTarea"]);

Route::get('/editarTarea/{id}', [TaskController::class, "editarTarea"]);

Route::get('/eliminarTarea/{id}', [TaskController::class, "eliminarTarea"]);

Route::get('/registro', [RegisterController::class, "mostrarFormularioRegistro"]);

// Metodos Post

Route::post('/submit', [LoginController::class, "login"]);

Route::post('/insertar', [TaskController::class, "insertar"]);

Route::post('/actualizarTarea', [TaskController::class, "actualizarTarea"]);

Route::post('/', [IndexController::class, "mostrarIndex"]);

Route::post('/registrar', [RegisterController::class, "registrarUsuario"]);

// Gestionar las rutas
try {
    Route::handleRoute();
} catch (\Exception $e) {
    SesionManager::set("error", "Error en la ruta: " . $e->getMessage());
    header('Location: /login');
    exit;
}
