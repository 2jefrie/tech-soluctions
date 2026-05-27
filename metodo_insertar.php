<?php  
include ("conexion.php");

$Metodo = $_POST['TxtMetodo'];

$sql = "INSERT INTO proyecto.Metodo_P (Metodo)
VALUES ('$Metodo')";


$resultado = mysqli_query($conexion, $sql);
if ($resultado){
echo "Registros guardados";
header('Location: metodo_form.php');

}else{
    echo "Error al guardar";
}



?>