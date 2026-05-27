<?php 

include ("sesion.php");
include ("conexion.php");



        if ($_SESSION['roll'] == 1) {


            include ("navar_admin.php");

        } else {

          include ("navar.php");

        }

$id = $_GET['var1'];

$sql = "SELECT * FROM proyecto.administrador WHERE idAdmin = '$id';";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_array($resultado)){ 
?>

<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Modificar Usuario</title>
</head>

<br> <br>
<body>

<div class="login-box">

<h2>Modificar Usuario</h2>

<form action="registro_update.php" method="POST">

    <div class="form-group">

        <label>ID:</label>
        <input type="number" name="id" value="<?php echo $fila[0]; ?>" readonly>

        <br><br>

        <label>Nombre:</label>
        <input type="text" name="MNombre" value="<?php echo $fila[1]; ?>" required>

        <br><br>

        <label>Apellido:</label>
        <input type="text" name="MApellido" value="<?php echo $fila[2]; ?>" required>

        <br><br>

        <label>Teléfono:</label>
        <input type="number" name="MTelefono" value="<?php echo $fila[3]; ?>" required>

        <br><br>

        <label>Correo:</label>
        <input type="email" name="MCorreo" value="<?php echo $fila[4]; ?>" required>

        <br><br>
<label>Nueva contraseña (opcional):</label>

<input type="password" 
name="MContraseña" 
id="updatePass"
maxlength="8" 
placeholder="Dejar vacío si no cambia">

<label style="font-size:14px; cursor:pointer;">
    <input type="checkbox" onclick="toggleUpdatePass()"> 
</label>
<br>  <br>

        <button type="submit">Modificar</button>

    </div>

</form>

</div>

</body>


</html>

<script>
function toggleUpdatePass() {
    const pass = document.getElementById("updatePass");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>
<?php } ?>