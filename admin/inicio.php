<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('administrador');
$titulo = 'Administración';
$hoy = date('Y-m-d');
$stats = [
    'Pacientes' => fila('SELECT COUNT(*) n FROM pacientes')['n'],
    'Usuarios activos' => fila('SELECT COUNT(*) n FROM usuarios WHERE activo = 1')['n'],
    'Citas hoy' => fila('SELECT COUNT(*) n FROM citas WHERE fecha = ?', [$hoy])['n'],
    'Citas programadas' => fila("SELECT COUNT(*) n FROM citas WHERE estado = 'programada' AND fecha >= ?", [$hoy])['n'],
    'Resultados cargados' => fila('SELECT COUNT(*) n FROM resultados_laboratorio')['n'],
    'Autorizaciones pendientes' => fila("SELECT COUNT(*) n FROM autorizaciones WHERE estado = 'solicitada'")['n'],
];
$accesos = consulta('SELECT u.usuario, r.nombre AS rol, u.ultimo_acceso FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE u.ultimo_acceso IS NOT NULL ORDER BY u.ultimo_acceso DESC LIMIT 8');
require __DIR__ . '/../includes/header.php';
?>
<h3>Panel de administración</h3>
<div class="row"><?php foreach ($stats as $k => $v): ?><div class="col-md-4"><div class="card p-3"><div class="stat"><?= $v ?></div><?= e($k) ?></div></div><?php endforeach; ?></div>
<div class="card"><div class="card-header">Últimos accesos</div><table class="table table-sm mb-0"><thead><tr><th>Usuario</th><th>Rol</th><th>Último acceso</th></tr></thead><tbody>
<?php foreach ($accesos as $a): ?><tr><td><?= e($a['usuario']) ?></td><td><?= e($a['rol']) ?></td><td><?= e($a['ultimo_acceso']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
