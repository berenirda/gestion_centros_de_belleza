<?php
include("../BaseDeDatos/conexion.php");
error_reporting(E_ALL & ~E_NOTICE);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicios - Gestión de Centros de Belleza</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    
    <link rel="stylesheet" href="../Estilos/style2.css">
</head>
<body>

<header>
    <h1>💆‍♀️ Lista de Servicios - Gestión de Centros de Belleza 💇‍♂️</h1>
</header>

<main class="container my-5">

    <div class="card shadow-lg border-0 mb-5">
        <div class="card-body">

            <h4 class="fw-bold mb-3">
                <i class="bi bi-scissors"></i> Servicios Disponibles
            </h4>

            <div class="table-responsive">
                <table id="tablaServicios" class="table table-striped table-hover align-middle" style="width:100%">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre del Servicio</th>
                            <th>Tipo</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $sql = "SELECT * FROM servicios ORDER BY tipo, nombre_servicio";
                        $resultado = $conn->query($sql);

                        if ($resultado->num_rows > 0) {
                            while ($fila = $resultado->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$fila['id']}</td>
                                        <td>{$fila['nombre_servicio']}</td>
                                        <td>{$fila['tipo']}</td>
                                        <td>RD$ " . number_format($fila['precio'], 2) . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No hay servicios registrados.</td></tr>";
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
    $('#tablaServicios').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });
});
</script>

</body>
</html>

