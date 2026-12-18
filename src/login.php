<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Ingresar';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $u = fila('SELECT u.*, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE u.usuario = ?', [$usuario]);
    if (!$u) {
        $error = 'El usuario no existe.';
    } elseif ($u['clave'] !== md5($clave)) {
        $error = 'La contraseña es incorrecta.';
    } elseif (!$u['activo']) {
        $error = 'El usuario está inactivo.';
    } else {
        $nombre = $u['usuario'];
        if ($u['rol'] === 'paciente' && ($p = fila('SELECT nombres, apellidos FROM pacientes WHERE usuario_id = ?', [$u['id']]))) $nombre = $p['nombres'] . ' ' . $p['apellidos'];
        if ($u['rol'] === 'medico' && ($m = fila('SELECT nombres, apellidos FROM medicos WHERE usuario_id = ?', [$u['id']]))) $nombre = 'Dr(a). ' . $m['nombres'] . ' ' . $m['apellidos'];
        $_SESSION['usuario'] = ['id' => (int) $u['id'], 'usuario' => $u['usuario'], 'rol' => $u['rol'], 'nombre' => $nombre];
        ejecutar('UPDATE usuarios SET ultimo_acceso = ? WHERE id = ?', [date('Y-m-d H:i:s'), $u['id']]);
        redirigir('panel.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5">
  <div class="card"><div class="card-header">Ingresar a <?= APP_NOMBRE ?></div><div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group"><label>Usuario (pacientes: número de documento)</label><input class="form-control" name="usuario" value="<?= e($_POST['usuario'] ?? '') ?>" autofocus></div>
      <div class="form-group"><label>Contraseña</label><input class="form-control" type="password" name="clave"></div>
      <button class="btn btn-success btn-block">Ingresar</button>
    </form>
    <div class="mt-3 d-flex justify-content-between"><a href="recuperar.php">¿Olvidó su contraseña?</a><a href="registro.php">Crear cuenta</a></div>
  </div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php';
