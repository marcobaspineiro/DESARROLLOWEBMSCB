# Respuestas del Laboratorio 2

**Integrantes:**
- Marco Sebastian Castillo Baspiniero
- Jarel Carvajal Alcaraz

## 1. ¿Por qué el carrito se guarda en la sesión y no en una cookie?

El carrito se guarda en la sesión por dos razones principales:

1. **Seguridad:** una cookie se almacena en el navegador del cliente y puede ser modificada por el usuario. En cambio, la sesión mantiene la información principalmente en el servidor.
2. **Capacidad y tipo de datos:** el carrito es un objeto `Carrito` con un arreglo de productos. En la sesión se puede guardar el objeto serializado con `serialize()` y recuperarlo con `unserialize()`. Las cookies son más adecuadas para datos pequeños y simples, como el nombre del cliente o la preferencia de tema.

Además, el laboratorio busca demostrar que el carrito vive durante la visita mediante `$_SESSION`, mientras que las cookies pueden permanecer en el navegador por varios días.

## 2. ¿Qué ocurre si se llama a `setcookie()` después de haber impreso HTML y por qué?

PHP normalmente muestra el aviso **"headers already sent"**. Esto ocurre porque las cookies se envían mediante las cabeceras HTTP y las cabeceras deben enviarse antes del contenido HTML. Si ya se imprimió HTML, espacios o saltos de línea, PHP puede haber enviado la respuesta y ya no puede modificar las cabeceras.

## 3. Después de crear una cookie con `setcookie()`, ¿por qué `$_COOKIE` todavía no la contiene en esa misma petición?

Porque `setcookie()` no agrega la cookie directamente al arreglo `$_COOKIE`. Lo que hace es enviar una cabecera HTTP al navegador para que el navegador guarde la cookie. La cookie será enviada nuevamente por el navegador en una **siguiente petición**. Por eso se utiliza el patrón:

`setcookie() -> header("Location: ...") -> exit()`

Después de la redirección, la nueva petición ya puede leer la cookie desde `$_COOKIE`.

## 4. ¿Qué error aparece si se hace `unserialize()` del carrito sin haber incluido antes la clase `Carrito`?

Si PHP intenta reconstruir un objeto serializado sin conocer la definición de la clase `Carrito`, el objeto no puede restaurarse correctamente y puede aparecer como un objeto de tipo `__PHP_Incomplete_Class`. Por esta razón, se debe ejecutar:

```php
require_once "Carrito.php";
```

antes de llamar a:

```php
unserialize($_SESSION["carrito"]);
```

Así PHP conoce la estructura y los métodos de la clase antes de reconstruir el objeto.

## 5. Las propiedades de `Producto` son privadas: ¿qué sucede si desde `index.php` se intenta escribir `$p->precio = 0`?

Como la propiedad `$precio` es `private`, no se puede acceder a ella directamente desde fuera de la clase. PHP genera un error de acceso a una propiedad privada.

Esto demuestra el **encapsulamiento**: los datos internos del objeto están protegidos y solo se pueden leer mediante los getters definidos, como:

```php
$p->getPrecio();
```

El encapsulamiento evita que otras partes del programa modifiquen directamente los datos internos del objeto.
