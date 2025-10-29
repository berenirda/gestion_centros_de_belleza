<?php include("conexion.php");

$cliente = $_POST['cliente_id'];
$monto = $_POST['monto'];
$metodo = $_POST['metodo_pago'];

$sql = "INSERT INTO pagos (cliente_id, monto, metodo_pago) VALUES ('$cliente', '$monto', '$metodo')";
if ($conn->query($sql)) {
    echo "<script>alert('Pago registrado exitosamente'); window.location='pagos.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
