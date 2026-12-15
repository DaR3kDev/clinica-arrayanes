<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('medico');
$m = medico_actual();
$titulo = 'Mis pacientes';
$lista = consulta('SELECT p.id, p.nombres, p.apellidos, p.numero_documento, p.fecha_nacimiento, COUNT(c.id) AS consultas, MAX(c.fecha) AS ultima
    FROM citas c JOIN pacientes p ON p.id = c.paciente_id WHERE c.medico_id = ? AND c.estado = \'atendida\'
    GROUP BY p.id, p.nombres, p.apellidos, p.numero_documento, p.fecha_nacimiento ORDER BY ultima DESC', [$m['id']]);
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Pacientes que he atendido (<?= count($lista) ?>)</div>
<table class="table table-sm mb-0"><thead><tr><th>Paciente</th><th>Documento</th><th>Edad</th><th>Consultas</th><th>Última</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $p): ?>
<tr><td><?= e($p['nombres'] . ' ' . $p['apellidos']) ?></td><td><?= e($p['numero_documento']) ?></td><td><?= edad($p['fecha_nacimiento']) ?></td><td><?= $p['consultas'] ?></td><td><?= e($p['ultima']) ?></td>
<td><a class="btn btn-sm btn-outline-secondary" href="historia.php?paciente=<?= $p['id'] ?>">Historia</a></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
