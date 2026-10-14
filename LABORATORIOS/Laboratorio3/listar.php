<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "conexion.php";

$buscar = trim($_GET["buscar"] ?? "");
$orden = $_GET["orden"] ?? "nombres";

$columnasPermitidas = ["nombres", "apellidos", "ci", "fecha_nacimiento"];
if (!in_array($orden, $columnasPermitidas)) {
    $orden = "nombres";
}

$sql = "SELECT id, fotografia, nombres, apellidos, ci, telefono, fecha_nacimiento 
        FROM pacientes 
        WHERE nombres LIKE ? OR apellidos LIKE ? OR ci LIKE ? 
        ORDER BY $orden ASC";

$stmt = $conn->prepare($sql);
$paramBuscar = "%" . $buscar . "%";
$stmt->bind_param("sss", $paramBuscar, $paramBuscar, $paramBuscar);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Pacientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "menu.php"; ?>
    <div class="contenedor">
        <?php if (isset($_SESSION["mensaje_exito"])): ?>
            <div class="aviso">
                <?= htmlspecialchars($_SESSION["mensaje_exito"]); unset($_SESSION["mensaje_exito"]); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["mensaje_error"])): ?>
            <div class="aviso aviso-error">
                <?= htmlspecialchars($_SESSION["mensaje_error"]); unset($_SESSION["mensaje_error"]); ?>
            </div>
        <?php endif; ?>

        <div class="panel">
            <form method="GET" action="listar.php" class="barra">
                <div style="flex: 1 1 300px;">
                    <label>Buscar por nombre, apellido o CI</label>
                    <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>">
                </div>
                <input type="hidden" name="orden" value="<?= htmlspecialchars($orden) ?>">
                <div>
                    <button type="submit" class="boton">Buscar</button>
                    <a href="listar.php" class="boton boton-sec">Limpiar</a>
                </div>
                <?php if ($_SESSION["rol"] === "admin"): ?>
                    <div style="margin-left: auto;">
                        <a href="form_insertar.php" class="boton boton-ok">Nuevo paciente</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <caption>Pacientes (<?= $resultado->num_rows ?> encontrados)</caption>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th><a href="listar.php?orden=nombres&buscar=<?= urlencode($buscar) ?>">Nombres</a></th>
                    <th><a href="listar.php?orden=apellidos&buscar=<?= urlencode($buscar) ?>">Apellidos</a></th>
                    <th><a href="listar.php?orden=ci&buscar=<?= urlencode($buscar) ?>">CI</a></th>
                    <th>Teléfono</th>
                    <th><a href="listar.php?orden=fecha_nacimiento&buscar=<?= urlencode($buscar) ?>">Nacimiento</a></th>
                    <?php if ($_SESSION["rol"] === "admin"): ?>
                        <th>Operaciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while ($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if (!empty($row["fotografia"]) && file_exists("images/" . $row["fotografia"])): ?>
                                    <img src="images/<?= htmlspecialchars($row["fotografia"]) ?>" class="foto" alt="Foto">
                                <?php else: ?>
                                    <div class="sinfoto">S/F</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row["nombres"]) ?></td>
                            <td><?= htmlspecialchars($row["apellidos"]) ?></td>
                            <td><?= htmlspecialchars($row["ci"]) ?></td>
                            <td><?= htmlspecialchars($row["telefono"]) ?></td>
                            <td><?= htmlspecialchars($row["fecha_nacimiento"]) ?></td>
                            <?php if ($_SESSION["rol"] === "admin"): ?>
                                <td>
                                    <a href="form_editar.php?id=<?= $row["id"] ?>" class="boton mini">Editar</a>
                                    <a href="delete.php?id=<?= $row["id"] ?>" class="boton mini boton-no" onclick="return confirm('¿Está seguro de eliminar este paciente?');">Eliminar</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= ($_SESSION["rol"] === "admin") ? 7 : 6 ?>" style="text-align: center;">No se encontraron registros.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pie">
        SIS-256 - Tecnología y Desarrollo Web - Ing. Carlos David Montellano Barriga
    </div>
</body>
</html>