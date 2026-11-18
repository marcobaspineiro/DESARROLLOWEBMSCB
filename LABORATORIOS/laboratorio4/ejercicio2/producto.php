<?php
include("conexion.php");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    responder(404, ["exito" => false, "mensaje" => "ID de producto inválido."]);
}

$sql = "SELECT p.id, p.nombre, p.precio, p.descripcion, p.imagen, p.disponible, c.nombre AS categoria 
        FROM productos p 
        INNER JOIN categorias c ON p.categoria_id = c.id 
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    responder(404, ["exito" => false, "mensaje" => "Producto no encontrado."]);
}

$row = $resultado->fetch_assoc();
$producto = [
    "id" => (int)$row["id"],
    "nombre" => $row["nombre"],
    "precio" => (float)$row["precio"],
    "descripcion" => $row["descripcion"],
    "imagen" => $row["imagen"],
    "disponible" => (bool)$row["disponible"],
    "categoria" => $row["categoria"]
];

responder(200, $producto);
?>