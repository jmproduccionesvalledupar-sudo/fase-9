<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CONEXIÓN
$conn = new mysqli("localhost", "root", "", "proyecto_sri");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// CAPTURAR BUSQUEDA
$busqueda = "";

if (isset($_GET['buscar'])) {
    $busqueda = $conn->real_escape_string($_GET['buscar']);
    $sql = "SELECT id, usuario, rol, nombres, apellidos 
            FROM usuarios
            WHERE usuario LIKE '%$busqueda%' 
            OR nombres LIKE '%$busqueda%' 
            OR apellidos LIKE '%$busqueda%'";
} else {
    $sql = "SELECT id, usuario, rol, nombres, apellidos FROM usuarios";
}

$resultado = $conn->query($sql);

if (!$resultado) {
    die("Error en la consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Usuarios</title>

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
    background:url("fondo_ver_usuario.jpg") no-repeat center/cover;
}

.container{
    background:rgba(53, 51, 51, 0.59);
    padding:25px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    width:95%;
    animation: aparecer 0.6s ease;
}

h2{
    text-align:center;
    color:white;
    margin-bottom:20px;
    font-weight:600;
}

@keyframes aparecer{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

form{
    text-align:center;
    margin-bottom:20px;
}

input[type="text"]{
    padding:10px;
    width:250px;
    border-radius:8px;
    border:none;
    outline:none;
}

input[type="submit"]{
    padding:10px 20px;
    border:none;
    border-radius:8px;
    background:#15393a;
    color:white;
    cursor:pointer;
    font-weight:600;
    margin-left:10px;
}

input[type="submit"]:hover{
    background:#1e4f50;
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
    text-align:center;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

.botones{
    margin-top:20px;
    text-align:center;
}

button{
    padding:12px 35px;
    margin:10px;
    border:none;
    border-radius:8px;
    background: #15393a;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    background:#dd493e;
}

</style>
</head>

<body>

<div class="container">

<h2>Lista de usuarios registrados</h2>

<!-- FORMULARIO DE BUSQUEDA -->
<form method="GET">
    <input type="text" name="buscar" placeholder="Buscar usuario, nombre o apellido..." value="<?php echo $busqueda; ?>">
    <input type="submit" value="Buscar">
</form>

<table>
<tr>
    <th>ID</th>
    <th>Usuario</th>
    <th>Rol</th>
    <th>Nombres</th>
    <th>Apellidos</th>
</tr>

<?php
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>".$fila['id']."</td>
                <td>".$fila['usuario']."</td>
                <td>".$fila['rol']."</td>
                <td>".$fila['nombres']."</td>
                <td>".$fila['apellidos']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No se encontraron resultados</td></tr>";
}

$conn->close();
?>

</table>

<div class="botones">
    <button onclick="window.location.href='panel_admin_usuarios.php'">
        Salir
    </button>
</div>

</div>

</body>
</html>