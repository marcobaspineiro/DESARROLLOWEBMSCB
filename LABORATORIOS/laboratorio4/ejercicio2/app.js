document.addEventListener("DOMContentLoaded", () => {
    // Cargar vista inicial
    cargarVista("inicio.html", document.querySelector('[data-vista="inicio"]'));
    document.querySelectorAll(".cabecera nav button").forEach(btn => {
        btn.addEventListener("click", (e) => {
            document.querySelectorAll(".cabecera nav button").forEach(b => b.classList.remove("activo"));
            const boton = e.target;
            boton.classList.add("activo");

            const vista = boton.dataset.vista;
            if (vista === "inicio") cargarVista("inicio.html", boton);
            if (vista === "menu") iniciarVistaMenu();
            if (vista === "nuevo") iniciarVistaNuevo();
        });
    });
    document.getElementById("modalCerrar").addEventListener("click", cerrarModalModal);
    document.getElementById("modal").addEventListener("click", (e) => {
        if (e.target.id === "modal") cerrarModalModal();
    });
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") cerrarModalModal();
    });

    document.getElementById("contenido").addEventListener("click", (e) => {
        if (e.target.matches(".btn-detalle")) {
            const id = e.target.dataset.id;
            abrirDetalle(id);
        }
        if (e.target.matches(".btn-eliminar")) {
            const id = e.target.dataset.id;
            const nombre = e.target.dataset.nombre;
            confirmarEliminacion(id, nombre);
        }
    });

    document.getElementById("contenido").addEventListener("submit", (e) => {
        if (e.target.id === "formNuevo") {
            e.preventDefault();
            procesarAlta(e.target);
        }
    });
});
async function cargarVista(url, boton) {
    const contenedor = document.getElementById("contenido");
    contenedor.innerHTML = `<div class="cargando">Cargando...</div>`;
    try {
        const resp = await fetch(url);
        if (!resp.ok) throw new Error(`Error HTTP: ${resp.status}`);
        const html = await resp.text();
        contenedor.innerHTML = html;
    } catch (error) {
        contenedor.innerHTML = `<div class="aviso aviso-error">${escapar(error.message)}</div>`;
    }
}
async function iniciarVistaMenu() {
    const contenedor = document.getElementById("contenido");
    contenedor.innerHTML = `
        <h2 style="display: flex; justify-content: space-between; align-items: center;">
            <span>Menú</span> <span id="contadorMenu" class="contador">0</span>
        </h2>
        <div class="panel">
            <div class="barra">
                <div class="campo">
                    <label for="txtBuscar">Buscar (mientras escribe)</label>
                    <input type="search" id="txtBuscar" placeholder="Ej.: pollo">
                </div>
                <div class="campo">
                    <label for="selCategoria">Categoría</label>
                    <select id="selCategoria">
                        <option value="0">Todas</option>
                    </select>
                </div>
            </div>
        </div>
        <div id="grillaMenu" class="grilla"></div>
    `;
    try {
        const resp = await fetch("categorias.php");
        if (resp.ok) {
            const cats = await resp.json();
            const select = document.getElementById("selCategoria");
            cats.forEach(c => {
                const opt = document.createElement("option");
                opt.value = c.id;
                opt.textContent = c.nombre;
                select.appendChild(opt);
            });
        }
    } catch (e) {
        console.error("No se pudieron cargar las categorías");
    }

    cargarProductosMenu();
    let timeoutId = null;
    document.getElementById("txtBuscar").addEventListener("input", () => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => {
            cargarProductosMenu();
        }, 300);
    });

    document.getElementById("selCategoria").addEventListener("change", () => {
        cargarProductosMenu();
    });
}

