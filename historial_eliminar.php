<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "UPDATE proyecto.hoja_servicio
SET Estado_idEstado = '4'
WHERE idHoja_Servicio = '$id';";

$resultado = mysqli_query($conexion, $sql);

header('Location: hoja_servicio_lista.php');

?>