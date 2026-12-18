<?php
require_once __DIR__ . '/includes/auth.php';
$u = requiere_login();
$titulo = 'Cambiar contraseña';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = fila('SELECT clave FROM usuarios WHERE id = ?', [$u['id']]);
    if (!clave_ok($_POST['actual'] ?? '', $actual['clave'], (int) $u['id'])) $error = 'La contraseña actual no es correcta.';
    elseif (($_POST['nueva'] ?? '') === '' || $_POST['nueva'] !== ($_POST['nueva2'] ?? '')) $error = 'Las contraseñas nuevas no coinciden.';
    else {
        ejecutar('UPDATE usuarios SET clave = ? WHERE id = ?', [password_hash($_POST['nueva'], PASSWORD_DEFAULT), $u['id']]);
        flash('Contraseña actualizada.');
        redirigir('panel.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-header">Cambiar contraseña</div><div class="card-body">
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <div class="form-group"><label>Contraseña actual</label><input class="form-control" type="password" name="actual"></div>
  <div class="form-group"><label>Nueva contraseña</label><input class="form-control" type="password" name="nueva"></div>
  <div class="form-group"><label>Repetir nueva contraseña</label><input class="form-control" type="password" name="nueva2"></div>
  <button class="btn btn-success">Guardar</button>
</form>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php';
