<?php 
function redirigir($ruta) {
    header("Location: " . $ruta);
    exit();
}

function guardarCookie($nombre, $valor, $segundos) {
    setcookie($nombre, $valor, time() + $segundos, "/");
}

function borrarCookie($nombre) {
    setcookie($nombre, "", time() - 3600, "/");
}

function obtenerCarrito() {
    require_once __DIR__ . "/Carrito.php";
    if (isset($_SESSION["carrito"])) {
        $carrito = unserialize($_SESSION["carrito"]);
        if ($carrito instanceof Carrito) return $carrito;
    }
    return new Carrito();
}

function guardarCarrito($carrito) {
    $_SESSION["carrito"] = serialize($carrito);
}

function mensajeFlash($texto) {
    $_SESSION["mensaje"] = $texto;
}

function mostrarMensajeFlash() {
    if (isset($_SESSION["mensaje"])) {
        echo '<p class="mensaje">' . htmlspecialchars($_SESSION["mensaje"]) . '</p>';
        unset($_SESSION["mensaje"]);
    }
}
?>