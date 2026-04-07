<?php
include("conexion_crear_punto_produccion.php");

// Obtener todos los puntos de venta
$resultado = $conn->query("SELECT id, nombre FROM info_puntos_produccion");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Punto de Producción</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    background:url("fondo_ver_puntos_produccion_creados.jpg") no-repeat center/cover;
}

.container{
    width:950px;
    padding:50px;
    border-radius:20px;
    background: rgba(71, 68, 68, 0.55);
    backdrop-filter: blur(15px);
    text-align:center;
    color:white;
    position:relative;
}

h2{
    font-size:32px;
    margin-bottom:40px;
    letter-spacing:1px;
}

.botones{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
}

.boton-pdv{
    padding:18px 45px;
    border:none;
    border-radius:15px;
    background:#0f4c4f;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    display:flex;
    align-items:center;
    gap:10px;
}

.boton-pdv:hover{
    transform:translateY(-6px);
    background:#176d70;
    box-shadow:0 8px 20px rgba(0,0,0,0.4);
}

.logout{
    position:absolute;
    top:20px;
    right:20px;
    padding:10px 20px;
    border:none;
    border-radius:10px;
    background:#444;
    color:white;
    cursor:pointer;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:8px;
}

.logout:hover{
    background:#ff4d4d;
}
</style>
</head>
<body>

<div class="container">

    <!-- Botón cerrar sesión con icono -->
    <button class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i>
        Cerrar Sesión
    </button>

    <h2>Puntos de Producción</h2>

    <div class="botones">

        <?php if($resultado->num_rows > 0): ?>

            <?php while($fila = $resultado->fetch_assoc()): ?>
                
                <a class="boton-pdv" 
                   href="detalle_pdv.php?id=<?php echo $fila['id']; ?>">
                   
                   <i class="fa-solid fa-store"></i>
                   <?php echo $fila['nombre']; ?>
                   
                </a>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No hay puntos de producción registrados.</p>
        <?php endif; ?>

    </div>

</div>

<script>
function confirmarSalida() {
    const confirmar = confirm("¿Deseas salir del módulo - ver Puntos de Producción?");
    if (confirmar) {
        window.location.href = "panel_admin_produccion.php"; // Redirige al panel de administración de producción
    }
}
</script>

</body>
</html>