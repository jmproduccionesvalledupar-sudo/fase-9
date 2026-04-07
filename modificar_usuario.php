<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$usuario_data = null;

/* ===== BUSCAR ===== */
if (isset($_POST['buscar'])) {

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE numero_documento = ?");
    $stmt->bind_param("s", $_POST['numero_documento_buscar']);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario_data = $resultado->fetch_assoc();
    } else {
        $mensaje = "Usuario no encontrado";
        $tipo_mensaje = "error";
    }

    $stmt->close();
}

/* ===== ACTUALIZAR ===== */
if (isset($_POST['guardar'])) {

    $id = $_POST['id'];
    $usuario = $_POST['usuario'];
    $rol = $_POST['rol'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $cargo = $_POST['cargo'];
    $tipo_documento = $_POST['tipo_documento'];
    $numero_documento = $_POST['numero_documento'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $password_nuevo = $_POST['password'];

    if (!empty($password_nuevo)) {

        $password_hash = password_hash($password_nuevo, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE usuarios SET 
            usuario=?, password=?, rol=?, nombres=?, apellidos=?, cargo=?, 
            tipo_documento=?, numero_documento=?, telefono=?, correo=?
            WHERE id=?");

        $stmt->bind_param("ssssssssssi",
            $usuario,
            $password_hash,
            $rol,
            $nombres,
            $apellidos,
            $cargo,
            $tipo_documento,
            $numero_documento,
            $telefono,
            $correo,
            $id
        );

    } else {

        $stmt = $conn->prepare("UPDATE usuarios SET 
            usuario=?, rol=?, nombres=?, apellidos=?, cargo=?, 
            tipo_documento=?, numero_documento=?, telefono=?, correo=?
            WHERE id=?");

        $stmt->bind_param("sssssssssi",
            $usuario,
            $rol,
            $nombres,
            $apellidos,
            $cargo,
            $tipo_documento,
            $numero_documento,
            $telefono,
            $correo,
            $id
        );
    }

    if ($stmt->execute()) {
        $mensaje = "Usuario actualizado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar";
         $tipo_mensaje = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Modificar Usuario</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#0f3d46;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
    background:url("fondo_modificar_usuario.jpg") no-repeat center/cover;
}

/* CONTENEDOR */
.container{
    position: relative;
    background:rgba(53, 51, 51, 0.87);
    padding: 40px;
    border-radius:10px;
    width:500px;
}

/* BOTÓN CERRAR SESIÓN */
.logout{
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255,255,255,0.1);
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 5px;
    text-transform: none; 
}

.logout i{
    font-size: 14px;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:7px;
    margin:6px 0;
    border:none;
    border-radius:8px;
    font-size:14px;
}

/* BUSCAR */
.buscar-container{
    text-align:center;
    margin-top:10px;
}

.btn-buscar{
    padding:12px 50px;
    border:none;
    border-radius:10px;
    background:#266768;
    color:white;
    font-weight:700;
    cursor:pointer;
    transition:0.3s ease;
}

.btn-buscar:hover{
    background:#26a6b5;
    transform:translateY(-3px);
}

/* BOTONES */
.botones-form{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:25px;
}

.botones-form button{
    flex:1;
    padding:12px 0;
    border:none;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s ease;
    color:white;
}

.botones-form button:nth-child(1) { background: #266768; }
.botones-form button:nth-child(2) { background: #266768; }
.botones-form button:nth-child(3) { background: #266768; }

.botones-form button:nth-child(1):hover { background: #5393a0; transform:translateY(-3px);}
.botones-form button:nth-child(2):hover { background: #5393a0; transform:translateY(-3px);}
.botones-form button:nth-child(3):hover { background: #ff4d4d; transform:translateY(-3px);}

.mensaje{
    margin-top:15px;
    text-align:center;
    font-weight:bold;
}

.success{
    background: #1e7e34;
}

.error{
    background: #b02a37;
}

</style>
</head>

<body>

<div class="container">

    <!-- BOTÓN -->
    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

<h2>Modificar Usuario</h2>

<!-- BUSCAR -->
<form method="POST">
    <input type="text" name="numero_documento_buscar" placeholder="Ingrese número de documento" required>

    <div class="buscar-container">
        <button type="submit" name="buscar" class="btn-buscar">
            Buscar Usuario
        </button>
    </div>
</form>

<?php if ($usuario_data): ?>

<hr>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $usuario_data['id']; ?>">

<input type="text" name="usuario" value="<?php echo $usuario_data['usuario']; ?>" required>

<input type="password" name="password" placeholder="Nueva contraseña (opcional)">

<input type="text" name="rol" value="<?php echo $usuario_data['rol']; ?>" required>

<input type="text" name="nombres" value="<?php echo $usuario_data['nombres']; ?>" required>

<input type="text" name="apellidos" value="<?php echo $usuario_data['apellidos']; ?>" required>

<input type="text" name="cargo" value="<?php echo $usuario_data['cargo']; ?>" required>

<input type="text" name="tipo_documento" value="<?php echo $usuario_data['tipo_documento']; ?>" required>

<input type="text" name="numero_documento" value="<?php echo $usuario_data['numero_documento']; ?>" required>

<input type="text" name="telefono" value="<?php echo $usuario_data['telefono']; ?>" required>

<input type="email" name="correo" value="<?php echo $usuario_data['correo']; ?>" required>

<div class="botones-form">
    <button type="submit" name="guardar">Guardar</button>
    <button type="button" onclick="window.location.href='modificar_usuario.php'">Cancelar</button>
    <button type="button" onclick="window.location.href='panel_admin_usuarios.php'">Salir</button>
</div>

</form>

<?php endif; ?>

<div class="mensaje">
<?php echo $mensaje; ?>
</div>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Deseas salir del módulo - Modificar Usuario?");
    if (confirmar) {
        window.location.href = "panel_admin_usuarios.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>