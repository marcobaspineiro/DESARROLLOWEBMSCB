<?php
// Integrantes: Estudiante A y Estudiante B
session_start();
$_SESSION = array();
session_destroy();
header("Location: form_login.php");
exit();
?>