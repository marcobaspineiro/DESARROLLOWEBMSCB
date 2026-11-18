const productos = [
    { id: 1, nombre: "Empanadas de queso", categoria: "Salados", precio: 6.00, imagen: "../images/empanadas.jpg" },
    { id: 2, nombre: "Papas fritas", categoria: "Salados", precio: 8.00, imagen: "../images/papas.jpg" },
    { id: 3, nombre: "Hamburguesa clásica", categoria: "Salados", precio: 18.00, imagen: "../images/hamburguesa.jpg" },
    { id: 4, nombre: "Sopa de pollo", categoria: "Platos", precio: 12.00, imagen: "../images/sopa.jpg" },
    { id: 5, nombre: "Pollo al horno", categoria: "Platos", precio: 22.00, imagen: "../images/pollo.jpg" },
    { id: 6, nombre: "Spaghetti carbonara", categoria: "Platos", precio: 20.00, imagen: "../images/espagueti.jpg" },
    { id: 7, nombre: "Flan casero", categoria: "Postres", precio: 7.00, imagen: "../images/flan.jpg" },
    { id: 8, nombre: "Tiramisú", categoria: "Postres", precio: 12.00, imagen: "../images/tiramisu.jpg" },
    { id: 9, nombre: "Helado de vainilla", categoria: "Postres", precio: 8.00, imagen: "../images/vainilla.jpg" }
];

let pedido = [];

document.addEventListener("DOMContentLoaded", () => {
    const pedidoGuardado = localStorage.getItem("pedidoCafeteria");
    if (pedidoGuardado) {
        try {
            pedido = JSON.parse(pedidoGuardado);
        } catch (e) {
            pedido = [];
        }
    }

    mostrarProductos(productos);
    actualizarTablaPedido();

    document.getElementById("inputBuscar").addEventListener("input", filtrar);
    document.getElementById("selectCategoria").addEventListener("change", filtrar);

    document.getElementById("catalogo").addEventListener("click", (e) => {
        if (e.target.matches(".btn-agregar")) {
            const id = parseInt(e.target.dataset.id);
            agregarAlPedido(id);
        }
    });

    
    document.getElementById("cuerpoTablaPedido").addEventListener("click", (e) => {
        if (e.target.matches(".btn-restar")) {
            const id = parseInt(e.target.dataset.id);
            restarDelPedido(id);
        }
    });

    
    document.getElementById("btnVaciar").addEventListener("click", () => {
        pedido = [];
        guardarYActualizar();
    });


    const selectEntrega = document.getElementById("entrega");
    selectEntrega.addEventListener("change", () => {
        const campoAula = document.getElementById("campoAula");
        campoAula.classList.toggle("oculto", selectEntrega.value !== "Llevar al aula");
    });

    document.getElementById("formEntrega").addEventListener("submit", (e) => {
        e.preventDefault();
        validarYConfirmarPedido();
    });
});

function mostrarProductos(lista) {
    const catalogo = document.getElementById("catalogo");
    catalogo.innerHTML = "";

    const info = document.getElementById("resultadoInfo");
    info.textContent = `Mostrando ${lista.length} de ${productos.length} productos`;

    if (lista.length === 0) {
        catalogo.innerHTML = `<div class="vacio">No se encontraron productos coincidentes.</div>`;
        return;
    }

    lista.forEach(p => {
        const article = document.createElement("article");
        article.className = "producto";

        const img = document.createElement("img");
        img.src = p.imagen;
        img.alt = p.nombre;
        img.onerror = () => { img.outerHTML = `<div class="sin-imagen">Sin imagen</div>`; };

        const cuerpo = document.createElement("div");
        cuerpo.className = "cuerpo";

        const spanEtiqueta = document.createElement("span");
        spanEtiqueta.className = `etiqueta ${p.categoria === 'Salados' ? 'et-salados' : p.categoria === 'Platos' ? 'et-platos' : 'et-postres'}`;
        spanEtiqueta.textContent = p.categoria;

        const h4 = document.createElement("h4");
        h4.textContent = p.nombre;

        const divPrecio = document.createElement("div");
        divPrecio.className = "precio";
        divPrecio.textContent = `Bs ${p.precio.toFixed(2)}`;

        const divAcciones = document.createElement("div");
        divAcciones.className = "acciones";

        const btnAgregar = document.createElement("button");
        btnAgregar.className = "boton mini btn-agregar";
        btnAgregar.dataset.id = p.id;
        btnAgregar.textContent = "Agregar";

        divAcciones.appendChild(btnAgregar);
        cuerpo.append(spanEtiqueta, h4, divPrecio, divAcciones);
        article.append(img, cuerpo);
        catalogo.appendChild(article);
    });
}
function filtrar() {
    const texto = document.getElementById("inputBuscar").value.trim().toLowerCase();
    const catSeleccionada = document.getElementById("selectCategoria").value;

    const filtrados = productos.filter(p => {
        const coincideNombre = p.nombre.toLowerCase().includes(texto);
        const coincideCat = (catSeleccionada === "Todas" || p.categoria === catSeleccionada);
        return coincideNombre && coincideCat;
    });

    mostrarProductos(filtrados);
}
function agregarAlPedido(id) {
    const productoEncontrado = productos.find(p => p.id === id);
    if (!productoEncontrado) return;

    const enPedido = pedido.find(item => item.id === id);
    if (enPedido) {
        enPedido.cantidad++;
    } else {
        pedido.push({
            id: productoEncontrado.id,
            nombre: productoEncontrado.nombre,
            precio: productoEncontrado.precio,
            cantidad: 1
        });
    }
    guardarYActualizar();
}

