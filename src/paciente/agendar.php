<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Agendar cita';
$esp = (int) ($_GET['especialidad'] ?? 0);
$med = (int) ($_GET['medico'] ?? 0);
$fecha = $_GET['fecha'] ?? '';
$especialidades = consulta('SELECT * FROM especialidades ORDER BY nombre');
$medicos = $esp ? consulta('SELECT * FROM medicos WHERE especialidad_id = ? ORDER BY apellidos', [$esp]) : [];
$medico = $med ? fila('SELECT * FROM medicos WHERE id = ?', [$med]) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $medico) {
    $hora = $_POST['hora'] ?? '';
    $pendiente = fila("SELECT c.id FROM citas c JOIN medicos m ON m.id = c.medico_id WHERE c.paciente_id = ? AND m.especialidad_id = ? AND c.estado = 'programada' AND c.fecha >= ?",
        [$p['id'], $medico['especialidad_id'], date('Y-m-d')]);
    if ($pendiente) {
        flash('Ya tiene una cita programada en esta especialidad. Cancélela o reprográmela.', 'warning');
    } elseif (!in_array($hora, franjas_libres($medico, $fecha), true)) {
        flash('La hora elegida ya no está disponible.', 'danger');
    } else {
        ejecutar("INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, canal, creada_por) VALUES (?, ?, ?, ?, 'programada', 'web', ?)",
            [$p['id'], $medico['id'], $fecha, $hora . ':00', usuario()['id']]);
        flash("Cita agendada para el $fecha a las $hora.");
        redirigir('paciente/citas.php');
    }
}
$libres = ($medico && $fecha) ? franjas_libres($medico, $fecha) : [];
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Agendar cita</div><div class="card-body">
<form method="get" class="form-row align-items-end">
  <div class="col-md-4"><label>Especialidad</label><select class="form-control" name="especialidad" onchange="this.form.submit()"><option value="">Seleccione…</option>
    <?php foreach ($especialidades as $x): ?><option value="<?= $x['id'] ?>" <?= $x['id'] == $esp ? 'selected' : '' ?>><?= e($x['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-4"><label>Médico</label><select class="form-control" name="medico" onchange="this.form.submit()"><option value="">Seleccione…</option>
    <?php foreach ($medicos as $x): ?><option value="<?= $x['id'] ?>" <?= $x['id'] == $med ? 'selected' : '' ?>><?= e($x['nombres'] . ' ' . $x['apellidos'] . ' (' . $x['horario'] . ')') ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label>Fecha</label><input class="form-control" type="date" name="fecha" min="<?= date('Y-m-d') ?>" value="<?= e($fecha) ?>"></div>
  <div class="col-md-1"><button class="btn btn-secondary btn-block">Ver</button></div>
</form>
<?php if ($medico && $fecha): ?>
  <hr><h6>Horas disponibles el <?= e($fecha) ?></h6>
  <?php if (!$libres): ?><p class="text-muted">No hay horas disponibles ese día. El médico atiende <?= e($medico['horario']) ?>.</p><?php endif; ?>
  <form method="post">
    <?php foreach ($libres as $h): ?>
      <label class="btn btn-outline-success m-1"><input type="radio" name="hora" value="<?= $h ?>" required> <?= $h ?></label>
    <?php endforeach; ?>
    <?php if ($libres): ?><div><button class="btn btn-success mt-2">Confirmar cita</button></div><?php endif; ?>
  </form>
<?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php';
