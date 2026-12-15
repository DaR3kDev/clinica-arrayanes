<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('medico');
$m = medico_actual();
$c = fila('SELECT c.*, p.nombres, p.apellidos, p.numero_documento, p.fecha_nacimiento, p.sexo FROM citas c JOIN pacientes p ON p.id = c.paciente_id
    WHERE c.id = ? AND c.medico_id = ?', [$_GET['cita'] ?? 0, $m['id']]);
if (!$c) { flash('Cita no encontrada.', 'danger'); redirigir('medico/inicio.php'); }
$titulo = 'Consulta';
$h = fila('SELECT * FROM historias_clinicas WHERE cita_id = ?', [$c['id']]);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$h && $c['estado'] === 'programada') {
    db()->beginTransaction();
    $hid = ejecutar('INSERT INTO historias_clinicas (cita_id, paciente_id, medico_id, fecha, motivo, enfermedad_actual, antecedentes, examen_fisico, plan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$c['id'], $c['paciente_id'], $m['id'], date('Y-m-d H:i:s'), $_POST['motivo'], $_POST['enfermedad_actual'], $_POST['antecedentes'], $_POST['examen_fisico'], $_POST['plan']]);
    foreach ($_POST['dx_codigo'] ?? [] as $i => $cod) {
        if (trim($cod) === '') continue;
        ejecutar('INSERT INTO diagnosticos (historia_id, codigo_cie10, descripcion, tipo) VALUES (?, ?, ?, ?)', [$hid, strtoupper(trim($cod)), $_POST['dx_desc'][$i], $i === 0 ? 'principal' : 'relacionado']);
    }
    foreach ($_POST['med'] ?? [] as $i => $med) {
        if (trim($med) === '') continue;
        ejecutar('INSERT INTO formulas (historia_id, medicamento, dosis, frecuencia, duracion) VALUES (?, ?, ?, ?, ?)', [$hid, $med, $_POST['dosis'][$i], $_POST['frecuencia'][$i], $_POST['duracion'][$i]]);
    }
    ejecutar("UPDATE citas SET estado = 'atendida' WHERE id = ?", [$c['id']]);
    db()->commit();
    flash('Consulta registrada.');
    redirigir('medico/atender.php?cita=' . $c['id']);
}
$dx = $h ? consulta('SELECT * FROM diagnosticos WHERE historia_id = ?', [$h['id']]) : [];
$fx = $h ? consulta('SELECT * FROM formulas WHERE historia_id = ?', [$h['id']]) : [];
require __DIR__ . '/../includes/header.php';
?>
<h3>Consulta · <?= e($c['nombres'] . ' ' . $c['apellidos']) ?></h3>
<p class="text-muted"><?= e($c['numero_documento']) ?> · <?= edad($c['fecha_nacimiento']) ?> años · <?= e($c['sexo']) ?> · Cita <?= e($c['fecha'] . ' ' . substr($c['hora'], 0, 5)) ?>
 · <a href="historia.php?paciente=<?= $c['paciente_id'] ?>">Ver historia completa</a></p>
<?php if ($h): ?>
  <div class="card"><div class="card-header">Registro de la consulta (<?= e($h['fecha']) ?>)</div><div class="card-body">
  <?php foreach (['motivo' => 'Motivo', 'enfermedad_actual' => 'Enfermedad actual', 'antecedentes' => 'Antecedentes', 'examen_fisico' => 'Examen físico', 'plan' => 'Plan'] as $k => $l): ?>
    <p><strong><?= $l ?>:</strong> <?= nl2br(e($h[$k])) ?></p><?php endforeach; ?>
  <p><strong>Diagnósticos:</strong></p><ul><?php foreach ($dx as $d): ?><li><?= e($d['codigo_cie10'] . ' ' . $d['descripcion'] . ' (' . $d['tipo'] . ')') ?></li><?php endforeach; ?></ul>
  <?php if ($fx): ?><a class="btn btn-success" href="formula.php?historia=<?= $h['id'] ?>" target="_blank">Imprimir fórmula</a><?php endif; ?>
  </div></div>
<?php elseif ($c['estado'] !== 'programada'): ?>
  <div class="alert alert-secondary">La cita está en estado <?= e($c['estado']) ?>.</div>
<?php else: ?>
<form method="post" class="card"><div class="card-header">Registro de la consulta</div><div class="card-body">
  <div class="form-group"><label>Motivo de consulta</label><textarea class="form-control" name="motivo" rows="2" required></textarea></div>
  <div class="form-group"><label>Enfermedad actual</label><textarea class="form-control" name="enfermedad_actual" rows="3"></textarea></div>
  <div class="form-row"><div class="form-group col-md-6"><label>Antecedentes</label><textarea class="form-control" name="antecedentes" rows="2"></textarea></div>
  <div class="form-group col-md-6"><label>Examen físico</label><textarea class="form-control" name="examen_fisico" rows="2"></textarea></div></div>
  <h6>Diagnósticos (CIE-10)</h6>
  <?php for ($i = 0; $i < 3; $i++): ?><div class="form-row mb-1"><div class="col-md-2"><input class="form-control" name="dx_codigo[]" placeholder="Código" <?= $i ? '' : 'required' ?>></div><div class="col-md-10"><input class="form-control" name="dx_desc[]" placeholder="<?= $i ? 'Diagnóstico relacionado' : 'Diagnóstico principal' ?>"></div></div><?php endfor; ?>
  <h6 class="mt-3">Fórmula médica</h6>
  <?php for ($i = 0; $i < 4; $i++): ?><div class="form-row mb-1"><div class="col-md-4"><input class="form-control" name="med[]" placeholder="Medicamento"></div><div class="col-md-2"><input class="form-control" name="dosis[]" placeholder="Dosis"></div><div class="col-md-3"><input class="form-control" name="frecuencia[]" placeholder="Frecuencia"></div><div class="col-md-3"><input class="form-control" name="duracion[]" placeholder="Duración"></div></div><?php endfor; ?>
  <div class="form-group mt-3"><label>Plan</label><textarea class="form-control" name="plan" rows="2"></textarea></div>
  <button class="btn btn-success">Guardar y cerrar consulta</button>
</div></form>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php';
