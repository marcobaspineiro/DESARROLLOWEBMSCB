<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "permiso.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Nuevo Paciente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "menu.php"; ?>
    <div class="contenedor">
        <div class="panel">
            <h2>Registrar un paciente</h2>
            <form action="insert.php" method="POST" enctype="multipart/form-data">
                <div class="fila">
                    <div class="campo">
                        <label>Nombres</label>
                        <input type="text" name="nombres" required>
                    </div>
                    <div class="campo">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" required>
                    </div>
                </div>
                <div class="fila">
                    <div class="campo">
                        <label>Carnet de identidad</label>
                        <input type="text" name="ci" required>
                    </div>
                    <div class="campo">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" required>
                    </div>
                    <div class="campo">
                        <label>Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" required>
                    </div>
                </div>
                <div class="campo">
                    <label>Fotografía (jpg, jpeg, png o webp - máximo 2 MB)</label>
                    <input type="file" name="fotografia">
                </div>
                <button type="submit" class="boton boton-ok">Guardar paciente</button>
                <a href="listar.php" class="boton boton-sec">Cancelar</a>
            </form>
        </div>
    </div>
    <div class="pie">
        SIS-256 - Tecnología y Desarrollo Web - Ing. Carlos David Montellano Barriga
    </div>
</body>
</html>