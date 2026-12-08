<?php
// Exporta a CSV los socios que cumplen la búsqueda, filtros y orden activos (sin paginar)
require __DIR__ . '/../app/bootstrap.php';
require_perm('exportar');

[$f, $w, $p] = socios_filters($_GET);
[$ord, $dir, $orderSql] = socios_order($_GET);
$st = $pdo->prepare(socios_base_sql($w, $orderSql));
$st->execute($p);

// Evita "inyección de fórmulas" en Excel: celdas que empiezan con = + - @ se prefijan con apóstrofo
$safe = fn($v) => ($v !== null && preg_match('/^[=+\-@\t\r]/', (string)$v)) ? "'" . $v : $v;

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="socios_' . date('Ymd_His') . '.csv"');
echo "\xEF\xBB\xBF";   // BOM para que Excel respete los acentos
$out = fopen('php://output', 'w');
fputcsv($out, ['ID', t('f_nombre'), t('f_apellido_paterno'), t('f_apellido_materno'), t('f_fecha_nacimiento'), t('f_genero'), t('f_telefono'),
               t('f_email'), t('f_direccion'), t('f_fecha_inscripcion'), t('f_estatus'), t('f_plan'), t('f_entrenador')], ',', '"', '\\');
foreach ($st as $r) {
    fputcsv($out, array_map($safe, [$r['id_socio'], $r['nombre'], $r['apellido_paterno'], $r['apellido_materno'], $r['fecha_nacimiento'],
        t('g_' . $r['genero']), $r['telefono'], $r['email'], $r['direccion'], $r['fecha_inscripcion'], t('s_' . $r['estatus']),
        $r['plan'], $r['entrenador']]), ',', '"', '\\');
}
fclose($out);
