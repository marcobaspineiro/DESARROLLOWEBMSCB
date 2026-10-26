
<div class="space-y-8">
   
    <div class="bg-white rounded-3xl p-6 md:p-8 border border-amber-200/80 shadow-md relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-amber-100 rounded-full blur-2xl -z-0"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-6">
            
            <div class="relative">
                <img src="imagenes/p1.png" alt="Marco Castillo" class="w-28 h-28 md:w-32 md:h-32 rounded-2xl object-cover border-4 border-amber-400 shadow-md">
                <span class="absolute -bottom-2 -right-2 bg-emerald-500 text-white text-xs px-2 py-0.5 rounded-full font-bold shadow">
                    🎓 21 años
                </span>
            </div>

            <div class="text-center md:text-left space-y-3 flex-1">
                <div>
                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full mb-1">
                        📍 Sucre, Bolivia
                    </span>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900">Marco Sebastian Castillo Baspineiro</h2>
                    <p class="text-amber-700 font-semibold text-sm sm:text-base">
                        👨‍💻 Estudiante de Ingeniería de Sistemas en la San Francisco Xavier
                    </p>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed max-w-2xl">
                    ¡Hola! Tengo 21 años y estudio Ingeniería de Sistemas en la Universidad Mayor, Real y Pontificia de San Francisco Xavier de Chuquisaca (USFX). Me apasiona el desarrollo web, la programación con PHP y JavaScript, y crear proyectos dinámicos interactivos con AJAX.
                </p>

                <!-- Badges -->
                <div class="flex flex-wrap justify-center md:justify-start gap-2 pt-1 text-xs">
                    <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        🏛️ USFX ("San Francisco Xavier")
                    </span>
                    <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        💻 Ing. de Sistemas
                    </span>
                    <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-lg border border-slate-200 font-medium">
                        ⚡ PHP, JS & AJAX
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-amber-200/80 shadow-md space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-lg text-slate-900">Mis Tecnologías & Habilidades</h3>
                <p class="text-xs text-slate-500">Cargadas dinámicamente con AJAX (Fetch API + PHP)</p>
            </div>
            <div class="relative max-w-xs w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="skill-search-input" oninput="filterSkills(this.value)" placeholder="Buscar tecnología (ej: JS, SQL)..." class="w-full pl-8 pr-3 py-1.5 border border-slate-300 rounded-xl text-xs bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
        </div>
        <div id="skills-loader" class="py-8 text-center text-slate-400">
            <i class="fa-solid fa-spinner fa-spin text-2xl text-amber-500"></i>
            <p class="text-xs mt-2">Cargando herramientas vía AJAX...</p>
        </div>
        <div id="skills-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 hidden"></div>
    </div>
</div>