function restarDelPedido(id) {
    const index = pedido.findIndex(item => item.id === id);
    if (index !== -1) {
        pedido[index].cantidad--;
        if (pedido[index].cantidad <= 0) {
            pedido.splice(index, 1);
        }
    }
    guardarYActualizar();
}

function guardarYActualizar() {
    // Persistencia en localStorage
    localStorage.setItem("pedidoCafeteria", JSON.stringify(pedido));
    actualizarTablaPedido();
}

function actualizarTablaPedido() {
    const tbody = document.getElementById("cuerpoTablaPedido");
    const totalElem = document.getElementById("totalPedido");
    const contadorCabecera = document.getElementById("contadorCabecera");

    // Contador total de unidades con reduce()
    const totalCantidad = pedido.reduce((acum, item) => acum + item.cantidad, 0);
    contadorCabecera.textContent = totalCantidad;

    if (pedido.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="vacio">Aún no agregó productos.</td></tr>`;
        totalElem.textContent = "Bs 0.00";
        return;
    }
    tbody.innerHTML = pedido.map(item => {
        const subtotal = item.precio * item.cantidad;
        return `
            <tr>
                <td>${item.nombre}</td>
                <td class="num">${item.cantidad}</td>
                <td class="num">Bs ${subtotal.toFixed(2)}</td>
                <td style="text-align: center;">
                    <button class="boton boton-no mini btn-restar" data-id="${item.id}">-</button>
                </td>
            </tr>
        `;
    }).join("");

    const totalGeneral = pedido.reduce((acum, item) => acum + (item.precio * item.cantidad), 0);
    totalElem.textContent = `Bs ${totalGeneral.toFixed(2)}`;
}
function validarYConfirmarPedido() {
    const contenedorErrores = document.getElementById("contenedorErrores");
    contenedorErrores.innerHTML = "";
    const msgConfirmacion = document.getElementById("mensajeConfirmacion");
    msgConfirmacion.innerHTML = "";

    if (pedido.length === 0) {
        contenedorErrores.innerHTML = `<div class="aviso aviso-error">El pedido está vacío. Agregue productos antes de confirmar.</div>`;
        return;
    }

    const inputNombre = document.getElementById("nombre");
    const inputCelular = document.getElementById("celular");
    const selectEntrega = document.getElementById("entrega");
    const inputAula = document.getElementById("aula");

    const regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúÑñ ]{3,50}$/;
    const regexCelular = /^[67]\d{7}$/;
    const regexAula = /^[A-Z]-\d{1,3}$/;

    let errores = [];
    const esNombreValido = regexNombre.test(inputNombre.value.trim());
    inputNombre.classList.toggle("invalido", !esNombreValido);
    inputNombre.classList.toggle("valido", esNombreValido);
    document.getElementById("errorNombre").textContent = esNombreValido ? "" : "Solo letras y espacios (3 a 50).";
    if (!esNombreValido) errores.push("Revise el nombre.");

    const esCelularValido = regexCelular.test(inputCelular.value.trim());
    inputCelular.classList.toggle("invalido", !esCelularValido);
    inputCelular.classList.toggle("valido", esCelularValido);
    document.getElementById("errorCelular").textContent = esCelularValido ? "" : "8 dígitos, empieza con 6 o 7.";
    if (!esCelularValido) errores.push("Revise el celular.");

    let esAulaValida = true;
    if (selectEntrega.value === "Llevar al aula") {
        esAulaValida = regexAula.test(inputAula.value.trim());
        inputAula.classList.toggle("invalido", !esAulaValida);
        inputAula.classList.toggle("valido", esAulaValida);
        document.getElementById("errorAula").textContent = esAulaValida ? "" : "Formato letra-número, ej. A-12.";
        if (!esAulaValida) errores.push("Revise el aula.");
    }

    if (errores.length > 0) {
        let htmlErrores = `<div class="aviso aviso-error"><strong>No se puede confirmar:</strong><ul class="lista-errores">`;
        errores.forEach(err => htmlErrores += `<li>${err}</li>`);
        htmlErrores += `</ul></div>`;
        contenedorErrores.innerHTML = htmlErrores;
        return;
    }

    const formDataObj = Object.fromEntries(new FormData(document.getElementById("formEntrega")));
    const numPedido = Math.floor(10000 + Math.random() * 90000);
    const totalFinal = pedido.reduce((acum, item) => acum + (item.precio * item.cantidad), 0);

    console.log("Pedido confirmado:", JSON.stringify({
        nroPedido: numPedido,
        cliente: formDataObj,
        productos: pedido,
        total: totalFinal
    }));
    const avisoExito = document.createElement("div");
    avisoExito.className = "aviso";
    let textoDestino = formDataObj.entrega === "Llevar al aula" ? ` Entrega en aula ${formDataObj.aula}.` : " Recoge en caja.";
    avisoExito.textContent = `Pedido N.º ${numPedido} confirmado para ${formDataObj.nombre} (${formDataObj.celular}). Total Bs ${totalFinal.toFixed(2)}.${textoDestino}`;
    
    msgConfirmacion.appendChild(avisoExito);

    pedido = [];
    guardarYActualizar();
    document.getElementById("formEntrega").reset();
    document.getElementById("campoAula").classList.add("oculto");
    inputNombre.classList.remove("valido");
    inputCelular.classList.remove("valido");
}