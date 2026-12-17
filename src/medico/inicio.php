<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('medico');
$m = medico_actual();
$titulo = 'Mi agenda';
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$citas = consulta('SELECT c.*, p.nombres, p.apellidos, p.numero_documento, p.fecha_nacimiento, e.nombre AS eps FROM citas c
    JOIN pacientes p ON p.id = c.paciente_id JOIN eps e ON e.id = p.eps_id WHERE c.medico_id = ? AND c.fecha = ? ORDER BY c.hora', [$m['id'], $fecha]);
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Agenda del <?= e($fecha) ?></h3>
<form class="form-inline"><input class="form-control mr-2" type="date" name="fecha" value="<?= e($fecha) ?>"><button class="btn btn-secondary">Ver</button></form></div>
<div class="card"><table class="table table-sm mb-0"><thead><tr><th>Hora</th><th>Paciente</th><th>Edad</th><th>EPS</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($citas as $c): ?>
<tr><td><?= e(substr($c['hora'], 0, 5)) ?></td><td><?= e($c['nombres'] . ' ' . $c['apellidos']) ?></td><td><?= edad($c['fecha_nacimiento']) ?></td><td><?= e($c['eps']) ?></td>
<td><span class="badge badge-<?= e(explode(' ', $c['estado'])[0]) ?>"><?= e($c['estado']) ?></span></td>
<td><?php if (in_array($c['estado'], ['programada', 'atendida'], true)): ?><a class="btn btn-sm btn-success" href="atender.php?cita=<?= $c['id'] ?>"><?= $c['estado'] === 'atendida' ? 'Ver consulta' : 'Atender' ?></a><?php endif; ?>
<a class="btn btn-sm btn-outline-secondary" href="historia.php?paciente=<?= $c['paciente_id'] ?>">Historia</a></td></tr>
<?php endforeach; if (!$citas): ?><tr><td colspan="6" class="text-muted">No tiene citas este día.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
