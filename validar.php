<?php
session_start();

// Mostrar errores (solo para desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Evitar acceso directo
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: SesionLogin.php");
    exit();
}

// Conexión a la base de datos login_bd
$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Datos del formulario
$usuario = $_POST['usuario'];
$password = $_POST['password'];
$rol = $_POST['rol'];

// Consulta preparada (solo por usuario)
$stmt = $conn->prepare("SELECT usuario, password, rol FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {

    $fila = $resultado->fetch_assoc();

    // Validar contraseña encriptada
    if (password_verify($password, $fila['password'])) {

        // Validar rol
        if ($rol === $fila['rol']) {

            // Crear sesión
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = $fila['rol'];

            // Redirigir según rol
            if ($fila['rol'] === "Administrador") {
                header("Location: panel_admin.php");
            } else {
                header("Location: panel_operador.php");
            }

            exit();

        } else {
            header("Location: SesionLogin.php?error=rol_incorrecto");
            exit();
        }

    } else {
        header("Location: SesionLogin.php?error=datos_incorrectos");
        exit();
    }

} else {
    header("Location: SesionLogin.php?error=datos_incorrectos");
    exit();
}

$stmt->close();
$conn->close();
?>