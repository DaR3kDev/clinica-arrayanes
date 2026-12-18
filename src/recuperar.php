<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Recuperar contraseña';
$enviado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $u = fila('SELECT id FROM usuarios WHERE correo = ?', [$correo]);
    if ($u) {
        // I-10: token aleatorio (no derivado del correo), guardado con hash y con vencimiento de 1 hora
        $token = bin2hex(random_bytes(32));
        ejecutar('UPDATE usuarios SET token_recuperacion = ?, token_expira = ? WHERE id = ?',
            [hash('sha256', $token), date('Y-m-d H:i:s', time() + 3600), $u['id']]);
        $enlace = (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . base_url('restablecer.php?token=' . $token);
        @file_put_contents(RUTA_CORREOS, date('c') . " PARA: $correo | Restablezca su contraseña: $enlace\n", FILE_APPEND);
    }
    // I-10: siempre el mismo mensaje, no revela si el correo existe
    $enviado = true;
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
