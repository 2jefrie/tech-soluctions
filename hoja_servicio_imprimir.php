<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Hoja de Servicio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="hoja_servicio_lista.css">
</head>

<?php

include("sesion.php");
include("conexion.php");

$id = $_GET['var1'];

$sql = "SELECT 
h.idHoja_Servicio,
e.Tipo_E,
h.Marca,
h.Modelo,
h.Detalles,
h.Tipo_Disco,
h.Capacidad_Disco,
h.RAM,
h.Tarjeta_grafica,
h.Procesador,
h.Fecha_Ingreso,
h.Diagnostico,
t.TipoS,
c.Nombre,
c.Apellido,
c.Telefono,
c.Telefono_A,
c.Correo,
a.Nombre,
es.N_estado,
h.Fecha_Entrega,
p.Metodo,
h.Total

FROM proyecto.hoja_servicio h

INNER JOIN proyecto.Equipo e 
ON h.Equipo_idEquipo = e.idEquipo

INNER JOIN proyecto.trabajo t 
ON h.Trabajo_idTrabajo = t.idTrabajo

INNER JOIN proyecto.cliente c 
ON h.Cliente_idCliente = c.idCliente

INNER JOIN proyecto.administrador a 
ON h.Admin_idAdmin = a.idAdmin

INNER JOIN proyecto.estado es 
ON h.Estado_idEstado = es.idEstado

INNER JOIN proyecto.metodo_P p 
ON h.Metodo_p_idMetodo_p = p.idMetodo_p

WHERE h.idHoja_Servicio = '$id'";

$resultado = mysqli_query($conexion, $sql);

$fila = mysqli_fetch_array($resultado);
?>

<body>

<div class="contenedor-general">

    <div class="hoja-servicio">

        <div class="contenido-hoja">

            <div class="grid">

                <div class="bloque">

                    <h2>Datos Técnicos</h2>

                    <p><strong>Equipo:</strong> <?php echo $fila[1] ?></p>

                    <p><strong>Marca:</strong> <?php echo $fila[2] ?></p>

                    <p><strong>Modelo:</strong> <?php echo $fila[3] ?></p>

                    <p><strong>Detalles:</strong> <?php echo $fila[4] ?></p>

                    <p><strong>Disco:</strong> <?php echo $fila[5] ?></p>

                    <p><strong>Capacidad:</strong> <?php echo $fila[6] ?></p>

                    <p><strong>RAM:</strong> <?php echo $fila[7] ?></p>

                    <p><strong>Grafica:</strong> <?php echo $fila[8] ?></p>

                    <p><strong>Procesador:</strong> <?php echo $fila[9] ?></p>

                    <p><strong>Ingreso:</strong> <?php echo $fila[10] ?></p>

                    <p><strong>Diagnóstico:</strong> <?php echo $fila[11] ?></p>

                    <p><strong>Servicio:</strong> <?php echo $fila[12] ?></p>

                </div>

                <div class="bloque">

                    <h2>Datos del Cliente</h2>

                    <p><strong>Nombre:</strong> <?php echo $fila[13] ?></p>

                    <p><strong>Apellido:</strong> <?php echo $fila[14] ?></p>

                    <p><strong>Telefono:</strong> <?php echo $fila[15] ?></p>

                    <p><strong>Auxiliar:</strong> <?php echo $fila[16] ?></p>

                    <p><strong>Correo:</strong> <?php echo $fila[17] ?></p>

                </div>

            </div>

            <div class="bloque pago">

                <h2>Información de Pago</h2>

                <div class="pago-grid">

                    <p><strong>Tecnico:</strong> <?php echo $fila[18] ?></p>

                    <p><strong>Estado:</strong> <?php echo $fila[19] ?></p>

                    <p><strong>Entrega:</strong> <?php echo $fila[20] ?></p>

                    <p><strong>Método de pago:</strong> <?php echo $fila[21] ?></p>

                    <p><strong>Total:</strong> Q<?php echo $fila[22] ?></p>

                </div>

            </div>

        </div>

    </div>

</div>


    <div class="acciones-imprimir">

        <button type="button" class="btn btn-secondary btn-lg" onclick="window.print()" class="btn-imprimir">
            Imprimir
        </button>

        <a href="hoja_servicio_lista.php">Volver</a>
        
    </div>


</body>
</html>