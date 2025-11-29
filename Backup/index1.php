<?php
session_start();
$usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Centros de Belleza</title>
<link rel="stylesheet" href="style.css">
<style>

.botones-menu {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: center;
    margin: 20px 0;
}


.btn {
    background-color: #2757F5;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #F52757;
}


header {
    text-align: center;
    margin-top: 20px;
}

.bienvenida {
    font-size: 18px;
    margin-top: 10px;
}


.imagen-central {
    display: block;
    margin: 20px auto;
    max-width: 80%;
    border-radius: 10px;
}

main {
    text-align: center;
}
</style>
</head>
<body>
<header>
<h1>💇‍♀️ Plataforma de Gestión de Centros de Belleza 💈</h1>
<p class="bienvenida">Bienvenidos 💖</p>

</header>


<div class="botones-menu">
    <a href="index.php" class="btn">Inicio</a>
    <a href="reservaciones.php" class="btn">Reservaciones</a>
    <a href="pagos.php" class="btn">Pagos</a>
    <a href="historial.php" class="btn">Historial</a>
    <a href="servicios.php" class="btn">Servicios</a>
    <a href="clientes.php" class="btn">Clientes</a>
    <a href="add_cliente.php" class="btn">+ Nuevo Cliente</a>

    
    <?php if ($usuario): ?>
        <a href="logout.php" class="btn">Cerrar Sesión</a>
    <?php else: ?>
        <a href="login.php" class="btn">Iniciar Sesión</a>
    <?php endif; ?>
</div>

<main>
<section class="contenido">
<h2>✨ Bienvenido a nuestro sistema de gestión ✨</h2>
<p>Administra los servicios, citas, pagos y clientes de tu salón, barbería o spa desde una misma plataforma.</p>

</section>
</main>

<footer>
<p>© 2025 Plataforma de Gestión de Centros de Belleza 
</footer>
</body>
</html>
