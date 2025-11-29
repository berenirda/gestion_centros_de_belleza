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
<title>Pagos</title>
<link rel="stylesheet" href="../Estilos/style.css">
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

   <label>Servicio:</label>
<select name="servicio_id" id="servicioSelect" required>
    <option value="">Seleccionar...</option>

    <?php
    $sql = "SELECT * FROM servicios ORDER BY tipo, nombre_servicio";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {

            
            echo "<option value='{$fila['id']}' data-precio='{$fila['precio']}'>
                    {$fila['nombre_servicio']} - RD$ " . number_format($fila['precio'], 2) . "
                  </option>";
        }
    }
    ?>
</select>


    <label>Método de pago:</label>
    <select name="metodo_pago" required>
        <option>Efectivo</option>
        <option>Tarjeta</option>
        <option>Transferencia</option>
    </select>

    <input type="submit" value="Registrar Pago">
</form>

<a href="../index.php">⬅ Volver al inicio</a>
</div>
</body>
</html>
