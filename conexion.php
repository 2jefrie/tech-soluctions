<?php 
$servidor = "localhost";
$usuario = "root";
$password = "";
$db = "proyecto";

$conexion = mysqli_connect($servidor, $usuario, $password, $db);

if (!$conexion){
    die("error de conexion".mysqli_connect_error());
}
 

?>