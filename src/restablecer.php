<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Restablecer contraseña';
$token = $_GET['token'] ?? '';
$u = $token ? fila('SELECT id FROM usuarios WHERE token_recuperacion = ?', [$token]) : null;
if (!$u) { flash('El enlace no es válido.', 'danger'); redirigir('login.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['clave'] ?? '') === '' || $_POST['clave'] !== ($_POST['clave2'] ?? '')) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        ejecutar('UPDATE usuarios SET clave = ?, token_recuperacion = NULL WHERE id = ?', [md5($_POST['clave']), $u['id']]);
        flash('Contraseña actualizada. Ya puede ingresar.');
        redirigir('login.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-header">Nueva contraseña</div><div class="card-body">
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <div class="form-group"><label>Nueva contraseña</label><input class="form-control" type="password" name="clave"></div>
  <div class="form-group"><label>Repetir contraseña</label><input class="form-control" type="password" name="clave2"></div>
  <button class="btn btn-success">Guardar</button>
</form>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php';
