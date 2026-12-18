<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('administrador');
$titulo = 'Usuarios';
$roles = consulta('SELECT * FROM roles ORDER BY id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifica(); // I-15: protección CSRF en las acciones de usuarios
    if (isset($_POST['crear'])) {
        if (fila('SELECT id FROM usuarios WHERE usuario = ?', [$_POST['usuario']])) flash('Ese nombre de usuario ya existe.', 'danger');
        else {
            ejecutar('INSERT INTO usuarios (usuario, correo, clave, rol_id, activo) VALUES (?, ?, ?, ?, 1)', [$_POST['usuario'], $_POST['correo'], password_hash($_POST['clave'], PASSWORD_DEFAULT), $_POST['rol_id']]);
            flash('Usuario creado.');
        }
    } elseif (isset($_POST['estado'])) {
        ejecutar('UPDATE usuarios SET activo = 1 - activo WHERE id = ?', [$_POST['estado']]);
        flash('Estado actualizado.');
    } elseif (isset($_POST['restablecer'])) {
        // I-14: contraseña temporal aleatoria y distinta cada vez (no una fija escrita en el código)
        $temp = bin2hex(random_bytes(4));
        ejecutar('UPDATE usuarios SET clave = ? WHERE id = ?', [password_hash($temp, PASSWORD_DEFAULT), $_POST['restablecer']]);
        flash('Contraseña temporal: ' . $temp . ' — el usuario debe cambiarla al ingresar.');
    }
    redirigir('admin/usuarios.php?rol=' . urlencode($_GET['rol'] ?? ''));
}
$rol = $_GET['rol'] ?? '';
$lista = $rol !== '' ? consulta('SELECT u.*, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE u.rol_id = ? ORDER BY u.usuario', [$rol])
                     : consulta("SELECT u.*, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE r.nombre <> 'paciente' ORDER BY r.id, u.usuario");
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Crear usuario del personal</div><div class="card-body">
<form method="post" class="form-row align-items-end"><input type="hidden" name="crear" value="1"><?= csrf_campo() ?>
  <div class="col-md-3"><label>Usuario</label><input class="form-control" name="usuario" required></div>
  <div class="col-md-3"><label>Correo</label><input class="form-control" type="email" name="correo" required></div>
  <div class="col-md-2"><label>Contraseña</label><input class="form-control" name="clave" required></div>
  <div class="col-md-2"><label>Rol</label><select class="form-control" name="rol_id"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['nombre']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><button class="btn btn-success btn-block">Crear</button></div>
</form></div></div>
<div class="card"><div class="card-header">
  <a class="btn btn-sm <?= $rol === '' ? 'btn-success' : 'btn-outline-success' ?>" href="?">Personal</a>
  <?php foreach ($roles as $r): ?><a class="btn btn-sm <?= $rol == $r['id'] ? 'btn-success' : 'btn-outline-success' ?>" href="?rol=<?= $r['id'] ?>"><?= e($r['nombre']) ?></a> <?php endforeach; ?></div>
<table class="table table-sm mb-0"><thead><tr><th>Usuario</th><th>Correo</th><th>Rol</th><th>Último acceso</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $x): ?>
<tr><td><?= e($x['usuario']) ?></td><td><?= e($x['correo']) ?></td><td><?= e($x['rol']) ?></td><td><?= e($x['ultimo_acceso']) ?></td><td><?= $x['activo'] ? 'Activo' : 'Inactivo' ?></td>
<td><form method="post" class="d-inline"><?= csrf_campo() ?><button class="btn btn-sm btn-outline-secondary" name="estado" value="<?= $x['id'] ?>"><?= $x['activo'] ? 'Desactivar' : 'Activar' ?></button>
<button class="btn btn-sm btn-outline-danger" name="restablecer" value="<?= $x['id'] ?>">Restablecer clave</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
