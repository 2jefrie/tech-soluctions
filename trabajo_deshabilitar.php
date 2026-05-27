<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "UPDATE proyecto.trabajo 
SET Estado = 0 
WHERE idTrabajo = '$id'";

mysqli_query($conexion, $sql);

header("Location: servicio_lista.php");
?>