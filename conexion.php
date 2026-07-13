<?php
$host = "localhost";
$user = "root";
$password = ""; 
$database = "consultorio";

// Creamos la conexión nativa
$conexion = new mysqli($host, $user, $password, $database);

// SOLUCIÓN DEFINITIVA: Duplicamos la variable con el nombre $conn
// Así, los archivos viejos que busquen $conexion o $conn funcionarán por igual.
$conn = $conexion; 

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>