<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('medico');
$m = medico_actual();
$h = fila('SELECT h.*, p.nombres, p.apellidos, p.tipo_documento, p.numero_documento, p.fecha_nacimiento FROM historias_clinicas h JOIN pacientes p ON p.id = h.paciente_id WHERE h.id = ? AND h.medico_id = ?',
    [$_GET['historia'] ?? 0, $m['id']]);
if (!$h) { http_response_code(404); exit('Fórmula no encontrada'); }
$fx = consulta('SELECT * FROM formulas WHERE historia_id = ?', [$h['id']]);
$dx = fila("SELECT * FROM diagnosticos WHERE historia_id = ? AND tipo = 'principal'", [$h['id']]);
$esp = fila('SELECT nombre FROM especialidades WHERE id = ?', [$m['especialidad_id']]);
?><!doctype html><html lang="es"><head><meta charset="utf-8"><title>Fórmula médica</title>
<style>body{font-family:Arial;max-width:720px;margin:30px auto}h2{color:#1f6f50;margin:0}table{width:100%;border-collapse:collapse}td,th{border:1px solid #ccc;padding:6px;text-align:left}</style></head>
<body onload="window.print()">
<h2>Clínica Ambulatoria Arrayanes S.A.S.</h2><p>Fórmula médica · <?= e(substr($h['fecha'], 0, 10)) ?></p>
<p><strong>Paciente:</strong> <?= e($h['nombres'] . ' ' . $h['apellidos']) ?> · <?= e($h['tipo_documento'] . ' ' . $h['numero_documento']) ?> · <?= edad($h['fecha_nacimiento']) ?> años<br>
<strong>Diagnóstico:</strong> <?= e(($dx['codigo_cie10'] ?? '') . ' ' . ($dx['descripcion'] ?? '')) ?></p>
<table><tr><th>Medicamento</th><th>Dosis</th><th>Frecuencia</th><th>Duración</th></tr>
<?php foreach ($fx as $f): ?><tr><td><?= e($f['medicamento']) ?></td><td><?= e($f['dosis']) ?></td><td><?= e($f['frecuencia']) ?></td><td><?= e($f['duracion']) ?></td></tr><?php endforeach; ?></table>
<p style="margin-top:60px">______________________________<br>Dr(a). <?= e($m['nombres'] . ' ' . $m['apellidos']) ?> · <?= e($esp['nombre']) ?> · <?= e($m['registro_medico']) ?></p>
</body></html>
