<?php
require_once __DIR__ . '/db.php';

// I-12: sesión endurecida (cookie con banderas y modo estricto) antes de iniciarla
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'samesite' => 'Lax',
]);
session_start();

// A02 (CWE-16, CWE-1021): cabeceras de seguridad para todas las páginas
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

// I-11: verifica la contraseña y migra las antiguas (md5) a un hash seguro
function clave_ok(string $clave, string $guardada, int $uid): bool {
    if (password_verify($clave, $guardada)) {
        if (password_needs_rehash($guardada, PASSWORD_DEFAULT))
            ejecutar('UPDATE usuarios SET clave = ? WHERE id = ?', [password_hash($clave, PASSWORD_DEFAULT), $uid]);
        return true;
    }
    if (strlen($guardada) === 32 && ctype_xdigit($guardada) && hash_equals($guardada, md5($clave))) {
        ejecutar('UPDATE usuarios SET clave = ? WHERE id = ?', [password_hash($clave, PASSWORD_DEFAULT), $uid]);
        return true;
    }
    return false;
}

// CSRF: token por sesión, campo oculto y verificación en el servidor
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_campo(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_verifica(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tok = $_SESSION['csrf'] ?? '';
        if ($tok === '' || !hash_equals($tok, (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Solicitud no válida.');
        }
    }
}

function usuario(): ?array { return $_SESSION['usuario'] ?? null; }

function base_url(string $ruta = ''): string {
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    foreach (['/paciente', '/admisiones', '/medico', '/laboratorio', '/admin'] as $s) {
        if (str_ends_with($dir, $s)) { $dir = substr($dir, 0, -strlen($s)); break; }
    }
    return $dir . '/' . ltrim($ruta, '/');
}

function redirigir(string $ruta): void { header('Location: ' . base_url($ruta)); exit; }

function requiere_login(): array {
    if (!usuario()) redirigir('login.php');
    return usuario();
}

function requiere_rol(string ...$roles): array {
    $u = requiere_login();
    if (!in_array($u['rol'], $roles, true)) {
        http_response_code(403);
        exit('<h3>Acceso denegado</h3><p>No tiene permiso para ver esta página.</p>');
    }
    return $u;
}

function flash(?string $msg = null, string $tipo = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $tipo]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

function paciente_actual(): ?array {
    $u = usuario();
    return $u ? fila('SELECT * FROM pacientes WHERE usuario_id = ?', [$u['id']]) : null;
}

function medico_actual(): ?array {
    $u = usuario();
    return $u ? fila('SELECT * FROM medicos WHERE usuario_id = ?', [$u['id']]) : null;
}

/** Franjas de 20 minutos del horario del médico ("L-V 07:00-13:00") que siguen libres en la fecha dada. */
function franjas_libres(array $medico, string $fecha, ?int $excluir_cita = null): array {
    [$dias, $horas] = explode(' ', $medico['horario']);
    [$ini, $fin] = explode('-', $horas);
    $dow = (int) date('N', strtotime($fecha));
    if ($dow === 7 || ($dias === 'L-V' && $dow === 6)) return [];
    $ocupadas = array_column(consulta(
        "SELECT hora FROM citas WHERE medico_id = ? AND fecha = ? AND estado IN ('programada','atendida') AND id <> ?",
        [$medico['id'], $fecha, $excluir_cita ?? 0]), 'hora');
    $ocupadas = array_map(fn($h) => substr($h, 0, 5), $ocupadas);
    $libres = [];
    $t = strtotime("$fecha $ini"); $f = strtotime("$fecha $fin");
    for (; $t < $f; $t += 1200) {
        $h = date('H:i', $t);
        if (!in_array($h, $ocupadas, true) && $t > time()) $libres[] = $h;
    }
    return $libres;
}

function edad(string $fecha_nac): int { return (int) date_diff(date_create($fecha_nac), date_create('today'))->y; }

function csv_salida(string $nombre, array $encabezados, array $filas): void {
    // I-17: una hoja de cálculo trata como fórmula los textos que empiezan por = + - @;
    // se les antepone una comilla para que se lean como texto.
    $seguro = function ($v): string {
        $s = (string) $v;
        return ($s !== '' && in_array($s[0], ['=', '+', '-', '@', "\t", "\r"], true)) ? "'" . $s : $s;
    };
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nombre . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, array_map($seguro, $encabezados), ';');
    foreach ($filas as $f) fputcsv($out, array_map($seguro, array_values($f)), ';');
    exit;
}
