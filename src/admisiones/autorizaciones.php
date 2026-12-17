<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('admisiones');
$titulo = 'Autorizaciones';
// Simulación del servicio web de la EPS: responde según el servicio y el régimen
function consultar_eps(array $a): array {
    $negados = ['Resonancia de rodilla'];
    if ($a['regimen'] === 'Particular') return ['negada', null];
    if (in_array($a['servicio'], $negados, true) && $a['regimen'] === 'Subsidiado') return ['negada', null];
    return ['aprobada', 'AUT-' . random_int(100000, 999999)];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nueva'])) {
        $p = fila('SELECT id, eps_id FROM pacientes WHERE numero_documento = ?', [trim($_POST['documento'])]);
        if (!$p) flash('No existe un paciente con ese documento.', 'danger');
        else {
            ejecutar("INSERT INTO autorizaciones (paciente_id, eps_id, servicio, estado, fecha_solicitud) VALUES (?, ?, ?, 'solicitada', ?)",
                [$p['id'], $p['eps_id'], $_POST['servicio'], date('Y-m-d')]);
            flash('Solicitud registrada.');
        }
    } elseif (isset($_POST['consultar'])) {
        $a = fila('SELECT a.*, e.regimen FROM autorizaciones a JOIN eps e ON e.id = a.eps_id WHERE a.id = ?', [$_POST['consultar']]);
        [$estado, $num] = consultar_eps($a);
        ejecutar('UPDATE autorizaciones SET estado = ?, numero_autorizacion = ?, fecha_respuesta = ? WHERE id = ?', [$estado, $num, date('Y-m-d'), $a['id']]);
        flash("Respuesta de la EPS: $estado" . ($num ? " ($num)" : ''));
    }
    redirigir('admisiones/autorizaciones.php');
}
$estado = $_GET['estado'] ?? 'solicitada';
$lista = consulta('SELECT a.*, p.nombres, p.apellidos, p.numero_documento, e.nombre AS eps FROM autorizaciones a
    JOIN pacientes p ON p.id = a.paciente_id JOIN eps e ON e.id = a.eps_id WHERE a.estado = ? ORDER BY a.fecha_solicitud DESC', [$estado]);
$servicios = ['Ecografía abdominal', 'Consulta con especialista en cardiología', 'Resonancia de rodilla', 'Terapia física (10 sesiones)', 'Electrocardiograma', 'Mamografía bilateral', 'Consulta con oftalmología', 'Radiografía de tórax'];
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Nueva solicitud de autorización</div><div class="card-body">
<form method="post" class="form-row align-items-end"><input type="hidden" name="nueva" value="1">
  <div class="col-md-3"><label>Documento del paciente</label><input class="form-control" name="documento" required></div>
  <div class="col-md-6"><label>Servicio</label><select class="form-control" name="servicio"><?php foreach ($servicios as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><button class="btn btn-success btn-block">Solicitar</button></div>
</form></div></div>
<div class="card"><div class="card-header">
  <?php foreach (['solicitada', 'aprobada', 'negada'] as $s): ?><a class="btn btn-sm <?= $s === $estado ? 'btn-success' : 'btn-outline-success' ?>" href="?estado=<?= $s ?>"><?= ucfirst($s) ?>s</a> <?php endforeach; ?></div>
<table class="table table-sm mb-0"><thead><tr><th>Fecha</th><th>Paciente</th><th>EPS</th><th>Servicio</th><th>N.º autorización</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $a): ?>
<tr><td><?= e($a['fecha_solicitud']) ?></td><td><?= e($a['nombres'] . ' ' . $a['apellidos'] . ' (' . $a['numero_documento'] . ')') ?></td><td><?= e($a['eps']) ?></td><td><?= e($a['servicio']) ?></td><td><?= e($a['numero_autorizacion']) ?></td>
<td><?php if ($a['estado'] === 'solicitada'): ?><form method="post" class="d-inline"><button class="btn btn-sm btn-outline-primary" name="consultar" value="<?= $a['id'] ?>">Consultar EPS</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$lista): ?><tr><td colspan="6" class="text-muted">Sin registros.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
