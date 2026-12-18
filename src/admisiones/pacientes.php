<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('admisiones');
$titulo = 'Pacientes';
$q = $_GET['q'] ?? '';
$pacientes = [];
if ($q !== '') {
    // Búsqueda por documento, nombre o apellido (I-01: consulta preparada)
    $like = '%' . $q . '%';
    $pacientes = consulta("SELECT p.*, e.nombre AS eps FROM pacientes p JOIN eps e ON e.id = p.eps_id
            WHERE p.numero_documento LIKE ? OR p.nombres LIKE ? OR p.apellidos LIKE ?
            ORDER BY p.apellidos LIMIT 50", [$like, $like, $like]);
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header d-flex justify-content-between">Buscar pacientes <a class="btn btn-sm btn-success" href="paciente_form.php">Nuevo paciente</a></div><div class="card-body">
<form class="form-inline mb-3"><input class="form-control mr-2 w-50" name="q" value="<?= e($q) ?>" placeholder="Documento, nombre o apellido" autofocus><button class="btn btn-secondary">Buscar</button></form>
<?php if ($q !== ''): ?>
<table class="table table-sm"><thead><tr><th>Documento</th><th>Nombre</th><th>Edad</th><th>Teléfono</th><th>EPS</th><th></th></tr></thead><tbody>
<?php foreach ($pacientes as $p): ?>
<tr><td><?= e($p['tipo_documento'] . ' ' . $p['numero_documento']) ?></td><td><?= e($p['nombres'] . ' ' . $p['apellidos']) ?></td><td><?= edad($p['fecha_nacimiento']) ?></td>
<td><?= e($p['telefono']) ?></td><td><?= e($p['eps']) ?></td>
<td><a class="btn btn-sm btn-outline-primary" href="paciente_form.php?id=<?= $p['id'] ?>">Editar</a> <a class="btn btn-sm btn-outline-success" href="citas.php?paciente=<?= $p['id'] ?>">Asignar cita</a></td></tr>
<?php endforeach; if (!$pacientes): ?><tr><td colspan="6" class="text-muted">Sin resultados.</td></tr><?php endif; ?>
</tbody></table>
<?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php';
