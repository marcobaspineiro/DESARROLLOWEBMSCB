document.addEventListener('DOMContentLoaded', () => {
    cargarSeccion('inicio');
});
let cachedSkills = [];
let cachedProjects = [];

function cargarSeccion(seccion) {
    const contenedor = document.getElementById('contenido-principal');
    document.querySelectorAll('.nav-link').forEach(btn => {
        btn.classList.remove('text-amber-700', 'bg-amber-100/70');
        btn.classList.add('text-slate-600');
    });

    const activeBtn = document.getElementById(`nav-${seccion}`);
    if (activeBtn) {
        activeBtn.classList.add('text-amber-700', 'bg-amber-100/70');
        activeBtn.classList.remove('text-slate-600');
    }

    contenedor.style.opacity = '0.5';

    fetch(`servidor.php?seccion=${seccion}`)
        .then(response => {
            if (!response.ok) throw new Error('Error al obtener la sección');
            return response.text();
        })
        .then(html => {
            contenedor.innerHTML = html;
            contenedor.style.opacity = '1';

            // Inicializar scripts dinámicos según la sección
            if (seccion === 'inicio') {
                loadSkillsAJAX();
            } else if (seccion === 'proyectos') {
                loadProjectsAJAX();
            }
        })
        .catch(error => {
            console.error(error);
            contenedor.innerHTML = `<div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl text-center text-sm">Ocurrió un error al cargar la sección solicitada.</div>`;
            contenedor.style.opacity = '1';
        });
}

function showNotification(text, isError = false) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `${isError ? 'bg-red-600' : 'bg-emerald-600'} text-white px-4 py-2.5 rounded-xl shadow-lg text-xs font-semibold flex items-center justify-between gap-2 transition-all duration-300 transform translate-y-2 opacity-0`;
    toast.innerHTML = `
        <span><i class="fa-solid ${isError ? 'fa-circle-xmark' : 'fa-circle-check'} mr-1"></i> ${text}</span>
        <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
    `;

    container.appendChild(toast);
    
    setTimeout(() => { toast.classList.remove('translate-y-2', 'opacity-0'); }, 10);
    setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}
async function loadSkillsAJAX() {
    const loader = document.getElementById('skills-loader');
    const list = document.getElementById('skills-list');

    if (!loader || !list) return;

    try {
        const res = await fetch('api/datos.php?tipo=skills');
        if (!res.ok) throw new Error("Error en servidor");

        cachedSkills = await res.json();
        renderSkillsList(cachedSkills);

        loader.classList.add('hidden');
        list.classList.remove('hidden');
    } catch (err) {
        console.error(err);
        loader.innerHTML = `<p class="text-xs text-red-500"><i class="fa-solid fa-exclamation-circle"></i> Error al cargar las tecnologías.</p>`;
    }
}

function renderSkillsList(items) {
    const list = document.getElementById('skills-list');
    if (!list) return;

    if (items.length === 0) {
        list.innerHTML = `<p class="col-span-full text-center text-xs text-slate-400 py-3">No hay tecnologías que coincidan con la búsqueda.</p>`;
        return;
    }

    list.innerHTML = items.map(s => `
        <div class="bg-amber-50/50 border border-amber-200/60 rounded-xl p-3 flex items-center gap-2.5 hover:border-amber-400 transition-colors">
            <div class="text-lg"><i class="${s.icon}"></i></div>
            <div>
                <h4 class="font-bold text-xs text-slate-800">${s.name}</h4>
                <span class="text-[10px] text-slate-500">${s.tag}</span>
            </div>
        </div>
    `).join('');
}

function filterSkills(query) {
    const term = query.toLowerCase().trim();
    const filtered = cachedSkills.filter(s => 
        s.name.toLowerCase().includes(term) || 
        s.tag.toLowerCase().includes(term)
    );
    renderSkillsList(filtered);
}
async function loadProjectsAJAX() {
    const grid = document.getElementById('projects-grid');
    if (!grid) return;

    try {
        const res = await fetch('api/datos.php?tipo=proyectos');
        if (!res.ok) throw new Error("Error obteniendo proyectos");

        cachedProjects = await res.json();
        renderProjectsList(cachedProjects);
    } catch (err) {
        console.error(err);
        grid.innerHTML = `<p class="col-span-full text-center text-xs text-red-500 py-6">Ocurrió un error al cargar los proyectos con AJAX.</p>`;
    }
}

function renderProjectsList(items) {
    const grid = document.getElementById('projects-grid');
    if (!grid) return;

    if (items.length === 0) {
        grid.innerHTML = `<p class="col-span-full text-center text-xs text-slate-400 py-6">No hay proyectos para esta categoría.</p>`;
        return;
    }

    grid.innerHTML = items.map(p => `
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <img src="${p.img}" alt="${p.title}" class="w-full h-36 object-cover">
                <div class="p-4 space-y-2">
                    <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider bg-amber-100 px-2 py-0.5 rounded-full">
                        ${p.category}
                    </span>
                    <h3 class="font-bold text-sm text-slate-900">${p.title}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">${p.desc}</p>
                </div>
            </div>
            <div class="px-4 pb-4 flex flex-wrap gap-1">
                ${p.tags.map(t => `<span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-medium">${t}</span>`).join('')}
            </div>
        </div>
    `).join('');
}

function filterProjectsCategory(cat, btnElement) {
    const buttons = document.querySelectorAll('#project-filters button');
    buttons.forEach(btn => {
        btn.className = 'cat-btn px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-amber-100';
    });

    if (btnElement) {
        btnElement.className = 'cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-amber-500 text-white shadow-sm';
    }

    if (cat === 'todas') {
        renderProjectsList(cachedProjects);
    } else {
        const filtered = cachedProjects.filter(p => p.category === cat);
        renderProjectsList(filtered);
    }
}
async function sendContactForm(e) {
    e.preventDefault();

    const btn = document.getElementById('btn-submit');
    const btnLabel = document.getElementById('btn-label');
    const btnSpinner = document.getElementById('btn-spinner');

    const formData = new FormData();
    formData.append('accion', 'enviar_contacto');
    formData.append('nombre', document.getElementById('contact-name').value);
    formData.append('email', document.getElementById('contact-email').value);
    formData.append('mensaje', document.getElementById('contact-msg').value);
    btn.disabled = true;
    btnLabel.textContent = "Enviando...";
    btnSpinner.classList.remove('hidden');

    try {
        const res = await fetch('servidor.php', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();

        if (data.status === 'exito') {
            showNotification(data.mensaje);
            document.getElementById('contact-form').reset();
        } else {
            showNotification(data.mensaje, true);
        }
    } catch (err) {
        console.error(err);
        showNotification("Hubo un problema al conectar con el servidor.", true);
    } finally {
        btn.disabled = false;
        btnLabel.textContent = "Enviar Mensaje";
        btnSpinner.classList.add('hidden');
    }
}
