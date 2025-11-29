<?php
session_start();
include("../BaseDeDatos/conexion.php");

if (isset($_POST['entrar'])) {
    $nombre_usuario = $_POST['nombre_usuario'];
    $contrasena = md5($_POST['contrasena']);

    $sql = "SELECT * FROM usuarios WHERE nombre_usuario='$nombre_usuario' AND contrasena='$contrasena'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        $_SESSION['usuario'] = $usuario['nombre_usuario'];
        $_SESSION['rol'] = $usuario['rol'];
        header("Location: ../index.php");
    } else {
        $error = "⚠️ Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Iniciar Sesión</title>
<link rel="stylesheet" href="../Estilos/style.css">
</head>
<body>
<header>🔐 Ingreso al Sistema</header>

<div class="container">
    <form method="POST">
        <label>Nombre de usuario:</label>
        <input type="text" name="nombre_usuario" required>
        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>
        <input type="submit" name="entrar" value="Entrar">
    </form>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</div>
</body>
</html>
