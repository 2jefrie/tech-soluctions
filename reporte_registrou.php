<?php
include("conexion.php");
$id = $_GET['id'];

$sql = "UPDATE proyecto.administrador 
SET  Estado = 1 
WHERE idAdmin = '$id';";

$resultado = mysqli_query($conexion, $sql);
header('Location: reporte_registro.php');

?>