<?php

session_start();

if ($_POST) {

    include("conexion.php");

    $usuario = $_POST['TxtUsuario'];

    $pass = $_POST['TxtPass'];

    $sql = "SELECT * 
    FROM proyecto.Administrador 
    WHERE correo = '$usuario' 
    AND Estado = 1;";
  

    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {

        $fila = mysqli_fetch_array($resultado);

    

        if (password_verify($pass, $fila['Contrasena'])) {

            $_SESSION['user'] = $fila['Nombre'];

            $_SESSION['roll'] = $fila['Roll'];

            if ($_SESSION['roll'] == 1) {

                header("location:administrador_principal.php");

            } else {

                header("location:principal.php");
            }

        } else {

            header("location:mensaje.php");
        }

    } else {

        header("location:mensaje.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Tech-Solutions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="login.css">

</head>

<body>

    <div class="login-box">

        <h2>Iniciar Sesión</h2>

        <form action="login.php" method="POST">

            <div class="form-group">

                <label>Correo electrónico</label>

                <input type="email" 
                name="TxtUsuario" 
                required 
                placeholder="Ingrese su correo">

            </div>

            <div class="form-group">

    <label>Contraseña</label>

    <input type="password" 
    name="TxtPass" 
    id="loginPass"
    required 
    placeholder="Ingrese su contraseña">

    <label style="font-size:14px; cursor:pointer;">
        <input type="checkbox" onclick="toggleLoginPass()">
    </label>

</div>

            <button type="submit">
                Entrar
            </button>

            <div class="register-link">

                <a href="registro_form.php">
                    ¿No tienes cuenta? Registrarse
                </a>

                <br>

                <a href="index.php">
                    Volver al inicio
                </a>

            </div>

        </form>

    </div>

</body>

<script>
function toggleLoginPass() {
    const pass = document.getElementById("loginPass");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>
</html>