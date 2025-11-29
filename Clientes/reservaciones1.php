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
<title>Reservaciones</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <input type="submit" name="reservar" value="Reservar" class="btn btn-primary mt-2">
</form>

<a href="index.php" class="btn btn-link mt-3">⬅ Volver al inicio</a>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title w-100" id="modalLabel">✅ Cita reservada correctamente</h5>
      </div>
      <div class="modal-body">
        <p>Tu cita se ha registrado con éxito en el sistema.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <a href="../Estilos/reservaciones1.php" class="btn btn-outline-success">➕ Crear otra cita</a>
        <a href="index.php" class="btn btn-success">🏠 Ir al menú de inicio</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php
if (isset($_POST['reservar'])) {
    $cliente = $_POST['cliente_id'];
    $servicio = $_POST['servicio_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO reservaciones (cliente_id, servicio_id, fecha, hora) 
            VALUES ('$cliente', '$servicio', '$fecha', '$hora')";

    if ($conn->query($sql)) {
        echo "<script>
                var modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
                modal.show();
              </script>";
    } else {
        echo "<div class='alert alert-danger mt-3 text-center'>Error: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
