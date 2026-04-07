<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Manuales</title>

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
    linear-gradient(rgba(0, 0, 0, 0.32), rgba(0, 0, 0, 0.29)),
    url("fondo_admin_manuales.jpg") no-repeat center center/cover;
}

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
    margin-bottom:30px;
    letter-spacing:1px;
}

.logout{
    position:absolute;
    top:18px;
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

.buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.btn{
    background:#0f3d46;
    padding:15px 30px;
    border-radius:14px;
    text-decoration:none;
    color:white;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:10px;
    transition:0.3s ease;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    font-size:15px;
}

.btn:hover{
    background:#145b66;
    transform:translateY(-5px);
}

/* VISOR PDF */
iframe{
    width:100%;
    height:400px;
    border:none;
    border-radius:12px;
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

    <h1>Manuales para el usuario</h1>

    <div class="buttons">
        <a href="manual sobre el manejo de la plataforma SRI.pdf" target="_blank" class="btn">
            <i class="fa-solid fa-book-open"></i>
            Ver manual
        </a>

        <a href="manual sobre el manejo de la plataforma SRI.pdf" download class="btn">
            <i class="fa-solid fa-download"></i>
            Descargar PDF
        </a>
    </div>

    <!-- VISOR DEL PDF -->
    <iframe src="manual sobre el manejo de la plataforma SRI.pdf"></iframe>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Deseas salir del módulo de manuales?");
    
    if (confirmar) {
        window.location.href = "panel_admin.php";
    }
}
</script>

</body>
</html>