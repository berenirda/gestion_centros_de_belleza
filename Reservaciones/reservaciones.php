<!-- < ?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Ingresar/login.php");
    exit();
}
?>

< ?php include("../BaseDeDatos/conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reservaciones</title>
<link rel="stylesheet" href="../Estilos/style.css">
</head>

<body>
<header>Reservaciones de Citas</header>

<div class="container">
<form method="POST">

    <label>Cliente:</label>
    <select name="cliente_id" required>
        <option value="">Seleccionar...</option>
        < ?php
        $clientes = $conn->query("SELECT * FROM clientes");
        while ($c = $clientes->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
        }
        ?>
    </select>

    <label>Servicios (puedes seleccionar varios):</label>
    <select name="servicios[]" multiple required style="height:120px;">
        < ?php
        $servicios = $conn->query("SELECT * FROM servicios ORDER BY tipo");
        while ($s = $servicios->fetch_assoc()) {
            echo "<option value='{$s['id']}'>{$s['nombre_servicio']} ({$s['tipo']})</option>";
        }
        ?>
    </select>
    <small>Mantén presionada la tecla CTRL para seleccionar varios</small> </p>

</select>
    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <label>Hora:</label>
    <input type="time" name="hora" required>

    <input type="submit" name="reservar" value="Reservar">

</form>

<a href="../index.php">⬅ Volver al inicio</a>
<a href="../Historial/historial.php#tablaReservaciones"> 📋 Ver historial de reservaciones </a>

< ?php
if (isset($_POST['reservar'])) {

    $cliente = $_POST['cliente_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $servicios = $_POST['servicios']; 

    
    $sql = "INSERT INTO reservaciones (cliente_id, fecha, hora)
            VALUES ('$cliente', '$fecha', '$hora')";

    if ($conn->query($sql)) {

       
        $reservacion_id = $conn->insert_id;

       
        foreach ($servicios as $servicio_id) {
            $conn->query("INSERT INTO reservacion_servicios (reservacion_id, servicio_id) 
                          VALUES ('$reservacion_id', '$servicio_id')");
        }

        echo "<p>✅ Cita reservada con múltiples servicios correctamente.</p>";

    } else {
        echo "<p>Error: ".$conn->error."</p>";
    }
}
?>
</div>

</body>
</html> -->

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


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../Estilos/style.css">

<script>
let serviciosSeleccionados = [];

function agregarServicio() {
    const select = document.getElementById("servicio_select");
    const id = select.value;

    if (!id) return;

    if (serviciosSeleccionados.includes(id)) {
        alert("Este servicio ya fue agregado.");
        return;
    }

    serviciosSeleccionados.push(id);
    renderServicios();
}

function eliminarServicio(id) {
    serviciosSeleccionados = serviciosSeleccionados.filter(s => s !== id);
    renderServicios();
}

function renderServicios() {
    const lista = document.getElementById("lista_servicios");
    const hidden = document.getElementById("servicios_hidden");

    lista.innerHTML = "";
    hidden.innerHTML = "";

    serviciosSeleccionados.forEach(id => {
        const option = document.querySelector(`#servicio_select option[value="${id}"]`);

        lista.innerHTML += `
            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin:5px 0;
                padding:6px;
                border:1px solid #ddd;
                border-radius:8px;
            ">
                <span>${option.text}</span>
                <button type="button" onclick="eliminarServicio('${id}')" 
                    style="height:38px; width:38px; font-size:16px; text-align:center;">
                    ❌
                </button>
            </div>
        `;

        hidden.innerHTML += `<input type="hidden" name="servicios[]" value="${id}">`;
    });
}
</script>
</head>

<body>
<header>Reservaciones de Citas</header>

<div class="container">
<form method="POST">

    <label>Cliente:</label>
    <select name="cliente_id" required class="form-select">
        <option value="">Seleccionar...</option>
        <?php
        $clientes = $conn->query("SELECT * FROM clientes");
        while ($c = $clientes->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
        }
        ?>
    </select>

    <label style="margin-top:10px;">Agregar servicio:</label>
    <div class="d-flex gap-2 align-items-center">
        <select id="servicio_select" class="form-select">
            <option value="">Seleccionar servicio...</option>
            <?php
            $servicios = $conn->query("SELECT * FROM servicios ORDER BY tipo");
            while ($s = $servicios->fetch_assoc()) {
                echo "<option value='{$s['id']}'>{$s['nombre_servicio']} ({$s['tipo']})</option>";
            }
            ?>
        </select>

        <button type="button" onclick="agregarServicio()"
            style="height:38px; width:38px; font-size:18px; padding:0;">
            +
        </button>
    </div>

    <label style="margin-top:10px;">Servicios seleccionados:</label>
    <div id="lista_servicios" style="margin-bottom:10px;"></div>

    <!-- Inputs ocultos -->
    <div id="servicios_hidden"></div>

    <label>Fecha:</label>
    <input type="date" name="fecha" required class="form-control">

    <label>Hora:</label>
    <input type="time" name="hora" required class="form-control">

    <input type="submit" name="reservar" value="Reservar">
</form>

<a href="../index.php">⬅ Volver al inicio</a> |
<a href="../Historial/historial.php#tablaReservaciones">📋 Ver historial de reservaciones</a>

<?php
if (isset($_POST['reservar'])) {

    $cliente = $_POST['cliente_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $servicios = isset($_POST['servicios']) ? $_POST['servicios'] : [];

    if (empty($servicios)) {
        echo "<p style='color:red;'>❌ Debes seleccionar al menos un servicio.</p>";
    } else {

        $sql = "INSERT INTO reservaciones (cliente_id, fecha, hora)
                VALUES ('$cliente', '$fecha', '$hora')";

        if ($conn->query($sql)) {

            $reservacion_id = $conn->insert_id;

            foreach ($servicios as $servicio_id) {
                $conn->query("INSERT INTO reservacion_servicios (reservacion_id, servicio_id) 
                              VALUES ('$reservacion_id', '$servicio_id')");
            }

            echo "<p>✅ Cita reservada correctamente.</p>";

        } else {
            echo "<p>Error: ".$conn->error."</p>";
        }
    }
}
?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

