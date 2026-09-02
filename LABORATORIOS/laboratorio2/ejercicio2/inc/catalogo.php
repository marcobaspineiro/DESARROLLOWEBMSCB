<?php 
require_once __DIR__ . "/Producto.php";
function obtenerCatalogo() {
    return [
        new Producto("TEC001", "Mouse Logitech M100", "Perifericos", 75.00, 12),
        new Producto("TEC002", "Teclado USB", "Perifericos", 120.00, 0),
        new Producto("TEC003", "Memoria USB 64GB", "Almacenamiento", 65.00, 20),
        new Producto("TEC004", "Disco SSD 512GB", "Almacenamiento", 350.00, 7),
        new Producto("TEC005", "Disco HDD 1TB", "Almacenamiento", 280.00, 0),
        new Producto("TEC006", "Monitor 24 pulgadas", "Monitores", 1250.00, 5),
        new Producto("TEC007", "Monitor 27 pulgadas", "Monitores", 1800.00, 3),
        new Producto("TEC008", "Webcam HD", "Perifericos", 210.00, 9)
    ];
}
function buscarProducto(array $catalogo, $codigo) {
    foreach ($catalogo as $producto) {
        if ($producto->getCodigo() === $codigo) return $producto;
    }
    return null;
}
?>