<?php
return [
'app_name' => 'PowerFit Gym',
'nav_home' => 'Inicio', 'nav_members' => 'Socios', 'nav_evals' => 'Evaluaciones', 'nav_report' => 'Reporte JOIN',
'lang_label' => 'Idioma', 'theme_toggle' => 'Cambiar tema claro/oscuro',
'footer' => 'Proyecto académico · CRUD con PHP, MySQL y Bootstrap 5',

'home_title' => 'Panel principal', 'home_sub' => 'Resumen general del gimnasio',
'stat_members' => 'Socios registrados', 'stat_active' => 'Socios activos', 'stat_evals' => 'Evaluaciones físicas', 'stat_trainers' => 'Entrenadores',
'latest_evals' => 'Últimas evaluaciones', 'go_members' => 'Gestionar socios', 'go_evals' => 'Gestionar evaluaciones', 'go_report' => 'Ver reporte',

'members_title' => 'Socios', 'new_member' => 'Nuevo socio', 'edit_member' => 'Editar socio',
'evals_title' => 'Evaluaciones físicas', 'new_eval' => 'Nueva evaluación', 'edit_eval' => 'Editar evaluación',
'report_title' => 'Reporte de socios y evaluaciones', 'report_sub' => 'Resultado de una consulta SQL con JOIN entre socios, planes, entrenadores y evaluaciones',
'report_summary' => 'Socios por plan (JOIN + GROUP BY)', 'report_query' => 'Consulta SQL utilizada',

'search' => 'Buscar', 'search_ph' => 'Nombre, apellido o correo…', 'search_eval_ph' => 'Nombre o apellido del socio…',
'filters' => 'Filtros', 'apply' => 'Aplicar', 'clear' => 'Limpiar', 'all' => 'Todos', 'all_f' => 'Todas',
'date_from' => 'Inscripción desde', 'date_to' => 'Inscripción hasta', 'eval_from' => 'Evaluación desde', 'eval_to' => 'Evaluación hasta',
'results' => 'Resultados: %d', 'no_results' => 'No se encontraron registros con esos criterios.', 'actions' => 'Acciones',

'f_nombre' => 'Nombre', 'f_apellido_paterno' => 'Apellido paterno', 'f_apellido_materno' => 'Apellido materno',
'f_fecha_nacimiento' => 'Fecha de nacimiento', 'f_genero' => 'Género', 'f_telefono' => 'Teléfono', 'f_email' => 'Correo electrónico',
'f_direccion' => 'Dirección', 'f_fecha_inscripcion' => 'Fecha de inscripción', 'f_estatus' => 'Estatus', 'f_plan' => 'Plan', 'f_entrenador' => 'Entrenador',
'f_none' => '— Sin entrenador —', 'f_choose' => '— Selecciona —',
'f_socio' => 'Socio', 'f_num' => '#', 'f_fecha' => 'Fecha', 'f_peso' => 'Peso (kg)', 'f_estatura' => 'Estatura (cm)',
'f_grasa' => '% de grasa', 'f_presion' => 'Presión arterial', 'f_objetivo' => 'Objetivo', 'f_observaciones' => 'Observaciones', 'f_imc' => 'IMC',
'f_miembros' => 'Socios', 'f_precio' => 'Precio mensual', 'f_id' => 'ID',
'required_note' => 'Los campos marcados con * son obligatorios.',

'g_M' => 'Masculino', 'g_F' => 'Femenino', 'g_O' => 'Otro',
's_activo' => 'Activo', 's_inactivo' => 'Inactivo', 's_suspendido' => 'Suspendido',
'o_bajar_peso' => 'Bajar de peso', 'o_ganar_masa' => 'Ganar masa muscular', 'o_resistencia' => 'Resistencia', 'o_salud' => 'Salud general',

'btn_save' => 'Guardar', 'btn_cancel' => 'Cancelar', 'btn_edit' => 'Editar', 'btn_delete' => 'Eliminar', 'btn_add_eval' => 'Agregar evaluación', 'btn_back' => 'Volver',
'confirm_title' => 'Confirmar eliminación',
'confirm_member' => 'Se eliminará al socio «%s». También se eliminarán todas sus evaluaciones físicas. Esta acción no se puede deshacer.',
'confirm_eval' => 'Se eliminará la evaluación n.º %d de «%s». Esta acción no se puede deshacer.',
'confirm_ok' => 'Sí, eliminar',

'ok_created' => 'Registro creado correctamente.', 'ok_updated' => 'Registro actualizado correctamente.', 'ok_deleted' => 'Registro eliminado correctamente.',
'warn_deleted_cascade' => 'Socio eliminado junto con %d evaluación(es) física(s).',
'warn_validation' => 'Revisa los campos marcados: hay datos inválidos o incompletos.',
'err_csrf' => 'Solicitud no válida (token CSRF). Intenta de nuevo.',
'err_duplicate_email' => 'Ya existe un socio registrado con ese correo electrónico.',
'err_generic' => 'Ocurrió un error al procesar la operación.',
'err_not_found' => 'El registro solicitado no existe.',

'v_required' => 'Este campo es obligatorio.', 'v_name' => 'Solo letras, espacios, punto, apóstrofo o guion (máx. 60).',
'v_phone' => 'Teléfono de 10 a 15 caracteres (números, +, -, espacios).', 'v_email' => 'Escribe un correo válido (máx. 100).',
'v_date' => 'Fecha no válida.', 'v_age' => 'La edad debe estar entre 12 y 100 años.', 'v_date_future' => 'Fecha no válida o posterior a hoy.',
'v_max150' => 'Máximo 150 caracteres.', 'v_max255' => 'Máximo 255 caracteres.',
'v_weight' => 'Peso entre 20 y 300 kg.', 'v_height' => 'Estatura entera entre 100 y 250 cm.',
'v_fat' => 'Porcentaje entre 2 y 60.', 'v_bp' => 'Formato esperado: 120/80.',
'page_prev' => 'Anterior', 'page_next' => 'Siguiente',
];
