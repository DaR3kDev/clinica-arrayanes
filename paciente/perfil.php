<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Mis datos';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ejecutar('UPDATE pacientes SET telefono = ?, correo = ?, direccion = ?, eps_id = ? WHERE id = ?',
        [$_POST['telefono'], $_POST['correo'], $_POST['direccion'], $_POST['eps_id'], $p['id']]);
    ejecutar('UPDATE usuarios SET correo = ? WHERE id = ?', [$_POST['correo'], usuario()['id']]);
    flash('Datos actualizados.');
    redirigir('paciente/perfil.php');
}
$eps = consulta('SELECT id, nombre FROM eps ORDER BY nombre');
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Mis datos</div><div class="card-body">
<form method="post" class="row">
  <div class="form-group col-md-4"><label>Nombre</label><input class="form-control" value="<?= e($p['nombres'] . ' ' . $p['apellidos']) ?>" disabled></div>
  <div class="form-group col-md-4"><label>Documento</label><input class="form-control" value="<?= e($p['tipo_documento'] . ' ' . $p['numero_documento']) ?>" disabled></div>
  <div class="form-group col-md-4"><label>Fecha de nacimiento</label><input class="form-control" value="<?= e($p['fecha_nacimiento']) ?>" disabled></div>
  <div class="form-group col-md-4"><label>Teléfono</label><input class="form-control" name="telefono" value="<?= e($p['telefono']) ?>"></div>
  <div class="form-group col-md-4"><label>Correo</label><input class="form-control" type="email" name="correo" value="<?= e($p['correo']) ?>"></div>
  <div class="form-group col-md-4"><label>EPS</label><select class="form-control" name="eps_id"><?php foreach ($eps as $x): ?><option value="<?= $x['id'] ?>" <?= $x['id'] == $p['eps_id'] ? 'selected' : '' ?>><?= e($x['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-12"><label>Dirección</label><input class="form-control" name="direccion" value="<?= e($p['direccion']) ?>"></div>
  <div class="col-12"><button class="btn btn-success">Guardar</button></div>
</form></div></div>
<?php require __DIR__ . '/../includes/footer.php';
