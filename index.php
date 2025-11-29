<?php
session_start();
$usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Centros de Belleza</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #F5276C, #27F5B0);
    font-family: 'Poppins', sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
}

header {
    text-align: center;
    margin-top: 30px;
    color: white;
}

.bienvenida {
    font-size: 18px;
    margin-top: 10px;
}

.botones-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    padding: 30px;
    max-width: 1000px;
    margin: 0 auto;
}

.card-btn {
    background: white;
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    padding: 25px 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s;
    text-decoration: none;
    color: #2757F5;
    font-weight: bold;
}

.card-btn:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(39, 245, 112, 0.4);
    background-color: #1928b3; 
    color: white;
}

.card-btn i {
    font-size: 2rem;
    margin-bottom: 10px;
    display: block;
}

footer {
    text-align: center;
    padding: 20px;
    color: white;
    margin-top: 40px;
    margin-bottom: 0px;	
    background: rgba(0,0,0,0.2);
    border-top: 1px solid rgba(255,255,255,0.3);
}
</style>
</head>
<body>

<header>
    <h1>💇‍♀️ Plataforma de Gestión de Centros de Belleza 💈</h1>
    <p class="bienvenida">Bienvenidos 💖</p>
</header>

<div class="botones-menu">

    <a href="index.php" class="card-btn">
        <i class="bi bi-house-door-fill"></i>
        Inicio
    </a>

    <a href="Reservaciones/reservaciones.php" class="card-btn">
        <i class="bi bi-calendar-heart-fill"></i>
        Reservaciones
    </a>

    <a href="Pagos/pagos.php" class="card-btn">
        <i class="bi bi-credit-card-2-front-fill"></i>
        Pagos
    </a>

    <a href="Historial/historial.php"   class="card-btn">
        <i class="bi bi-clock-history"></i>
        Historial
    </a>

    <a href="Clientes/servicios.php" class="card-btn">
        <i class="bi bi-scissors"></i>
        Servicios
    </a>

    <a href="Clientes/clientes.php" class="card-btn">
        <i class="bi bi-people-fill"></i>
        Clientes
    </a>

    <a href="Clientes/add_cliente.php" class="card-btn">
        <i class="bi bi-person-plus-fill"></i>
        + Nuevo Cliente
    </a>

    <?php if ($usuario): ?>
        <a href="Ingresar/logout.php" class="card-btn">
            <i class="bi bi-box-arrow-right"></i>
            Cerrar Sesión
        </a>
    <?php else: ?>
        <a href="Ingresar/login.php" class="card-btn">
            <i class="bi bi-box-arrow-in-right"></i>
            Iniciar Sesión
        </a>
    <?php endif; ?>

</div>

 <!--<main class="text-center">
    <section class="contenido">
        <h2>✨ Bienvenido a nuestro sistema de gestión ✨</h2>
        <p>Administra los servicios, citas, pagos y clientes de tu salón, barbería o spa desde una misma plataforma.</p>
    </section>
</main>-->

<footer>
    <!-- <p>2025 Plataforma de Gestión de Centros de Belleza</p> -->
	<p>Created by Berenirda Ruiz y Sterlin Lara - 2025<br>
Todos los derechos reservados &copy;</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
