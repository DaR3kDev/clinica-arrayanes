<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Recuperar contraseña';
$enviado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $u = fila('SELECT id FROM usuarios WHERE correo = ?', [$correo]);
    if ($u) {
        $token = md5($correo);
        ejecutar('UPDATE usuarios SET token_recuperacion = ? WHERE id = ?', [$token, $u['id']]);
        $enlace = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . base_url('restablecer.php?token=' . $token);
        @file_put_contents(RUTA_CORREOS, date('c') . " PARA: $correo | Restablezca su contraseña: $enlace\n", FILE_APPEND);
        $enviado = true;
    } else {
        $error = 'No hay ninguna cuenta registrada con ese correo.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-header">Recuperar contraseña</div><div class="card-body">
<?php if ($enviado): ?>
  <div class="alert alert-success">Le enviamos a su correo un enlace para restablecer la contraseña.</div>
<?php else: ?>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><div class="form-group"><label>Correo registrado</label><input class="form-control" type="email" name="correo"></div><button class="btn btn-success">Enviar enlace</button></form>
<?php endif; ?>
</div></div></div></div>
<?php require __DIR__ . '/includes/footer.php';
