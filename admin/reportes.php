<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('administrador');
$titulo = 'Reportes';
$desde = $_GET['desde'] ?? date('Y-m-01', strtotime('-2 months'));
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$porMedico = consulta("SELECT m.nombres, m.apellidos, e.nombre AS especialidad,
        SUM(CASE WHEN c.estado = 'atendida' THEN 1 ELSE 0 END) AS atendidas,
        SUM(CASE WHEN c.estado = 'no asistió' THEN 1 ELSE 0 END) AS inasistencias,
        SUM(CASE WHEN c.estado = 'cancelada' THEN 1 ELSE 0 END) AS canceladas,
        COUNT(c.id) AS total
    FROM medicos m JOIN especialidades e ON e.id = m.especialidad_id
    LEFT JOIN citas c ON c.medico_id = m.id AND c.fecha BETWEEN ? AND ?
    GROUP BY m.id, m.nombres, m.apellidos, e.nombre ORDER BY atendidas DESC", [$desde, $hasta]);
$porEps = consulta("SELECT e.nombre AS eps, e.regimen, COUNT(c.id) AS atenciones, COUNT(DISTINCT c.paciente_id) AS pacientes
    FROM citas c JOIN pacientes p ON p.id = c.paciente_id JOIN eps e ON e.id = p.eps_id
    WHERE c.estado = 'atendida' AND c.fecha BETWEEN ? AND ? GROUP BY e.id, e.nombre, e.regimen ORDER BY atenciones DESC", [$desde, $hasta]);
if (($_GET['csv'] ?? '') === 'medicos') csv_salida("citas_por_medico_{$desde}_{$hasta}.csv", ['Nombres', 'Apellidos', 'Especialidad', 'Atendidas', 'Inasistencias', 'Canceladas', 'Total'], $porMedico);
if (($_GET['csv'] ?? '') === 'eps') csv_salida("atenciones_por_eps_{$desde}_{$hasta}.csv", ['EPS', 'Régimen', 'Atenciones', 'Pacientes'], $porEps);
require __DIR__ . '/../includes/header.php';
$qs = 'desde=' . urlencode($desde) . '&hasta=' . urlencode($hasta);
?>
<form class="form-inline mb-3">Desde <input class="form-control mx-2" type="date" name="desde" value="<?= e($desde) ?>"> hasta <input class="form-control mx-2" type="date" name="hasta" value="<?= e($hasta) ?>"><button class="btn btn-secondary">Generar</button></form>
<div class="card"><div class="card-header d-flex justify-content-between">Citas por médico <a class="btn btn-sm btn-outline-success" href="?<?= $qs ?>&csv=medicos">Exportar CSV</a></div>
<table class="table table-sm mb-0"><thead><tr><th>Médico</th><th>Especialidad</th><th>Atendidas</th><th>Inasistencias</th><th>Canceladas</th><th>Total</th></tr></thead><tbody>
<?php foreach ($porMedico as $r): ?><tr><td><?= e($r['nombres'] . ' ' . $r['apellidos']) ?></td><td><?= e($r['especialidad']) ?></td><td><?= $r['atendidas'] ?></td><td><?= $r['inasistencias'] ?></td><td><?= $r['canceladas'] ?></td><td><?= $r['total'] ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="card"><div class="card-header d-flex justify-content-between">Atenciones por EPS <a class="btn btn-sm btn-outline-success" href="?<?= $qs ?>&csv=eps">Exportar CSV</a></div>
<table class="table table-sm mb-0"><thead><tr><th>EPS</th><th>Régimen</th><th>Atenciones</th><th>Pacientes</th></tr></thead><tbody>
<?php foreach ($porEps as $r): ?><tr><td><?= e($r['eps']) ?></td><td><?= e($r['regimen']) ?></td><td><?= $r['atenciones'] ?></td><td><?= $r['pacientes'] ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php';
