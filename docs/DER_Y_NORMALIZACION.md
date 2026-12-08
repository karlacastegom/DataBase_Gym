# Diagrama Entidad-Relación y normalización

```mermaid
erDiagram
    PLANES ||--o{ SOCIOS : "contrata"
    ENTRENADORES |o--o{ SOCIOS : "atiende"
    SOCIOS ||--o{ EVALUACIONES_FISICAS : "tiene (identificadora)"

    PLANES { int id_plan PK
             varchar nombre
             decimal precio_mensual
             tinyint duracion_meses
             varchar descripcion }
    ENTRENADORES { int id_entrenador PK
                   varchar nombre
                   varchar apellidos
                   varchar especialidad
                   varchar telefono }
    SOCIOS { int id_socio PK
             varchar nombre
             varchar apellido_paterno
             varchar apellido_materno
             date fecha_nacimiento
             enum genero
             varchar telefono
             varchar email UK
             varchar direccion
             date fecha_inscripcion
             enum estatus
             int id_plan FK
             int id_entrenador FK }
    EVALUACIONES_FISICAS { int id_socio PK,FK
                           int num_evaluacion PK
                           date fecha
                           decimal peso_kg
                           smallint estatura_cm
                           decimal porcentaje_grasa
                           varchar presion_arterial
                           enum objetivo
                           varchar observaciones }
    USUARIOS { int id_usuario PK
               varchar nombre
               varchar usuario UK
               varchar password_hash
               enum rol
               tinyint activo
               timestamp creado_en }
```

`USUARIOS` es una tabla independiente (autenticación): no se relaciona con las demás.

## Registros
| Tabla | Registros | Requisito |
|---|---|---|
| socios (entidad principal) | 120 | ≥ 100 |
| evaluaciones_fisicas | 76 | ≥ 50 |
| entrenadores (tercera entidad) | 30 | ≥ 25 |
| planes | 5 | catálogo |
| usuarios | 2 (se crean con `tools/crear_usuario.php`) | ≥ 1 |

## Tercera forma normal (3FN)
- **1FN:** todos los atributos son atómicos (nombre y apellidos separados; sin listas ni grupos repetidos). Cada tabla tiene llave primaria.
- **2FN:** en las tablas con llave simple no hay dependencias parciales. En `evaluaciones_fisicas` (llave compuesta `id_socio, num_evaluacion`) todos los atributos dependen de la llave completa.
- **3FN:** ningún atributo no clave depende de otro no clave. Los datos del plan (nombre, precio) están en `planes` y los del entrenador en `entrenadores`; `socios` solo guarda sus llaves foráneas. El IMC y la edad **no se almacenan**: se calculan en las consultas, para no crear dependencias transitivas ni datos derivados desactualizados.

## Integridad referencial
| Relación | Regla | Motivo |
|---|---|---|
| socios → planes | `ON DELETE RESTRICT` | No se puede borrar un plan con socios |
| socios → entrenadores | `ON DELETE SET NULL` | Si se elimina un entrenador, el socio queda sin asignar |
| evaluaciones → socios | `ON DELETE CASCADE` | Entidad débil: sin socio no existe la evaluación |
