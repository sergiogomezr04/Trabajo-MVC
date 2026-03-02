<?php

namespace Sergiogomez\Lib;

use Sergiogomez\App\controllers\HomeController;

class Route
{
    private static $routes = [];

    // Método estático para añadir rutas al array diferenciando entre GET y POST
    public static function addRoute($method, $path, $callback)
    {
        $method = strtoupper($method);
        if (!in_array($method, ['GET', 'POST'])) {
            throw new \Exception("Método no soportado: $method");
        }
        self::$routes[$method][$path] = $callback;
    }

    // Método estático para añadir una ruta GET
    public static function get($path, $callback)
    {
        self::addRoute('GET', $path, $callback);
    }

    // Método estático para añadir una ruta POST
    public static function post($path, $callback)
    {
        self::addRoute('POST', $path, $callback);
    }

    // Método estático para manejar las rutas
    public static function handleRoute()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // Obtener la ruta limpia sin basePath ni parámetros
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Eliminar prefijo si es necesario
        $basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
        $path = str_replace($basePath, '', $path);

        // Asegurar que la ruta siempre empieza con '/'
        $path = '/' . trim($path, '/');

        // Inicializar la variable para verificar si se encuentra una ruta
        $routeFound = false;

        // Verificar rutas exactas
        if (isset(self::$routes[$method][$path])) {
            call_user_func(self::$routes[$method][$path]);
            return;
        }

        // Verificar rutas dinámicas con parámetros
        if (!empty(self::$routes[$method])) {
            foreach (self::$routes[$method] as $route => $handler) {
                // Convertir la ruta con parámetros en un patrón de expresión regular
                $routePattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_]+)', $route);
                $routePattern = '#^' . $routePattern . '$#';

                // Verificar si la ruta solicitada coincide con el patrón de la ruta registrada
                if (preg_match($routePattern, $path, $matches)) {
                    array_shift($matches); // Eliminar la coincidencia completa
                    // Llamar al manejador de la ruta con los parámetros capturados
                    call_user_func_array($handler, $matches);
                    $routeFound = true;
                    break;
                }
            }
        }

        // Si no se encontró ninguna ruta, devolver error 404
        if (!$routeFound) {
            http_response_code(404);
            HomeController::error404();
        }
    }
}
