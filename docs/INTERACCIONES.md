# Interacciones relevantes con la IA (mínimo 10)

> Plantilla **pre-llenada con lo que realmente ocurrió** durante el desarrollo. Pega en cada fila tu prompt exacto y agrega la captura correspondiente al PDF. Ajusta lo que no coincida con tu experiencia.

| # | Prompt (resumen) | Resultado | Problema identificado | Decisión / corrección | Aprendizaje |
|---|---|---|---|---|---|
| 1 | «Quiero que el modelo sea de un gimnasio y voy a usar MySQL» | Modelo con `socios`, `evaluaciones_fisicas`, `planes`, `entrenadores` y script SQL | La entidad débil necesita PK compuesta y MySQL no permite `AUTO_INCREMENT` en `num_evaluacion` | Calcular `MAX+1` por socio dentro de una transacción | Diferencia entre entidad fuerte y débil y cómo se implementa |
| 2 | «¿Así está bien?» (script SQL completo) | Se validó el script y se sugirió separar esquema y datos | El orden de inserción importa por las llaves foráneas | `01_schema.sql` + `02_datos.sql`; `DROP DATABASE IF EXISTS` para repetir la importación | Integridad referencial: planes → entrenadores → socios → evaluaciones |
| 3 | «No me deja hacer un Codespace» | Alternativa: desarrollo local con LAMP/XAMPP | Cuota gratuita agotada | Trabajar en local y usar GitHub solo como repositorio | El entorno de desarrollo no depende de un servicio en la nube |
| 4 | «Dame todo el código para VS Code» | Proyecto PHP completo (PDO, CSRF, XSS, i18n, tema) | Hay que entenderlo, no solo copiarlo | Leer cada archivo y probar cada requisito | Arquitectura: `config/`, `app/`, `public/` |
| 5 | «Pero yo tengo LAMP» | Instrucciones para Linux | En Linux Apache ignora los `.htaccess` por defecto | `AllowOverride All` + prueba del 403 en `config/config.php` | Las credenciales no deben ser accesibles desde el navegador |
| 6 | Error `ERROR 1819 … password policy` al crear el usuario | Contraseña que cumpla la política | `validate_password` de MySQL exige mayúscula, minúscula, número y símbolo | Crear `gym_user` con contraseña fuerte y permisos solo sobre `gimnasio` | Principio de mínimo privilegio: no usar `root` desde la app |
| 7 | «Error de conexión» / `Access denied for user 'root'` (1698) | Diagnóstico con un comando PDO en la terminal | `config.php` seguía con `root` | Cambiar a `gym_user` y verificar con `CONEXION OK` | Cómo depurar una conexión aislando la causa |
| 8 | Error `.git: Permiso denegado` y luego `403` en `git push` | Corregir propietario de la carpeta y autenticación | Carpeta de `www-data`; token sin permiso de escritura | `chown`, `gh auth login` y push por terminal | Autenticación en GitHub y permisos de archivos |
| 9 | «¿Qué tengo que agregar según el reto 2.0?» | Análisis de brechas contra el reto | Faltaban login, roles, tercera entidad, dashboard, CSV, About, 3 paletas | Plan por etapas y migración de la BD | Leer requisitos antes de programar |
| 10 | «Dame lo que tengo que agregar y los pasos» (v2.0) | Autenticación con matriz de permisos, dashboard con JSON + Chart.js, paletas CSS, CRUD de entrenadores y usuarios | Permisos solo en la interfaz serían inseguros | `can()` para ocultar botones y `require_perm()` para validar en el servidor | Seguridad en capas: la interfaz no es una barrera |

## Para el PDF (por cada interacción)
1. Nombre de la funcionalidad · 2. Prompt usado · 3. Captura de pantalla · 4. Descripción breve del resultado.
