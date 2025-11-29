<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Ingresar/login.php");
    exit();
}

include("../BaseDeDatos/conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Cliente</title>
<link rel="stylesheet" href="../Estilos/style.css">
</head>

<body>
<header>Añadir Clientes</header>

<div class="container">

<form method="POST" action="">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <!-- ESTE name ES NECESARIO -->
    <input type="submit" name="guardar" value="Guardar Cliente">
</form>

<a href="../index.php">⬅ Volver al inicio</a>
</div>

<?php

if (isset($_POST['guardar'])) {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO clientes (nombre, telefono, email) 
            VALUES ('$nombre', '$telefono', '$email')";

    if ($conn->query($sql)) {
        echo "<script>alert('Cliente registrado con éxito'); window.location='clientes.php';</script>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
}
?>

</body>
</html>

