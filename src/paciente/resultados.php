<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$titulo = 'Resultados';
$res = consulta('SELECT * FROM resultados_laboratorio WHERE paciente_id = ? ORDER BY fecha DESC', [$p['id']]);
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Mis resultados de laboratorio</div>
<table class="table table-sm mb-0"><thead><tr><th>Fecha</th><th>Examen</th><th>Observaciones del laboratorio</th><th></th></tr></thead><tbody>
<?php foreach ($res as $r): ?>
<tr><td><?= e($r['fecha']) ?></td><td><?= e($r['tipo_examen']) ?></td><td><?= nl2br(e($r['observaciones'])) ?></td>
<td><a class="btn btn-sm btn-success" href="../descargar_resultado.php?id=<?= $r['id'] ?>">Descargar PDF</a></td></tr>
<?php endforeach; if (!$res): ?><tr><td colspan="4" class="text-muted">Aún no tiene resultados.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
