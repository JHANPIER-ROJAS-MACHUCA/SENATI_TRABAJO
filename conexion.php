<?php
// Datos de conexión
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "bd"; // Cambia por el nombre de tu base de datos

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional: establecer codificación
$conn->set_charset("utf8");

// Mensaje opcional
// echo "Conexión exitosa";
?>