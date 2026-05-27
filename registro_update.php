<?php

include("conexion.php");

$id = $_POST['id'];
$Nombre = $_POST['MNombre'];
$Apellido = $_POST['MApellido'];
$Telefono = $_POST['MTelefono'];
$Correo = $_POST['MCorreo'];
$Contraseña = $_POST['MContraseña'];


if (!empty($Contraseña)) {

    $Hash = password_hash($Contraseña, PASSWORD_DEFAULT);

    $sql = "UPDATE proyecto.administrador 
    SET  
    Nombre = '$Nombre',
    Apellido = '$Apellido',
    Telefono = '$Telefono',
    Correo = '$Correo',
    Contrasena = '$Hash'
    WHERE idAdmin = '$id'";

} else {

    $sql = "UPDATE proyecto.administrador 
    SET  
    Nombre = '$Nombre',
    Apellido = '$Apellido',
    Telefono = '$Telefono',
    Correo = '$Correo'
    WHERE idAdmin = '$id'";
}

$resultado = mysqli_query($conexion, $sql);

header('Location: registro_lista.php');

?>