<?php
session_start();
session_destroy();
header("Location: ../Ingresar/login.php");
exit();
?>
