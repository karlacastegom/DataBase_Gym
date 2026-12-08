<?php
declare(strict_types=1);

/** Escapa salida (protección XSS) */
function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Traducción */
function t(string $key, ...$args): string {
    global $T;
    $s = $T[$key] ?? $key;
    return $args ? vsprintf($s, $args) : $s;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/* ---------- CSRF ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function only_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php'); }
}
function csrf_check(string $to = 'index.php'): void {
    $tok = $_POST['csrf_token'] ?? '';
    if (!is_string($tok) || !hash_equals($_SESSION['csrf'] ?? '', $tok)) {
        flash('danger', t('err_csrf'));
        redirect($to);
    }
}

/* ---------- Mensajes flash ---------- */
function flash(string $type, string $msg): void {
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}
function render_flash(): string {
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $icon = ['success' => 'check-circle-fill', 'danger' => 'x-octagon-fill', 'warning' => 'exclamation-triangle-fill'][$f['type']] ?? 'info-circle-fill';
        $out .= '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show d-flex align-items-center" role="alert">'
              . '<i class="bi bi-' . $icon . ' me-2"></i><div>' . e($f['msg']) . '</div>'
              . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

/* ---------- Utilidades ---------- */
function valid_date(string $d): bool {
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x !== false && $x->format('Y-m-d') === $d;
}

function pagination(int $total, int $page, int $per): string {
    $pages = (int)ceil($total / $per);
    if ($pages <= 1) { return ''; }
    $q = $_GET;
    $url = function (int $p) use ($q) { $q['page'] = $p; return '?' . http_build_query($q); };
    $li = function (string $label, int $p, bool $active = false, bool $disabled = false) use ($url) {
        $cls = 'page-item' . ($active ? ' active' : '') . ($disabled ? ' disabled' : '');
        return '<li class="' . $cls . '"><a class="page-link" href="' . e($url($p)) . '">' . $label . '</a></li>';
    };
    $h = '<nav aria-label="pagination"><ul class="pagination justify-content-center flex-wrap">';
    $h .= $li('<i class="bi bi-chevron-left"></i> ' . e(t('page_prev')), max(1, $page - 1), false, $page <= 1);
    $start = max(1, $page - 2);
    $end   = min($pages, $page + 2);
    if ($start > 1) {
        $h .= $li('1', 1);
        if ($start > 2) { $h .= '<li class="page-item disabled"><span class="page-link">…</span></li>'; }
    }
    for ($i = $start; $i <= $end; $i++) { $h .= $li((string)$i, $i, $i === $page); }
    if ($end < $pages) {
        if ($end < $pages - 1) { $h .= '<li class="page-item disabled"><span class="page-link">…</span></li>'; }
        $h .= $li((string)$pages, $pages);
    }
    $h .= $li(e(t('page_next')) . ' <i class="bi bi-chevron-right"></i>', min($pages, $page + 1), false, $page >= $pages);
    return $h . '</ul></nav>';
}

/* ---------- Componentes de formulario ---------- */
function input_field(string $name, string $label, $value, array $o = [], array $errors = []): string {
    $type = $o['type'] ?? 'text';
    $col  = $o['col'] ?? 'col-md-6';
    $attrs = '';
    foreach (['maxlength', 'minlength', 'pattern', 'min', 'max', 'step', 'placeholder', 'inputmode', 'rows'] as $a) {
        if (isset($o[$a])) { $attrs .= ' ' . $a . '="' . e($o[$a]) . '"'; }
    }
    if (!empty($o['required'])) { $attrs .= ' required'; }
    $err  = $errors[$name] ?? null;
    $fb   = t($err ?? ($o['fb'] ?? 'v_required'));
    $cls  = 'form-control' . ($err ? ' is-invalid' : '');
    $id   = 'f_' . $name;
    $star = !empty($o['required']) ? ' <span class="text-danger">*</span>' : '';
    if ($type === 'textarea') {
        $field = '<textarea class="' . $cls . '" id="' . $id . '" name="' . e($name) . '"' . $attrs . '>' . e($value) . '</textarea>';
    } else {
        $field = '<input type="' . e($type) . '" class="' . $cls . '" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '"' . $attrs . '>';
    }
    return '<div class="' . $col . '"><label for="' . $id . '" class="form-label">' . e($label) . $star . '</label>'
         . $field . '<div class="invalid-feedback">' . e($fb) . '</div></div>';
}

function select_field(string $name, string $label, array $options, $value, array $o = [], array $errors = []): string {
    $col  = $o['col'] ?? 'col-md-6';
    $err  = $errors[$name] ?? null;
    $fb   = t($err ?? ($o['fb'] ?? 'v_required'));
    $cls  = 'form-select' . ($err ? ' is-invalid' : '');
    $id   = 'f_' . $name;
    $star = !empty($o['required']) ? ' <span class="text-danger">*</span>' : '';
    $req  = !empty($o['required']) ? ' required' : '';
    $dis  = !empty($o['disabled']) ? ' disabled' : '';
    $h = '<div class="' . $col . '"><label for="' . $id . '" class="form-label">' . e($label) . $star . '</label>'
       . '<select class="' . $cls . '" id="' . $id . '" name="' . e($name) . '"' . $req . $dis . '>';
    if (isset($o['blank'])) { $h .= '<option value="">' . e($o['blank']) . '</option>'; }
    foreach ($options as $v => $text) {
        $sel = ((string)$v === (string)$value) ? ' selected' : '';
        $h .= '<option value="' . e($v) . '"' . $sel . '>' . e($text) . '</option>';
    }
    return $h . '</select><div class="invalid-feedback">' . e($fb) . '</div></div>';
}

/** Opciones traducidas de un ENUM: prefijo g_, s_ u o_ */
function enum_options(string $prefix, array $values): array {
    $r = [];
    foreach ($values as $v) { $r[$v] = t($prefix . $v); }
    return $r;
}

/* ---------- Interfaz ---------- */
function logo_svg(int $size = 28): string {
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 32 32" aria-hidden="true">'
         . '<rect x="2" y="11" width="4" height="10" rx="1" fill="var(--accent)"/><rect x="6" y="8" width="4" height="16" rx="1" fill="var(--accent)"/>'
         . '<rect x="10" y="15" width="12" height="2" fill="currentColor"/>'
         . '<rect x="22" y="8" width="4" height="16" rx="1" fill="var(--accent)"/><rect x="26" y="11" width="4" height="10" rx="1" fill="var(--accent)"/></svg>';
}

/** Encabezado de columna ordenable (conserva búsqueda, filtros y tamaño de página) */
function sort_th(string $key, string $label, string $cur, string $dir): string {
    $q = $_GET;
    $q['orden'] = $key;
    $q['dir'] = ($cur === $key && $dir === 'asc') ? 'desc' : 'asc';
    $q['page'] = 1;
    $icon = $cur === $key ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up opacity-50';
    return '<a class="text-reset text-decoration-none" href="?' . e(http_build_query($q)) . '">' . e($label) . ' <i class="bi ' . $icon . '"></i></a>';
}
