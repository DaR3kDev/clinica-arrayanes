<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Crear cuenta';
$eps = consulta('SELECT id, nombre FROM eps ORDER BY nombre');
$errores = [];
$d = $_POST;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['tipo_documento', 'numero_documento', 'nombres', 'apellidos', 'fecha_nacimiento', 'sexo', 'correo', 'eps_id', 'clave'] as $c)
        if (trim($d[$c] ?? '') === '') $errores[] = "El campo $c es obligatorio.";
    if (($d['clave'] ?? '') !== ($d['clave2'] ?? '')) $errores[] = 'Las contraseñas no coinciden.';
    if (fila('SELECT id FROM usuarios WHERE usuario = ?', [$d['numero_documento'] ?? ''])) $errores[] = 'Ya existe una cuenta con ese documento.';
    // I-09: si el documento ya tiene ficha, se exige que la fecha de nacimiento coincida para no tomar la cuenta de otro
    $pexist = fila('SELECT id, usuario_id, fecha_nacimiento FROM pacientes WHERE numero_documento = ?', [$d['numero_documento'] ?? '']);
    if ($pexist && $pexist['usuario_id'] === null && ($d['fecha_nacimiento'] ?? '') !== $pexist['fecha_nacimiento'])
        $errores[] = 'Los datos no coinciden con el registro. Acérquese a admisiones.';
    if (!$errores) {
        db()->beginTransaction();
        $uid = ejecutar('INSERT INTO usuarios (usuario, correo, clave, rol_id, activo) VALUES (?, ?, ?, 1, 1)',
            [$d['numero_documento'], $d['correo'], password_hash($d['clave'], PASSWORD_DEFAULT)]);
        $p = fila('SELECT id FROM pacientes WHERE numero_documento = ?', [$d['numero_documento']]);
        if ($p) {
            ejecutar('UPDATE pacientes SET usuario_id = ?, correo = ?, telefono = ?, direccion = ? WHERE id = ?',
                [$uid, $d['correo'], $d['telefono'], $d['direccion'], $p['id']]);
        } else {
            ejecutar('INSERT INTO pacientes (usuario_id, tipo_documento, numero_documento, nombres, apellidos, fecha_nacimiento, sexo, telefono, correo, direccion, eps_id)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$uid, $d['tipo_documento'], $d['numero_documento'], $d['nombres'], $d['apellidos'], $d['fecha_nacimiento'], $d['sexo'], $d['telefono'], $d['correo'], $d['direccion'], $d['eps_id']]);
        }
        db()->commit();
        flash('Cuenta creada. Ya puede ingresar con su número de documento.');
        redirigir('login.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="card"><div class="card-header">Crear cuenta de paciente</div><div class="card-body">
<?php foreach ($errores as $er): ?><div class="alert alert-danger py-1"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="row">
  <div class="form-group col-md-3"><label>Tipo de documento</label><select class="form-control" name="tipo_documento"><?php foreach (['CC', 'TI', 'CE', 'PA'] as $t): ?><option <?= ($d['tipo_documento'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-3"><label>Número de documento</label><input class="form-control" name="numero_documento" value="<?= e($d['numero_documento'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Nombres</label><input class="form-control" name="nombres" value="<?= e($d['nombres'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Apellidos</label><input class="form-control" name="apellidos" value="<?= e($d['apellidos'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Fecha de nacimiento</label><input class="form-control" type="date" name="fecha_nacimiento" value="<?= e($d['fecha_nacimiento'] ?? '') ?>"></div>
  <div class="form-group col-md-2"><label>Sexo</label><select class="form-control" name="sexo"><option value="F">F</option><option value="M">M</option></select></div>
  <div class="form-group col-md-3"><label>Teléfono</label><input class="form-control" name="telefono" value="<?= e($d['telefono'] ?? '') ?>"></div>
  <div class="form-group col-md-4"><label>Correo</label><input class="form-control" type="email" name="correo" value="<?= e($d['correo'] ?? '') ?>"></div>
  <div class="form-group col-md-6"><label>Dirección</label><input class="form-control" name="direccion" value="<?= e($d['direccion'] ?? '') ?>"></div>
  <div class="form-group col-md-6"><label>EPS</label><select class="form-control" name="eps_id"><?php foreach ($eps as $x): ?><option value="<?= $x['id'] ?>"><?= e($x['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-3"><label>Contraseña</label><input class="form-control" type="password" name="clave"></div>
  <div class="form-group col-md-3"><label>Repetir contraseña</label><input class="form-control" type="password" name="clave2"></div>
  <div class="col-12"><button class="btn btn-success">Crear cuenta</button></div>
</form>
</div></div>
<?php require __DIR__ . '/includes/footer.php';
