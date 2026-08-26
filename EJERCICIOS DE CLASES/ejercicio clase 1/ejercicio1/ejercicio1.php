<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Suma de N números</title>
</head>
<body>
    <h2>Sumar N números</h2>

    <?php if (!isset($_POST['n']) && !isset($_POST['sumar'])): ?>
        <form action="" method="POST">
            <label>¿Cuántos números desea sumar?: </label>
            <input type="number" name="n" min="1" required>
            <button type="submit">Continuar</button>
        </form>

    <?php elseif (isset($_POST['n'])): ?>
        <?php $n = (int)$_POST['n']; ?>
        <form action="" method="POST">
            <?php for ($i = 1; $i <= $n; $i++): ?>
                <label>Número <?php echo $i; ?>: </label>
                <input type="number" step="any" name="numeros[]" required><br><br>
            <?php endfor; ?>
            <button type="submit" name="sumar">Calcular Suma</button>
        </form>

    <?php elseif (isset($_POST['sumar'])): ?>
        <?php
        $numeros = $_POST['numeros'];
        $suma = array_sum($numeros);
        ?>
        <h3>Resultado de la suma: <?php echo $suma; ?></h3>
        <a href="ejercicio1.php">Volver a intentar</a>
    <?php endif; ?>
</body>
</html>