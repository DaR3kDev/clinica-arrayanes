<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('admisiones');
$titulo = 'Agenda del día';
$fecha = $_GET['fecha'] ?? date('Y-m-d');
// I-15: marcar inasistencia cambia estado, así que va por POST y con token CSRF (no por un enlace GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['no_asistio'])) {
    csrf_verifica();
    ejecutar("UPDATE citas SET estado = 'no asistió' WHERE id = ? AND estado = 'programada'", [$_POST['no_asistio']]);
    flash('Cita marcada como no asistida.');
    redirigir('admisiones/inicio.php?fecha=' . urlencode($fecha));
}
$citas = consulta("SELECT c.*, p.nombres, p.apellidos, p.numero_documento, m.nombres AS mn, m.apellidos AS ma, m.consultorio
    FROM citas c JOIN pacientes p ON p.id = c.paciente_id JOIN medicos m ON m.id = c.medico_id
    WHERE c.fecha = ? ORDER BY c.hora, m.apellidos", [$fecha]);
$tot = ['programada' => 0, 'atendida' => 0, 'cancelada' => 0, 'no asistió' => 0];
foreach ($citas as $c) $tot[$c['estado']]++;
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Agenda del <?= e($fecha) ?></h3>
<form class="form-inline"><input class="form-control mr-2" type="date" name="fecha" value="<?= e($fecha) ?>"><button class="btn btn-secondary">Ver</button></form></div>
<div class="row mb-3"><?php foreach ($tot as $k => $v): ?><div class="col"><div class="card text-center p-2"><div class="stat"><?= $v ?></div><?= e($k) ?></div></div><?php endforeach; ?></div>
<div class="card"><table class="table table-sm mb-0"><thead><tr><th>Hora</th><th>Paciente</th><th>Documento</th><th>Médico</th><th>Consultorio</th><th>Canal</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($citas as $c): ?>
<tr><td><?= e(substr($c['hora'], 0, 5)) ?></td><td><?= e($c['nombres'] . ' ' . $c['apellidos']) ?></td><td><?= e($c['numero_documento']) ?></td>
<td><?= e($c['mn'] . ' ' . $c['ma']) ?></td><td><?= e($c['consultorio']) ?></td><td><?= e($c['canal']) ?></td>
<td><span class="badge badge-<?= e(explode(' ', $c['estado'])[0]) ?>"><?= e($c['estado']) ?></span></td>
<td><?php if ($c['estado'] === 'programada'): ?><form method="post" class="d-inline"><?= csrf_campo() ?><button class="btn btn-sm btn-outline-danger" name="no_asistio" value="<?= $c['id'] ?>">No asistió</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$citas): ?><tr><td colspan="8" class="text-muted">No hay citas para esta fecha.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
