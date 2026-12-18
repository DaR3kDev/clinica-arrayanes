<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Restablecer contraseña';
$token = $_GET['token'] ?? '';
// I-10: el token se busca por su hash y debe no haber vencido
$u = $token ? fila('SELECT id FROM usuarios WHERE token_recuperacion = ? AND token_expira > ?', [hash('sha256', $token), date('Y-m-d H:i:s')]) : null;
if (!$u) { flash('El enlace no es válido o ya venció.', 'danger'); redirigir('login.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['clave'] ?? '') === '' || $_POST['clave'] !== ($_POST['clave2'] ?? '')) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        // token de un solo uso: se borra al cambiar la contraseña
        ejecutar('UPDATE usuarios SET clave = ?, token_recuperacion = NULL, token_expira = NULL WHERE id = ?', [password_hash($_POST['clave'], PASSWORD_DEFAULT), $u['id']]);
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
