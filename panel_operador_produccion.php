<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Gestión de Producción interna</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins", sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0, 0, 0, 0.33), rgba(0, 0, 0, 0.36)),
    url("fondo_admin_produccion.jpg") no-repeat center center/cover;
}

/* CONTENEDOR PRINCIPAL */
.container{
    width:90%;
    max-width:900px;
    padding:50px;
    border-radius:20px;
    backdrop-filter:blur(15px);
    background:rgba(255,255,255,0.08);
    box-shadow:0 8px 32px rgba(0,0,0,0.4);
    text-align:center;
    color:white;
    animation:fadeIn 1s ease-in-out;
    position:relative;
}

h1{
    font-weight:500;
    margin-bottom:50px;
    letter-spacing:1px;
}

/* BOTÓN LOGOUT */
.logout{
    position:absolute;
    top: 18px;px;
    right:18px;
    background:rgba(255,255,255,0.1);
    padding:10px 15px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}

/* BOTONES */
.buttons{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    justify-content:center;
    gap:30px;
}

.btn{
    background:#0f3d46;
    padding:18px 40px;
    border-radius:14px;
    text-decoration:none;
    color:white;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:10px;
    transition:0.3s ease;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    font: size 12px;px;
}

.btn i{
    font: size 14px;px;
}

.btn:hover{
    background:#145b66;
    transform:translateY(-6px) scale(1.03);
    box-shadow:0 15px 25px rgba(0,0,0,0.5);
}

/* ANIMACION */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>

</head>
<body>

<div class="container">

    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

    <h1>Módulo - Gestión de Producción interna</h1>

    <div class="buttons">
        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción Carnes
        </a>

        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción Pinchos
        </a>

        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción acompañantes
        </a>

        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción bebidas
        </a>
         
        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción salsas
        </a>

        <a href="#" class="btn">
            <i class="fa-solid fa-industry"></i> Producción verduras
        </a>

    </div>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Deseas salir del módulo de gestión de producción interna?");
    
    if (confirmar) {
        window.location.href = "panel_operador.php";
    }
}
</script>
</body>
</html>