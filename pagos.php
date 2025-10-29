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
<title>Pagos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>Gestión de Pagos</header>
<div class="container">
<form method="POST" action="process_pago.php">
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

    <label>Monto:</label>
    <input type="number" step="0.01" name="monto" required>

    <label>Método de pago:</label>
    <select name="metodo_pago" required>
        <option>Efectivo</option>
        <option>Tarjeta</option>
        <option>Transferencia</option>
    </select>

    <input type="submit" value="Registrar Pago">
</form>

<a href="index.php">⬅ Volver al inicio</a>
</div>
</body>
</html>
