# 🏋️ PowerFit Gym v2.0 — Sistema de información para gimnasios

Sistema web (PHP + MySQL + Bootstrap 5) para administrar **socios**, **evaluaciones físicas** y **entrenadores**, con
autenticación por roles, dashboard con gráficas, tres paletas de color y dos idiomas.

**Identificador:** `CRUD2-2026B-karlacastegom` · **Versión:** 2.0

## Tecnologías
HTML5 · CSS3 · JavaScript · Bootstrap 5.3 · Bootstrap Icons · Chart.js · PHP 8 (PDO) · MySQL/MariaDB · Apache.

## Instalación (LAMP / Ubuntu)
```bash
# 1. Dependencias
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql php-mbstring

# 2. Proyecto
sudo cp -r gimnasio /var/www/html/ && sudo chown -R $USER:www-data /var/www/html/gimnasio

# 3. Permitir los .htaccess que protegen config/, app/, database/ y tools/
sudo sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
sudo systemctl restart apache2

# 4. Base de datos (esquema + datos ficticios)
sudo mysql < /var/www/html/gimnasio/database/gimnasio_completo.sql

# 5. Usuario de BD con mínimos privilegios (usa una contraseña que cumpla la política de MySQL)
sudo mysql -e "CREATE USER 'gym_user'@'localhost' IDENTIFIED BY 'Gym#Fuerte2026!'; GRANT ALL PRIVILEGES ON gimnasio.* TO 'gym_user'@'localhost'; FLUSH PRIVILEGES;"

# 6. Credenciales de la app
cp config/config.example.php config/config.php     # y edita db_user / db_pass
```

## Cuentas de prueba (una por rol)
Las contraseñas **no** están en el repositorio: se crean con `password_hash` desde la terminal.
```bash
cd /var/www/html/gimnasio
php tools/crear_usuario.php admin    'Admin#2026x'    admin    "Administrador Demo"
php tools/crear_usuario.php operador 'Operador#2026x' operador "Operador Demo"
```
Entra en **http://localhost/gimnasio/** y cambia estas contraseñas fuera de entornos de práctica.

| Rol | Puede | No puede |
|---|---|---|
| **admin** | Todo: ver, crear, editar, eliminar, exportar CSV y administrar usuarios | — |
| **operador** | Ver, crear, editar y exportar CSV | Eliminar registros y entrar a Usuarios |

Los permisos se definen en `app/auth.php` (`PERMISOS`) y se validan en el servidor (`require_perm()`).

## Estructura
```
config/    credenciales (fuera de public/, bloqueado con .htaccess; config.php no se sube a Git)
app/       bootstrap, auth y permisos, helpers, validadores, consultas, idiomas (es/en) y vistas
public/    páginas, dashboard, assets (CSS/JS/imágenes)
database/  01_schema.sql, 02_datos.sql, gimnasio_completo.sql
tools/     crear_usuario.php (solo CLI)
docs/      prompt maestro, interacciones con IA, diagrama E-R y normalización, capturas
```

## Funcionalidades
- **Autenticación:** login/logout, sesiones seguras, expiración por inactividad, bloqueo temporal tras 5 intentos fallidos.
- **Dashboard:** 4 indicadores, gráfica de barras y de dona, filtro por fechas/plan (sin recargar), últimos 5 socios, accesos rápidos.
- **Socios:** búsqueda, 6 filtros, ordenamiento ↑↓, paginación 10/25/50, contador, detalle, exportación CSV, limpiar filtros, confirmación de borrado.
- **Evaluaciones, entrenadores y usuarios:** CRUD completo con validación y notificaciones.
- **Reporte SQL:** JOIN de 4 tablas, `GROUP BY`, `HAVING`, `COUNT/SUM/AVG/MIN/MAX`.
- **Apariencia:** 3 paletas (Fuego, Océano, Noche) y 2 idiomas; se conservan al navegar, recargar y volver a iniciar sesión.
- **Acerca de:** página tipo blog (edita `app/lang/about_es.php` y `about_en.php`, y agrega tu foto como `public/assets/img/foto.jpg`).

## Seguridad
PDO con consultas preparadas · `htmlspecialchars` en toda salida (XSS) · token CSRF en todos los POST (incluido el login) ·
`password_hash` / `password_verify` · `session_regenerate_id` · permisos en servidor · ordenamiento por lista blanca ·
CSV con protección de fórmulas · errores en log (no en pantalla) · credenciales fuera de `public/` y de Git.

## Base de datos
5 tablas en 3FN: `usuarios`, `planes`, `entrenadores` (30), `socios` (120) y `evaluaciones_fisicas` (76, entidad débil con PK compuesta).
Ver `docs/DER_Y_NORMALIZACION.md`.
