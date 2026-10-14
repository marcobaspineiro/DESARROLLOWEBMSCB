<?php
// Integrantes: Estudiante A y Estudiante B

function subirFotografia($archivo) {
    if (!isset($archivo) || $archivo["error"] === UPLOAD_ERR_NO_FILE) {
        return ""; // No es error, se guarda sin foto
    }

    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        return "Error al subir el archivo.";
    }

    if ($archivo["size"] > 2 * 1024 * 1024) {
        return "El archivo supera el tamaño máximo permitido de 2 MB.";
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas)) {
        return "Extensión no permitida. Use jpg, jpeg, png o webp.";
    }

    $nombreUnico = uniqid() . "." . $extension;
    $destino = "images/" . $nombreUnico;

    if (move_uploaded_file($archivo["tmp_name"], $destino)) {
        return $nombreUnico;
    }

    return "No se pudo guardar la fotografía en el servidor.";
}
?>