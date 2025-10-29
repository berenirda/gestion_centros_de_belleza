<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>


<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Cliente</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>Registro de Clientes</header>
<div class="container">
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <label>Teléfono:</label>
        <input type="text" name="telefono" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <input type="submit" name="guardar" value="Guardar Cliente">
    </form>

    <a href="index.php">⬅ Volver al inicio</a>

<?php
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO clientes (nombre, telefono, email) VALUES ('$nombre', '$telefono', '$email')";
    if ($conn->query($sql)) {
        echo "<p>✅ Cliente registrado con éxito.</p>";
    } else {
        echo "<p>Error: ".$conn->error."</p>";
    }
}
?>
</div>
</body>
</html>
