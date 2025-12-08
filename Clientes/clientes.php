<?php include("../BaseDeDatos/conexion.php"); error_reporting(E_ALL & ~E_NOTICE); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Gestión de Centros de Belleza</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../Estilos/style2.css">

</head>
<body>
<header>
    <h1 class="text-center">🧾 Lista de Clientes Registrados 💖</h1>
</header>

<main class="container">

    <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">
            <h4 class="mb-3 fw-bold">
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
                            $sql = "SELECT * FROM clientes ORDER BY nombre";
                            $resultado = $conn->query($sql);
                            
                            if ($resultado->num_rows > 0) {
                                while ($fila = $resultado->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $fila['id'] . "</td>";
                                    echo "<td>" . $fila['nombre'] . "</td>";
                                    echo "<td>" . $fila['telefono'] . "</td>";
                                    echo "<td>" . $fila['email'] . "</td>";
                                    echo "<td>" . $fila['fecha_registro'] . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No hay clientes registrados aún.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex gap-3">
                <a href="add_cliente.php" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Registrar Cliente
                </a>

                <a href="../index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al inicio
                </a>
                 <a href="../Historial/historial.php#tablaClientes" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"> </i> 📋 Ver historial de clientes </a>
                
            </div>
        </div>
    </div>

</main>

<footer class="text-center text-muted">
    © 2025 Plataforma de Gestión de Centros de Belleza
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablaClientes').DataTable({
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            }
        });
    });
</script>

</body>
</html>
