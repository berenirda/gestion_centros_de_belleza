<?php
include("../BaseDeDatos/conexion.php");
error_reporting(E_ALL & ~E_NOTICE);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Gestión de Centros de Belleza</title>
    <link rel="stylesheet" href="../Estilos/style.css">
</head>
<body>
    <header>
        <h1>🧾 Lista de Clientes Registrados 💖</h1>
    </header>

    <main>
        <table border="1" class="tabla">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Fecha de Registro</th>
            </tr>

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
                echo "<tr><td colspan='5'>No hay clientes registrados aún.</td></tr>";
            }
            ?>
        </table>
        
        <a href="add_cliente.php">+ Registrar clientes</a>
        <a href="../index.php">⬅ Volver al inicio</a>
    </main>

    <footer>
        <p>© 2025 Plataforma de Gestión de Centros de Belleza</p>
    </footer>
</body>
</html>
