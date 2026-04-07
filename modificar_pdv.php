<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";
$pdv_data = null;

/* ===== BUSCAR PDV ===== */
if (isset($_POST['buscar'])) {

    $buscar = $_POST['buscar_valor'];

    $stmt = $conn->prepare("SELECT * FROM info_pdv 
        WHERE nombre = ? OR identificacion_tributaria = ?");
    $stmt->bind_param("ss", $buscar, $buscar);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $pdv_data = $resultado->fetch_assoc();
    } else {
        $mensaje = "El punto de venta no existe.";
        $tipo_mensaje = "error";
    }

    $stmt->close();
}

/* ===== ACTUALIZAR PDV ===== */
if (isset($_POST['guardar'])) {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $identificacion = $_POST['identificacion'];
    $tipo_identificacion = $_POST['tipo_identificacion'];

    $stmt = $conn->prepare("UPDATE info_pdv SET 
        nombre=?, 
        direccion=?, 
        telefono=?, 
        correo=?, 
        identificacion_tributaria=?, 
        tipo_identificacion=? 
        WHERE id=?");

    $stmt->bind_param("ssssssi",
        $nombre,
        $direccion,
        $telefono,
        $correo,
        $identificacion,
        $tipo_identificacion,
        $id
    );

    if ($stmt->execute()) {
        $mensaje = "Punto de venta actualizado correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar.";
        $tipo_mensaje = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Modificar Punto de Venta</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    background:url("fondo_modificar_pdv.jpg") no-repeat center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
}

.container{
    position: relative;
    background:rgba(53, 51, 51, 0.87);
    padding:40px;
    border-radius:12px;
    width:600px;
}

/* 🔹 LOGOUT MÁS PEQUEÑO */
.logout{
    position:absolute;
    top:15px;
    right:15px;
    background:rgba(255,255,255,0.1);
    padding:10px 8px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:5px;
    font-size:14px;   /* 👈 letra más pequeña */
}

.logout i{
    font-size:14px;
}

.logout:hover{
    background:#ff4d4d;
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
    padding:8px;
    border:none;
    border-radius:8px;
}

/* 🔹 BOTÓN BUSCAR CENTRADO */
.buscar-container{
    display:flex;
    justify-content:center;
    margin-top:10px;
}

.botones{
    display:flex;
    gap:15px;
    margin-top:15px;
}

.btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#266768;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#26a6b5;
}

.cancelar{
    background:#266768;
}

.cancelar:hover{
    background:#26a6b5;
}

.mensaje{
    margin-top:15px;
    text-align:center;
    font-weight:bold;
    padding:8px;
    border-radius:8px;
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

<div class="logout" onclick="confirmarSalida()">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
</div>

<h2>Modificar Punto de Venta</h2>

<!-- BUSCAR -->
<form method="POST">
    <div class="form-group">
        <label>Buscar por nombre o identificación:</label>
        <input type="text" name="buscar_valor" required>
    </div>

    <div class="buscar-container">
        <button type="submit" name="buscar" class="btn" style="max-width:200px;">
            Buscar
        </button>
    </div>
</form>

<?php if ($pdv_data): ?>

<hr style="margin:20px 0;">

<form method="POST">

<input type="hidden" name="id" value="<?php echo $pdv_data['id']; ?>">

<div class="form-group">
    <label>ID del punto de venta:</label>
    <input type="text" value="<?php echo $pdv_data['id']; ?>" readonly>
</div>

<div class="form-group">
    <label>Nombre del punto de venta:</label>
    <input type="text" name="nombre" value="<?php echo $pdv_data['nombre']; ?>" required>
</div>

<div class="form-group">
    <label>Dirección del punto de venta:</label>
    <input type="text" name="direccion" value="<?php echo $pdv_data['direccion']; ?>" required>
</div>

<div class="form-group">
    <label>Teléfono del punto de venta:</label>
    <input type="text" name="telefono" value="<?php echo $pdv_data['telefono']; ?>">
</div>

<div class="form-group">
    <label>Correo del punto de venta:</label>
    <input type="email" name="correo" value="<?php echo $pdv_data['correo']; ?>">
</div>

<div class="form-group">
    <label>Identificación tributaria:</label>
    <input type="text" name="identificacion" value="<?php echo $pdv_data['identificacion_tributaria']; ?>" required>
</div>

<div class="form-group">
    <label>Tipo de identificación tributaria:</label>
    <input type="text" name="tipo_identificacion" value="<?php echo $pdv_data['tipo_identificacion']; ?>" required>
</div>

<div class="botones">
    <button type="submit" name="guardar" class="btn">Guardar</button>
    <button type="button" class="btn cancelar" onclick="window.location.href='modificar_pdv.php'">Cancelar</button>
</div>

</form>

<?php endif; ?>

<?php if($mensaje != ""): ?>
<div class="mensaje <?php echo $tipo_mensaje; ?>">
    <?php echo $mensaje; ?>
</div>
<?php endif; ?>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Deseas salir del módulo - Modificar Punto de Venta?");
    if (confirmar) {
        window.location.href = "panel_admin_pdv.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>