<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('administrador');
$titulo = 'Médicos';
$esp = consulta('SELECT * FROM especialidades ORDER BY nombre');
$horarios = ['L-V 07:00-13:00', 'L-V 13:00-19:00', 'L-S 07:00-12:00', 'L-V 08:00-14:00'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id) {
        ejecutar('UPDATE medicos SET nombres = ?, apellidos = ?, registro_medico = ?, especialidad_id = ?, consultorio = ?, horario = ? WHERE id = ?',
            [$_POST['nombres'], $_POST['apellidos'], $_POST['registro_medico'], $_POST['especialidad_id'], $_POST['consultorio'], $_POST['horario'], $id]);
        flash('Médico actualizado.');
    } else {
        if (fila('SELECT id FROM usuarios WHERE usuario = ?', [$_POST['usuario']])) { flash('Ese usuario ya existe.', 'danger'); redirigir('admin/medicos.php'); }
        db()->beginTransaction();
        $uid = ejecutar('INSERT INTO usuarios (usuario, correo, clave, rol_id, activo) VALUES (?, ?, ?, 3, 1)', [$_POST['usuario'], $_POST['correo'], md5($_POST['clave'])]);
        ejecutar('INSERT INTO medicos (usuario_id, nombres, apellidos, registro_medico, especialidad_id, consultorio, horario) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$uid, $_POST['nombres'], $_POST['apellidos'], $_POST['registro_medico'], $_POST['especialidad_id'], $_POST['consultorio'], $_POST['horario']]);
        db()->commit();
        flash('Médico creado con su usuario.');
    }
    redirigir('admin/medicos.php');
}
$edit = isset($_GET['id']) ? fila('SELECT * FROM medicos WHERE id = ?', [$_GET['id']]) : null;
$lista = consulta('SELECT m.*, e.nombre AS especialidad, u.usuario FROM medicos m JOIN especialidades e ON e.id = m.especialidad_id JOIN usuarios u ON u.id = m.usuario_id ORDER BY e.nombre, m.apellidos');
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header"><?= $edit ? 'Editar médico' : 'Nuevo médico' ?></div><div class="card-body">
<form method="post" class="row"><input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <div class="form-group col-md-3"><label>Nombres</label><input class="form-control" name="nombres" required value="<?= e($edit['nombres'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Apellidos</label><input class="form-control" name="apellidos" required value="<?= e($edit['apellidos'] ?? '') ?>"></div>
  <div class="form-group col-md-2"><label>Registro médico</label><input class="form-control" name="registro_medico" required value="<?= e($edit['registro_medico'] ?? '') ?>"></div>
  <div class="form-group col-md-2"><label>Especialidad</label><select class="form-control" name="especialidad_id"><?php foreach ($esp as $x): ?><option value="<?= $x['id'] ?>" <?= ($edit['especialidad_id'] ?? 0) == $x['id'] ? 'selected' : '' ?>><?= e($x['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-2"><label>Consultorio</label><input class="form-control" name="consultorio" required value="<?= e($edit['consultorio'] ?? '') ?>"></div>
  <div class="form-group col-md-3"><label>Horario</label><select class="form-control" name="horario"><?php foreach ($horarios as $h): ?><option <?= ($edit['horario'] ?? '') === $h ? 'selected' : '' ?>><?= $h ?></option><?php endforeach; ?></select></div>
  <?php if (!$edit): ?>
  <div class="form-group col-md-3"><label>Usuario</label><input class="form-control" name="usuario" required></div>
  <div class="form-group col-md-3"><label>Correo</label><input class="form-control" type="email" name="correo" required></div>
  <div class="form-group col-md-3"><label>Contraseña inicial</label><input class="form-control" name="clave" required></div>
  <?php endif; ?>
  <div class="col-12"><button class="btn btn-success">Guardar</button> <?php if ($edit): ?><a class="btn btn-link" href="medicos.php">Cancelar</a><?php endif; ?></div>
</form></div></div>
<div class="card"><table class="table table-sm mb-0"><thead><tr><th>Médico</th><th>Especialidad</th><th>Registro</th><th>Consultorio</th><th>Horario</th><th>Usuario</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $m): ?><tr><td><?= e($m['nombres'] . ' ' . $m['apellidos']) ?></td><td><?= e($m['especialidad']) ?></td><td><?= e($m['registro_medico']) ?></td><td><?= e($m['consultorio']) ?></td><td><?= e($m['horario']) ?></td><td><?= e($m['usuario']) ?></td>
<td><a class="btn btn-sm btn-outline-primary" href="?id=<?= $m['id'] ?>">Editar</a></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
