<?php
// Descarga del PDF de un resultado de laboratorio
require_once __DIR__ . '/includes/auth.php';
$u = requiere_login();
$r = fila('SELECT archivo, paciente_id FROM resultados_laboratorio WHERE id = ?', [(int) ($_GET['id'] ?? 0)]);
if (!$r || !is_file(RUTA_RESULTADOS . $r['archivo'])) { http_response_code(404); exit('Resultado no encontrado'); }
// I-05: un paciente solo puede ver sus propios resultados
if ($u['rol'] === 'paciente') {
    $p = paciente_actual();
    if (!$p || (int) $p['id'] !== (int) $r['paciente_id']) { http_response_code(403); exit('No tiene permiso para ver este resultado.'); }
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $r['archivo'] . '"');
readfile(RUTA_RESULTADOS . $r['archivo']);
