<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$filtro = "";
$sql = "SELECT * FROM info_proveedores";

if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    
    $filtro = $conn->real_escape_string($_GET['buscar']);
    
    $sql = "SELECT * FROM info_proveedores 
            WHERE nombre_empresa LIKE '%$filtro%' 
            OR numero_identificacion LIKE '%$filtro%'";
}

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es" translate="no">
<head>
<meta charset="UTF-8">
<meta name="google" content="notranslate">
<title>Ver Proveedores</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url("fondo_ver_proveedores_creados.jpg") no-repeat center/cover;
    padding:30px;
}

.container{
    background:rgba(53, 51, 51, 0.60);
    padding:30px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    width:95%;
    color:white;
    animation: aparecer 0.5s ease;
}

@keyframes aparecer{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.filtro{
    text-align:center;
    margin-bottom:20px;
}

.filtro input{
    padding:8px;
    width:300px;
    border:none;
    border-radius:6px;
}

.filtro button{
    padding:8px 15px;
    border:none;
    border-radius:6px;
    background: #194446;
    color:white;
    cursor:pointer;
    margin-left:5px;
}

.filtro button:hover{
    background:#26a6b5;
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
    font-size:14px;
}

th{
    background:#092221;
    padding:8px;
}

td{
    padding:8px;
    text-align:center;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

.logout{
    margin-top:20px;
    padding:10px 25px;
    border:none;
    border-radius:8px;
    background: #194446;
    color:white;
    cursor:pointer;
}

.logout:hover{
    background: #ff4d4d;
}
</style>
</head>

<body>

<div class="container">

<h2>Listado de Proveedores</h2>

<!-- FILTRO -->
<form method="GET" class="filtro">
    <input type="text" name="buscar" 
        placeholder="Buscar por nombre o NIT/RUT"
        value="<?php echo $filtro; ?>">
    <button type="submit">Buscar</button>
    <button type="button" onclick="window.location='ver_proveedores_creados.php'">Limpiar</button>
</form>

<table border="1">
<tr>
    <th>Empresa</th>
    <th>Tipo ID</th>
    <th>Número ID</th>
    <th>Régimen</th>
    <th>Representante</th>
    <th>Tel. Compras</th>
    <th>Correo Compras</th>
    <th>Tel. Contabilidad</th>
    <th>Correo Contabilidad</th>
    <th>Dirección</th>
</tr>

<?php
if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        echo "<tr>
            <td>{$row['nombre_empresa']}</td>
            <td>{$row['tipo_identificacion']}</td>
            <td>{$row['numero_identificacion']}</td>
            <td>{$row['tipo_regimen']}</td>
            <td>{$row['representante_legal']}</td>
            <td>{$row['telefono_compras']}</td>
            <td>{$row['correo_compras']}</td>
            <td>{$row['telefono_contabilidad']}</td>
            <td>{$row['correo_contabilidad']}</td>
            <td>{$row['direccion']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='10'>No hay proveedores registrados</td></tr>";
}
?>

</table>

<div style="text-align:center;">
    <button class="logout" onclick="confirmarSalida()">Salir</button>
</div>

</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo Ver Proveedores?");
    if (confirmar) {
        window.location.href = "panel_admin_proveedores.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>