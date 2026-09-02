<?php 
require_once "catalogo.php";

$catalogo = obtenerCatalogo();
$categorias = obtenerCategorias();
$categoria = $_GET["categoria"] ?? "";

if ($categoria !== "" && !array_key_exists($categoria, $categorias)) {
    $categoria = "";
}
$productos = filtrarPorCategoria($catalogo, $categoria);
$stats = estadisticas($productos);
$conteoCategorias = contarPorCategoria($productos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoStore USFX - Ejercicio 1</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
<header>
    <h1>TecnoStore USFX</h1>
    <p></p>
</header>
<main>
    <section class="panel">
        <h2>Filtrar por categoría</h2>
        <form method="get">
            <select name="categoria">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $clave => $texto): ?>
                    <option value="<?= htmlspecialchars($clave) ?>"
                        <?= $categoria === $clave ? "selected" : "" ?>>
                        <?= htmlspecialchars($texto) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filtrar</button>
            <a class="boton" href="index.php">Limpiar</a>
        </form>
    </section>

    <h2>Catálogo</h2>
    <?php if (count($productos) === 0): ?>
        <p class="aviso">No se encontraron productos para esta categoría.</p>
    <?php else: ?>
        <section class="galeria">
            <?php foreach ($productos as $p): ?>
                <?= $p->mostrarTarjeta() ?>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="panel">
        <h2>Estadísticas del catálogo mostrado</h2>
        <table>
            <tr><th>Total de productos</th><td><?= htmlspecialchars((string)$stats["total"]) ?></td></tr>
            <tr><th>Stock total</th><td><?= htmlspecialchars((string)$stats["stock"]) ?></td></tr>
            <tr><th>Precio promedio</th><td>Bs <?= htmlspecialchars(number_format($stats["promedio"], 2)) ?></td></tr>
            <tr><th>Precio mayor</th><td>Bs <?= htmlspecialchars(number_format($stats["mayor"], 2)) ?></td></tr>
            <tr><th>Precio menor</th><td>Bs <?= htmlspecialchars(number_format($stats["menor"], 2)) ?></td></tr>
        </table>

        <h3>Cantidad por categoría</h3>
        <ul>
            <?php foreach ($conteoCategorias as $cat => $cantidad): ?>
                <li><?= htmlspecialchars($cat) ?>: <?= htmlspecialchars((string)$cantidad) ?></li>
            <?php endforeach; ?>
        </ul>

        <h3>Comprobación de GET</h3>
        <pre class="codigo"><?php print_r($_GET); ?></pre>

        <h3>URL generada</h3>
        <p><?= htmlspecialchars($_SERVER["REQUEST_URI"]) ?></p>
    </section>
</main>
</body>
</html>