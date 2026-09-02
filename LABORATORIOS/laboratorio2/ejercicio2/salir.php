<?php 
session_start();

require_once __DIR__ . "/inc/funciones.php";

$_SESSION = [];
session_destroy();

borrarCookie("cliente");
borrarCookie("tema");

redirigir("tienda.php");
?>