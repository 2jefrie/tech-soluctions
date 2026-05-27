<?php 
include("conexion.php");

$id = $_GET['var1'];

$sql = "SELECT * FROM proyecto.trabajo WHERE idTrabajo = '$id'";
$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Trabajo</title>
    <link rel="stylesheet" href="card.css">
</head>

<body>

<h2>Modificar Servicio</h2>

<form action="trabajo_update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $fila['idTrabajo']; ?>">

Tipo de servicio:
<br>
<input type="text" name="TxtServicio" value="<?php echo $fila['TipoS']; ?>">
<br><br>

Descripción:
<br>
<input type="text" name="TxtDescripcion" value="<?php echo $fila['Descripcion']; ?>">
<br><br>

Precio:
<br>
<input type="number" name="TxtPrecio" value="<?php echo $fila['Costo']; ?>">
<br><br>

Imagen actual:
<br>
<img src="Imagenes/<?php echo $fila['Imagen']; ?>" width="120">
<br><br>

Cambiar imagen:
<br>
<input type="file" name="TxtImagen" accept="image/*">
<br><br>

<input type="submit" value="Actualizar">

</form>

</body>
</html>