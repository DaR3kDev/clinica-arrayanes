<?php
require_once __DIR__ . '/includes/auth.php';
$titulo = 'Inicio';
$medicos = consulta('SELECT m.nombres, m.apellidos, m.horario, m.consultorio, e.nombre AS especialidad
                     FROM medicos m JOIN especialidades e ON e.id = m.especialidad_id ORDER BY e.nombre, m.apellidos');
require __DIR__ . '/includes/header.php';
?>
<div class="hero mb-4">
  <h1>Clínica Ambulatoria Arrayanes</h1>
  <p class="lead">Consulta externa y laboratorio clínico en el norte del Valle. Agende sus citas y descargue sus resultados en línea.</p>
  <a class="btn btn-light btn-lg" href="login.php">Ingresar</a>
  <a class="btn btn-outline-light btn-lg" href="registro.php">Crear cuenta de paciente</a>
</div>
<div class="row">
  <div class="col-md-4">
    <div class="card"><div class="card-header">Horario de atención</div>
      <div class="card-body">Lunes a sábado, 6:00 a.m. a 7:00 p.m.<br>Laboratorio: lunes a sábado, 6:00 a.m. a 10:00 a.m.<br>Teléfono: (602) 000 0000</div></div>
  </div>
  <div class="col-md-8">
    <div class="card"><div class="card-header">Nuestros médicos</div>
      <table class="table table-sm mb-0">
        <thead><tr><th>Médico</th><th>Especialidad</th><th>Horario</th><th>Consultorio</th></tr></thead>
        <tbody>
        <?php foreach ($medicos as $m): ?>
          <tr><td><?= e($m['nombres'] . ' ' . $m['apellidos']) ?></td><td><?= e($m['especialidad']) ?></td><td><?= e($m['horario']) ?></td><td><?= e($m['consultorio']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php';
