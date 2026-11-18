<?php
header("Content-Type: application/json; charset=utf-8");
$servidor = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "bd_cafeteria26";
$conn = new mysqli($servidor, $usuario, $password, $baseDatos);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["exito" => false, "mensaje" => "Error de conexión a la base de datos: " . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit();
}
$conn->set_charset("utf8mb4");
function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit();
}
?>