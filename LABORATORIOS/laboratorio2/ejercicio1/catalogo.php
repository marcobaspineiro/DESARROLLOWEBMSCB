<?php 
require_once "Producto.php";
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
function obtenerCategorias() {
    return [
        "Perifericos" => "Periféricos",
        "Almacenamiento" => "Almacenamiento",
        "Monitores" => "Monitores"
    ];
}
function filtrarPorCategoria(array $productos, $categoria) {
    if ($categoria === "") return $productos;

    $resultado = [];
    foreach ($productos as $producto) {
        if ($producto->getCategoria() === $categoria) {
            $resultado[] = $producto;
        }
    }
    return $resultado;
}
function estadisticas(array $productos) {
    $precios = array_map(function($p) { return $p->getPrecio(); }, $productos);
    $stocks = array_map(function($p) { return $p->getStock(); }, $productos);

    return [
        "total" => count($productos),
        "stock" => array_sum($stocks),
        "promedio" => count($precios) > 0 ? round(array_sum($precios) / count($precios), 2) : 0,
        "mayor" => count($precios) > 0 ? max($precios) : 0,
        "menor" => count($precios) > 0 ? min($precios) : 0
    ];
}
function contarPorCategoria(array $productos) {
    $resultado = [];
    foreach ($productos as $producto) {
        $categoria = $producto->getCategoria();
        if (!isset($resultado[$categoria])) $resultado[$categoria] = 0;
        $resultado[$categoria]++;
    }
    return $resultado;
}
?>