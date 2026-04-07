<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/conexion_crear_productos.php");

$categoria = "";
$busqueda = "";

$sql = "SELECT * FROM productos WHERE 1=1";

// FILTRO POR CATEGORÍA
if (isset($_GET['categoria']) && $_GET['categoria'] != "") {
    $categoria = $_GET['categoria'];
    $sql .= " AND categoria = ?";
}

// BUSCADOR POR NOMBRE
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = $_GET['buscar'];
    $sql .= " AND nombre_producto LIKE ?";
}

$sql .= " ORDER BY categoria, nombre_producto";

$stmt = $conn->prepare($sql);

// BIND DINÁMICO
if ($categoria != "" && $busqueda != "") {
    $like = "%".$busqueda."%";
    $stmt->bind_param("ss", $categoria, $like);
} elseif ($categoria != "") {
    $stmt->bind_param("s", $categoria);
} elseif ($busqueda != "") {
    $like = "%".$busqueda."%";
    $stmt->bind_param("s", $like);
}

$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Productos</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    background:url("fondo_ver_productos_creados.jpg") no-repeat center/cover;
    padding:20px;
}

.container{
    position:relative;
    background:rgba(53, 51, 51, 0.65);
    padding:60px 35px 35px 35px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    width:1000px;
    color:white;
}

.logout{
    position:absolute;
    top:15px;
    right:20px;
    background:rgba(255,255,255,0.1);
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
}

.logout:hover{
    background:#ff4d4d;
}

h2{
    text-align:center;
    margin-bottom:25px;
}

.filtros{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

select, input{
    padding:8px;
    border-radius:6px;
    border:none;
    outline:none;
}

button{
    padding:8px 15px;
    border:none;
    border-radius:6px;
    background:#194446;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#26a6b5;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
}

th, td{
    padding:10px;
    text-align:center;
}

th{
    background:#194446;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

.no-result{
    text-align:center;
    margin-top:15px;
    color:#ffb3b3;
}
</style>
</head>

<body>

<div class="container">

    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

    <h2>Lista de Productos</h2>

    <!-- FILTROS -->
    <form method="GET">
        <div class="filtros">

            <select name="categoria">
                <option value="">Todas las categorías</option>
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

            <input type="text" name="buscar" placeholder="Buscar producto por nombre..." value="<?php echo $busqueda; ?>">

            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
            <a href="ver_productos_creados.php"><button type="button">Limpiar</button></a>

        </div>
    </form>

    <!-- TABLA -->
    <table>
        <tr>
            <th>Categoría</th>
            <th>Nombre del Producto</th>
            <th>Unidad de Medida</th>
        </tr>

        <?php if($resultado->num_rows > 0): ?>
            <?php while($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $fila['categoria']; ?></td>
                    <td><?php echo $fila['nombre_producto']; ?></td>
                    <td><?php echo $fila['unidad_de_medida']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            </table>
            <div class="no-result">No se encontraron productos.</div>
        <?php endif; ?>

</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Desea salir del módulo ver productos?");
    if (confirmar) {
        window.location.href = "panel_admin_inventario.php";
    }
}
</script>

</body>
</html>