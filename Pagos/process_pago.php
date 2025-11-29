<?php 
include("../BaseDeDatos/conexion.php");

$cliente = $_POST['cliente_id'];
$servicio_id = $_POST['servicio_id'];   
$metodo = $_POST['metodo_pago'];


$sql_precio = "SELECT precio FROM servicios WHERE id = '$servicio_id'";
$resultado = $conn->query($sql_precio);
$fila = $resultado->fetch_assoc();

$monto = $fila['precio'];  


$sql = "INSERT INTO pagos (cliente_id, servicio_id, monto, metodo_pago) 
        VALUES ('$cliente', '$servicio_id', '$monto', '$metodo')";

if ($conn->query($sql)) {
    echo "<script>alert('Pago registrado exitosamente'); window.location='pagos.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
