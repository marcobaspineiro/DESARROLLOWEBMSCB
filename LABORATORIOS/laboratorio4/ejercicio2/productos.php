<?php
include("conexion.php");

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$categoria = isset($_GET["categoria"]) ? (int)$_GET["categoria"] : 0;

$paramBuscar = "%" . $buscar . "%";

$sql = "SELECT p.id, p.nombre, p.precio, p.imagen, p.disponible, c.nombre AS categoria 
        FROM productos p 
        INNER JOIN categorias c ON p.categoria_id = c.id 
        WHERE p.nombre LIKE ? AND (? = 0 OR p.categoria_id = ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $paramBuscar, $categoria, $categoria);
$stmt->execute();
$resultado = $stmt->get_result();

$productos = [];
while ($row = $resultado->fetch_assoc()) {
    $productos[] = [
        "id" => (int)$row["id"],
        "nombre" => $row["nombre"],
        "precio" => (float)$row["precio"],
        "imagen" => $row["imagen"],
        "disponible" => (bool)$row["disponible"],
        "categoria" => $row["categoria"]
    ];
}

responder(200, $productos);
?>