<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "crear_productos");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";
$producto_data = null;

/* ===== BUSCAR PRODUCTO ===== */
if (isset($_POST['buscar'])) {

    $buscar = $_POST['buscar_valor'];

    $stmt = $conn->prepare("SELECT * FROM productos 
        WHERE nombre_producto = ? OR id = ?");
    $stmt->bind_param("si", $buscar, $buscar);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $producto_data = $resultado->fetch_assoc();
    } else {
        $mensaje = "El producto no existe.";
        $tipo_mensaje = "error";
    }

    $stmt->close();
}

/* ===== ACTUALIZAR PRODUCTO ===== */
if (isset($_POST['guardar'])) {

    $id = $_POST['id'];
    $categoria = $_POST['categoria'];
    $nombre = $_POST['nombre_producto'];
    $unidad = $_POST['unidad_de_medida'];

    $stmt = $conn->prepare("UPDATE productos SET 
        categoria=?, 
        nombre_producto=?, 
        unidad_de_medida=? 
        WHERE id=?");

    $stmt->bind_param("sssi",
        $categoria,
        $nombre,
        $unidad,
        $id
    );

    if ($stmt->execute()) {
        $mensaje = "Producto actualizado correctamente.";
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
<title>Modificar Producto</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    background:url("fondo_modificar_productos_creados.jpg") no-repeat center/cover;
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

.logout{
    position:absolute;
    top:10px;
    right:12px;
    background:rgba(255,255,255,0.1);
    padding:10px 7px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:5px;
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

.form-group input,
.form-group select{
    width:50%;
    padding:8px;
    border:none;
    border-radius:8px;
}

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

.mensaje{
    margin-top:15px;
    text-align:center;
    font-weight:bold;
    padding:8px;
    border-radius:8px;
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

<div class="logout" onclick="confirmarSalida()">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
</div>

<h2>Modificar Producto</h2>

<!-- BUSCAR -->
<form method="POST">
    <div class="form-group">
        <label>Buscar por nombre o ID:</label>
        <input type="text" name="buscar_valor" required>
    </div>

    <div class="buscar-container">
        <button type="submit" name="buscar" class="btn" style="max-width:200px;">
            Buscar
        </button>
    </div>
</form>

<?php if ($producto_data): ?>

<hr style="margin:20px 0;">

<form method="POST">

<input type="hidden" name="id" value="<?php echo $producto_data['id']; ?>">

<div class="form-group">
    <label>ID del producto:</label>
    <input type="text" value="<?php echo $producto_data['id']; ?>" readonly>
</div>

<div class="form-group">
    <label>Categoría:</label>
    <select name="categoria" required>
        <option value="Carnes Rojas">Carnes Rojas</option>
        <option value="Pollo">Pollo</option>
        <option value="Cerdo">Cerdo</option>
        <option value="Pescados">Pescados</option>
        <option value="Mariscos">Mariscos</option>
        <option value="Embutidos">Embutidos</option>
        <option value="Quesos">Quesos</option>
        <option value="Verduras">Verduras</option>
        <option value="Harinas">Harinas</option>
        <option value="Acompañantes">Acompañantes</option>
        <option value="Salsas">Salsas</option>
        <option value="Gaseosas">Gaseosas</option>
        <option value="Postres">Postres</option>
        <option value="Desechables">Desechables</option>
        <option value="Productos de Limpieza">Productos de Limpieza</option>
        <option value="Otros">Otros</option>
    </select>
</div>

<div class="form-group">
    <label>Nombre del producto:</label>
    <input type="text" name="nombre_producto" value="<?php echo $producto_data['nombre_producto']; ?>" required>
</div>

<div class="form-group">
    <label>Unidad de medida:</label>
    <input type="text" name="unidad_de_medida" value="<?php echo $producto_data['unidad_de_medida']; ?>" required>
</div>

<div class="botones">
    <button type="submit" name="guardar" class="btn">Guardar</button>
    <button type="button" class="btn" onclick="window.location.href='modificar_productos_creados.php'">Cancelar</button>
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
    let confirmar = confirm("¿Deseas salir del módulo - Modificar Productos?");
    if (confirmar) {
        window.location.href = "panel_admin_inventario.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>