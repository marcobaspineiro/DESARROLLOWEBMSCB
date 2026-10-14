<?php
// Integrantes: Estudiante A y Estudiante B
require_once "proteger.php";
require_once "permiso.php";
require_once "conexion.php";
require_once "funciones.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombres = trim($_POST["nombres"]);
    $apellidos = trim($_POST["apellidos"]);
    $ci = trim($_POST["ci"]);
    $telefono = trim($_POST["telefono"]);
    $fecha_nacimiento = trim($_POST["fecha_nacimiento"]);

    $resultadoFoto = subirFotografia($_FILES["fotografia"]);
    
    $fotografia = "";
    if (!empty($_FILES["fotografia"]["name"])) {
        if (strpos($resultadoFoto, "Error") !== false || strpos($resultadoFoto, "supera") !== false || strpos($resultadoFoto, "no permitida") !== false || strpos($resultadoFoto, "No se pudo") !== false) {
            $_SESSION["mensaje_error"] = $resultadoFoto;
            header("Location: form_insertar.php");
            exit();
        } else {
            $fotografia = $resultadoFoto;
        }
    }

    $sql = "INSERT INTO pacientes (fotografia, nombres, apellidos, ci, telefono, fecha_nacimiento) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $fotografia, $nombres, $apellidos, $ci, $telefono, $fecha_nacimiento);

    if ($stmt->execute()) {
        $_SESSION["mensaje_exito"] = "El paciente $nombres $apellidos se registró correctamente.";
    } else {
        $_SESSION["mensaje_error"] = "Error al registrar el paciente en la base de datos.";
    }

    header("Location: listar.php");
    exit();
} else {
    header("Location: listar.php");
    exit();
}
?>