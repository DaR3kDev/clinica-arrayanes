<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('administrador');
$titulo = 'EPS y especialidades';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['eps'])) {
        ejecutar('INSERT INTO eps (nit, nombre, regimen) VALUES (?, ?, ?)', [$_POST['nit'], $_POST['nombre'], $_POST['regimen']]);
        flash('EPS registrada.');
    } elseif (isset($_POST['especialidad'])) {
        ejecutar('INSERT INTO especialidades (nombre) VALUES (?)', [$_POST['nombre']]);
        flash('Especialidad registrada.');
    }
    redirigir('admin/catalogos.php');
}
$eps = consulta('SELECT e.*, (SELECT COUNT(*) FROM pacientes p WHERE p.eps_id = e.id) AS pacientes FROM eps e ORDER BY e.nombre');
$esp = consulta('SELECT s.*, (SELECT COUNT(*) FROM medicos m WHERE m.especialidad_id = s.id) AS medicos FROM especialidades s ORDER BY s.nombre');
require __DIR__ . '/../includes/header.php';
?>
<div class="row"><div class="col-md-7"><div class="card"><div class="card-header">EPS</div><div class="card-body">
<form method="post" class="form-row mb-3"><input type="hidden" name="eps" value="1">
  <div class="col"><input class="form-control" name="nit" placeholder="NIT" required></div><div class="col"><input class="form-control" name="nombre" placeholder="Nombre" required></div>
  <div class="col"><select class="form-control" name="regimen"><option>Contributivo</option><option>Subsidiado</option><option>Prepagada</option><option>Particular</option></select></div>
  <div class="col-auto"><button class="btn btn-success">Agregar</button></div></form>
<table class="table table-sm"><thead><tr><th>NIT</th><th>Nombre</th><th>Régimen</th><th>Pacientes</th></tr></thead><tbody>
<?php foreach ($eps as $x): ?><tr><td><?= e($x['nit']) ?></td><td><?= e($x['nombre']) ?></td><td><?= e($x['regimen']) ?></td><td><?= $x['pacientes'] ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-md-5"><div class="card"><div class="card-header">Especialidades</div><div class="card-body">
<form method="post" class="form-row mb-3"><input type="hidden" name="especialidad" value="1"><div class="col"><input class="form-control" name="nombre" placeholder="Nombre" required></div><div class="col-auto"><button class="btn btn-success">Agregar</button></div></form>
<table class="table table-sm"><thead><tr><th>Especialidad</th><th>Médicos</th></tr></thead><tbody>
<?php foreach ($esp as $x): ?><tr><td><?= e($x['nombre']) ?></td><td><?= $x['medicos'] ?></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php require __DIR__ . '/../includes/footer.php';
