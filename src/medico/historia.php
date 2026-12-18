<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('medico');
$p = fila('SELECT p.*, e.nombre AS eps FROM pacientes p JOIN eps e ON e.id = p.eps_id WHERE p.id = ?', [$_GET['paciente'] ?? 0]);
if (!$p) { flash('Paciente no encontrado.', 'danger'); redirigir('medico/inicio.php'); }
// I-08: el médico solo abre la historia de un paciente que ha tenido cita con él
$med = medico_actual();
if (!$med || !fila('SELECT 1 FROM citas WHERE medico_id = ? AND paciente_id = ? LIMIT 1', [$med['id'], $p['id']])) {
    http_response_code(403);
    exit('No tiene permiso para ver esta historia.');
}
$titulo = 'Historia clínica';
$hist = consulta('SELECT h.*, m.nombres AS mn, m.apellidos AS ma FROM historias_clinicas h JOIN medicos m ON m.id = h.medico_id WHERE h.paciente_id = ? ORDER BY h.fecha DESC', [$p['id']]);
$res = consulta('SELECT id, tipo_examen, fecha FROM resultados_laboratorio WHERE paciente_id = ? ORDER BY fecha DESC', [$p['id']]);
require __DIR__ . '/../includes/header.php';
?>
<h3>Historia clínica · <?= e($p['nombres'] . ' ' . $p['apellidos']) ?></h3>
<p class="text-muted"><?= e($p['tipo_documento'] . ' ' . $p['numero_documento']) ?> · <?= edad($p['fecha_nacimiento']) ?> años · <?= e($p['eps']) ?> · Tel. <?= e($p['telefono']) ?></p>
<div class="row"><div class="col-md-8">
<?php foreach ($hist as $h): $dx = consulta('SELECT * FROM diagnosticos WHERE historia_id = ?', [$h['id']]); $fx = consulta('SELECT * FROM formulas WHERE historia_id = ?', [$h['id']]); ?>
  <div class="card"><div class="card-header"><?= e($h['fecha']) ?> · Dr(a). <?= e($h['mn'] . ' ' . $h['ma']) ?></div><div class="card-body small">
    <p><strong>Motivo:</strong> <?= e($h['motivo']) ?></p><p><strong>Enfermedad actual:</strong> <?= e($h['enfermedad_actual']) ?></p>
    <p><strong>Antecedentes:</strong> <?= e($h['antecedentes']) ?></p><p><strong>Examen físico:</strong> <?= e($h['examen_fisico']) ?></p>
    <p><strong>Diagnósticos:</strong> <?= e(implode('; ', array_map(fn($d) => $d['codigo_cie10'] . ' ' . $d['descripcion'], $dx))) ?></p>
    <?php if ($fx): ?><p><strong>Fórmula:</strong> <?= e(implode('; ', array_map(fn($f) => $f['medicamento'] . ' ' . $f['dosis'] . ' ' . $f['frecuencia'] . ' por ' . $f['duracion'], $fx))) ?></p><?php endif; ?>
    <p class="mb-0"><strong>Plan:</strong> <?= e($h['plan']) ?></p>
  </div></div>
<?php endforeach; if (!$hist): ?><p class="text-muted">Sin consultas registradas.</p><?php endif; ?>
</div><div class="col-md-4"><div class="card"><div class="card-header">Resultados de laboratorio</div><ul class="list-group list-group-flush">
<?php foreach ($res as $r): ?><li class="list-group-item d-flex justify-content-between"><?= e($r['tipo_examen'] . ' · ' . $r['fecha']) ?> <a href="../descargar_resultado.php?id=<?= $r['id'] ?>">PDF</a></li><?php endforeach; ?>
<?php if (!$res): ?><li class="list-group-item text-muted">Sin resultados.</li><?php endif; ?></ul></div></div></div>
<?php require __DIR__ . '/../includes/footer.php';
