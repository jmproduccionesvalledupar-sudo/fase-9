<?php
include("conexion_crear_pdv.php");

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $identificacion = $_POST['identificacion'];
    $tipo_identificacion = $_POST['tipo_identificacion'];

    // Verificar si el ID ya existe
    $verificar = $conn->prepare("SELECT id FROM info_pdv WHERE id = ?");

    if (!$verificar) {
        die("Error en SELECT: " . $conn->error);
    }

    $verificar->bind_param("i", $id);
    $verificar->execute();
    $verificar->store_result();

    if ($verificar->num_rows > 0) {

        $mensaje = "El ID ya existe.";
        $tipo_mensaje = "error";

    } else {

        $stmt = $conn->prepare("INSERT INTO info_pdv 
        (id, nombre, direccion, telefono, correo, identificacion_tributaria, tipo_identificacion) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            die("Error en INSERT: " . $conn->error);
        }

        $stmt->bind_param("issssss", $id, $nombre, $direccion, $telefono, $correo, $identificacion, $tipo_identificacion);

        if ($stmt->execute()) {
            $mensaje = "Punto de venta creado correctamente.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al guardar.";
            $tipo_mensaje = "error";
        }

        $stmt->close();
    }

    $verificar->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Punto de Venta</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url("fondo_crear_pdv.jpg") no-repeat center/cover;
}

.container{
    width:650px;
    background: rgba(53, 51, 51, 0.77);
    padding:30px;
    border-radius:10px;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.form-group{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
}

.form-group label{
    width:45%;
    font-size:14px;
}

.form-group input{
    width:50%;
    padding:6px;
    border-radius:4px;
    border:none;
}

.botones{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
}

button{
    padding:12px 35px;
    margin:10px;
    border:none;
    border-radius:8px;
    background:#0f3d47;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    background:#1e4f50;
}

.logout:hover{
    background:#ff4d4d;
}

.mensaje{
    text-align:center;
    margin-bottom:15px;
    padding:8px;
    border-radius:5px;
    font-weight:bold;
}

.success{
    background:#1e7e34;
}

.error{
    background:#b02a37;
}
</style>
</head>
<body>

<div class="container">
    <h2>Crear Punto de Venta</h2>

    <?php if($mensaje != ""): ?>
        <div class="mensaje <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>ID del punto de venta:</label>
            <input type="number" name="id" required>
        </div>

        <div class="form-group">
            <label>Nombre del punto de venta:</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-group">
            <label>Dirección del punto de venta:</label>
            <input type="text" name="direccion" required>
        </div>

        <div class="form-group">
            <label>Teléfono del punto de venta:</label>
            <input type="text" name="telefono">
        </div>

        <div class="form-group">
            <label>Correo del punto de venta:</label>
            <input type="email" name="correo">
        </div>

        <div class="form-group">
            <label>Identificación tributaria:</label>
            <input type="text" name="identificacion">
        </div>

        <div class="form-group">
            <label>Tipo de identificación tributaria:</label>
            <input type="text" name="tipo_identificacion">
        </div>

        <div class="botones">
            <button type="submit">Crear</button>
            <button type="button" onclick="window.location.href='crear_pdv.php'">Cancelar</button>
             <button type="button" class="logout" onclick="confirmarSalida()">Salir</button>
        </div>

    </form>
</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo Crear Punto de Venta?");
    if (confirmar) {
        window.location.href = "logout_crear_pdv.php";
    }
}

</script>

</body>
</html>
