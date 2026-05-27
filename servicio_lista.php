<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Trabajos</title>
  <link rel="stylesheet" href="card.css">
</head>

<?php
include("sesion.php");
include("conexion.php");

if ($_SESSION['roll'] == 1) {
    include("navar_admin.php");
} else {
    include("navar.php");
}
?>

<body>

<h1>Servicios</h1>

<div class="contenedor-cards">

<?php
$sql = "SELECT * FROM proyecto.trabajo WHERE Estado = 1 ORDER BY idTrabajo DESC";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)) {
?>

<div class="card">

    <img src="Imagenes/<?php echo $fila['Imagen']; ?>">

    <h3><?php echo $fila['TipoS']; ?></h3>
    <p><?php echo $fila['Descripcion']; ?></p>
    <strong>Q <?php echo $fila['Costo']; ?></strong>

    <div class="acciones">

        <a href="trabajo_actualizar.php?var1=<?php echo $fila['idTrabajo']; ?>">
            <button>Modificar</button>
        </a>

        <a href="trabajo_deshabilitar.php?id=<?php echo $fila['idTrabajo']; ?>"
           onclick="return confirm('¿Deshabilitar este servicio?')">
            <button>Deshabilitar</button>
        </a>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>