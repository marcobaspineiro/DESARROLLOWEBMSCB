<?php
header('Access-Control-Allow-Origin: *');
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['seccion'])) {
    $seccion = filter_var($_GET['seccion'], FILTER_SANITIZE_SPECIAL_CHARS);
    $archivo = __DIR__ . "/secciones/{$seccion}.php";

    if (file_exists($archivo)) {
        include $archivo;
    } else {
        echo "<div class='bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl text-center text-sm'>
                <h2 class='font-bold text-lg'>Error 404</h2>
                <p>La sección solicitada no existe.</p>
              </div>";
    }
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'enviar_contacto') {
    header('Content-Type: application/json');

    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        echo json_encode([
            'status' => 'error',
            'mensaje' => 'Por favor, completa todos los campos del formulario.'
        ]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => 'error',
            'mensaje' => 'Ingresa un correo electrónico válido.'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'exito',
        'mensaje' => "¡Gracias, {$nombre}! Tu mensaje ha sido enviado correctamente a Marco."
    ]);
    exit;
}
