<?php
include("conexion.php");
$sql = "SELECT id, nombre FROM categorias";
$resultado = $conn->query($sql);
$categorias = [];
while ($row = $resultado->fetch_assoc()) {
    $categorias[] = [
        "id" => (int)$row["id"],
        "nombre" => $row["nombre"]
    ];
}
responder(200, $categorias);
?>