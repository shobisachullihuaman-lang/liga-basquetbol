# Documentación técnica: Gestión de Liga de Básquetbol

## 1. Arquitectura
Aplicación web en PHP 8 con patrón MVC implementado sin framework, sobre MySQL o MariaDB mediante PDO. Todas las peticiones entran por `public/index.php` (front controller), que carga las clases automáticamente, inicia la sesión, valida la autenticación y el token CSRF, y despacha la ruta indicada en el parámetro `r`. Los controladores validan la entrada, los modelos acceden a los datos y las vistas generan el HTML dentro de una plantilla común. Solo la carpeta `public` debe quedar expuesta por el servidor.

La base de datos tiene cuatro tablas: `usuarios`, `equipos`, `jugadores` (pertenece a un equipo) y `partidos` (referencia a un equipo local y a uno visitante).

## 2. Clases implementadas
**Núcleo:** `Database` (conexión única), `Model` (CRUD genérico) y `Controller` (vistas, redirecciones y lectura de datos).

**Modelos:** `Usuario`, `Equipo`, `Jugador` y `Partido`.

**Controladores:** `AuthController`, `EquipoController`, `JugadorController`, `PartidoController` y `EstadisticaController`.

## 3. Funcionalidades
- Registro, inicio y cierre de sesión.
- Creación, edición y eliminación de equipos.
- Gestión de jugadores por equipo, con dorsal único entre 0 y 99.
- Registro de partidos programados o jugados.
- Tabla de posiciones con partidos jugados, ganados, perdidos, puntos a favor, en contra, diferencia y promedio anotado.

Todos los usuarios registrados comparten los mismos permisos.

**Flujo de uso:** el usuario crea su cuenta e inicia sesión; luego registra los equipos y agrega sus jugadores. Con al menos dos equipos puede programar un partido dejando vacío el marcador. Cuando se juega, edita el registro, ingresa ambos puntajes y la tabla de posiciones se actualiza automáticamente en la siguiente consulta.

**Puesta en marcha:** se importa `database/schema.sql`, se ajustan las credenciales en `config/config.php` y se ejecuta `php -S localhost:8000 -t public`.

## 4. Fragmentos relevantes
Las contraseñas nunca se guardan en texto plano:

```php
password_hash($clave, PASSWORD_DEFAULT);
password_verify($this->campo('password'), $u['password']);
```

Tras autenticar se llama a `session_regenerate_id(true)` para evitar la fijación de sesión.

La protección CSRF compara el token del formulario con el de la sesión en tiempo constante:

```php
if ($esPost && !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('Token inválido');
}
```

La tabla de posiciones recorre cada partido jugado desde ambos lados (local y visitante), acumula los puntos y ordena por victorias y luego por diferencia:

```php
usort($tabla, fn($a, $b) =>
    [$b['pg'], $b['pf'] - $b['pc']] <=> [$a['pg'], $a['pf'] - $a['pc']]);
```

## 5. Problemas y soluciones
- **Eliminar un equipo con partidos** rompería el historial. Se comprueba con `Equipo::tienePartidos` y se muestra un mensaje, además de la clave foránea.
- **Dorsales y nombres duplicados:** la base aplica restricciones `UNIQUE` y el controlador captura `PDOException`.
- **Marcadores incompletos o empatados:** se exige ingresar ambos puntajes o ninguno, y que sean distintos.
- **Edición de jugadores de otro equipo:** el formulario solo carga un jugador si pertenece al equipo mostrado.

## 6. Decisiones técnicas
- **PHP sin Laravel:** el framework era sugerido; una estructura MVC propia reduce dependencias y deja visible cada parte del flujo.
- **Consultas preparadas:** previenen la inyección SQL.
- **Escape con `e()`:** toda salida de datos evita ataques XSS.
- **Estadísticas calculadas al consultar:** no se almacenan totales, así no quedan desactualizados al editar o borrar partidos.
- **Acciones destructivas solo por POST:** un enlace no puede borrar información.
