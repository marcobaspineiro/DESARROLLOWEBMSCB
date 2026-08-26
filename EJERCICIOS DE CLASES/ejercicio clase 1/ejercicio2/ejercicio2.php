<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablero de Ajedrez</title>
    <style>
        table { border-collapse: collapse; margin-top: 15px; }
        td { width: 50px; height: 50px; text-align: center; }
        .blanco { background-color: #ffffff; }
        .negro { background-color: #333333; }
    </style>
</head>
<body>
    <h2>Tablero de Ajedrez ($n \times m$)</h2>
    <form action="" method="POST">
        <label>Filas (n): </label>
        <input type="number" name="n" min="1" required>
        <label>Columnas (m): </label>
        <input type="number" name="m" min="1" required>
        <button type="submit">Generar Tablero</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $n = (int)$_POST['n'];
        $m = (int)$_POST['m'];
        ?>
        <table border="1">
            <?php for ($i = 0; $i < $n; $i++): ?>
                <tr>
                    <?php for ($j = 0; $j < $m; $j++): ?>
                        <?php $clase = ($i + $j) % 2 == 0 ? 'blanco' : 'negro'; ?>
                        <td class="<?php echo $clase; ?>"></td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>
    <?php endif; ?>
</body>
</html>