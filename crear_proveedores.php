<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion_crear_proveedores.php"); // ← AQUI USAS TU ARCHIVO DE CONEXIÓN

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_empresa = trim($_POST['nombre_empresa']);
    $tipo_identificacion = trim($_POST['tipo_identificacion']);
    $numero_identificacion = trim($_POST['numero_identificacion']);
    $tipo_regimen = trim($_POST['tipo_regimen']);
    $representante_legal = trim($_POST['representante_legal']);
    $telefono_compras = trim($_POST['telefono_compras']);
    $correo_compras = trim($_POST['correo_compras']);
    $telefono_contabilidad = trim($_POST['telefono_contabilidad']);
    $correo_contabilidad = trim($_POST['correo_contabilidad']);
    $direccion = trim($_POST['direccion']);

    // VALIDAR IDENTIFICACIÓN DUPLICADA
    $checkId = $conn->prepare("SELECT id FROM info_proveedores WHERE numero_identificacion = ?");
    $checkId->bind_param("s", $numero_identificacion);
    $checkId->execute();
    $checkId->store_result();

    if ($checkId->num_rows > 0) {
        echo "<script>alert('La identificación tributaria ya está registrada'); window.location='crear_proveedores.php';</script>";
        exit();
    }
    $checkId->close();

    // INSERTAR PROVEEDOR
    $sql = "INSERT INTO info_proveedores 
    (nombre_empresa, tipo_identificacion, numero_identificacion, tipo_regimen,
    representante_legal, telefono_compras, correo_compras,
    telefono_contabilidad, correo_contabilidad, direccion)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("ssssssssss",
        $nombre_empresa,
        $tipo_identificacion,
        $numero_identificacion,
        $tipo_regimen,
        $representante_legal,
        $telefono_compras,
        $correo_compras,
        $telefono_contabilidad,
        $correo_contabilidad,
        $direccion
    );

    if ($stmt->execute()) {
        echo "<script>alert('Proveedor creado correctamente'); window.location='crear_proveedores.php';</script>";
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
<title>Registro de Proveedores</title>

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
    background:url("fondo_crear_proveedores.jpg") no-repeat center/cover;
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
    border-radius:6px;
}

input:focus, select:focus{
    box-shadow:0 0 8px rgba(0,255,255,0.6);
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
    background: #26a6b5;
}

.logout{
    background:  #194446;
}

.logout:hover{
    background: #ff4d4d;
}
</style>
</head>

<body>

<div class="container">

<h2>Registro de Proveedores</h2>

<form method="POST">

<table border="1">
<tr>
    <th>Empresa</th>
    <th>Tipo ID</th>
    <th>Número ID</th>
    <th>Régimen</th>
    <th>Representante Legal</th>
</tr>

<tr>
    <td><input type="text" name="nombre_empresa" required></td>
    <td>
        <select name="tipo_identificacion" required translate="no" class="no-translate">
            <option value="">Seleccionar</option>
            <option value="RUT">RUT</option>
            <option value="NIT">NIT</option>
        </select>
    </td>
    <td><input type="text" name="numero_identificacion" required></td>
    <td>
        <select name="tipo_regimen" required>
            <option value="">Seleccionar</option>
            <option value="Simplificado">Simplificado</option>
            <option value="Común">Común</option>
            <option value="Especial">Especial</option>
        </select>
    </td>
    <td><input type="text" name="representante_legal" required></td>
</tr>

<tr>
    <th>Tel. Compras</th>
    <th>Correo Compras</th>
    <th>Tel. Contabilidad</th>
    <th>Correo Contabilidad</th>
    <th>Dirección</th>
</tr>

<tr>
    <td><input type="text" name="telefono_compras"></td>
    <td><input type="email" name="correo_compras"></td>
    <td><input type="text" name="telefono_contabilidad"></td>
    <td><input type="email" name="correo_contabilidad"></td>
    <td><input type="text" name="direccion"></td>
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
    const confirmar = confirm("¿Deseas salir del módulo Registro de Proveedores?");
    if (confirmar) {
        window.location.href = "panel_admin_proveedores.php"; // Cambia esta URL a la página de destino deseada
    }
}
</script>

</body>
</html>