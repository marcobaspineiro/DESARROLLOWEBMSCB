<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(405, ["exito" => false, "mensaje" => "Método no permitido."]);
}

$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

if ($id <= 0) {
    responder(404, ["exito" => false, "mensaje" => "ID de producto inválido."]);
}
$sqlCheck = "SELECT id FROM productos WHERE id = ?";
$stmtC = $conn->prepare($sqlCheck);
$stmtC->bind_param("i", $id);
$stmtC->execute();
if ($stmtC->get_result()->num_rows === 0) {
    responder(404, ["exito" => false, "mensaje" => "El producto no existe."]);
}

$sql = "DELETE FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    responder(200, ["exito" => true, "mensaje" => "Producto eliminado correctamente."]);
} else {
    responder(500, ["exito" => false, "mensaje" => "Error al intentar eliminar el producto."]);
}
?>