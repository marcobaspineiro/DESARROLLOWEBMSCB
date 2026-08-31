<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la Tabla</title>
    <link rel="stylesheet" href="estilos-tabla.css">
</head>
<body>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $operacion = $_POST['operacion'] ?? '';
    $n = (int)($_POST['n'] ?? 0);

    $titulos = [
        'suma' => 'Tabla de Suma',
        'resta' => 'Tabla de Resta',
        'multiplicacion' => 'Tabla de Multiplicación',
        'division' => 'Tabla de División'
    ];

    $simbolos = [
        'suma' => '+',
        'resta' => '-',
        'multiplicacion' => '*',
        'division' => '/'
    ];

    if (array_key_exists($operacion, $titulos) && $n >= 1 && $n <= 10) {
        echo "<h1>" . $titulos[$operacion] . "</h1>";
        echo "<table>";

        for ($i = 0; $i <= $n; $i++) {
            echo "<tr>";
            for ($j = 0; $j <= $n; $j++) {
                if ($i === 0 && $j === 0) {
                    echo "<th class='header-cell'>" . $simbolos[$operacion] . "</th>";
                } elseif ($i === 0) {
                    echo "<th class='header-cell'>$j</th>";
                } elseif ($j === 0) {
                    echo "<th class='header-cell'>$i</th>";
                } else {
                    $resultado = 0;
                    switch ($operacion) {
                        case 'suma':
                            $resultado = $i + $j;
                            break;
                        case 'resta':
                            $resultado = $i - $j;
                            break;
                        case 'multiplicacion':
                            $resultado = $i * $j;
                            break;
                        case 'division':
                            $resultado = number_format($i / $j, 2);
                            break;
                    }
                    echo "<td>$resultado</td>";
                }
            }
            echo "</tr>";
        }
        echo "</table>";
    }
}
?>

<a href="tabla.html" class="btn-back">Volver al Formulario</a>

</body>
</html>