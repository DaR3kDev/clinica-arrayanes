<?php
require_once __DIR__ . '/../includes/auth.php';
$u = requiere_rol('bacteriologo');
$titulo = 'Cargar resultado';
$examenes = ['Hemograma', 'Glicemia en ayunas', 'Perfil lipídico', 'Uroanálisis', 'Creatinina', 'TSH', 'Hemoglobina glicosilada', 'Coprológico'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifica();
    $p = fila('SELECT id FROM pacientes WHERE numero_documento = ?', [trim($_POST['documento'] ?? '')]);
    if (!$p) {
        flash('No existe un paciente con ese documento.', 'danger');
    } elseif (($_FILES['archivo']['error'] ?? 4) !== UPLOAD_ERR_OK) {
        flash('Debe adjuntar el archivo del resultado.', 'danger');
    } else {
        // I-07: el servidor valida tipo y tamaño, no confía en el nombre del cliente
        $tmp = $_FILES['archivo']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if ($ext !== 'pdf' || $mime !== 'application/pdf' || $_FILES['archivo']['size'] > 5 * 1024 * 1024) {
            flash('El archivo debe ser un PDF de máximo 5 MB.', 'danger');
        } else {
            $id = ejecutar('INSERT INTO resultados_laboratorio (paciente_id, bacteriologo_id, tipo_examen, fecha, observaciones) VALUES (?, ?, ?, ?, ?)',
                [$p['id'], $u['id'], $_POST['tipo_examen'], $_POST['fecha'] ?: date('Y-m-d'), $_POST['observaciones']]);
            $nombre = 'resultado_' . $id . '.pdf'; // nombre controlado por el servidor
            move_uploaded_file($tmp, RUTA_RESULTADOS . $nombre);
            ejecutar('UPDATE resultados_laboratorio SET archivo = ? WHERE id = ?', [$nombre, $id]);
            flash('Resultado cargado y publicado al paciente.');
            redirigir('laboratorio/inicio.php?documento=' . urlencode($_POST['documento']));
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card"><div class="card-header">Cargar resultado de laboratorio</div><div class="card-body">
<form method="post" enctype="multipart/form-data" onsubmit="return validarArchivo()" class="row"><?= csrf_campo() ?>
  <div class="form-group col-md-4"><label>Documento del paciente</label><input class="form-control" name="documento" required></div>
  <div class="form-group col-md-4"><label>Examen</label><select class="form-control" name="tipo_examen"><?php foreach ($examenes as $x): ?><option><?= e($x) ?></option><?php endforeach; ?></select></div>
  <div class="form-group col-md-4"><label>Fecha de la muestra</label><input class="form-control" type="date" name="fecha" value="<?= date('Y-m-d') ?>"></div>
  <div class="form-group col-md-12"><label>Observaciones (las ve el paciente)</label><textarea class="form-control" name="observaciones" rows="2"></textarea></div>
  <div class="form-group col-md-12"><label>Archivo PDF</label><input class="form-control-file" type="file" name="archivo" id="archivo" accept=".pdf"></div>
  <div class="col-12"><button class="btn btn-success">Cargar</button></div>
</form>
<script>
function validarArchivo() {
  var f = document.getElementById('archivo').value.toLowerCase();
  if (!f.endsWith('.pdf')) { alert('Solo se permiten archivos PDF'); return false; }
  return true;
}
</script>
</div></div>
<?php require __DIR__ . '/../includes/footer.php';
