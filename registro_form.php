
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Tech-Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>


<body>

<div class="login-box">
    <h2>Crear Cuenta</h2>

    <form action="registro_insertar.php" method="POST">

        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="TxtNombre" required placeholder="Ingrese su nombre">
        </div>

        <div class="form-group">
            <label>Apellido</label>
            <input type="text" name="TxtApellido" required placeholder="Ingrese su apellido">
        </div>

        <div class="form-group">
            <label>Teléfono</label>
            <input type="tel" name="TxtTelefono" required placeholder="Ingrese su teléfono">
        </div>

        <div class="form-group">
            <label>Correo</label>
            <input type="email" name="TxtCorreo" required placeholder="Ingrese su correo">
        </div>

     <div class="form-group">

    <label>Contraseña</label>

    <input type="password" 
    name="TxtContraseña" 
    id="registerPass"
    maxlength="8" 
    required 
    placeholder="Máximo 8 caracteres">

    <label style="font-size:14px; cursor:pointer;">
        <input type="checkbox" onclick="toggleRegisterPass()">
    </label>

</div>

        <button type="submit" onclick="return confirm('Bienvenido, actualmete no tienes acceso a la plataforma, espera a que se habilite tu cuenta')" >Registrarse</button>

        <div class="register-link">
            <a href="login.php">¿Ya tienes cuenta? Iniciar sesión</a><br>
            <a href="index.php">Volver al inicio</a>
        </div>

    </form>
</div>
</body>
<script>
function toggleRegisterPass() {
    const pass = document.getElementById("registerPass");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>
</html>