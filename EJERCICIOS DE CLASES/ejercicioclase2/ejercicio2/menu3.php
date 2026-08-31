<?php
require_once 'pizarra.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $palabra = $_POST['palabra'] ?? '';
    $color = $_POST['color'] ?? '';
    $color_fondo = $_POST['color_fondo'] ?? '';

    $_SESSION['pizarra'] = new Pizarra($palabra, $color, $color_fondo);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Pizarra</title>
    <link rel="stylesheet" href="estilos-pizarra.css">
</head>
<body>

<div class="card">
<?php
if (isset($_GET['opcion']) && $_GET['opcion'] === 'triangulo' && isset($_SESSION['pizarra'])) {
    $pizarra = $_SESSION['pizarra'];
    $pizarra->triangulo();
    echo "<a href='menu3.php' class='btn-link'>← Volver al menú</a>";
} else {
?>
    <h1>Menú Opciones</h1>
    <ul class="menu-list">
        <li><a href="menu3.php?opcion=triangulo">Mostrar Triángulo</a></li>
    </ul>
    <a href="formulario3.html" class="btn-link">Cambiar configuración</a>
<?php
}
?>
</div>

</body>
</html>