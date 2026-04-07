<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/conexion_crear_usuario.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // LIMPIAR DATOS
    $usuario = trim($_POST['usuario']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = trim($_POST['rol']);
    $nombres = trim($_POST['nombres']);
    $apellidos = trim($_POST['apellidos']);
    $cargo = trim($_POST['cargo']);
    $tipo_documento = trim($_POST['tipo_documento']);
    $numero_documento = trim($_POST['numero_documento']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    // 🔎 VALIDAR USUARIO DUPLICADO
    $checkUsuario = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $checkUsuario->bind_param("s", $usuario);
    $checkUsuario->execute();
    $checkUsuario->store_result();

    if ($checkUsuario->num_rows > 0) {
        echo "<script>alert('El usuario ya existe'); window.location='crear_usuario.php';</script>";
        exit();
    }
    $checkUsuario->close();

    // 🔎 VALIDAR DOCUMENTO DUPLICADO
    $checkDocumento = $conn->prepare("SELECT id FROM usuarios WHERE numero_documento = ?");
    $checkDocumento->bind_param("s", $numero_documento);
    $checkDocumento->execute();
    $checkDocumento->store_result();

    if ($checkDocumento->num_rows > 0) {
        echo "<script>alert('El número de documento ya está registrado'); window.location='crear_usuario.php';</script>";
        exit();
    }
    $checkDocumento->close();

    // 🔎 VALIDAR CORREO DUPLICADO
    $checkCorreo = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $checkCorreo->bind_param("s", $correo);
    $checkCorreo->execute();
    $checkCorreo->store_result();

    if ($checkCorreo->num_rows > 0) {
        echo "<script>alert('El correo ya está registrado'); window.location='crear_usuario.php';</script>";
        exit();
    }
    $checkCorreo->close();

    // ✅ INSERTAR SI TODO ESTÁ BIEN
    $sql = "INSERT INTO usuarios
    (usuario, password, rol, nombres, apellidos, cargo, tipo_documento, numero_documento, telefono, correo)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("ssssssssss", 
        $usuario, 
        $password, 
        $rol, 
        $nombres, 
        $apellidos, 
        $cargo, 
        $tipo_documento, 
        $numero_documento, 
        $telefono, 
        $correo
    );

    if ($stmt->execute()) {
        echo "<script>alert('Usuario creado correctamente'); window.location='crear_usuario.php';</script>";
    } else {
        echo "Error al insertar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Usuarios</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url("fondo_crear_usuario.jpg") no-repeat center/cover;
}

.container{
    background:rgba(53, 51, 51, 0.53);
    padding:25px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    width:95%;
    animation: aparecer 0.6s ease;
}

h2{
    text-align:center;
    color:white;
    margin-bottom:25px;
    font-weight:600;
}

@keyframes aparecer{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

th{
    background:rgb(9, 34, 33);
    padding:8px;
}

td{
    padding:8px;
}

input, select{
    width:100%;
    padding:7px;
    border:none;
    outline:none;
    border-radius:6px;
}

input:focus, select:focus{
    box-shadow:0 0 8px rgba(0,255,255,0.6);
}

/* PASSWORD */
.password-container{
    position:relative;
}

.password-container input{
    padding-right:35px;
}

.toggle-btn{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#15393a;
    font-size:16px;
    transition:0.3s;
}

.toggle-btn:hover{
    color:#00ffff;
}

.botones{
    margin-top:30px;
    text-align:center;
}

button{
    padding:12px 35px;
    margin:10px;
    border:none;
    border-radius:8px;
    background: #194446;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    background:#26a6b5;
}

.logout:hover{
    background:#ff4d4d;
}
</style>
</head>

<body>

<div class="container">

<h2>Registro de Usuarios</h2>

<form method="POST" action="">

<table border="1">
<tr>
    <th>Usuario</th>
    <th>Password</th>
    <th>Rol</th>
    <th>Nombres</th>
    <th>Apellidos</th>
    <th>Cargo</th>
    <th>Tipo Documento</th>
    <th>Número Documento</th>
    <th>Teléfono</th>
    <th>Correo</th>
</tr>

<tr>
    <td><input type="text" name="usuario" required></td>

    <td class="password-container">
        <input type="password" name="password" id="password" required>
        <i class="fa-solid fa-eye toggle-btn" onclick="togglePassword()" id="toggleIcon"></i>
    </td>

    <td>
        <select name="rol" required>
            <option value="">Seleccionar</option>
            <option value="Administrador">Administrador</option>
            <option value="Operador">Operador</option>
        </select>
    </td>

    <td><input type="text" name="nombres" required></td>
    <td><input type="text" name="apellidos" required></td>
    <td><input type="text" name="cargo" required></td>

    <td>
        <select name="tipo_documento" required>
            <option value="">Seleccionar</option>
            <option value="Cédula">Cédula</option>
            <option value="Cédula de Extranjería">Cédula de Extranjería</option>
        </select>
    </td>
    <td><input type="text" name="numero_documento" required></td>
    <td><input type="text" name="telefono" required></td>
    <td><input type="email" name="correo" required></td>
</tr>

</table>

<div class="botones">
    <button type="submit">Crear</button>
    <button type="reset">Cancelar</button>
    <button type="button" class="logout" onclick="confirmarSalida()">Salir</button>
</div>

</form>

</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo Registro de Usuarios?");
    if (confirmar) {
        window.location.href = "logout_admin_usuario.php";
    }
}

function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>


