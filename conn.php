<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "xtremecomputer";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Configurar charset
$conn->set_charset("utf8mb4");

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode([
        'status'  => 'error',
        'mensaje' => 'No se pudo conectar a la base de datos: ' . $conn->connect_error
    ]));
}

?>