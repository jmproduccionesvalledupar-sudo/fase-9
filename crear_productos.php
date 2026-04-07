<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/conexion_crear_productos.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $categoria = trim($_POST['categoria']);
    $nombre_producto = trim($_POST['nombre_producto']);
    $unidad_de_medida = trim($_POST['unidad_de_medida']);

    // 🔎 VALIDAR PRODUCTO DUPLICADO
    $checkProducto = $conn->prepare("SELECT id FROM productos WHERE nombre_producto = ?");
    $checkProducto->bind_param("s", $nombre_producto);
    $checkProducto->execute();
    $checkProducto->store_result();

    if ($checkProducto->num_rows > 0) {
        echo "<script>alert('El producto ya existe'); window.location='crear_productos.php';</script>";
        exit();
    }
    $checkProducto->close();

    // ✅ INSERTAR PRODUCTO
    $sql = "INSERT INTO productos (categoria, nombre_producto, unidad_de_medida)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("sss", 
        $categoria,
        $nombre_producto,
        $unidad_de_medida
    );

    if ($stmt->execute()) {
        echo "<script>alert('Producto creado correctamente'); window.location='crear_productos.php';</script>";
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
<title>Crear Productos</title>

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
    background:url("fondo_crear_productos.jpg") no-repeat center/cover;
}

/* 📦 CONTAINER */
.container{
    position:relative;
    background:rgba(53, 51, 51, 0.60);
    padding:50px 35px 35px 35px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    width:480px;
    color:white;
    animation: aparecer 0.5s ease-in-out;
}

@keyframes aparecer{
    from{opacity:0; transform:translateY(15px);}
    to{opacity:1; transform:translateY(0);}
}

/* 🔴 BOTÓN CERRAR SESIÓN */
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

/* 📝 TÍTULO */
h2{
    text-align:center;
    margin-bottom:25px;
}

/* INPUTS */
input, select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:6px;
    outline:none;
}

input:focus, select:focus{
    box-shadow:0 0 8px rgba(0,255,255,0.6);
}

/* 🔵 BOTONES */
.botones{
    display:flex;
    justify-content:space-between;
    margin-top:15px;
}

button{
    width:48%;
    padding:12px;
    border:none;
    border-radius:8px;
    background: #194446;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

button:hover{
    background: #26a6b5;
    transform:translateY(-2px);
}

.cancelar{
    background: #194446;
}

.cancelar:hover{
    background: #26a6b5;
}
</style>
</head>

<body>

<div class="container">

    <!-- 🔴 CERRAR SESIÓN DENTRO -->
    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

    <h2>Registro de Productos</h2>

    <form method="POST">

        <!-- 📂 CATEGORÍA -->
        <select name="categoria" required>
            <option value="">Seleccionar categoría</option>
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

        <!-- 📝 NOMBRE -->
        <input type="text" name="nombre_producto" placeholder="Nombre del producto" required>

        <!-- 📏 UNIDAD -->
        <select name="unidad_de_medida" required>
            <option value="">Unidad de medida</option>
            <option value="Unidad">Unidad</option>
            <option value="Kilogramo">Kilogramo</option>
            <option value="Gramo">Gramo</option>
            <option value="Litro">Litro</option>
            <option value="Mililitro">Mililitro</option>
            <option value="Paquete">Paquete</option>
            <option value="Caja">Caja</option>
            <option value="Botella">Botella</option>
            <option value="Bolsa">Bolsa</option>
        </select>

        <!-- 🔵 BOTONES -->
        <div class="botones">
            <button type="submit">Crear Producto</button>
            <button type="reset" class="cancelar">Cancelar</button>
        </div>

    </form>

</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo - registro de productos?");
    if (confirmar) {
        window.location.href = "panel_admin_inventario.php";
    }
}
</script>

</body>
</html>