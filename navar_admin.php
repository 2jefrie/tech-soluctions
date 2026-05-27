<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="navar.css">
    <title>Document</title>
</head>
<body>

<nav class="navbar-custom">

 <div class="logo">

    <img src="Logo.png" class="logo-img" alt="Logo">

    Tech-Solutions

</div>

<div class="menu-toggle" onclick="toggleMenu()">
    
    <span></span>
    <span></span>
    <span></span>
    
</div>

    <div class="nav-links">


        <select class="select-custom" onchange="location = this.value;">
            <option selected disabled>Usuarios</option>
            <option value="registro_lista.php">Lista Usuarios</option>
            <option value="reporte_registrou.php">Usuarios Inhabilitados
            </option>
        </select>


        <select class="select-custom" onchange="location = this.value;">
            <option selected disabled>Clientes</option>
            <option value="cliente_lista.php">Lista Clientes</option>

          
        </select>

    <select class="select-custom" onchange="location = this.value;">
            <option selected disabled>Servicios</option>
            <option value="trabajo_form.php">Nuevo Servicio</option>
             <option value="servicio_lista.php">Lista de Serviicios</option>
              <option value="servicios_deshabilitados.php">Servicios Deshabilitados</option>
         
        </select>

           
        </select>

     
        <select class="select-custom" onchange="location = this.value;">
            <option selected disabled>Hoja</option>
            <option value="hoja_servicio_form.php">Hoja de Servicio</option>
             <option value="hoja_servicio_lista.php">Historial</option>
               <option value="reporte_estado_hojas.php">Hojas Eliminadas</option>

        </select>

  <a href="administrador_principal.php" class="btn-custom">Volver al menu</a>
        <a href="logout.php" class="btn-custom2">Cerrar Sesion</a>
      

    </div>

</nav>

</body>
<script>
function toggleMenu(){
    document.querySelector(".nav-links").classList.toggle("active");
}
</script>
</html>