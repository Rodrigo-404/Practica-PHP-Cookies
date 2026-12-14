<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link rel="stylesheet" href="../resources/login.css">
</head>
<body>
<form action="registro.php" method="post" id="autenticacion">
    <h1>Inicio de sesión</h1>
    <section>
        <span>Nombre de usuario</span>
        <input type="text" name="nombreUsuario" required>
    </section>
    <section>
        <span>Contraseña</span>
        <input type="text" name="contrasenia" required>
    </section>
    <button type="submit" id="inicioSesion" name="inicioSesion" value="inicioSesion">Iniciar sesión</button>
</form>
</body>
</html>

