<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Ingresar/login.php");
    exit();
}
?>


<?php include("../BaseDeDatos/conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reservaciones</title>
<link rel="stylesheet" href="../Estilos/style.css">



</head>
<body>
<header>Reservaciones de Citas</header>
<div class="container">
<form method="POST">
    <label>Cliente:</label>
    <select name="cliente_id" required>
        <option value="">Seleccionar...</option>
        <?php
        $clientes = $conn->query("SELECT * FROM clientes");
        while ($c = $clientes->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
        }
        ?>
    </select>

    <label>Servicio:</label>
    <select name="servicio_id" required>
        <option value="">Seleccionar...</option>
        <?php
        $servicios = $conn->query("SELECT * FROM servicios ORDER BY tipo");
        while ($s = $servicios->fetch_assoc()) {
            echo "<option value='{$s['id']}'>{$s['nombre_servicio']} ({$s['tipo']})</option>";
        }
        ?>
    </select>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>
    <label>Hora:</label>
    <input type="time" name="hora" required>
    <input type="submit" name="reservar" value="Reservar">
</form>

<a href="../index.php">⬅ Volver al inicio</a>

<?php
if (isset($_POST['reservar'])) {
    $cliente = $_POST['cliente_id'];
    $servicio = $_POST['servicio_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO reservaciones (cliente_id, servicio_id, fecha, hora) 
            VALUES ('$cliente', '$servicio', '$fecha', '$hora')";
    if ($conn->query($sql)) {
        echo "<p>✅ Cita reservada correctamente.</p>";
    } else {
        echo "<p>Error: ".$conn->error."</p>";
    }
}
?>
</div>
</body>
</html>


