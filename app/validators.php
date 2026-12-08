<?php
declare(strict_types=1);

const GENEROS    = ['M', 'F', 'O'];
const ESTATUS    = ['activo', 'inactivo', 'suspendido'];
const OBJETIVOS  = ['bajar_peso', 'ganar_masa', 'resistencia', 'salud'];

/** Valida un socio (servidor). Devuelve [datos, errores]; errores = campo => clave de traducción */
function validate_socio(array $in, PDO $pdo): array {
    $d = []; $err = [];
    foreach (['nombre','apellido_paterno','apellido_materno','fecha_nacimiento','genero','telefono',
              'email','direccion','fecha_inscripcion','estatus','id_plan','id_entrenador'] as $k) {
        $d[$k] = trim((string)($in[$k] ?? ''));
    }
    $name = "/^[\\p{L}][\\p{L} .'\\-]*$/u";
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 60 || !preg_match($name, $d['nombre'])) { $err['nombre'] = 'v_name'; }
    if ($d['apellido_paterno'] === '' || mb_strlen($d['apellido_paterno']) > 60 || !preg_match($name, $d['apellido_paterno'])) { $err['apellido_paterno'] = 'v_name'; }
    if ($d['apellido_materno'] !== '' && (mb_strlen($d['apellido_materno']) > 60 || !preg_match($name, $d['apellido_materno']))) { $err['apellido_materno'] = 'v_name'; }

    if (!valid_date($d['fecha_nacimiento'])) {
        $err['fecha_nacimiento'] = 'v_date';
    } else {
        $age = (new DateTime($d['fecha_nacimiento']))->diff(new DateTime('today'));
        if ($d['fecha_nacimiento'] > date('Y-m-d') || $age->y < 12 || $age->y > 100) { $err['fecha_nacimiento'] = 'v_age'; }
    }
    if (!in_array($d['genero'], GENEROS, true)) { $err['genero'] = 'v_required'; }
    if (!preg_match('/^[0-9+\-\s()]{10,15}$/', $d['telefono'])) { $err['telefono'] = 'v_phone'; }
    if ($d['email'] === '' || mb_strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) { $err['email'] = 'v_email'; }
    if (mb_strlen($d['direccion']) > 150) { $err['direccion'] = 'v_max150'; }
    if (!valid_date($d['fecha_inscripcion']) || $d['fecha_inscripcion'] > date('Y-m-d')) { $err['fecha_inscripcion'] = 'v_date_future'; }
    if (!in_array($d['estatus'], ESTATUS, true)) { $err['estatus'] = 'v_required'; }

    if (!ctype_digit($d['id_plan'])) {
        $err['id_plan'] = 'v_required';
    } else {
        $st = $pdo->prepare('SELECT 1 FROM planes WHERE id_plan = ?');
        $st->execute([(int)$d['id_plan']]);
        if (!$st->fetch()) { $err['id_plan'] = 'v_required'; }
    }
    if ($d['id_entrenador'] !== '') {
        $ok = false;
        if (ctype_digit($d['id_entrenador'])) {
            $st = $pdo->prepare('SELECT 1 FROM entrenadores WHERE id_entrenador = ?');
            $st->execute([(int)$d['id_entrenador']]);
            $ok = (bool)$st->fetch();
        }
        if (!$ok) { $err['id_entrenador'] = 'v_required'; }
    }
    return [$d, $err];
}

/** Valida una evaluación física (servidor) */
function validate_eval(array $in, PDO $pdo): array {
    $d = []; $err = [];
    foreach (['id_socio','fecha','peso_kg','estatura_cm','porcentaje_grasa','presion_arterial','objetivo','observaciones'] as $k) {
        $d[$k] = trim((string)($in[$k] ?? ''));
    }
    $ok = false;
    if (ctype_digit($d['id_socio'])) {
        $st = $pdo->prepare('SELECT 1 FROM socios WHERE id_socio = ?');
        $st->execute([(int)$d['id_socio']]);
        $ok = (bool)$st->fetch();
    }
    if (!$ok) { $err['id_socio'] = 'v_required'; }
    if (!valid_date($d['fecha']) || $d['fecha'] > date('Y-m-d')) { $err['fecha'] = 'v_date_future'; }
    if (!is_numeric($d['peso_kg']) || (float)$d['peso_kg'] < 20 || (float)$d['peso_kg'] > 300) { $err['peso_kg'] = 'v_weight'; }
    if (!ctype_digit($d['estatura_cm']) || (int)$d['estatura_cm'] < 100 || (int)$d['estatura_cm'] > 250) { $err['estatura_cm'] = 'v_height'; }
    if ($d['porcentaje_grasa'] !== '' && (!is_numeric($d['porcentaje_grasa']) || (float)$d['porcentaje_grasa'] < 2 || (float)$d['porcentaje_grasa'] > 60)) { $err['porcentaje_grasa'] = 'v_fat'; }
    if ($d['presion_arterial'] !== '' && !preg_match('/^\d{2,3}\/\d{2,3}$/', $d['presion_arterial'])) { $err['presion_arterial'] = 'v_bp'; }
    if (!in_array($d['objetivo'], OBJETIVOS, true)) { $err['objetivo'] = 'v_required'; }
    if (mb_strlen($d['observaciones']) > 255) { $err['observaciones'] = 'v_max255'; }
    return [$d, $err];
}

/** Valida un entrenador (servidor) */
function validate_entrenador(array $in): array {
    $d = []; $err = [];
    foreach (['nombre', 'apellidos', 'especialidad', 'telefono'] as $k) { $d[$k] = trim((string)($in[$k] ?? '')); }
    $name = "/^[\\p{L}][\\p{L} .'\\-]*$/u";
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 60 || !preg_match($name, $d['nombre'])) { $err['nombre'] = 'v_name'; }
    if ($d['apellidos'] === '' || mb_strlen($d['apellidos']) > 80 || !preg_match($name, $d['apellidos'])) { $err['apellidos'] = 'v_name'; }
    if (mb_strlen($d['especialidad']) < 2 || mb_strlen($d['especialidad']) > 60) { $err['especialidad'] = 'v_spec'; }
    if ($d['telefono'] !== '' && !preg_match('/^[0-9+\-\s()]{10,15}$/', $d['telefono'])) { $err['telefono'] = 'v_phone'; }
    return [$d, $err];
}

/** Valida un usuario del sistema (servidor). $id = 0 al crear (contraseña obligatoria) */
function validate_usuario(array $in, int $id): array {
    $d = []; $err = [];
    foreach (['nombre', 'usuario', 'rol', 'password', 'password2'] as $k) { $d[$k] = trim((string)($in[$k] ?? '')); }
    $d['activo'] = isset($in['activo']) ? 1 : 0;
    if (mb_strlen($d['nombre']) < 2 || mb_strlen($d['nombre']) > 80) { $err['nombre'] = 'v_required'; }
    if (!preg_match('/^[A-Za-z0-9_.\-]{3,30}$/', $d['usuario'])) { $err['usuario'] = 'v_user'; }
    if (!in_array($d['rol'], ['admin', 'operador'], true)) { $err['rol'] = 'v_role'; }
    if ($id === 0 || $d['password'] !== '') {
        if (strlen($d['password']) < 8 || !preg_match('/[A-Za-z]/', $d['password']) || !preg_match('/\d/', $d['password'])) { $err['password'] = 'v_pass'; }
        elseif ($d['password'] !== $d['password2']) { $err['password2'] = 'v_pass_match'; }
    }
    return [$d, $err];
}
