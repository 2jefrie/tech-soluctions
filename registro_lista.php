<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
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
<form action="registro_lista.php" method="POST">
<input type="text" name="Busqueda" placeholder="Busqueda por nombre"> 
<input type="submit" value="Buscar">
<br> <br>
</form>

<?php
if($_POST){
?>

<table border="1">
<tr>
<th>Id Usuario</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Correo</th>
<th>Contraseña</th>
<th>Modificar</th>
<th>Eliminar</th>
</tr>

<?php
include ("conexion.php");
$Busqueda = $_POST['Busqueda'];
$sql = "SELECT * FROM proyecto.administrador WHERE Nombre LIKE '%$Busqueda%' AND Estado = '1' order by idAdmin  desc;";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){
?>

<tr>
    <td><?php echo $fila[0]?></td>
    <td><?php echo $fila[1]?></td>
    <td><?php echo $fila[2]?></td>
    <td><?php echo $fila[3]?></td>
    <td><?php echo $fila[4]?></td>    
<td><?php echo $fila[5]?></td>    


    <td>
        <a href="registro_actualizar.php?var1=<?php echo $fila[0]?>">
            <input type="button" value="Modificar">
        </a>
    </td>

    <td>
        <a href="registro_eliminar.php?id=<?php echo $fila[0]?>">
            <input type="button" value="Eliminar" onclick="return confirm('¿Seguro que quieres eliminar este cliente?')">
        </a>
    </td>
</tr>

<?php 
}
?>

</table>    



<?php
} else{
?>




<table border="1">
<tr>
<th>Id Usuario</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Correo</th>
<th>Contraseña</th>
<th>Modificar</th>
<th>Eliminar</th>
</tr>

<?php
include ("conexion.php");
$sql = "SELECT * FROM proyecto.administrador WHERE Estado = '1' order by idAdmin  desc;";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){
?>

<tr>
    <td><?php echo $fila[0]?></td>
    <td><?php echo $fila[1]?></td>
    <td><?php echo $fila[2]?></td>
    <td><?php echo $fila[3]?></td>
    <td><?php echo $fila[4]?></td>    
<td><?php echo $fila[5]?></td> 
 
 

    <td>
        <a href="registro_actualizar.php?var1=<?php echo $fila[0]?>">
            <input type="button" value="Modificar">
        </a>
    </td>

    <td>
        <a href="registro_eliminar.php?id=<?php echo $fila[0]?>">
            <input type="button" value="Eliminar"  onclick="return confirm('¿Seguro que quieres eliminar este cusuario?')">
        </a>
    </td>

    
</tr>

<?php 
}
?>

</table> 

<?php
}
?>



</body>
</html>