<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "permiso.php";
require_once "conexion.php";
require_once "funciones.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"]);
    $nombres = trim($_POST["nombres"]);
    $apellidos = trim($_POST["apellidos"]);
    $ci = trim($_POST["ci"]);
    $telefono = trim($_POST["telefono"]);
    $fecha_nacimiento = trim($_POST["fecha_nacimiento"]);
    $fotografia = $_POST["foto_actual"];

    if (!empty($_FILES["fotografia"]["name"])) {
        $resultadoFoto = subirFotografia($_FILES["fotografia"]);
        if (strpos($resultadoFoto, "Error") !== false || strpos($resultadoFoto, "supera") !== false || strpos($resultadoFoto, "no permitida") !== false || strpos($resultadoFoto, "No se pudo") !== false) {
            $_SESSION["mensaje_error"] = $resultadoFoto;
            header("Location: form_editar.php?id=" . $id);
            exit();
        } else {
            $fotografia = $resultadoFoto;
        }
    }

    $sql = "UPDATE pacientes SET fotografia = ?, nombres = ?, apellidos = ?, ci = ?, telefono = ?, fecha_nacimiento = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $fotografia, $nombres, $apellidos, $ci, $telefono, $fecha_nacimiento, $id);

    if ($stmt->execute()) {
        $_SESSION["mensaje_exito"] = "El paciente se actualizó correctamente.";
    } else {
        $_SESSION["mensaje_error"] = "Error al actualizar el paciente.";
    }

    header("Location: listar.php");
    exit();
} else {
    header("Location: listar.php");
    exit();
}
?>