<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajos</title>

    <link rel="stylesheet" href="card.css">
</head>

<body>

<?php
include("sesion.php");
include("conexion.php");

if ($_SESSION['roll'] == 1) {
    include("navar_admin.php");
} else {
    include("navar.php");
}
?>

<h1>Servicios</h1>
<br>

<form action="trabajo_insertar.php" method="POST" enctype="multipart/form-data">

    Tipo de servicio
    <br>
    <input type="text" name="TxtServicio" required>
    <br><br>

    Descripción
    <br>
    <input type="text" maxlength="200" placeholder="200 caracteres máximos" name="TxtDescripcion" required>
    <br><br>

    Precio
    <br>
    <input type="number" placeholder="Q.00" name="TxtPrecio" required>
    <br><br>

    Imagen
    <br>
    <input type="file" name="TxtImagen" accept="image/*" required>
    <br><br>

    <input type="submit" value="Enviar">

</form>

</body>
</html>