<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marco Castillo - Estudiante de Ing. de Sistemas (USFX)</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sanfra: {
                            amber: '#f59e0b',
                            red: '#d97706',
                            blue: '#2563eb',
                            accent: '#10b981'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-amber-50/40 text-slate-800 font-sans min-h-screen flex flex-col justify-between">
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full px-4"></div>
    <header class="bg-white border-b-2 border-amber-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3 cursor-pointer" onclick="cargarSeccion('inicio')">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-red-500 text-white font-black text-xl flex items-center justify-center shadow">
                    MC
                </div>
                <div>
                    <h1 class="font-bold text-slate-900 text-lg leading-tight">Marco Castillo</h1>
                    <p class="text-xs text-amber-700 font-semibold">Estudiante @ USFX</p>
                </div>
            <nav class="flex items-center gap-1 sm:gap-2">
                <button onclick="cargarSeccion('inicio')" id="nav-inicio" class="nav-link px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-amber-700 bg-amber-100/70">
                    <i class="fa-solid fa-user-astronaut mr-1"></i> Sobre mí
                </button>
                <button onclick="cargarSeccion('proyectos')" id="nav-proyectos" class="nav-link px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:bg-amber-50">
                    <i class="fa-solid fa-laptop-code mr-1"></i> Proyectos USFX
                </button>
                <button onclick="cargarSeccion('contacto')" id="nav-contacto" class="nav-link px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:bg-amber-50">
                    <i class="fa-solid fa-comments mr-1"></i> Escríbeme
                </button>
            </nav>
        </div>
    </header>

    <main id="contenido-principal" class="max-w-5xl w-full mx-auto px-4 py-8 flex-grow">
        <div class="text-center py-12 text-slate-400">
            <i class="fa-solid fa-spinner fa-spin text-3xl text-amber-500"></i>
            <p class="text-sm mt-2">Cargando portafolio...</p>
        </div>
    </main>

    <footer class="bg-white border-t border-amber-200 py-4 text-center text-xs text-slate-500 mt-8">
        <p>Marco Sebastian Castillo Baspineiro • 21 años • Sucre, Bolivia (&copy; <?php echo date('Y'); ?>)</p>
        <p class="mt-0.5 text-slate-400">Ingeniería de Sistemas - Universidad San Francisco Xavier (USFX)</p>
    </footer>

    <script src="app.js"></script>
</body>
</html>
