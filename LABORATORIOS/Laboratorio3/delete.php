<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "permiso.php";
require_once "conexion.php";

$id = intval($_GET["id"] ?? 0);

$stmtCitas = $conn->prepare("SELECT COUNT(*) AS total FROM citas WHERE paciente_id = ?");
$stmtCitas->bind_param("i", $id);
$stmtCitas->execute();
$resCitas = $stmtCitas->get_result()->fetch_assoc();

if ($resCitas["total"] > 0) {
    $_SESSION["mensaje_error"] = "No se puede eliminar: el paciente tiene " . $resCitas["total"] . " cita(s) registrada(s).";
} else {
    $stmtDel = $conn->prepare("DELETE FROM pacientes WHERE id = ?");
    $stmtDel->bind_param("i", $id);
    if ($stmtDel->execute()) {
        $_SESSION["mensaje_exito"] = "Paciente eliminado correctamente.";
    } else {
        $_SESSION["mensaje_error"] = "Error al eliminar el paciente.";
    }
}

header("Location: listar.php");
exit();
?>