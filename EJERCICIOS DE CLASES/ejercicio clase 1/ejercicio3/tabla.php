<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['operacion']) || !isset($_POST['n'])) {
    header('Location: formulario.php');
    exit;
}

$operacion = $_POST['operacion'];
$n = (int)$_POST['n'];

function calcular($op, $a, $b) {
    switch ($op) {
        case 'Suma': return $a + $b;
        case 'Resta': return $a - $b;
        case 'Multiplicacion': return $a * $b;
        case 'Division': return $b != 0 ? round($a / $b, 2) : 'N/A';
        default: return 0;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de <?php echo htmlspecialchars($operacion); ?></title>
    <style>
        table {
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        th, td {
            border: 1px solid #70ad47;
            width: 45px;
            height: 35px;
        }
        .header-green {
            background-color: #509e2e;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Tabla de <?php echo htmlspecialchars($operacion); ?></h2>

    <table>
        <tr>
            <th class="header-green"></th>
            <?php for ($col = 1; $col <= $n; $col++): ?>
                <th class="header-green"><?php echo $col; ?></th>
            <?php endfor; ?>
        </tr>

        <?php for ($fil = 1; $fil <= $n; $fil++): ?>
            <tr>
                <td class="header-green"><?php echo $fil; ?></td>
                <?php for ($col = 1; $col <= $n; $col++): ?>
                    <td><?php echo calcular($operacion, $fil, $col); ?></td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
</body>
</html>