<?php 
include("conexion.php");
$id = $_GET['var1'];

$sql= "SELECT * FROM proyecto.hoja_servicio WHERE idhoja_servicio = '$id';";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="hoja_servicio.css">
    <meta charset="UTF-8">
    <title>Actualizar</title>
</head>


<?php

include ("sesion.php");

        if ($_SESSION['roll'] == 1) {
            include ("navar_admin.php");
        } else {
          include ("navar.php");
        }
?>
<body>

<form action="historial_update.php" method="POST"><br>

ID: <br>
<input type="number" name="id" value="<?php echo $fila[0]; ?>" readonly>
<br><br>

Tipo de Equipo: <br> 
<select name="SelectEquipo">
<?php
$sqlEquipo = "SELECT * FROM proyecto.equipo;";
$resultadoEquipo = mysqli_query($conexion, $sqlEquipo);
while($filaEquipo = mysqli_fetch_array($resultadoEquipo)){
?>
<option value="<?php echo $filaEquipo[0] ?>">
    <?php echo $filaEquipo[1] ?>
</option>
<?php } ?>
</select>

<br><br>

Marca: <br>
<input type="text" name="TxtMarca" value="<?php echo $fila[2]; ?>">
<br><br>

Modelo: <br>
<input type="text" name="TxtModelo" value="<?php echo $fila[3]; ?>">
<br><br>

Detalles: <br>
<input type="text" name="TxtDetalles" value="<?php echo $fila[4]; ?>">
<br><br>

Tipo de disco duro: <br>
<input type="text" name="TxtTipoD" value="<?php echo $fila[5]; ?>">
<br><br>

Capacidad de disco: <br>
<input type="text" name="TxtCapacidad" value="<?php echo $fila[6]; ?>">
<br><br>

RAM: <br>
<input type="text" name="TxtRam" value="<?php echo $fila[7]; ?>">
<br><br>

Tarjeta Grafica: <br>
<input type="text" name="TxtTarjeta" value="<?php echo $fila[8]; ?>">
<br><br>

Procesador: <br>
<input type="text" name="TxtProcesador" value="<?php echo $fila[9]; ?>">
<br><br>

Fecha de ingreso: <br>
<input type="date" name="TxtFechaIngreso" value="<?php echo $fila[10]; ?>">
<br><br>

Diagnostico: <br>
<input type="text" name="TxtDiagnostico" value="<?php echo $fila[11]; ?>">
<br><br>

Tipo de Trabajo <br>
<select name="SelectTrabajo">
<?php
$sqlTrabajo = "SELECT * FROM proyecto.trabajo;";
$resultadoTrabajo = mysqli_query($conexion, $sqlTrabajo);
while($filaTrabajo = mysqli_fetch_array($resultadoTrabajo)){
?>
<option value="<?php echo $filaTrabajo[0] ?>">
    <?php echo $filaTrabajo[1] ?>
</option>
<?php } ?>
</select>

<br><br>

<h3>Datos del Cliente</h3>

<?php
$idCliente = $fila[13];

$sqlCliente = "SELECT * FROM proyecto.cliente WHERE idCliente = '$idCliente'";
$resCliente = mysqli_query($conexion, $sqlCliente);
$cli = mysqli_fetch_array($resCliente);
?>

<input type="hidden" name="idCliente" value="<?php echo $cli[0]; ?>">

Nombre <br>
<input type="text" name="TxtNombre" value="<?php echo $cli[1]; ?>"><br><br>

Apellido <br>
<input type="text" name="TxtApellido" value="<?php echo $cli[2]; ?>"><br><br>

Telefono <br>
<input type="text" name="TxtTelefono" value="<?php echo $cli[3]; ?>"><br><br>

Telefono auxiliar <br>
<input type="text" name="TxtAuxiliar" value="<?php echo $cli[4]; ?>"><br><br>

Correo <br>
<input type="email" name="TxtCorreo" value="<?php echo $cli[5]; ?>"><br><br>

Tecnico <br>
<select name="SelectAdmin">
<?php
$sqlAdmin = "SELECT * FROM proyecto.administrador;";
$resultadoAdmin = mysqli_query($conexion, $sqlAdmin);
while($filaAdmin = mysqli_fetch_array($resultadoAdmin)){
?>
<option value="<?php echo $filaAdmin[0] ?>">
    <?php echo $filaAdmin[1] ?>
</option>
<?php } ?>
</select>

<br><br>

Estado del servicio<br>
<select name="SelectEstado">
<?php
$sqlEstado = "SELECT * FROM proyecto.estado LIMIT 3;";
$resultadoEstado = mysqli_query($conexion, $sqlEstado);
while($filaEstado = mysqli_fetch_array($resultadoEstado)){
?>
<option value="<?php echo $filaEstado[0] ?>">
    <?php echo $filaEstado[1] ?>
</option>
<?php } ?>
</select>

<br><br>

Fecha de entrega: <br>
<input type="date" name="TxtEntrega" value="<?php echo $fila[16]; ?>">
<br><br>

Método de Pago <br>
<select name="SelectMetodo">
<?php
$sqlMetodo = "SELECT * FROM proyecto.metodo_P;";
$resultadoMetodo = mysqli_query($conexion, $sqlMetodo);
while($filaMetodo = mysqli_fetch_array($resultadoMetodo)){
?>
<option value="<?php echo $filaMetodo[0] ?>">
    <?php echo $filaMetodo[1] ?>
</option>
<?php } ?>
</select>

<br><br>

Total: <br>
<input type="text" name="TxtTotal" value="<?php echo $fila[18]; ?>">
<br><br>

<input type="submit" value="Modificar">
 <a href="hoja_servicio_lista.php">Volver</a>
</form>
</body>
</html>