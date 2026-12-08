<?php
// Devuelve en JSON los indicadores y datos de gráficas, todo calculado desde la BD (nada estático)
require __DIR__ . '/../app/bootstrap.php';
require_login();

$desde = valid_date((string)($_GET['desde'] ?? '')) ? $_GET['desde'] : '';
$hasta = valid_date((string)($_GET['hasta'] ?? '')) ? $_GET['hasta'] : '';
$plan  = ctype_digit((string)($_GET['plan'] ?? '')) ? (int)$_GET['plan'] : 0;

// Condiciones sobre la tabla socios (alias s)
$cond = []; $p = [];
if ($desde) { $cond[] = 's.fecha_inscripcion >= :d1'; $p[':d1'] = $desde; }
if ($hasta) { $cond[] = 's.fecha_inscripcion <= :d2'; $p[':d2'] = $hasta; }
if ($plan)  { $cond[] = 's.id_plan = :plan';          $p[':plan'] = $plan; }
$w   = $cond ? 'WHERE ' . implode(' AND ', $cond) : '';
$and = $cond ? 'AND '   . implode(' AND ', $cond) : '';

$run = function (string $sql) use ($pdo, $p) { $st = $pdo->prepare($sql); $st->execute($p); return $st; };

// Indicadores: COUNT, SUM, AVG
$k = $run("SELECT COUNT(*) AS total, COALESCE(SUM(s.estatus = 'activo'), 0) AS activos FROM socios s $w")->fetch();
$ing = $run("SELECT COALESCE(SUM(pl.precio_mensual), 0) FROM socios s INNER JOIN planes pl ON pl.id_plan = s.id_plan
             WHERE s.estatus = 'activo' $and")->fetchColumn();
$peso = $run("SELECT AVG(ev.peso_kg) FROM evaluaciones_fisicas ev INNER JOIN socios s ON s.id_socio = ev.id_socio $w")->fetchColumn();

// Gráfica de barras: socios por plan (LEFT JOIN + GROUP BY). Los filtros van en el ON para conservar planes con 0 socios
$sqlBar = "SELECT pl.id_plan, pl.nombre, COUNT(s.id_socio) AS n FROM planes pl
           LEFT JOIN socios s ON s.id_plan = pl.id_plan " . ($cond ? 'AND ' . implode(' AND ', $cond) : '') . "
           GROUP BY pl.id_plan, pl.nombre ORDER BY pl.id_plan";
$bar = $run($sqlBar)->fetchAll();
if ($plan) { $bar = array_values(array_filter($bar, fn($r) => (int)$r['id_plan'] === $plan)); }

// Gráfica de dona: socios por estatus (GROUP BY)
$dn = $run("SELECT s.estatus, COUNT(*) AS n FROM socios s $w GROUP BY s.estatus ORDER BY n DESC")->fetchAll();

header('Content-Type: application/json; charset=UTF-8');
echo json_encode([
    'kpis' => ['socios' => (int)$k['total'], 'activos' => (int)$k['activos'], 'ingresos' => (float)$ing, 'peso' => $peso !== null ? round((float)$peso, 1) : null],
    'bar'  => ['labels' => array_column($bar, 'nombre'), 'values' => array_map('intval', array_column($bar, 'n')), 'label' => t('series_members')],
    'doughnut' => ['labels' => array_map(fn($r) => t('s_' . $r['estatus']), $dn), 'values' => array_map('intval', array_column($dn, 'n'))],
], JSON_UNESCAPED_UNICODE);
