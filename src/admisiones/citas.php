<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('admisiones');
$titulo = 'Asignar cita';
$pac = (int) ($_GET['paciente'] ?? 0);
$med = (int) ($_GET['medico'] ?? 0);
$fecha = $_GET['fecha'] ?? '';
$doc = trim($_GET['documento'] ?? '');
if ($doc !== '' && ($x = fila('SELECT id FROM pacientes WHERE numero_documento = ?', [$doc]))) $pac = (int) $x['id'];
$paciente = $pac ? fila('SELECT p.*, e.nombre AS eps FROM pacientes p JOIN eps e ON e.id = p.eps_id WHERE p.id = ?', [$pac]) : null;
$medicos = consulta('SELECT m.*, e.nombre AS especialidad FROM medicos m JOIN especialidades e ON e.id = m.especialidad_id ORDER BY e.nombre, m.apellidos');
$medico = $med ? fila('SELECT * FROM medicos WHERE id = ?', [$med]) : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $paciente && $medico) {
    $hora = $_POST['hora'] ?? '';
    if (!in_array($hora, franjas_libres($medico, $fecha), true)) {
        flash('La hora ya no está disponible.', 'danger');
    } else {
        ejecutar("INSERT INTO citas (paciente_id, medico_id, fecha, hora, estado, canal, creada_por) VALUES (?, ?, ?, ?, 'programada', 'ventanilla', ?)",
            [$paciente['id'], $medico['id'], $fecha, $hora . ':00', usuario()['id']]);
        flash('Cita asignada a ' . $paciente['nombres'] . ' para el ' . $fecha . ' a las ' . $hora . '.');
        redirigir('admisiones/inicio.php?fecha=' . urlencode($fecha));
    }
}
$libres = ($medico && $fecha) ? franjas_libres($medico, $fecha) : [];
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Asignar cita en ventanilla</div><div class="card-body">
<form method="get" class="form-row align-items-end">
  <?php if ($paciente): ?><input type="hidden" name="paciente" value="<?= $paciente['id'] ?>"><?php endif; ?>
  <div class="col-md-3"><label>Documento del paciente</label><input class="form-control" name="documento" value="<?= e($paciente['numero_documento'] ?? $doc) ?>"></div>
  <div class="col-md-4"><label>Médico</label><select class="form-control" name="medico"><option value="">Seleccione…</option>
    <?php foreach ($medicos as $m): ?><option value="<?= $m['id'] ?>" <?= $m['id'] == $med ? 'selected' : '' ?>><?= e($m['especialidad'] . ' - ' . $m['nombres'] . ' ' . $m['apellidos'] . ' (' . $m['horario'] . ')') ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label>Fecha</label><input class="form-control" type="date" name="fecha" min="<?= date('Y-m-d') ?>" value="<?= e($fecha) ?>"></div>
  <div class="col-md-2"><button class="btn btn-secondary btn-block">Buscar horas</button></div>
</form>
<?php if ($doc !== '' && !$paciente): ?><div class="alert alert-warning mt-3">No existe un paciente con ese documento. <a href="paciente_form.php">Registrarlo</a></div><?php endif; ?>
<?php if ($paciente): ?><p class="mt-3 mb-0">Paciente: <strong><?= e($paciente['nombres'] . ' ' . $paciente['apellidos']) ?></strong> · <?= e($paciente['eps']) ?></p><?php endif; ?>
<?php if ($paciente && $medico && $fecha): ?>
  <hr><form method="post">
  <?php foreach ($libres as $h): ?><label class="btn btn-outline-success m-1"><input type="radio" name="hora" value="<?= $h ?>" required> <?= $h ?></label><?php endforeach; ?>
  <?php if ($libres): ?><div><button class="btn btn-success mt-2">Asignar</button></div><?php else: ?><p class="text-muted">Sin horas disponibles ese día.</p><?php endif; ?>
  </form>
<?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php';
