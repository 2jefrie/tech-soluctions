<?php
include("conexion.php");
$id = $_GET['id'];

$sql = "UPDATE proyecto.administrador 
SET  Estado = 0 
WHERE idAdmin = '$id';";

$resultado = mysqli_query($conexion, $sql);
header('Location: registro_lista.php');

?>