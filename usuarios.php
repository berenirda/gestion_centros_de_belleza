<?php
session_start();
include("conexion.php");

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Solo el administrador puede acceder
if ($_SESSION['rol'] != 'administrador') {
    echo "<h2 style='color:red; text-align:center;'>🚫 Acceso denegado. Solo el administrador puede gestionar usuarios.</h2>";
    exit();
}

// Agregar nuevo usuario
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre_usuario'];
    $clave = md5($_POST['contrasena']);
    $rol = $_POST['rol'];

    $sql = "INSERT INTO usuarios (nombre_usuario, contrasena, rol) VALUES ('$nombre', '$clave', '$rol')";
    if ($conn->query($sql)) {
        $mensaje = "✅ Usuario agregado correctamente";
    } else {
        $mensaje = "⚠️ Error al agregar usuario: " . $conn->error;
    }
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM usuarios WHERE id=$id";
    if ($conn->query($sql)) {
        $mensaje = "🗑️ Usuario eliminado correctamente";
    } else {
        $mensaje = "⚠️ Error al eliminar usuario";
    }
}

// Obtener lista de usuarios
$result = $conn->query("SELECT * FROM usuarios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Usuarios</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>👥 Gestión de Usuarios</header>

<div style="text-align:right; margin-right:20px;">
    <a href="index.php">🏠 Volver al inicio</a> |
    <a href="logout.php">🚪 Cerrar sesión</a>
</div>

<div class="container">
    <h3>Agregar nuevo usuario</h3>
    <form method="POST">
        <label>Nombre de usuario:</label>
        <input type="text" name="nombre_usuario" required>
        
        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        
        <label>Rol:</label>
        <select name="rol">
            <option value="administrador">Administrador</option>
            <option value="empleado">Empleado</option>
        </select>

        <input type="submit" name="agregar" value="Agregar Usuario">
    </form>

    <?php if (isset($mensaje)) echo "<p style='color:blue;'>$mensaje</p>"; ?>

    <h3>Usuarios registrados</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
        <?php while ($fila = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre_usuario']; ?></td>
            <td><?php echo ucfirst($fila['rol']); ?></td>
            <td>
                <?php if ($fila['nombre_usuario'] != 'admin') { ?>
                    <a href="usuarios.php?eliminar=<?php echo $fila['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</a>
                <?php } else { ?>
                    <span style="color:gray;">(Admin principal)</span>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
