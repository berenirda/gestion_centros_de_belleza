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

    
    

<label>Reservación:</label>
<select name="res_id" required>
    <option value="">Seleccionar...</option>
    <?php
    $reservaciones = $conn->query("
        SELECT r.id, c.nombre, r.fecha, r.hora
        FROM reservaciones r
        INNER JOIN clientes c ON r.cliente_id = c.id
        ORDER BY r.id DESC
    ");

    while ($r = $reservaciones->fetch_assoc()) {
        echo "<option value='{$r['id']}'>
                #{$r['id']} - {$r['nombre']} ({$r['fecha']} {$r['hora']})
              </option>";
    }
    ?>
</select>

   
     <label>Servicios a pagar:</label>
    <select name="servicios[]" multiple required style="height:150px;">
        <?php
        $servicios = $conn->query("SELECT * FROM servicios ORDER BY tipo, nombre_servicio");
        while($s = $servicios->fetch_assoc()){
            echo "<option value='{$s['id']}'>
                    {$s['nombre_servicio']} - RD$ ".number_format($s['precio'],2)."
                  </option>";
        }
        ?>
    </select>





    <small>Mantén Shift para seleccionar varios</small> 
    
    <label>Método de pago:</label>
    <select name="metodo_pago" required>
        <option value="">Seleccionar...</option>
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

