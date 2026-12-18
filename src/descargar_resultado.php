<?php
// Descarga del PDF de un resultado de laboratorio
require_once __DIR__ . '/includes/auth.php';
requiere_login();
$r = fila('SELECT archivo FROM resultados_laboratorio WHERE id = ?', [$_GET['id'] ?? 0]);
if (!$r || !is_file(RUTA_RESULTADOS . $r['archivo'])) { http_response_code(404); exit('Resultado no encontrado'); }
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $r['archivo'] . '"');
readfile(RUTA_RESULTADOS . $r['archivo']);
