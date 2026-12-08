<?php
declare(strict_types=1);

const SOCIO_SORT = [
    'id' => 's.id_socio', 'nombre' => 's.nombre', 'email' => 's.email',
    'plan' => 'p.nombre', 'estatus' => 's.estatus', 'inscripcion' => 's.fecha_inscripcion',
];

/** Filtros de socios (búsqueda + filtros). Lo usan el listado y la exportación CSV. Devuelve [filtros, WHERE, parámetros] */
function socios_filters(array $g): array {
    $f = [
        'q'          => trim((string)($g['q'] ?? '')),
        'plan'       => ctype_digit((string)($g['plan'] ?? '')) ? (int)$g['plan'] : 0,
        'entrenador' => ctype_digit((string)($g['entrenador'] ?? '')) ? (int)$g['entrenador'] : 0,
        'estatus'    => in_array($g['estatus'] ?? '', ESTATUS, true) ? $g['estatus'] : '',
        'genero'     => in_array($g['genero'] ?? '', GENEROS, true) ? $g['genero'] : '',
        'desde'      => valid_date((string)($g['desde'] ?? '')) ? $g['desde'] : '',
        'hasta'      => valid_date((string)($g['hasta'] ?? '')) ? $g['hasta'] : '',
    ];
    $where = []; $p = [];
    if ($f['q'] !== '') {
        $where[] = '(s.nombre LIKE :q1 OR s.apellido_paterno LIKE :q2 OR s.apellido_materno LIKE :q3 OR s.email LIKE :q4)';
        foreach (['q1', 'q2', 'q3', 'q4'] as $k) { $p[":$k"] = '%' . $f['q'] . '%'; }
    }
    if ($f['plan'])       { $where[] = 's.id_plan = :plan';          $p[':plan'] = $f['plan']; }
    if ($f['entrenador']) { $where[] = 's.id_entrenador = :ent';     $p[':ent'] = $f['entrenador']; }
    if ($f['estatus'])    { $where[] = 's.estatus = :est';           $p[':est'] = $f['estatus']; }
    if ($f['genero'])     { $where[] = 's.genero = :gen';            $p[':gen'] = $f['genero']; }
    if ($f['desde'])      { $where[] = 's.fecha_inscripcion >= :d1'; $p[':d1'] = $f['desde']; }
    if ($f['hasta'])      { $where[] = 's.fecha_inscripcion <= :d2'; $p[':d2'] = $f['hasta']; }
    return [$f, $where ? 'WHERE ' . implode(' AND ', $where) : '', $p];
}

/** Ordenamiento: la columna sale de una lista blanca, nunca directo del usuario. Devuelve [clave, dirección, SQL] */
function socios_order(array $g): array {
    $key = array_key_exists($g['orden'] ?? '', SOCIO_SORT) ? $g['orden'] : 'id';
    $dir = strtolower((string)($g['dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
    return [$key, $dir, SOCIO_SORT[$key] . ' ' . strtoupper($dir) . ', s.id_socio ' . strtoupper($dir)];
}

/** SELECT base de socios (INNER JOIN planes + LEFT JOIN entrenadores) */
function socios_base_sql(string $where, string $orderSql): string {
    return "SELECT s.*, p.nombre AS plan, CONCAT(e.nombre, ' ', e.apellidos) AS entrenador
            FROM socios s
            INNER JOIN planes p ON p.id_plan = s.id_plan
            LEFT JOIN entrenadores e ON e.id_entrenador = s.id_entrenador
            $where ORDER BY $orderSql";
}
