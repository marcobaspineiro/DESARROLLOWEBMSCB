<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "permiso.php";
require_once "conexion.php";

$id = intval($_GET["id"] ?? 0);

$stmt = $conn->prepare("SELECT id, fotografia, nombres, apellidos, ci, telefono, fecha_nacimiento FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $_SESSION["mensaje_error"] = "El paciente no existe.";
    header("Location: listar.php");
    exit();
}

$paciente = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Editar Paciente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "menu.php"; ?>
    <div class="contenedor">
        <div class="panel">
            <h2>Editar paciente</h2>
            <form action="update.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $paciente["id"] ?>">
                <input type="hidden" name="foto_actual" value="<?= htmlspecialchars($paciente["fotografia"]) ?>">

                <div class="fila">
                    <div class="campo">
                        <label>Nombres</label>
                        <input type="text" name="nombres" value="<?= htmlspecialchars($paciente["nombres"]) ?>" required>
                    </div>
                    <div class="campo">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="<?= htmlspecialchars($paciente["apellidos"]) ?>" required>
                    </div>
                </div>
                <div class="fila">
                    <div class="campo">
                        <label>Carnet de identidad</label>
                        <input type="text" name="ci" value="<?= htmlspecialchars($paciente["ci"]) ?>" required>
                    </div>
                    <div class="campo">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?= htmlspecialchars($paciente["telefono"]) ?>" required>
                    </div>
                    <div class="campo">
                        <label>Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($paciente["fecha_nacimiento"]) ?>" required>
                    </div>
                </div>
                <div class="campo">
                    <label>Fotografía actual:</label>
                    <?php if (!empty($paciente["fotografia"]) && file_exists("images/" . $paciente["fotografia"])): ?>
                        <img src="images/<?= htmlspecialchars($paciente["fotografia"]) ?>" class="foto" alt="Foto">
                    <?php else: ?>
                        <div class="sinfoto">S/F</div>
                    <?php endif; ?>
                    <br><br>
                    <label>Cambiar fotografía (opcional)</label>
                    <input type="file" name="fotografia">
                </div>
                <button type="submit" class="boton boton-ok">Actualizar paciente</button>
                <a href="listar.php" class="boton boton-sec">Cancelar</a>
            </form>
        </div>
    </div>
    <div class="pie">
        SIS-256 - Tecnología y Desarrollo Web - Ing. Carlos David Montellano Barriga
    </div>
</body>
</html>