<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "conexion.php";

$estadoFiltro = $_GET["estado"] ?? "";
$estadosValidos = ["pendiente", "atendida", "cancelada"];

$sql = "SELECT c.fecha, c.hora, 
               CONCAT(p.nombres, ' ', p.apellidos) AS paciente_nombre, 
               CONCAT(m.nombres, ' ', m.apellidos) AS medico_nombre, 
               e.nombre AS especialidad_nombre, 
               c.motivo, c.estado 
        FROM citas c
        INNER JOIN pacientes p ON c.paciente_id = p.id
        INNER JOIN medicos m ON c.medico_id = m.id
        INNER JOIN especialidades e ON m.especialidad_id = e.id";

if (in_array($estadoFiltro, $estadosValidos)) {
    $sql .= " WHERE c.estado = ?";
}
$sql .= " ORDER BY c.fecha ASC, c.hora ASC";

$stmt = $conn->prepare($sql);
if (in_array($estadoFiltro, $estadosValidos)) {
    $stmt->bind_param("s", $estadoFiltro);
}
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultorio USFX - Agenda</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php include "menu.php"; ?>
    <div class="contenedor">
        <div class="panel">
            <form method="GET" action="agenda.php" class="barra">
                <div>
                    <label>Filtrar por estado</label>
                    <select name="estado">
                        <option value="">-- Todas --</option>
                        <option value="pendiente" <?= ($estadoFiltro === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                        <option value="atendida" <?= ($estadoFiltro === 'atendida') ? 'selected' : '' ?>>Atendida</option>
                        <option value="cancelada" <?= ($estadoFiltro === 'cancelada') ? 'selected' : '' ?>>Cancelada</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="boton">Filtrar</button>
                    <a href="agenda.php" class="boton boton-sec">Limpiar</a>
                </div>
            </form>
        </div>

        <table>
            <caption>Agenda de citas (<?= $resultado->num_rows ?>)</caption>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Especialidad</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while ($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row["fecha"]) ?></td>
                            <td><?= htmlspecialchars($row["hora"]) ?></td>
                            <td><?= htmlspecialchars($row["paciente_nombre"]) ?></td>
                            <td><?= htmlspecialchars($row["medico_nombre"]) ?></td>
                            <td><?= htmlspecialchars($row["especialidad_nombre"]) ?></td>
                            <td><?= htmlspecialchars($row["motivo"]) ?></td>
                            <td>
                                <span class="etiqueta et-<?= $row["estado"] ?>">
                                    <?= htmlspecialchars($row["estado"]) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No hay citas registradas.</td>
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