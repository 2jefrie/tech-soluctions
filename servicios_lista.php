<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Servicios</title>

    <link rel="stylesheet" href="navar.css">

</head>

<body>

<nav class="navbar-custom">

 <div class="logo">

    <img src="Logo.png" class="logo-img" alt="Logo">

    Tech-Solutions

</div>


    <div class="menu-toggle" id="menu-toggle">

        <span></span>

        <span></span>

        <span></span>

    </div>


    <div class="nav-links">

        <a href="index.php" class="btn-custom">
            Volver
        </a>

        <a 
        href="https://wa.me/50240790247?text=Hola,%20quiero%20información%20sobre%20los%20servicios%20Tecnicos"

        target="_blank" 
        
        class="btn-custom3">

           Contactar

        </a>

    </div>

</nav>

<script>

const toggle = document.getElementById("menu-toggle");

const navLinks = document.querySelector(".nav-links");

toggle.addEventListener("click", () => {

    navLinks.classList.toggle("active");

});

</script>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Servicios</title>
<link rel="stylesheet" href="hoja_servicio.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


<div class="container mt-4">


    <div class="row">

<?php
include ("conexion.php");

$sql = "SELECT * FROM proyecto.trabajo WHERE Estado = 1 ORDER BY idTrabajo DESC;";
$resultado = mysqli_query($conexion, $sql);


while ($fila = mysqli_fetch_array($resultado)){
?>

    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow">

            <img src="Imagenes/<?php echo $fila[4]?>" class="card-img-top" style="height:200px; object-fit:cover;">

            <div class="card-body">
                <h5 class="card-title"><?php echo $fila[1]?></h5>
                <p class="card-text"><?php echo $fila[2]?></p>
            </div>

            <div class="card-footer">
                <strong>Q. <?php echo $fila[3]?></strong>
            </div>

        </div>
    </div>

<?php 
}
?>

    </div>

</div>



</body>
</html>