<?php
// Marvin Poquechoque Gutierrez | CU: 35-5120
// insertar.php - Alta de producto con validación estricta, imagen opcional y sentencia preparada
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(405, ["exito" => false, "mensaje" => "Método no permitido."]);
}

$nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
$categoria_id = isset($_POST["categoria_id"]) ? (int)$_POST["categoria_id"] : 0;
$precio = isset($_POST["precio"]) ? (float)$_POST["precio"] : 0;
$descripcion = isset($_POST["descripcion"]) ? trim($_POST["descripcion"]) : "";
$disponible = isset($_POST["disponible"]) ? (int)$_POST["disponible"] : 1;

$errores = [];
if (strlen($nombre) < 3) {
    $errores[] = "El nombre debe tener al menos 3 caracteres.";
}
if ($categoria_id <= 0) {
    $errores[] = "Seleccione una categoría.";
}
if ($precio <= 0) {
    $errores[] = "El precio debe ser mayor a cero.";
}

// Procesar fotografía si se envió
$nombreArchivo = "";
if (isset($_FILES["imagenFile"]) && $_FILES["imagenFile"]["error"] === UPLOAD_ERR_OK) {
    $archivo = $_FILES["imagenFile"];
    $extensionesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $ext = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $extensionesPermitidas)) {
        $errores[] = "Formato de imagen no válido (permitidos: jpg, jpeg, png, webp).";
    }
    if ($archivo["size"] > 2 * 1024 * 1024) {
        $errores[] = "La imagen supera el tamaño máximo de 2 MB.";
    }

    if (empty($errores)) {
        $nombreArchivo = uniqid("prod_") . "." . $ext;
        $rutaDestino = "../images/" . $nombreArchivo;
        if (!move_uploaded_file($archivo["tmp_name"], $rutaDestino)) {
            $errores[] = "Error al guardar la fotografía en el servidor.";
        }
    }
}

if (!empty($errores)) {
    responder(422, ["exito" => false, "errores" => $errores]);
}

$sql = "INSERT INTO productos (nombre, categoria_id, precio, descripcion, imagen, disponible) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sidssi", $nombre, $categoria_id, $precio, $descripcion, $nombreArchivo, $disponible);

if ($stmt->execute()) {
    $nuevoId = $stmt->insert_id;
    responder(201, [
        "exito" => true,
        "id" => (int)$nuevoId,
        "mensaje" => "Producto creado exitosamente con ID {$nuevoId}."
    ]);
} else {
    responder(500, ["exito" => false, "mensaje" => "Error al registrar el producto en la base de datos."]);
}
?>