async function cargarProductosMenu() {
    const txtBuscar = document.getElementById("txtBuscar");
    const selCategoria = document.getElementById("selCategoria");
    const grilla = document.getElementById("grillaMenu");
    const contador = document.getElementById("contadorMenu");

    if (!grilla) return;

    const params = new URLSearchParams({
        buscar: txtBuscar ? txtBuscar.value.trim() : "",
        categoria: selCategoria ? selCategoria.value : "0"
    });

    grilla.innerHTML = `<div class="cargando">Cargando productos...</div>`;

    try {
        const resp = await fetch(`productos.php?${params}`);
        if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
        const productos = await resp.json();

        contador.textContent = productos.length;

        if (productos.length === 0) {
            grilla.innerHTML = `<div class="vacio">No se encontraron productos.</div>`;
            return;
        }

        grilla.innerHTML = productos.map(p => {
            let claseEt = "et-salados";
            if (p.categoria === "Platos") claseEt = "et-platos";
            if (p.categoria === "Postres") claseEt = "et-postres";

            return `
                <article class="producto ${!p.disponible ? 'agotado' : ''}" data-id="${p.id}">
                    <img src="../images/${escapar(p.imagen)}" alt="${escapar(p.nombre)}" onerror="this.outerHTML='<div class=\\'sin-imagen\\'>Sin imagen</div>'">
                    <div class="cuerpo">
                        <span class="etiqueta ${claseEt}">${escapar(p.categoria)}</span>
                        ${!p.disponible ? '<span class="etiqueta et-agotado" style="margin-top:2px;">Agotado</span>' : ''}
                        <h4>${escapar(p.nombre)}</h4>
                        <div class="precio">Bs ${p.precio.toFixed(2)}</div>
                        <div class="acciones">
                            <button class="boton mini btn-detalle" data-id="${p.id}">Detalle</button>
                            <button class="boton boton-no mini btn-eliminar" data-id="${p.id}" data-nombre="${escapar(p.nombre)}">Eliminar</button>
                        </div>
                    </div>
                </article>
            `;
        }).join("");

    } catch (error) {
        grilla.innerHTML = `<div class="aviso aviso-error">${escapar(error.message)}</div>`;
    }
}
async function abrirDetalle(id) {
    const modal = document.getElementById("modal");
    const titulo = document.getElementById("modalTitulo");
    const cuerpo = document.getElementById("modalCuerpo");
    const pie = document.getElementById("modalPie");

    modal.classList.add("abierto");
    cuerpo.innerHTML = `<div class="cargando">Cargando...</div>`;

    try {
        const resp = await fetch(`producto.php?id=${id}`);
        if (!resp.ok) throw new Error("Producto no encontrado.");
        const p = await resp.json();

        titulo.textContent = p.nombre;
        cuerpo.innerHTML = `
            <img src="../images/${escapar(p.imagen)}" alt="${escapar(p.nombre)}" onerror="this.style.display='none'">
            <span class="etiqueta" style="margin: 10px 0; display:inline-block;">${escapar(p.categoria)}</span>
            <p><strong>Descripción:</strong> ${escapar(p.descripcion || 'Sin descripción')}</p>
            <p class="precio" style="margin-top: 10px;">Precio: Bs ${p.precio.toFixed(2)}</p>
        `;
        pie.innerHTML = `<button id="modalCerrarBtn" class="boton boton-sec mini">Cerrar</button>`;
        document.getElementById("modalCerrarBtn").addEventListener("click", cerrarModalModal);

    } catch (error) {
        cuerpo.innerHTML = `<div class="aviso aviso-error">${escapar(error.message)}</div>`;
    }
}

function confirmarEliminacion(id, nombre) {
    const modal = document.getElementById("modal");
    const titulo = document.getElementById("modalTitulo");
    const cuerpo = document.getElementById("modalCuerpo");
    const pie = document.getElementById("modalPie");

    modal.classList.add("abierto");
    titulo.textContent = "Confirmar eliminación";
    cuerpo.innerHTML = `<p>¿Está seguro de eliminar <strong>${nombre}</strong>? Esta acción no se puede deshacer.</p>`;
    pie.innerHTML = `
        <button id="btnCancelarDel" class="boton boton-sec mini">Cancelar</button>
        <button id="btnEjecutarDel" class="boton boton-no mini">Eliminar</button>
    `;

    document.getElementById("btnCancelarDel").addEventListener("click", cerrarModalModal);
    document.getElementById("btnEjecutarDel").addEventListener("click", async () => {
        try {
            const formData = new FormData();
            formData.append("id", id);

            const resp = await fetch("eliminar.php", {
                method: "POST",
                body: formData
            });
            const res = await resp.json();

            if (res.exito) {
                cerrarModalModal();
                const tarjeta = document.querySelector(`article.producto[data-id="${id}"]`);
                if (tarjeta) tarjeta.remove();

                // Actualizar contador visual
                const contador = document.getElementById("contadorMenu");
                if (contador) {
                    contador.textContent = Math.max(0, parseInt(contador.textContent) - 1);
                }

                // Mostrar aviso temporal
                mostrarAvisoGlobal("Producto eliminado exitosamente.");
            } else {
                alert("Error: " + res.mensaje);
            }
        } catch (e) {
            alert("Error de red al intentar eliminar.");
        }
    });
}

