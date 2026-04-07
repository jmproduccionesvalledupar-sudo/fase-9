<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";
$proveedor_data = null;

/* ===== BUSCAR PROVEEDOR ===== */
if (isset($_POST['buscar'])) {

    $buscar = $_POST['buscar_valor'];

    $stmt = $conn->prepare("SELECT * FROM info_proveedores 
        WHERE nombre_empresa = ? OR numero_identificacion = ?");
    $stmt->bind_param("ss", $buscar, $buscar);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $proveedor_data = $resultado->fetch_assoc();
    } else {
        $mensaje = "El proveedor no existe.";
        $tipo_mensaje = "error";
    }

    $stmt->close();
}

/* ===== ACTUALIZAR PROVEEDOR ===== */
if (isset($_POST['guardar'])) {

    $stmt = $conn->prepare("UPDATE info_proveedores SET 
        nombre_empresa=?, 
        tipo_identificacion=?, 
        numero_identificacion=?, 
        tipo_regimen=?, 
        representante_legal=?, 
        telefono_compras=?, 
        correo_compras=?, 
        telefono_contabilidad=?, 
        correo_contabilidad=?, 
        direccion=? 
        WHERE id=?");

    $stmt->bind_param("ssssssssssi",
        $_POST['nombre_empresa'],
        $_POST['tipo_identificacion'],
        $_POST['numero_identificacion'],
        $_POST['tipo_regimen'],
        $_POST['representante_legal'],
        $_POST['telefono_compras'],
        $_POST['correo_compras'],
        $_POST['telefono_contabilidad'],
        $_POST['correo_contabilidad'],
        $_POST['direccion'],
        $_POST['id']
    );

    if ($stmt->execute()) {
        $mensaje = "Proveedor actualizado correctamente.";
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
<title>Modificar Proveedor</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:url("fondo_modificar_proveedores.jpg") no-repeat center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
}

/* CONTENEDOR */
.container{
    position: relative;
    background:rgba(53, 51, 51, 0.85);
    padding: 35px;
    border-radius:10px;
    width:520px;
}

/* BOTÓN CERRAR SESIÓN */
.logout{
    position:absolute;
    top:15px;
    right:15px;
    background:rgba(255,255,255,0.1);
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:5px;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input, select{
    width:100%;
    padding:7px;
    margin:6px 0;
    border:none;
    border-radius:8px;
    font-size:14px;
}

/* BUSCAR (IGUAL AL MÓDULO USUARIO) */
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
    background:#266768;
}

.botones-form button:hover{
    background:#5393a0;
    transform:translateY(-3px);
}

/* BOTÓN SALIR ROJO */
.salir:hover{
    background:#ff4d4d !important;
}

/* MENSAJES */
.mensaje{
    margin-top:15px;
    text-align:center;
    font-weight:bold;
    padding:8px;
    border-radius:6px;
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

<h2>Modificar Proveedor</h2>

<!-- BUSCAR -->
<form method="POST">
    <input type="text" name="buscar_valor" placeholder="Buscar por Nombre o NIT/RUT" required>

    <div class="buscar-container">
        <button type="submit" name="buscar" class="btn-buscar">
            Buscar Proveedor
        </button>
    </div>
</form>

<?php if ($proveedor_data): ?>

<hr>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $proveedor_data['id']; ?>">

<input type="text" name="nombre_empresa" value="<?php echo $proveedor_data['nombre_empresa']; ?>" required>

<select name="tipo_identificacion" required>
    <option value="RUT" <?php if($proveedor_data['tipo_identificacion']=="RUT") echo "selected"; ?>>RUT</option>
    <option value="NIT" <?php if($proveedor_data['tipo_identificacion']=="NIT") echo "selected"; ?>>NIT</option>
</select>

<input type="text" name="numero_identificacion" value="<?php echo $proveedor_data['numero_identificacion']; ?>" required>

<select name="tipo_regimen" required>
    <option value="Simplificado" <?php if($proveedor_data['tipo_regimen']=="Simplificado") echo "selected"; ?>>Simplificado</option>
    <option value="Común" <?php if($proveedor_data['tipo_regimen']=="Común") echo "selected"; ?>>Común</option>
</select>

<input type="text" name="representante_legal" value="<?php echo $proveedor_data['representante_legal']; ?>">

<input type="text" name="telefono_compras" value="<?php echo $proveedor_data['telefono_compras']; ?>">

<input type="email" name="correo_compras" value="<?php echo $proveedor_data['correo_compras']; ?>">

<input type="text" name="telefono_contabilidad" value="<?php echo $proveedor_data['telefono_contabilidad']; ?>">

<input type="email" name="correo_contabilidad" value="<?php echo $proveedor_data['correo_contabilidad']; ?>">

<input type="text" name="direccion" value="<?php echo $proveedor_data['direccion']; ?>">

<div class="botones-form">
    <button type="submit" name="guardar">Guardar</button>
    <button type="button" onclick="window.location.href='modificar_proveedores_creados.php'">Cancelar</button>
    <button type="button" class="salir" onclick="confirmarSalida()">Salir</button>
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
    let confirmar = confirm("¿Deseas salir del módulo - Modificar Proveedor?");
    if (confirmar) {
        window.location.href = "panel_admin_proveedores.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>