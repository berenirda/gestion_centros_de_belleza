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
<title>Historial General</title>
<link rel="stylesheet" href="../Estilos/style.css">
</head>
<body>
<header>📋 Historial General - Gestión de Centros de Belleza</header>

<div class="container">
    <h2>Clientes Registrados</h2>
    <table>
        <tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Fecha de Registro</th></tr>
        <?php
        $clientes = $conn->query("SELECT * FROM clientes ORDER BY id DESC");
        while($row = $clientes->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nombre']}</td>
                    <td>{$row['telefono']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['fecha_registro']}</td>
                 </tr>";
        }
        ?>
    </table>
</div>

<div class="container">
    <h2>Reservaciones Realizadas</h2>
    <table>
        <tr><th>ID</th><th>Cliente</th><th>Servicio</th><th>Tipo</th><th>Fecha</th><th>Hora</th></tr>
        <?php
        $sql = "SELECT r.id, c.nombre AS cliente, s.nombre_servicio, s.tipo, r.fecha, r.hora 
                FROM reservaciones r
                JOIN clientes c ON r.cliente_id = c.id
                JOIN servicios s ON r.servicio_id = s.id
                ORDER BY r.id DESC";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['cliente']}</td>
                    <td>{$row['nombre_servicio']}</td>
                    <td>{$row['tipo']}</td>
                    <td>{$row['fecha']}</td>
                    <td>{$row['hora']}</td>
                 </tr>";
        }
        ?>
    </table>
</div>

<div class="container">
    <h2>Pagos Registrados</h2>
    <table>
        <tr><th>ID</th><th>Cliente</th><th>Monto</th><th>Método</th><th>Fecha</th></tr>
        <?php
        $sql = "SELECT p.id, c.nombre AS cliente, p.monto, p.metodo_pago, p.fecha_pago
                FROM pagos p
                JOIN clientes c ON p.cliente_id = c.id
                ORDER BY p.id DESC";
        $pagos = $conn->query($sql);
        while($row = $pagos->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['cliente']}</td>
                    <td>RD$ {$row['monto']}</td>
                    <td>{$row['metodo_pago']}</td>
                    <td>{$row['fecha_pago']}</td>
                 </tr>";
        }
        ?>
    </table>

    <a href="../index.php">⬅ Volver al inicio</a>
</div>
</body>
</html>
