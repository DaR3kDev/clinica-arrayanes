<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Inicio';
$proximas = consulta("SELECT c.*, m.nombres, m.apellidos, m.consultorio, e.nombre AS especialidad FROM citas c
    JOIN medicos m ON m.id = c.medico_id JOIN especialidades e ON e.id = m.especialidad_id
    WHERE c.paciente_id = ? AND c.estado = 'programada' AND c.fecha >= ? ORDER BY c.fecha, c.hora LIMIT 5", [$p['id'], date('Y-m-d')]);
$resultados = consulta('SELECT id, tipo_examen, fecha FROM resultados_laboratorio WHERE paciente_id = ? ORDER BY fecha DESC LIMIT 5', [$p['id']]);
$eps = fila('SELECT nombre FROM eps WHERE id = ?', [$p['eps_id']]);
require __DIR__ . '/../includes/header.php';
?>
<h3>Hola, <?= e($p['nombres']) ?></h3>
<p class="text-muted">Documento <?= e($p['tipo_documento'] . ' ' . $p['numero_documento']) ?> · EPS: <?= e($eps['nombre']) ?></p>
<div class="row">
  <div class="col-md-7"><div class="card"><div class="card-header d-flex justify-content-between">Próximas citas <a href="agendar.php" class="btn btn-sm btn-success">Agendar</a></div>
    <ul class="list-group list-group-flush">
    <?php foreach ($proximas as $c): ?>
      <li class="list-group-item"><strong><?= e($c['fecha']) ?> <?= e(substr($c['hora'], 0, 5)) ?></strong> · <?= e($c['especialidad']) ?> con <?= e($c['nombres'] . ' ' . $c['apellidos']) ?> · Consultorio <?= e($c['consultorio']) ?></li>
    <?php endforeach; if (!$proximas): ?><li class="list-group-item text-muted">No tiene citas programadas.</li><?php endif; ?>
    </ul></div></div>
  <div class="col-md-5"><div class="card"><div class="card-header">Últimos resultados</div>
    <ul class="list-group list-group-flush">
    <?php foreach ($resultados as $r): ?>
      <li class="list-group-item d-flex justify-content-between"><?= e($r['tipo_examen']) ?> · <?= e($r['fecha']) ?> <a href="../descargar_resultado.php?id=<?= $r['id'] ?>">PDF</a></li>
    <?php endforeach; if (!$resultados): ?><li class="list-group-item text-muted">Sin resultados.</li><?php endif; ?>
    </ul></div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php';
