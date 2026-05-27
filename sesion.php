
<?php include ("conexion.php") ?>

<?php
session_start();
if(!isset($_SESSION['user']) ){
    header("location:index.php");
    exit();
}


?>