<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDatos = "agenda";

$conexion = new mysqli($servidor, $usuario, $clave, $baseDatos);

if ($conexion->connect_error) {
    die("Error de conexión con la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

?>