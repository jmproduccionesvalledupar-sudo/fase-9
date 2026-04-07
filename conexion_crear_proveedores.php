<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "proyecto_sri"; // Cambia este nombre si tu BD es diferente

$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional: establecer codificación UTF-8
$conn->set_charset("utf8");
?>