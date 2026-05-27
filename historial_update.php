<?php
include("conexion.php");

$id = $_POST['id'];
$Equipo = $_POST['SelectEquipo'];
$Marca = $_POST['TxtMarca'];
$Modelo = $_POST['TxtModelo'];
$Detalles = $_POST['TxtDetalles'];
$TipoD = $_POST['TxtTipoD'];
$Capacidad = $_POST['TxtCapacidad'];
$Ram = $_POST['TxtRam'];
$Tarjeta = $_POST['TxtTarjeta'];
$Procesador = $_POST['TxtProcesador'];
$Ingreso = $_POST['TxtFechaIngreso'];
$Diagnostico = $_POST['TxtDiagnostico'];
$Trabajo = $_POST['SelectTrabajo'];
$Admin = $_POST['SelectAdmin'];
$Estado = $_POST['SelectEstado'];
$Metodo = $_POST['SelectMetodo'];
$Entrega = $_POST['TxtEntrega'];
$Total = $_POST['TxtTotal'];

$idCliente = $_POST['idCliente'];
$Nombre = $_POST['TxtNombre'];
$Apellido = $_POST['TxtApellido'];
$Telefono = $_POST['TxtTelefono'];
$Auxiliar = $_POST['TxtAuxiliar'];
$Correo = $_POST['TxtCorreo'];


$sqlCliente = "UPDATE proyecto.cliente SET 
Nombre = '$Nombre',
Apellido = '$Apellido',
Telefono = '$Telefono',
Telefono_A = '$Auxiliar',
Correo = '$Correo'
WHERE idCliente = '$idCliente'";

mysqli_query($conexion, $sqlCliente);


$sql = "UPDATE proyecto.hoja_servicio SET 
Equipo_idEquipo = '$Equipo',
Marca = '$Marca',
Modelo = '$Modelo',
Detalles = '$Detalles',
Tipo_Disco = '$TipoD',
Capacidad_Disco = '$Capacidad',
RAM = '$Ram',
Tarjeta_grafica = '$Tarjeta',
Procesador = '$Procesador',
Fecha_Ingreso = '$Ingreso',
Diagnostico = '$Diagnostico',
Trabajo_idTrabajo = '$Trabajo',
Admin_idAdmin = '$Admin',
Estado_idEstado = '$Estado',
Metodo_p_idMetodo_p = '$Metodo',
Fecha_Entrega = '$Entrega',
Total = '$Total'
WHERE idhoja_servicio = '$id'";

mysqli_query($conexion, $sql);

header('Location: hoja_servicio_lista.php');
?>