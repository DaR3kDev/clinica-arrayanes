<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_rol('paciente');
$p = paciente_actual();
$c = fila("SELECT * FROM citas WHERE id = ? AND paciente_id = ? AND estado = 'programada'", [$_GET['id'] ?? 0, $p['id']]);
if ($c) {
    ejecutar("UPDATE citas SET estado = 'cancelada' WHERE id = ?", [$c['id']]);
    flash('La cita fue cancelada.');
} else {
    flash('No se pudo cancelar la cita.', 'danger');
}
redirigir('paciente/citas.php');
