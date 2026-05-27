<?php
include("conexion.php");

$Equipo = $_POST['TxtEquipo'];
$sql = "INSERT INTO proyecto.Equipo(Tipo_E)
VALUES ('$Equipo')";

$resultado = mysqli_query($conexion, $sql);
if ($resultado){
echo "Registros guardados";
header('Location: equipo_form.php');

}else{
    echo "Error al guardar";
}


?>