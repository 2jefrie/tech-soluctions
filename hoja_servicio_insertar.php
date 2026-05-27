<?php 

include ("conexion.php");

$Equipo = $_POST['SelectEquipo'];
$Marca = $_POST['TxtMarca'];
$Modelo = $_POST['TxtModelo'];
$Detalles = $_POST['TxtDetalles'];
$TipoD = $_POST['TxtTipoD'];
$Capacidad = $_POST['TxtCapacidad'];
$Ram = $_POST['TxtRam'];
$Tarjeta = $_POST['TxtTarjeta'];
$Procesador = $_POST['TxtProcesador'];
$Ingreso = $_POST['TxtIngreso'];
$Diagnostico = $_POST['TxtDiagnostico'];
$Trabajo = $_POST['SelectTrabajo'];
$Admin = $_POST['SelectAdmin'];
$Estado = $_POST['SelectEstado'];
$Metodo = $_POST['SelectMetodo'];
$Entrega = $_POST['TxtEntrega'];
$Total = $_POST['TxtTotal'];

$ClienteSeleccionado = $_POST['SelecCliente'];

$Nombre = $_POST['TxtNombre'];
$Apellido = $_POST['TxtApellido'];
$Telefono = $_POST['TxtTelefono'];
$Auxiliar = $_POST['TxtAuxiliar'];
$Correo = $_POST['TxtCorreo'];


if($ClienteSeleccionado == ""){

    $sql_cliente = "INSERT INTO proyecto.cliente 
    (Nombre, Apellido, Telefono, Telefono_A, Correo)
    VALUES 
    ('$Nombre', '$Apellido', '$Telefono', '$Auxiliar', '$Correo')";

    mysqli_query($conexion, $sql_cliente);

    $Cliente = mysqli_insert_id($conexion);

}else{

    $Cliente = $ClienteSeleccionado;

}

$sql = "INSERT INTO proyecto.Hoja_Servicio 
(
Equipo_idEquipo,
Marca,
Modelo,
Detalles,
Tipo_Disco,
Capacidad_Disco,
RAM,
Tarjeta_grafica,
Procesador,
Fecha_Ingreso,
Diagnostico,
Trabajo_idTrabajo,
Cliente_idCliente,
Admin_idAdmin,
Estado_idEstado,
Metodo_p_idMetodo_p,
Fecha_Entrega,
Total
)

VALUES 
(
'$Equipo',
'$Marca',
'$Modelo',
'$Detalles',
'$TipoD',
'$Capacidad',
'$Ram',
'$Tarjeta',
'$Procesador',
'$Ingreso',
'$Diagnostico',
'$Trabajo',
'$Cliente',
'$Admin',
'$Estado',
'$Metodo',
'$Entrega',
'$Total'
)";

$resultado = mysqli_query($conexion, $sql);

if ($resultado){

    header('Location: hoja_servicio_form.php');

}else{

    echo "Error al guardar";

}
?>