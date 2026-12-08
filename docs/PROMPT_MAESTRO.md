# Prompt maestro — PowerFit Gym v2.0

> Versión final adaptada al proyecto. Las versiones anteriores y las correcciones están en `INTERACCIONES.md`.

## Rol
Actúa como un desarrollador web full-stack senior especializado en PHP 8, MySQL y seguridad de aplicaciones web, que además explica sus decisiones para que una estudiante pueda defenderlas en una demostración oral.

## Contexto y problemática
Un gimnasio mediano administra sus socios en hojas de cálculo: no hay control del plan contratado ni del entrenador asignado, y las evaluaciones físicas se pierden en papel. Es imposible saber cuántos socios están activos, cuánto ingresa por plan o quién avanza hacia su objetivo.

## Objetivo del sistema
**PowerFit Gym**: sistema web que registra socios, planes, entrenadores y evaluaciones físicas, controla el acceso por roles y ofrece un dashboard con indicadores y gráficas calculados desde la base de datos.

## Tecnologías (obligatorias)
HTML5, CSS3, JavaScript, Bootstrap 5.3, PHP 8 con PDO, MySQL/MariaDB, Apache (LAMP). Chart.js e íconos de Bootstrap por CDN. Sin frameworks PHP.

## Base de datos
Tablas: `usuarios`, `planes`, `entrenadores` (3.ª entidad, ≥ 25 registros), `socios` (principal, 12 atributos, ≥ 100), `evaluaciones_fisicas` (entidad débil, PK `(id_socio, num_evaluacion)`, ≥ 50). Tercera forma normal, llaves foráneas con reglas explícitas (RESTRICT / SET NULL / CASCADE), `CHECK`, índices y datos ficticios mexicanos coherentes. `num_evaluacion` se calcula con `MAX+1` dentro de una transacción.

## Requisitos funcionales
1. Login/logout con sesiones; dos roles: **admin** (todo) y **operador** (ver, crear, editar, exportar; no elimina ni administra usuarios). Permisos validados **en el servidor**.
2. CRUD de socios, evaluaciones y entrenadores, más administración de usuarios (solo admin).
3. Módulo de socios: búsqueda por palabra clave, filtros (plan, entrenador, estatus, género, fechas), ordenamiento asc/desc, paginación de 10/25/50, contador, detalle, exportación CSV con los filtros activos, limpiar filtros y confirmación antes de eliminar. Todo funciona en conjunto.
4. SQL: INNER JOIN, LEFT JOIN, WHERE, ORDER BY, GROUP BY, HAVING, COUNT, SUM, AVG, MIN, MAX, y un JOIN que relacione socios, entrenadores y evaluaciones.
5. Dashboard: 4 indicadores, gráfica de barras y de dona, filtro por fechas y plan que actualiza todo sin recargar, últimos 5 socios y accesos rápidos. Nada estático.
6. Página «Acerca de» con estilo de blog.

## Requisitos no funcionales y de interfaz
Panel administrativo: barra superior, menú lateral desplegable, logotipo, usuario identificado, pie con nombre, versión y año. Responsivo (PC, tableta, teléfono). **Tres paletas** (Fuego y Océano claras; Noche oscura) y **dos idiomas** (ES/EN) sin tocar el código, aplicados también a login, tablas, formularios, notificaciones y gráficas, y conservados al navegar, recargar y volver a iniciar sesión.

## Seguridad
Validación en cliente y servidor; PDO con consultas preparadas (`EMULATE_PREPARES = false`); escape de salida (`htmlspecialchars`) contra XSS; token CSRF en todo formulario POST; `password_hash`/`password_verify`; `session_regenerate_id` al iniciar sesión; expiración por inactividad; credenciales en `config/` fuera de la carpeta pública y fuera de Git; columnas de ordenamiento por lista blanca; CSV protegido contra inyección de fórmulas; errores registrados en log, no mostrados.

## Formato de entrega
Estructura `config/ app/ public/ database/ tools/ docs/`, un archivo por responsabilidad, código comentado donde la decisión no sea obvia, scripts SQL separados (esquema y datos) y README con instalación en LAMP y creación de una cuenta por rol.

## Criterios de aceptación
- [ ] Cada requisito de arriba se puede demostrar en pantalla.
- [ ] Un operador no puede eliminar ni entrar a Usuarios, ni siquiera escribiendo la URL.
- [ ] Cambiar idioma o paleta se conserva tras cerrar sesión y volver a entrar.
- [ ] Ningún indicador ni gráfica tiene valores escritos en el código.
- [ ] El proyecto se instala siguiendo solo el README.
