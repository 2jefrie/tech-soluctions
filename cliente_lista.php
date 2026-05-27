<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>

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
    <br> 

<h1>Lista de Clientes</h1>

<form action="cliente_lista.php" method="POST">

    <input 
    type="text"  name="Busqueda"  placeholder="Busqueda por nombre">

    <input   type="submit" value="Buscar">
</form>

<?php

if($_POST){

?>

<table border="1">

<tr>

<th>Id</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Auxiliar</th>
<th>Correo</th>
<th>Acciones</th>

</tr>

<?php

$Busqueda = $_POST['Busqueda'];

$sql = "SELECT DISTINCT 

c.idCliente,
c.Nombre,
c.Apellido,
c.Telefono,
c.Telefono_A,
c.Correo

FROM proyecto.cliente c

INNER JOIN proyecto.hoja_servicio h
ON c.idCliente = h.Cliente_idCliente

WHERE c.Nombre LIKE '%$Busqueda%'
AND h.Estado_idEstado != 1

ORDER BY c.idCliente DESC;";

$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){

?>

<tr>

<td><?php echo $fila['idCliente']?></td>
<td><?php echo $fila['Nombre']?></td>
<td><?php echo $fila['Apellido']?></td>
<td><?php echo $fila['Telefono']?></td>
<td><?php echo $fila['Telefono_A']?></td>
<td><?php echo $fila['Correo']?></td>

<td>

    <div class="acciones">

        <a href="cliente_ver.php?varC=<?php echo $fila['idCliente']?>"
           class="btn-custom">

            Ver Hoja de Servicio

        </a>

    </div>

</td>

</tr>

<?php } ?>

</table>

<?php

} else {

?>

<table border="1">

<tr>

<th>Id</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Auxiliar</th>
<th>Correo</th>
<th>Acciones</th>

</tr>

<?php

$sql = "SELECT DISTINCT 

c.idCliente,
c.Nombre,
c.Apellido,
c.Telefono,
c.Telefono_A,
c.Correo

FROM proyecto.cliente c

INNER JOIN proyecto.hoja_servicio h
ON c.idCliente = h.Cliente_idCliente

WHERE h.Estado_idEstado != 1

ORDER BY c.idCliente DESC;";

$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){

?>

<tr>

<td><?php echo $fila['idCliente']?></td>
<td><?php echo $fila['Nombre']?></td>
<td><?php echo $fila['Apellido']?></td>
<td><?php echo $fila['Telefono']?></td>
<td><?php echo $fila['Telefono_A']?></td>
<td><?php echo $fila['Correo']?></td>

<td>

    <div class="acciones">

        <a href="cliente_ver.php?varC=<?php echo $fila['idCliente']?>"
           class="btn-custom">

            Ver Hoja de Servicio

        </a>

    </div>

</td>

</tr>

<?php } ?>

</table>

<?php } ?>

</body>
</html>