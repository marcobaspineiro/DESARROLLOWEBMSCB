<?php
// Integrantes: Estudiante A y Estudiante B
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<div class="cabecera">
    <div>
        <h1>Consultorio USFX</h1>
        <p>Panel principal</p>
    </div>
    <nav>
        <a href="panel.php" class="<?= ($paginaActual == 'panel.php') ? 'activo' : '' ?>">Panel</a>
        <a href="listar.php" class="<?= ($paginaActual == 'listar.php' || $paginaActual == 'form_insertar.php' || $paginaActual == 'form_editar.php') ? 'activo' : '' ?>">Pacientes</a>
        <a href="agenda.php" class="<?= ($paginaActual == 'agenda.php') ? 'activo' : '' ?>">Agenda</a>
        <a href="cerrar_sesion.php">Salir (<?= htmlspecialchars($_SESSION["nombre"]) ?>)</a>
    </nav>
</div>