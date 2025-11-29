<?php
include("../BaseDeDatos/conexion.php");
error_reporting(E_ALL & ~E_NOTICE);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicios - Gestión de Centros de Belleza</title>
    <link rel="stylesheet" href="../Estilos/style.css">
</head>
<body>
    <header>
        <h1>💆‍♀️ Lista de Servicios Disponibles 💇‍♂️</h1>
    </header>

    <main>
        <table border="1" class="tabla">
            <tr>
                <th>ID</th>
                <th>Nombre del Servicio</th>
                <th>Tipo</th>
                <th>Precio</th>
            </tr>

            <?php
            $sql = "SELECT * FROM servicios ORDER BY tipo, nombre_servicio";
            $resultado = $conn->query($sql);

            if ($resultado->num_rows > 0) {
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila['id'] . "</td>";
                    echo "<td>" . $fila['nombre_servicio'] . "</td>";
                    echo "<td>" . $fila['tipo'] . "</td>";
                    echo "<td>RD$ " . number_format($fila['precio'], 2) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No hay servicios registrados.</td></tr>";
            }
            ?>
        </table>
        <a href="../index.php">⬅ Volver al inicio</a>
    </main>

    <footer>
        <p>© 2025 Plataforma de Gestión de Centros de Belleza</p>
    </footer>
</body>
</html>
