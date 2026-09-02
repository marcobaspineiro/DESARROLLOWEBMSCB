<?php
session_start();

require_once __DIR__ . "/inc/Producto.php";
require_once __DIR__ . "/inc/Carrito.php";
require_once __DIR__ . "/inc/catalogo.php";
require_once __DIR__ . "/inc/funciones.php";

if (!isset($_COOKIE["cliente"])) {
    redirigir("tienda.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["quitar"])) {
    $carrito = obtenerCarrito();
    $carrito->quitar($_POST["codigo"] ?? "");
    guardarCarrito($carrito);
    mensajeFlash("Producto eliminado del carrito.");
    redirigir("carrito.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["vaciar"])) {
    $carrito = obtenerCarrito();
    $carrito->vaciar();
    guardarCarrito($carrito);
    mensajeFlash("Carrito vaciado.");
    redirigir("carrito.php");
}

$catalogo = obtenerCatalogo();
$carrito = obtenerCarrito();
$tema = ($_COOKIE["tema"] ?? "claro") === "oscuro" ? "oscuro" : "claro";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - TecnoStore USFX</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="<?= htmlspecialchars($tema) ?>">
<header>
    <h1>Carrito de compras</h1>
    <nav>
        <a href="tienda.php">Seguir comprando</a>
        <a href="salir.php">Salir</a>
    </nav>
</header>
<main>
    <?php mostrarMensajeFlash(); ?>

    <section class="panel">
        <h2>Detalle del carrito</h2>
        <?php if ($carrito->estaVacio()): ?>
            <p class="aviso">El carrito está vacío.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Código</th><th>Producto</th><th>Precio</th>
                    <th>Cantidad</th><th>Subtotal</th><th>Acción</th>
                </tr>
                <?php foreach ($carrito->getItems() as $codigo => $cantidad): ?>
                    <?php $producto = buscarProducto($catalogo, $codigo); ?>
                    <?php if ($producto !== null): ?>
                        <tr>
                            <td><?= htmlspecialchars($codigo) ?></td>
                            <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                            <td>Bs <?= htmlspecialchars(number_format($producto->getPrecio(), 2)) ?></td>
                            <td><?= htmlspecialchars((string)$cantidad) ?></td>
                            <td>Bs <?= htmlspecialchars(number_format($producto->getPrecio() * $cantidad, 2)) ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="codigo" value="<?= htmlspecialchars($codigo) ?>">
                                    <button type="submit" name="quitar">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </table>

            <p class="total">Cantidad total: <?= htmlspecialchars((string)$carrito->cantidadTotal()) ?></p>
            <p class="total">Total a pagar: Bs <?= htmlspecialchars(number_format($carrito->total($catalogo), 2)) ?></p>

            <form method="post">
                <button type="submit" name="vaciar">Vaciar carrito</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Comprobación de sesión y cookies</h2>
        <p><strong>session_id():</strong> <?= htmlspecialchars(session_id()) ?></p>

        <h3>$_SESSION</h3>
        <pre class="codigo"><?php print_r($_SESSION); ?></pre>

        <h3>$_COOKIE</h3>
        <pre class="codigo"><?php print_r($_COOKIE); ?></pre>
    </section>
</main>
</body>
</html>