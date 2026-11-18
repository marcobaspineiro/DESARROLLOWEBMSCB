# Respuestas a las Preguntas de Análisis - Laboratorio 4 (SIS-256)
Estudiante: Marco Castillo baspiniero | CU: 35-5913

### 1. ¿Qué diferencia hay entre textContent e innerHTML? ¿Por qué en el Ejercicio 2 los datos del servidor pasan por escapar() y qué ataque se evita?
- **`textContent`** inserta y lee texto plano de forma literal, interpretando cualquier carácter especial como texto puro. **`innerHTML`** analiza e interpreta etiquetas HTML contenidas en la cadena.
- En el Ejercicio 2 se utiliza `escapar()` para neutralizar caracteres especiales (`<`, `>`, `&`, `"`, `'`) antes de inyectarlos con `innerHTML`. Con esto se previene el ataque de **XSS (Cross-Site Scripting)**, evitando que un atacante inyecte scripts maliciosos (por ejemplo, `<script>...</script>`) a través de los campos de la base de datos.

### 2. Explique la delegación de eventos. ¿Qué ocurriría con los botones Agregar si el listener se registrara en cada botón y luego el usuario filtrara el catálogo?
- La **delegación de eventos** consiste en registrar un único `addEventListener` en un elemento contenedor estático (como `#catalogo` o `#contenido`) y aprovechar la propagación de eventos (*bubbling*) evaluando `e.target.matches(...)` para identificar qué elemento hijo fue pulsado.
- Si los listeners se registraran directamente sobre cada botón individualmente, al filtrar el catálogo las tarjetas anteriores se eliminarían del DOM y se crearían nuevas con `createElement` o `innerHTML`. Los botones nuevos **perderían los eventos registrados**, dejando de responder a los clics del usuario. La delegación resuelve esto al delegar la escucha al contenedor que permanece fijo.

### 3. `fetch()` no rechaza la promesa con un 404 o un 500. ¿Cómo lo detecta su código? ¿En qué casos sí se ejecuta el catch?
- `fetch()` solo rechaza la promesa (activa el bloque `catch`) ante **errores de red** (como pérdida de conexión o caídas de DNS). Un código de estado HTTP 404 o 500 se considera una respuesta HTTP exitosa a nivel de transporte.
- Para detectarlo, evaluamos explícitamente la propiedad `response.ok` (que es `true` si el código HTTP está en el rango 200-299) o revisamos `response.status`, lanzando un error manual con `throw new Error(...)` en caso contrario para que sea capturado en el `catch`.

### 4. Escriba la función cargarVista(url) con XMLHttpRequest, como en la clase del 21 de octubre, y compárela con la versión de fetch + async/await.
```javascript
function cargarVistaXHR(url) {
    const contenedor = document.getElementById("contenido");
    contenedor.innerHTML = '<div class="cargando">Cargando...</div>';
    const xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                contenedor.innerHTML = xhr.responseText;
            } else {
                contenedor.innerHTML = `<div class="aviso aviso-error">Error HTTP ${xhr.status}</div>`;
            }
        }
    };
    xhr.send();
}