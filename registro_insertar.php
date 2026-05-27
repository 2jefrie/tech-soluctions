<?php

include ("conexion.php");

$Nombre = $_POST['TxtNombre'];

$Apellido = $_POST['TxtApellido'];

$Telefono = $_POST['TxtTelefono'];

$Correo = $_POST['TxtCorreo'];

$Contraseña = $_POST['TxtContraseña'];



$Hash = password_hash($Contraseña, PASSWORD_DEFAULT);

$sql = "INSERT INTO proyecto.administrador 
(
    Nombre,
    Apellido,
    Telefono,
    Correo,
    Contrasena
)

VALUES 
(
    '$Nombre',
    '$Apellido',
    '$Telefono',
    '$Correo',
    '$Hash'
)";

$resultado = mysqli_query($conexion, $sql);

if ($resultado){

    header('Location: registro_form.php');

} else {

    echo "Error al guardar";
}
?>