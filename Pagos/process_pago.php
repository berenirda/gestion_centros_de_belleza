<?php 
include("../BaseDeDatos/conexion.php");

if (
    !isset($_POST['res_id']) || 
    !isset($_POST['servicios']) || 
    !isset($_POST['metodo_pago'])
) {
    echo "<script>alert('Faltan datos del formulario'); window.location='pagos.php';</script>";
    exit();
}

$res_id   = $_POST['res_id'];
$servicios = $_POST['servicios']; 
$metodo    = $_POST['metodo_pago'];

$total = 0;


$buscar = $conn->query("SELECT cliente_id FROM reservaciones WHERE id = '$res_id'");
if ($row = $buscar->fetch_assoc()) {
    $cliente_id = $row['cliente_id'];
} else {
    echo "<script>alert('Reservación no encontrada'); window.location='pagos.php';</script>";
    exit();
}


foreach ($servicios as $servicio_id) {
    $res = $conn->query("SELECT precio FROM servicios WHERE id = '$servicio_id'");
    if($fila = $res->fetch_assoc()){
        $total += $fila['precio'];
    }
}


$sql = "INSERT INTO pagos (cliente_id, monto, metodo_pago) 
        VALUES ('$cliente_id', '$total', '$metodo')";

if ($conn->query($sql)) {
    echo "<script>alert('✅ Pago registrado correctamente'); window.location='pagos.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
