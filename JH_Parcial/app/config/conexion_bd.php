<?php


function jh_conectar_bd() {
    // credenciales
    $host = 'localhost';
    $dbname = 'jh_recuperatorio'; 
    $user = 'admin01';
    $pass = 'admin01';

    // charset utf8mb4 para caracteres especiales
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        $conexion = new PDO($dsn, $user, $pass);

        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // fetch en Array Asociativo (clave a valor) para tener muchos artículos o productos con nombres distintos en los directorios
        $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conexion;

    } catch (PDOException $e) {
        die("Error con la BD, no se pudo conectar. ($e)");
    }// o no existe, o no está corriendo MariaDB o las credenciales son incorrectas
}
?>