<?php
include("conexion.php");

$id = $_POST['id'];
$TipoS = $_POST['TxtServicio'];
$Descripcion = $_POST['TxtDescripcion'];
$Costo = $_POST['TxtPrecio'];


$sql_img = "SELECT Imagen FROM proyecto.trabajo WHERE idTrabajo = '$id'";
$result_img = mysqli_query($conexion, $sql_img);
$fila_img = mysqli_fetch_array($result_img);

$imagen_final = $fila_img['Imagen']; 


if (!empty($_FILES['TxtImagen']['name'])) {

    $Imagen = $_FILES['TxtImagen']['name'];
    $Tmp = $_FILES['TxtImagen']['tmp_name'];

    $Carpeta = "Imagenes/";
    $ImagenNueva = time() . "_" . $Imagen;

    move_uploaded_file($Tmp, $Carpeta . $ImagenNueva);

    $imagen_final = $ImagenNueva;
}


$sql = "UPDATE proyecto.trabajo 
SET TipoS='$TipoS',
    Descripcion='$Descripcion',
    Costo='$Costo',
    Imagen='$imagen_final'
WHERE idTrabajo='$id'";

mysqli_query($conexion, $sql);

header("Location: servicio_lista.php");
?>