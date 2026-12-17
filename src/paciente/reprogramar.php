<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Reprogramar cita';
$c = fila("SELECT c.*, m.nombres, m.apellidos FROM citas c JOIN medicos m ON m.id = c.medico_id WHERE c.id = ? AND c.paciente_id = ? AND c.estado = 'programada'",
    [$_GET['id'] ?? 0, $p['id']]);
if (!$c) { flash('Cita no encontrada.', 'danger'); redirigir('paciente/citas.php'); }
if (strtotime($c['fecha'] . ' ' . $c['hora']) - time() < 86400) { flash('Solo se puede reprogramar con más de 24 horas de anticipación.', 'warning'); redirigir('paciente/citas.php'); }
$medico = fila('SELECT * FROM medicos WHERE id = ?', [$c['medico_id']]);
$fecha = $_GET['fecha'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hora = $_POST['hora'] ?? '';
    if (!in_array($hora, franjas_libres($medico, $fecha, (int) $c['id']), true)) {
        flash('La hora elegida no está disponible.', 'danger');
    } else {
        ejecutar('UPDATE citas SET fecha = ?, hora = ? WHERE id = ?', [$fecha, $hora . ':00', $c['id']]);
        flash("Cita reprogramada para el $fecha a las $hora.");
        redirigir('paciente/citas.php');
    }
}
$libres = $fecha ? franjas_libres($medico, $fecha, (int) $c['id']) : [];
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Reprogramar cita con <?= e($c['nombres'] . ' ' . $c['apellidos']) ?></div><div class="card-body">
<p>Cita actual: <strong><?= e($c['fecha'] . ' ' . substr($c['hora'], 0, 5)) ?></strong></p>
<form method="get" class="form-inline mb-3"><input type="hidden" name="id" value="<?= $c['id'] ?>">
  <input class="form-control mr-2" type="date" name="fecha" min="<?= date('Y-m-d') ?>" value="<?= e($fecha) ?>"><button class="btn btn-secondary">Ver horas</button></form>
<?php if ($fecha): ?>
<form method="post">
  <?php foreach ($libres as $h): ?><label class="btn btn-outline-success m-1"><input type="radio" name="hora" value="<?= $h ?>" required> <?= $h ?></label><?php endforeach; ?>
  <?php if ($libres): ?><div><button class="btn btn-success mt-2">Reprogramar</button></div><?php else: ?><p class="text-muted">Sin horas disponibles.</p><?php endif; ?>
</form>
<?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php';
