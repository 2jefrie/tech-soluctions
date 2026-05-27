<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios Elimninados</title>
    <link rel="stylesheet" href="listas.css">

</head>
<?php

include ("sesion.php");
include ("conexion.php");
        if ($_SESSION['roll'] == 1) {
            include ("navar_admin.php");
        } else {
          include ("navar.php");
        }
?>

<body>
<br> <br> <br> <br> <br>

<table border="1">
<tr>
<th>Id Usuario</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Correo</th>
<th>Contraseña</th>
<th>Modificar</th>
</tr>

<?php
include ("conexion.php");

$sql = "SELECT * FROM proyecto.administrador WHERE Estado = '0' order by idAdmin desc;";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){
?>

<tr>
    <td> <?php echo $fila[0]?> </td>
    <td> <?php echo $fila[1]?> </td>
    <td> <?php echo $fila[2]?> </td>
    <td> <?php echo $fila[3]?> </td>
    <td> <?php echo $fila[4]?> </td>    
    <td> <?php echo $fila[5]?> </td>
    <td><a href="reporte_registrou.php ?id=<?php echo $fila[0]?>"><input type="submit" value ="Reactivar" onclick="return confirm('¿Quieres reactivar este usuario?')" ></a></td>
   
</tr>
<?php 
}

?>


</table>    
</body>
</html>