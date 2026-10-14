<?php
// Integrantes: Estudiante A y Estudiante B
session_start();
if (isset($_SESSION["correo"])) {
    header("Location: panel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Ingreso</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="login">
        <h1>Consultorio USFX</h1>
        <p class="sub">Sistema de pacientes y citas - SIS 256</p>

        <?php if (isset($_GET["error"])): ?>
            <div class="aviso aviso-error">
                Correo o contraseña incorrectos.
            </div>
        <?php endif; ?>

        <form action="autenticar.php" method="POST">
            <div class="campo">
                <label>Correo electrónico</label>
                <input type="email" name="correo" placeholder="usuario@sis256.edu" required>
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="clave" required>
            </div>
            <button type="submit" class="boton">Ingresar</button>
        </form>

        <div class="ayuda">
            Usuarios de prueba:<br>
            admin@sis256.edu / 123 (rol admin)<br>
            recepcion@sis256.edu / 123 (rol user)
        </div>
    </div>
</body>
</html>