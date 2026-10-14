<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "conexion.php";

$resPacientes = $conn->query("SELECT COUNT(*) AS total FROM pacientes");
$totalPacientes = $resPacientes->fetch_assoc()["total"];

$resMedicos = $conn->query("SELECT COUNT(*) AS total FROM medicos");
$totalMedicos = $resMedicos->fetch_assoc()["total"];

$resCitas = $conn->query("SELECT COUNT(*) AS total FROM citas WHERE estado = 'pendiente'");
$totalCitas = $resCitas->fetch_assoc()["total"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Panel</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "menu.php"; ?>
    <div class="contenedor">
        <div class="panel">
            <h2>Bienvenido/a, <?= htmlspecialchars($_SESSION["nombre"]) ?></h2>
            <p><strong>Correo:</strong> <?= htmlspecialchars($_SESSION["correo"]) ?> | <strong>Rol:</strong> <span class="etiqueta et-<?= $_SESSION["rol"] ?>"><?= strtoupper($_SESSION["rol"]) ?></span></p>
            <p><strong>Identificador de la sesión:</strong> <?= session_id() ?></p>
        </div>

        <h2>Resumen del consultorio</h2>
        <div class="tarjetas">
            <div class="tarjeta">
                <div class="numero"><?= $totalPacientes ?></div>
                <div class="texto">Pacientes registrados</div>
            </div>
            <div class="tarjeta">
                <div class="numero"><?= $totalMedicos ?></div>
                <div class="texto">Médicos</div>
            </div>
            <div class="tarjeta">
                <div class="numero"><?= $totalCitas ?></div>
                <div class="texto">Citas pendientes</div>
            </div>
        </div>
    </div>
    <div class="pie">
        SIS-256 - Tecnología y Desarrollo Web - Ing. Carlos David Montellano Barriga
    </div>
</body>
</html>