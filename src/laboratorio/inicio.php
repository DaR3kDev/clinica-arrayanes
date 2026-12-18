<?php
require_once __DIR__ . '/../includes/auth.php';
$u = requiere_rol('bacteriologo');
$titulo = 'Resultados';
$doc = trim($_GET['documento'] ?? '');
if ($doc !== '') {
    $lista = consulta('SELECT r.*, p.nombres, p.apellidos, p.numero_documento FROM resultados_laboratorio r JOIN pacientes p ON p.id = r.paciente_id
        WHERE p.numero_documento = ? ORDER BY r.fecha DESC', [$doc]);
} else {
    $lista = consulta('SELECT r.*, p.nombres, p.apellidos, p.numero_documento FROM resultados_laboratorio r JOIN pacientes p ON p.id = r.paciente_id
        WHERE r.bacteriologo_id = ? ORDER BY r.fecha DESC, r.id DESC LIMIT 50', [$u['id']]);
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header d-flex justify-content-between"><?= $doc !== '' ? 'Resultados del paciente ' . e($doc) : 'Mis últimos resultados cargados' ?> <a class="btn btn-sm btn-success" href="cargar.php">Cargar resultado</a></div><div class="card-body">
<form class="form-inline mb-3"><input class="form-control mr-2" name="documento" placeholder="Documento del paciente" value="<?= e($doc) ?>"><button class="btn btn-secondary">Buscar</button></form>
<table class="table table-sm"><thead><tr><th>Fecha</th><th>Paciente</th><th>Examen</th><th>Observaciones</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $r): ?>
<tr><td><?= e($r['fecha']) ?></td><td><?= e($r['nombres'] . ' ' . $r['apellidos'] . ' (' . $r['numero_documento'] . ')') ?></td><td><?= e($r['tipo_examen']) ?></td><td><?= e($r['observaciones']) ?></td>
<td><a href="../descargar_resultado.php?id=<?= $r['id'] ?>" target="_blank">Ver archivo</a></td></tr>
<?php endforeach; if (!$lista): ?><tr><td colspan="5" class="text-muted">Sin resultados.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php';
