<?php
require_once __DIR__ . '/db.php';
session_start();

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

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
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nombre . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $encabezados, ';');
    foreach ($filas as $f) fputcsv($out, array_values($f), ';');
    exit;
}
