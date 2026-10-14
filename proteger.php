<?php
// Integrantes: Estudiante A y Estudiante B
session_start();

if (!isset($_SESSION["correo"])) {
    header("Location: form_login.php?error=2");
    exit();
}
?>