<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('admisiones');
$id = (int) ($_GET['id'] ?? 0);
$p = $id ? fila('SELECT * FROM pacientes WHERE id = ?', [$id]) : [];
$titulo = $id ? 'Editar paciente' : 'Nuevo paciente';
$campos = ['tipo_documento', 'numero_documento', 'nombres', 'apellidos', 'fecha_nacimiento', 'sexo', 'telefono', 'correo', 'direccion', 'eps_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = array_map(fn($c) => trim($_POST[$c] ?? ''), $campos);
    // I-18: validación en el servidor, no solo en el navegador
    $errores = [];
    if ($v[1] === '' || $v[2] === '' || $v[3] === '') $errores[] = 'los campos obligatorios';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v[4]) || $v[4] > date('Y-m-d')) $errores[] = 'una fecha de nacimiento válida';
    if (!in_array($v[5], ['F', 'M'], true)) $errores[] = 'el sexo (F o M)';
    if ($v[7] !== '' && !filter_var($v[7], FILTER_VALIDATE_EMAIL)) $errores[] = 'un correo válido';
    if (!ctype_digit($v[9]) || !fila('SELECT id FROM eps WHERE id = ?', [$v[9]])) $errores[] = 'una EPS válida';
    $dup = fila('SELECT id FROM pacientes WHERE numero_documento = ? AND id <> ?', [$v[1], $id]);
    if ($errores) {
        flash('Revise ' . implode(', ', $errores) . '.', 'danger');
    } elseif ($dup) {
        flash('Ya existe un paciente con ese documento.', 'danger');
    } elseif ($id) {
        ejecutar('UPDATE pacientes SET ' . implode(' = ?, ', $campos) . ' = ? WHERE id = ?', [...$v, $id]);
        flash('Paciente actualizado.');
        redirigir('admisiones/pacientes.php?q=' . urlencode($v[1]));
    } else {
        ejecutar('INSERT INTO pacientes (' . implode(', ', $campos) . ') VALUES (' . rtrim(str_repeat('?, ', count($campos)), ', ') . ')', $v);
        flash('Paciente registrado.');
        redirigir('admisiones/pacientes.php?q=' . urlencode($v[1]));
    }
    $p = array_combine($campos, $v);
}
$eps = consulta('SELECT id, nombre FROM eps ORDER BY nombre');
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header"><?= e($titulo) ?></div><div class="card-body">
<form method="post" class="row">
  <div class="form-group col-md-2"><label>Tipo</label><select class="form-control" name="tipo_documento"><?php foreach (['CC', 'TI', 'RC', 'CE', 'PA'] as $t): ?><option <?= ($p['tipo_documento'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-3"><label>Número de documento</label><input class="form-control" name="numero_documento" required value="<?= e($p['numero_documento'] ?? '') ?>"></div>
  <div class="form-group col-md-4"><label>Nombres</label><input class="form-control" name="nombres" required value="<?= e($p['nombres'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Apellidos</label><input class="form-control" name="apellidos" required value="<?= e($p['apellidos'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Fecha de nacimiento</label><input class="form-control" type="date" name="fecha_nacimiento" required value="<?= e($p['fecha_nacimiento'] ?? '') ?>"></div>
  <div class="form-group col-md-2"><label>Sexo</label><select class="form-control" name="sexo"><?php foreach (['F', 'M'] as $s): ?><option <?= ($p['sexo'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-3"><label>Teléfono</label><input class="form-control" name="telefono" value="<?= e($p['telefono'] ?? '') ?>"></div>
  <div class="form-group col-md-4"><label>Correo</label><input class="form-control" name="correo" value="<?= e($p['correo'] ?? '') ?>"></div>
  <div class="form-group col-md-8"><label>Dirección</label><input class="form-control" name="direccion" value="<?= e($p['direccion'] ?? '') ?>"></div>
  <div class="form-group col-md-4"><label>EPS</label><select class="form-control" name="eps_id"><?php foreach ($eps as $x): ?><option value="<?= $x['id'] ?>" <?= ($p['eps_id'] ?? 0) == $x['id'] ? 'selected' : '' ?>><?= e($x['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><button class="btn btn-success">Guardar</button> <a class="btn btn-link" href="pacientes.php">Volver</a></div>
</form></div></div>
<?php require __DIR__ . '/../includes/footer.php';
