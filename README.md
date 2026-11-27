# 🏋️ PowerFit Gym — CRUD de gimnasio (PHP + MySQL + Bootstrap 5)

Aplicación web para administrar **socios** (entidad fuerte) y sus **evaluaciones físicas** (entidad débil),
con planes y entrenadores como catálogos.

## Tecnologías
HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript, PHP 8 (PDO), MySQL/MariaDB, Apache.

## Instalación (XAMPP)
1. Copia la carpeta del proyecto a `C:\xampp\htdocs\gimnasio` (Windows) o `/Applications/XAMPP/htdocs/gimnasio` (Mac).
2. Inicia **Apache** y **MySQL** en el panel de XAMPP.
3. Abre `http://localhost/phpmyadmin`, pestaña **Importar**, y carga `database/gimnasio_completo.sql`
   (o ejecuta `01_schema.sql` y luego `02_datos.sql`).
4. Revisa `config/config.php` (por defecto: host `localhost`, usuario `root`, sin contraseña).
   Si no existe, copia `config/config.example.php` como `config/config.php`.
5. Entra a **http://localhost/gimnasio/** (redirige a `public/`).

> Requiere internet para cargar Bootstrap y los íconos desde CDN.

## Estructura
```
gimnasio/
├── config/        credenciales BD (fuera de public/, bloqueado con .htaccess)
├── app/           bootstrap, helpers (CSRF, XSS, paginación), validadores, idiomas (es/en), vistas
├── database/      01_schema.sql, 02_datos.sql, gimnasio_completo.sql
├── public/        páginas accesibles (socios, evaluaciones, reporte JOIN) + assets
└── docs/          prompt maestro, diagrama E-R, capturas
```

## Seguridad
- **SQL Injection:** PDO con consultas preparadas (`EMULATE_PREPARES = false`).
- **XSS:** toda salida pasa por `e()` (`htmlspecialchars`).
- **CSRF:** token de sesión en todos los formularios POST, verificado con `hash_equals`.
- **Credenciales:** en `config/`, fuera de `public/`; `config.php` está en `.gitignore`.
- **Validación:** cliente (HTML5 + Bootstrap) y servidor (`app/validators.php`).

## Funcionalidades
CRUD de socios y evaluaciones · búsqueda · 6 filtros · paginación · confirmación de borrado (modal) ·
mensajes de éxito/error/advertencia · reporte con JOIN · tema claro/oscuro · español/inglés (archivos `app/lang/`).

## Modelo de datos
`planes (1)──<(N) socios (N)>──(1) entrenadores` y `socios (1)──<(N) evaluaciones_fisicas` con PK compuesta
`(id_socio, num_evaluacion)` (relación identificadora, `ON DELETE CASCADE`).
Datos: 120 socios, 77 evaluaciones, 5 planes, 8 entrenadores.

## Cómo agregar un idioma / texto
Edita `app/lang/es.php` y `app/lang/en.php`: no se toca el código de las páginas.
