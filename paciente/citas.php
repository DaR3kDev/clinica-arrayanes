<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Mis citas';
$citas = consulta('SELECT c.*, m.nombres, m.apellidos, m.consultorio, e.nombre AS especialidad FROM citas c
    JOIN medicos m ON m.id = c.medico_id JOIN especialidades e ON e.id = m.especialidad_id
    WHERE c.paciente_id = ? ORDER BY c.fecha DESC, c.hora DESC', [$p['id']]);
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header d-flex justify-content-between">Mis citas <a class="btn btn-sm btn-success" href="agendar.php">Agendar cita</a></div>
<table class="table table-sm mb-0">
<thead><tr><th>Fecha</th><th>Hora</th><th>Especialidad</th><th>Médico</th><th>Consultorio</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($citas as $c): $fut = $c['estado'] === 'programada' && $c['fecha'] >= date('Y-m-d'); ?>
<tr><td><?= e($c['fecha']) ?></td><td><?= e(substr($c['hora'], 0, 5)) ?></td><td><?= e($c['especialidad']) ?></td>
<td><?= e($c['nombres'] . ' ' . $c['apellidos']) ?></td><td><?= e($c['consultorio']) ?></td>
<td><span class="badge badge-<?= e(explode(' ', $c['estado'])[0]) ?>"><?= e($c['estado']) ?></span></td>
<td><?php if ($fut): ?><a class="btn btn-sm btn-outline-primary" href="reprogramar.php?id=<?= $c['id'] ?>">Reprogramar</a>
<a class="btn btn-sm btn-outline-danger" href="cancelar_cita.php?id=<?= $c['id'] ?>" onclick="return confirm('¿Cancelar la cita?')">Cancelar</a><?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
