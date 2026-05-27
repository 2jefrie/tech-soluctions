
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - Tech-Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="principal.css">
</head>
<body>
<?php  include ("navar_principal.php")
 ?>


<?php include ("conexion.php") ?>

<?php
session_start();
if(!isset($_SESSION['user']) ){
    header("location:index.php");
    exit();
}
echo "Bienvenido ";
echo $_SESSION['user']

?>


<div class="container-panel">
    <h1>Menu Principal</h1>
    <div class="cards">

        <a href="registro_lista.php" class="card">
            <h2>Usuarios</h2>
          
        </a>

        <a href="cliente_lista.php" class="card">
            <h2>Clientes</h2>
            
        </a>

        <a href="hoja_servicio_form.php" class="card">
            <h2>Hoja de Servicio</h2>
        </a> 


<a href="Trabajo_insertar.php" class="card"> 
 <h2>Tipos de Servicio</h2>
           
    </a> 






</div>

</div>
<footer>
    <div class="footer-content">
        <div class="footer-box">
            <h2>Quiénes Somos</h2>
            <p>Empresa dedicada al mantenimiento y reparación de equipos tecnológicos, ofreciendo soluciones rápidas y confiables.</p>
        </div>
        <div class="footer-box">
            <h2>Visión</h2>
            <p>Ser reconocidos por la calidad y confianza en servicios tecnológicos.</p>
        </div>
        <div class="footer-box">
            <h2>Misión</h2>
            <p>Brindar soporte técnico eficiente, garantizando la satisfacción del cliente.</p>
        </div>
        <div class="footer-box">
            <h2>Contacto</h2>
            <p>
                +502 4079-0247<br>
                techsolutions@gmail.com
            </p>
        </div>
    </div>
    <div class="footer-bottom">
        © 2026 Tech-Solutions
    </div>
</footer>
</body>
</html>







    

