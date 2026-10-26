<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$tipo = $_GET['tipo'] ?? '';

if ($tipo === 'skills') {
    echo json_encode([
        ["name" => "JavaScript Vanilla", "tag" => "Web", "icon" => "fa-brands fa-js text-yellow-500"],
        ["name" => "AJAX & Fetch API", "tag" => "Web", "icon" => "fa-solid fa-globe text-blue-500"],
        ["name" => "PHP & MySQL", "tag" => "Backend", "icon" => "fa-brands fa-php text-indigo-500"],
        ["name" => "HTML5 & CSS3", "tag" => "Web", "icon" => "fa-brands fa-html5 text-orange-500"],
        ["name" => "Tailwind CSS", "tag" => "Diseño", "icon" => "fa-solid fa-wand-magic-sparkles text-sky-400"],
        ["name" => "C++ / Algoritmos", "tag" => "Sistemas", "icon" => "fa-solid fa-code text-indigo-600"],
        ["name" => "Bases de Datos SQL", "tag" => "Sistemas", "icon" => "fa-solid fa-database text-emerald-500"],
        ["name" => "Git & GitHub", "tag" => "Herramientas", "icon" => "fa-brands fa-github text-slate-800"]
    ]);
    exit;
}

if ($tipo === 'proyectos') {
    echo json_encode([
        [
            "id" => 1,
            "title" => "Sistema de Registro de Notas USFX",
            "category" => "web",
            "desc" => "Proyecto de desarrollo web que utiliza llamadas AJAX con Fetch API para actualizar notas de estudiantes dinámicamente sin recargar la página.",
            "tags" => ["PHP", "JavaScript", "AJAX", "Tailwind"],
            "img" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400"
        ],
        [
            "id" => 2,
            "title" => "Gestor de Biblioteca de Sistemas",
            "category" => "sistemas",
            "desc" => "Sistema diseñado para administrar el préstamo de libros, recursos y usuarios de la carrera de Ingeniería de Sistemas en la Sanfra.",
            "tags" => ["PHP", "SQL", "Sistemas"],
            "img" => "https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=400"
        ],
        [
            "id" => 3,
            "title" => "Simulador de Algoritmos de Búsqueda",
            "category" => "algoritmos",
            "desc" => "Aplicación interactiva que grafica algoritmos de ordenamiento y estructuras de datos en tiempo real.",
            "tags" => ["Algoritmos", "JavaScript", "CSS"],
            "img" => "https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=400"
        ]
    ]);
    exit;
}

echo json_encode([]);
