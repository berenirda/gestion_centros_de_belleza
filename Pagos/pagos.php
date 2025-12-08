<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Ingresar/login.php");
    exit();
}

include("../BaseDeDatos/conexion.php");


if (isset($_POST['ajax']) && $_POST['ajax'] == 'servicios' && isset($_POST['res_id'])) {

    $res_id = $_POST['res_id'];

    $query = $conn->query("
        SELECT s.id, s.nombre_servicio, s.precio
        FROM reservacion_servicios rs
        INNER JOIN servicios s ON rs.servicio_id = s.id
        WHERE rs.reservacion_id = '$res_id'
    ");

    if ($query->num_rows > 0) {
        while($s = $query->fetch_assoc()) {
            echo "<option value='{$s['id']}'>
                    {$s['nombre_servicio']} - RD$ ".number_format($s['precio'],2)."
                  </option>";
        }
    } else {
        echo "<option disabled>Esta reservación no tiene servicios</option>";
    }
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pagos</title>
<link rel="stylesheet" href="../Estilos/style.css">



<script>
function cargarServicios(res_id) {

    if(res_id === "") {
        document.getElementById("servicios").innerHTML = "<option>Seleccione una reservación</option>";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "pagos.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        if (this.status === 200) {
            let serviciosSelect = document.getElementById("servicios");
            serviciosSelect.innerHTML = this.responseText;

            
            for (let i = 0; i < serviciosSelect.options.length; i++) {
                serviciosSelect.options[i].selected = true;
            }
        }
    }

    xhr.send("ajax=servicios&res_id=" + res_id);
}
</script>

</head>

<body>
<header>Gestión de Pagos</header>

<div class="container">
<form method="POST" action="process_pago.php">

    <label>Reservación:</label>
    <select name="res_id" required onchange="cargarServicios(this.value)">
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
    <select name="servicios[]" id="servicios" multiple required style="height:150px;">
        <option>Seleccione una reservación</option>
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
<a href="../Historial/historial.php#tablaPagos"> 📋 Ver historial de pagos </a>

</div>

</body>
</html>
