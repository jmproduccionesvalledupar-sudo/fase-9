<?php
$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    if (empty($id) || empty($nombre) || empty($direccion)) {
        $mensaje = "Los campos obligatorios están vacíos.";
        $tipo_mensaje = "error";
    } else {

        $verificar = $conn->prepare("SELECT id FROM info_puntos_produccion WHERE id = ?");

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

            $stmt = $conn->prepare("INSERT INTO info_puntos_produccion
            (id, nombre, direccion, telefono, correo) 
            VALUES (?, ?, ?, ?, ?)");

            if (!$stmt) {
                die("Error en INSERT: " . $conn->error);
            }

            $stmt->bind_param("issss", $id, $nombre, $direccion, $telefono, $correo);

            if ($stmt->execute()) {
                $mensaje = "Punto de producción creado correctamente.";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al guardar.";
                $tipo_mensaje = "error";
            }

            $stmt->close();
        }

        $verificar->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Punto de Producción</title>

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
    background:url("fondo_crear_punto_produccion.jpg") no-repeat center/cover;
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
    padding:12px 25px;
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
    <h2>Crear Punto de producción</h2>

    <?php if($mensaje != ""): ?>
        <div class="mensaje <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>ID:</label>
            <input type="number" name="id" required>
        </div>

        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-group">
            <label>Dirección:</label>
            <input type="text" name="direccion" required>
        </div>

        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono">
        </div>

        <div class="form-group">
            <label>Correo:</label>
            <input type="email" name="correo">
        </div>

        <div class="botones">
            <button type="submit">Crear</button>
            <button type="button" onclick="window.location.href='crear_punto_produccion.php'">Cancelar</button>
            <button type="button" class="logout" onclick="confirmarSalida()">Salir</button>
        </div>

    </form>
</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo Crear Punto de Producción?");
    if (confirmar) {
        window.location.href = "panel_admin_produccion.php";
    }
}
</script>

</body>
</html>