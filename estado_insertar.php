<?php
include("conexion.php");

$Estado = $_POST['TxtEstado'];
$sql = "INSERT INTO proyecto.estado(N_estado)
VALUES ('$Estado')";

$resultado = mysqli_query($conexion, $sql);
if ($resultado){
echo "Registros guardados";
header('Location: estado_form.php');

}else{
    echo "Error al guardar";
}


?>