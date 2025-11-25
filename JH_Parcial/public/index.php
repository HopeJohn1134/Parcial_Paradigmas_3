<?php

//inicio de sesión
session_start();

// ir a la raiz del directorio
define('APP_ROOT', dirname(__DIR__) . '/app');

// ubicacion base de datos
require_once APP_ROOT . '/config/conexion_bd.php';

// por defecto menuController  y index.php
$controllerParam = isset($_GET['controller']) ? $_GET['controller'] : 'menu';
$actionParam     = isset($_GET['action'])     ? $_GET['action']     : 'index';

//concatenar Menu con controller y php en directorio controllers
$controllerName = ucfirst($controllerParam) . 'Controller';
$controllerFile = APP_ROOT . '/controllers/' . $controllerName . '.php';


if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $conexion = jh_conectar_bd(); // ahora conectamos a la bd

    $controller = new $controllerName($conexion);

    // ejecutar la funcion si existe
    if (method_exists($controller, $actionParam)) {
        $controller->$actionParam();
    } else {
        echo "Error: La acción '$actionParam' no existe."; // rehacer con exeptions?
    }
} else {
    echo "Error: La página solicitada no existe ($controllerName)."; // agrego una ventana de alerta?
}
?>