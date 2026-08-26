<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Operación</title>
    <style>
        select, input[type="number"], button {
            background-color: #F79646;
            color: #ffffff;
            border: 1px solid #d47628;
            padding: 6px 12px;
            font-weight: bold;
            border-radius: 4px;
        }
        .form-container {
            border: 2px solid #5b9bd5;
            padding: 20px;
            display: inline-block;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <form action="tabla.php" method="POST">
            <label>operacio </label>
            <select name="operacion" required>
                <option value="Suma">Suma</option>
                <option value="Resta">Resta</option>
                <option value="Multiplicacion">Multiplicacion</option>
                <option value="Division">Division</option>
            </select>

            &nbsp;&nbsp;&nbsp;&nbsp;

            <label>n </label>
            <input type="number" name="n" min="1" value="5" required>

            <br><br>
            <div style="text-align: center;">
                <button type="submit" style="cursor: pointer;">Generar</button>
            </div>
        </form>
    </div>
</body>
</html>