<?php
// Integrantes: Estudiante A y Estudiante B
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $clave = sha1($_POST["clave"] ?? "");

    $sql = "SELECT id, correo, nombre, rol FROM usuarios WHERE correo = ? AND clave = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $clave);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        $_SESSION["id"] = $usuario["id"];
        $_SESSION["correo"] = $usuario["correo"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["rol"] = $usuario["rol"];

        header("Location: panel.php");
        exit();
    } else {
        header("Location: form_login.php?error=1");
        exit();
    }
} else {
    header("Location: form_login.php");
    exit();
}
?>