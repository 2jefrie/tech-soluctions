<?php 
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: trabajo_form.php");
    exit;
}

if (
    empty($_POST['TxtServicio']) ||
    empty($_POST['TxtDescripcion']) ||
    empty($_POST['TxtPrecio']) ||
    empty($_FILES['TxtImagen']['name'])
) {
    header("Location: trabajo_form.php");
    exit;
}

$TipoS = $_POST['TxtServicio'];
$Descripcion = $_POST['TxtDescripcion'];
$Costo = $_POST['TxtPrecio'];


$Imagen = $_FILES['TxtImagen']['name'];
$ImgTemp = $_FILES['TxtImagen']['tmp_name'];


$Carpeta_destino = "Imagenes/";


$ImagenFinal = time() . "_" . $Imagen;

$ruta_final = $Carpeta_destino . $ImagenFinal;


move_uploaded_file($ImgTemp, $ruta_final);


$sql = "INSERT INTO proyecto.trabajo (TipoS, Descripcion, Costo, Imagen)
VALUES ('$TipoS', '$Descripcion', '$Costo', '$ImagenFinal')";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    header('Location: trabajo_form.php');
    exit;
} else {
    echo "Error al guardar: " . mysqli_error($conexion);
}
?>