function cerrarModalModal() {
    document.getElementById("modal").classList.remove("abierto");
}

function mostrarAvisoGlobal(mensaje) {
    const contenedor = document.getElementById("contenido");
    if (!contenedor) return;
    const div = document.createElement("div");
    div.className = "aviso";
    div.style.marginBottom = "14px";
    div.textContent = mensaje;
    contenedor.insertBefore(div, contenedor.firstChild);
    setTimeout(() => div.remove(), 4000);
}
async function iniciarVistaNuevo() {
    await cargarVista("form_producto.html", null);

    // Llenar select de categorías
    try {
        const resp = await fetch("categorias.php");
        if (resp.ok) {
            const cats = await resp.json();
            const select = document.getElementById("categoria_id");
            cats.forEach(c => {
                const opt = document.createElement("option");
                opt.value = c.id;
                opt.textContent = c.nombre;
                select.appendChild(opt);
            });
        }
    } catch (e) {
        console.error("Error al cargar categorías para el formulario");
    }
}

async function procesarAlta(form) {
    const contenedorErrores = document.getElementById("contenedorErroresAlta");
    const resultadoAlta = document.getElementById("resultadoAlta");
    const btnGuardar = document.getElementById("btnGuardar");
    contenedorErrores.innerHTML = "";
    resultadoAlta.innerHTML = "";
    const nombre = form.nombre.value.trim();
    const categoria_id = form.categoria_id.value;
    const precio = parseFloat(form.precio.value);

    let errores = [];
    if (nombre.length < 3) errores.push("El nombre debe tener al menos 3 caracteres.");
    if (!categoria_id) errores.push("Seleccione una categoría.");
    if (isNaN(precio) || precio <= 0) errores.push("El precio debe ser mayor a cero.");

    if (errores.length > 0) {
        let htmlErr = `<div class="aviso aviso-error"><strong>Corrija lo siguiente:</strong><ul class="lista-errores">`;
        errores.forEach(err => htmlErr += `<li>${err}</li>`);
        htmlErr += `</ul></div>`;
        contenedorErrores.innerHTML = htmlErr;
        return;
    }

    btnGuardar.disabled = true;
    btnGuardar.textContent = "Guardando...";

    try {
        const formData = new FormData(form);
        const resp = await fetch("insertar.php", {
            method: "POST",
            body: formData // Nota: No se fija Content-Type manual para que el navegador gestione multipart/form-data
        });
        const res = await resp.json();

        if (resp.status === 201 && res.exito) {
            resultadoAlta.innerHTML = `<div class="aviso">${res.mensaje}</div>`;
            form.reset();
        } else if (resp.status === 422 && res.errores) {
            let htmlErr = `<div class="aviso aviso-error"><strong>Errores del servidor:</strong><ul class="lista-errores">`;
            res.errores.forEach(err => htmlErr += `<li>${err}</li>`);
            htmlErr += `</ul></div>`;
            contenedorErrores.innerHTML = htmlErr;
        } else {
            resultadoAlta.innerHTML = `<div class="aviso aviso-error">${res.mensaje || "Error al guardar."}</div>`;
        }
    } catch (e) {
        resultadoAlta.innerHTML = `<div class="aviso aviso-error">Error de comunicación con el servidor.</div>`;
    } finally {
        btnGuardar.disabled = false;
        btnGuardar.textContent = "Guardar producto";
    }
}
function escapar(str) {
    if (!str) return "";
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}