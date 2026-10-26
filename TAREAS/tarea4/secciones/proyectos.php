
<div class="space-y-6">
    <div class="bg-white rounded-3xl p-6 border border-amber-200/80 shadow-md space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Proyectos & Trabajos USFX</h2>
                <p class="text-xs text-slate-500">Proyectos cargados mediante respuesta JSON desde PHP vía AJAX</p>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-1" id="project-filters">
                <button onclick="filterProjectsCategory('todas', this)" class="cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-amber-500 text-white shadow-sm">
                    Todos
                </button>
                <button onclick="filterProjectsCategory('web', this)" class="cat-btn px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-amber-100">
                    Web / JS / PHP
                </button>
                <button onclick="filterProjectsCategory('sistemas', this)" class="cat-btn px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-amber-100">
                    Sistemas / BDD
                </button>
                <button onclick="filterProjectsCategory('algoritmos', this)" class="cat-btn px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-amber-100">
                    Algoritmos
                </button>
            </div>
        </div>
        <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="border border-slate-200 rounded-2xl p-4 space-y-3">
                <div class="h-32 skeleton rounded-xl"></div>
                <div class="h-4 w-3/4 skeleton rounded"></div>
                <div class="h-3 w-full skeleton rounded"></div>
            </div>
            <div class="border border-slate-200 rounded-2xl p-4 space-y-3">
                <div class="h-32 skeleton rounded-xl"></div>
                <div class="h-4 w-3/4 skeleton rounded"></div>
                <div class="h-3 w-full skeleton rounded"></div>
            </div>
        </div>
    </div>
</div>
