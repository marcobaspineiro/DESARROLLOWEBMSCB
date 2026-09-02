<?php // Marco Sebastian Castillo Baspiniero y [Nombre del compañero]
class Producto {
    private $codigo;
    private $nombre;
    private $categoria;
    private $precio;
    private $stock;

    public function __construct($codigo, $nombre, $categoria, $precio, $stock) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->precio = $precio;
        $this->stock = $stock;
    }
    
    public function getCodigo() { return $this->codigo; }
    public function getNombre() { return $this->nombre; }
    public function getCategoria() { return $this->categoria; }
    public function getPrecio() { return $this->precio; }
    public function getStock() { return $this->stock; }

    public function getPrecioConDescuento($porcentaje = 10) {
        return round($this->precio * (1 - $porcentaje / 100), 2);
    }

    public function hayStock() {
        return $this->stock > 0;
    }

    public function mostrarTarjeta() {
        $codigo = htmlspecialchars($this->getCodigo());
        $nombre = htmlspecialchars($this->getNombre());
        $categoria = htmlspecialchars($this->getCategoria());
        $precio = htmlspecialchars(number_format($this->getPrecio(), 2));
        $descuento = htmlspecialchars(number_format($this->getPrecioConDescuento(), 2));
        $stock = htmlspecialchars((string)$this->getStock());

        $estado = $this->hayStock()
            ? '<p class="disponible">Disponible</p>'
            : '<p class="agotado">Agotado</p>';

        return '<article class="card">'
             . '<h3>' . $nombre . '</h3>'
             . '<p><strong>Código:</strong> ' . $codigo . '</p>'
             . '<p><strong>Categoría:</strong> ' . $categoria . '</p>'
             . '<p><strong>Precio:</strong> Bs ' . $precio . '</p>'
             . '<p><strong>Precio con 10% de descuento:</strong> Bs ' . $descuento . '</p>'
             . '<p><strong>Stock:</strong> ' . $stock . '</p>'
             . $estado
             . '</article>';
    }
}
?>