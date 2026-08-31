<?php
class Pizarra {
    public $palabra;
    public $color;
    public $color_fondo;

    public function __construct($palabra, $color, $color_fondo) {
        $this->palabra = $palabra;
        $this->color = $color;
        $this->color_fondo = $color_fondo;
    }

    public function triangulo() {
        $longitud = strlen($this->palabra);
        echo "<table class='pizarra-tabla'>";
        
        for ($i = 1; $i <= $longitud; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $longitud; $j++) {
                if ($j < $i) {
                    $char = htmlspecialchars(substr($this->palabra, $j, 1));
                    $color = htmlspecialchars($this->color);
                    $bg = htmlspecialchars($this->color_fondo);
                    echo "<td style='color: {$color}; background-color: {$bg};'>$char</td>";
                } else {
                    echo "<td></td>";
                }
            }
            echo "</tr>";
        }
        echo "</table>";
    }
}
?>