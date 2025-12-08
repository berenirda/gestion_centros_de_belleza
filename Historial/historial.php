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

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="../Estilos/style2.css">
</head>

<body>

<header>
    <h1>📋 Historial General - Gestión de Centros de Belleza</h1>
</header>

<main class="container my-5">

    
    <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-people-fill"></i> Clientes Registrados
            </h4>

            <div class="table-responsive">
                <table id="tablaClientes" class="table table-striped table-hover align-middle" style="width:100%">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Fecha de Registro</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-calendar-check"></i> Reservaciones Realizadas
            </h4>

            <div class="table-responsive">
                <table id="tablaReservaciones" class="table table-striped table-hover align-middle" style="width:100%">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Servicios</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $sql = "
                        SELECT r.id, c.nombre AS cliente, r.fecha, r.hora
                        FROM reservaciones r
                        JOIN clientes c ON r.cliente_id = c.id
                        ORDER BY r.id DESC
                    ";
                    $result = $conn->query($sql);

                    while($row = $result->fetch_assoc()) {

                        $reservacion_id = $row['id'];
                    
                       
                        $servicios_sql = "
                            SELECT s.nombre_servicio, s.tipo
                            FROM reservacion_servicios rs
                            JOIN servicios s ON rs.servicio_id = s.id
                            WHERE rs.reservacion_id = '$reservacion_id'
                        ";
                        $servicios_res = $conn->query($servicios_sql);

                        $lista = "";
                        while($serv = $servicios_res->fetch_assoc()){
                            $lista .= "• {$serv['nombre_servicio']} ({$serv['tipo']})<br>";
                        }

                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['cliente']}</td>
                                <td>$lista</td>
                                <td>{$row['fecha']}</td>
                                <td>{$row['hora']}</td>
                              </tr>";
                    }
                    ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                <i class="bi bi-cash-coin"></i> Pagos Registrados
            </h4>

            <div class="table-responsive">
                <table id="tablaPagos" class="table table-striped table-hover align-middle" style="width:100%">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Monto</th>
                            <th>Método</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>

            <a href="../index.php" class="btn btn-outline-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
        </div>
    </div>

</main>

<footer class="text-center text-muted mb-4">
    © 2025 Plataforma de Gestión de Centros de Belleza
</footer>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tablaClientes').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }});
    $('#tablaReservaciones').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }});
    $('#tablaPagos').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }});
});
</script>

</body>
</html>

