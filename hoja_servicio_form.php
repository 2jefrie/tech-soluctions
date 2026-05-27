<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoja de Servicio</title>

    <link rel="stylesheet" href="hoja_servicio.css">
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

<form action="hoja_servicio_insertar.php" method="POST">

<h1>Hoja de Servicio</h1>

<div class="contenedor-principal">

    <div class="columna">

        <h2>Apartado Técnico</h2>

        <label>Tipo de Equipo</label>

        <select name="SelectEquipo" required>

            <option selected disabled>Equipo</option>

            <?php
            $sql = "SELECT * FROM proyecto.equipo;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option value="<?php echo $fila[0] ?>">
                <?php echo $fila[1] ?>
            </option>

            <?php } ?>

        </select>

        <label>Marca</label>
        <input type="text" name="TxtMarca" required>

        <label>Modelo</label>
        <input type="text" name="TxtModelo" required>

        <label>Tipo de disco</label>
        <input type="text" name="TxtTipoD">

        <label>Capacidad de disco</label>
        <input type="text" name="TxtCapacidad">

        <label>RAM</label>
        <input type="text" name="TxtRam">

        <label>Tarjeta Grafica</label>
        <input type="text" name="TxtTarjeta">

        <label>Procesador</label>
        <input type="text" name="TxtProcesador">

        <label>Fecha de ingreso</label>
        <input type="date" name="TxtIngreso" required>

        <label>Tipo de Trabajo</label>

        <select 
        name="SelectTrabajo" 
        id="SelectTrabajo" 
        required>

            <option selected disabled>
                Tipo de Mantenimiento
            </option>

            <?php
            $sql = "SELECT * FROM proyecto.trabajo;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option 
            value="<?php echo $fila[0] ?>"
            data-precio="<?php echo $fila[3] ?>"
            >
                <?php echo $fila[1] ?>
            </option>

            <?php } ?>

        </select>

        <label>Detalles</label>
        <textarea name="TxtDetalles" required></textarea>

        <label>Diagnostico</label>
        <textarea name="TxtDiagnostico" required></textarea>

    </div>

    <div class="columna">

        <h2>Datos del Cliente</h2>

        <label>Clientes Registrados</label>

        <select name="SelecCliente" id="SelecCliente">

            <option value="" selected disabled>Clientes anteriores</option>

            <?php
            $sql = "SELECT * FROM proyecto.cliente;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option 
            value="<?php echo $fila[0] ?>"

            data-nombre="<?php echo $fila['Nombre'] ?>"
            data-apellido="<?php echo $fila['Apellido'] ?>"
            data-telefono="<?php echo $fila['Telefono'] ?>"
            data-auxiliar="<?php echo $fila['Telefono_A'] ?>"
            data-correo="<?php echo $fila['Correo'] ?>"

            >
                <?php echo $fila['Nombre'] . " " . $fila['Apellido'] ?>
            </option>

            <?php } ?>

        </select>

        <label>Nombre</label>
        <input 
        type="text" 
        name="TxtNombre"
        id="TxtNombre"
        required>

        <label>Apellido</label>
        <input 
        type="text" 
        name="TxtApellido"
        id="TxtApellido"
        required>

        <label>Telefono</label>
        <input 
        type="tel" 
        name="TxtTelefono"
        id="TxtTelefono"
        required>

        <label>Telefono auxiliar</label>
        <input 
        type="tel" 
        name="TxtAuxiliar"
        id="TxtAuxiliar">

        <label>Correo</label>
        <input 
        type="email" 
        name="TxtCorreo"
        id="TxtCorreo"
        required>

    </div>

</div>

<div class="pago">

    <div class="campo">

        <label>Tecnico</label>

        <select name="SelectAdmin" required>

            <option selected disabled>Tecnico</option>

            <?php
            $sql = "SELECT * FROM proyecto.administrador;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option value="<?php echo $fila[0] ?>">
                <?php echo $fila[1] ?>
            </option>

            <?php } ?>

        </select>

    </div>

    <div class="campo">

        <label>Estado</label>

        <select name="SelectEstado" required>

            <option selected disabled>Estado</option>

            <?php
            $sql = "SELECT * FROM proyecto.estado LIMIT 3;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option value="<?php echo $fila[0] ?>">
                <?php echo $fila[1] ?>
            </option>

            <?php } ?>

        </select>

    </div>

    <div class="campo">

        <label>Método de Pago</label>

        <select name="SelectMetodo" required>

            <option selected disabled>Metodo</option>

            <?php
            $sql = "SELECT * FROM proyecto.metodo_P;";
            $resultado = mysqli_query($conexion, $sql);

            while($fila = mysqli_fetch_array($resultado)){
            ?>

            <option value="<?php echo $fila[0] ?>">
                <?php echo $fila[1] ?>
            </option>

            <?php } ?>

        </select>

    </div>

    <div class="campo">

        <label>Fecha de entrega</label>

        <input type="date" name="TxtEntrega" required>

    </div>

    <div class="campo">

        <label>Total</label>

        <input 
        type="number"
        name="TxtTotal"
        id="TxtTotal"
        readonly
        required>

    </div>

</div>

<input 
type="submit" 
value="Guardar" 
class="btn-guardar">

</form>

<script src="hoja_servicio.js"></script>

</body>
</html>