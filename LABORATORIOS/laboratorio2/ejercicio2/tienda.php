<?php 
session_start();

require_once __DIR__ . "/inc/Producto.php";
require_once __DIR__ . "/inc/Carrito.php";
require_once __DIR__ . "/inc/catalogo.php";
require_once __DIR__ . "/inc/funciones.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])) {
    $nombre = trim($_POST["nombre"]);
    if ($nombre !== "") {
        guardarCookie("cliente", $nombre, 60 * 60 * 24 * 7);
        redirigir("tienda.php");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tema"])) {
    $tema = $_POST["tema"] === "oscuro" ? "oscuro" : "claro";
    guardarCookie("tema", $tema, 60 * 60 * 24 * 30);
    redirigir("tienda.php");
}

if (!isset($_COOKIE["cliente"])) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoStore USFX</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
<main>
    <section class="panel">
        <h1>Bienvenido a TecnoStore USFX</h1>
        <p>Primera visita: escriba su nombre para continuar.</p>
        <form method="post">
            <input type="text" name="nombre" required maxlength="60" placeholder="Tu nombre">
            <button type="submit">Ingresar</button>
        </form>
    </section>
</main>
</body>
</html>
<?php
    exit();
}

if (!isset($_SESSION["visita_contada"])) {
    $visitas = isset($_COOKIE["visitas"]) ? (int)$_COOKIE["visitas"] : 0;
    $visitas++;
    setcookie("visitas", (string)$visitas, time() + 60 * 60 * 24 * 30, "/");
    $_SESSION["visita_contada"] = true;
    redirigir("tienda.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["agregar"])) {
    $catalogo = obtenerCatalogo();
    $codigo = $_POST["codigo"] ?? "";
    $producto = buscarProducto($catalogo, $codigo);

    if ($producto !== null && $producto->hayStock()) {
        $carrito = obtenerCarrito();
        $carrito->agregar($codigo);
        guardarCarrito($carrito);
        mensajeFlash("Producto agregado correctamente al carrito.");
    } else {
        mensajeFlash("No se pudo agregar el producto.");
    }
    redirigir("tienda.php");
}

$catalogo = obtenerCatalogo();
$tema = ($_COOKIE["tema"] ?? "claro") === "oscuro" ? "oscuro" : "claro";
$nombreCliente = $_COOKIE["cliente"];
$visitas = $_COOKIE["visitas"] ?? "1";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoStore USFX - Tienda</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body class="<?= htmlspecialchars($tema) ?>">
<header>
    <h1>TecnoStore USFX</h1>
    <nav>
        <a href="tienda.php">Tienda</a>
        <a href="carrito.php">Ver carrito</a>
        <a href="salir.php">Salir</a>
    </nav>
</header>
<main>
    <section class="panel">
        <h2>Hola <?= htmlspecialchars($nombreCliente) ?></h2>
        <p>Número de visita: <?= htmlspecialchars((string)$visitas) ?></p>
        <p>
            Tema:
            <a href="tienda.php?">Tema actual <?= htmlspecialchars($tema) ?></a>
        </p>
        <form method="post">
            <input type="hidden" name="tema" value="<?= $tema === "claro" ? "oscuro" : "claro" ?>">
            <button type="submit">Cambiar a tema <?= $tema === "claro" ? "oscuro" : "claro" ?></button>
        </form>
    </section>

    <?php mostrarMensajeFlash(); ?>

    <h2>Catálogo</h2>
    <section class="galeria">
        <?php foreach ($catalogo as $p): ?>
            <article class="card">
                <h3><?= htmlspecialchars($p->getNombre()) ?></h3>
                <p><strong>Código:</strong> <?= htmlspecialchars($p->getCodigo()) ?></p>
                <p><strong>Categoría:</strong> <?= htmlspecialchars($p->getCategoria()) ?></p>
                <p><strong>Precio:</strong> Bs <?= htmlspecialchars(number_format($p->getPrecio(), 2)) ?></p>
                <p><strong>Stock:</strong> <?= htmlspecialchars((string)$p->getStock()) ?></p>

                <?php if ($p->hayStock()): ?>
                    <form method="post">
                        <input type="hidden" name="codigo" value="<?= htmlspecialchars($p->getCodigo()) ?>">
                        <button type="submit" name="agregar">Agregar</button>
                    </form>
                <?php else: ?>
                    <p class="agotado">Agotado</p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>