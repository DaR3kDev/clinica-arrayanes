<?php
$u = usuario();
$menus = [
    'paciente' => ['paciente/inicio.php' => 'Inicio', 'paciente/citas.php' => 'Mis citas', 'paciente/agendar.php' => 'Agendar cita', 'paciente/resultados.php' => 'Resultados', 'paciente/perfil.php' => 'Mis datos'],
    'admisiones' => ['admisiones/inicio.php' => 'Agenda del día', 'admisiones/pacientes.php' => 'Pacientes', 'admisiones/citas.php' => 'Asignar cita', 'admisiones/autorizaciones.php' => 'Autorizaciones'],
    'medico' => ['medico/inicio.php' => 'Mi agenda', 'medico/pacientes.php' => 'Mis pacientes'],
    'bacteriologo' => ['laboratorio/inicio.php' => 'Resultados', 'laboratorio/cargar.php' => 'Cargar resultado'],
    'administrador' => ['admin/inicio.php' => 'Inicio', 'admin/usuarios.php' => 'Usuarios', 'admin/medicos.php' => 'Médicos', 'admin/catalogos.php' => 'EPS y especialidades', 'admin/reportes.php' => 'Reportes'],
];
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($titulo ?? '') ? $titulo . ' · ' : '') ?><?= APP_NOMBRE ?></title>
<!-- I-16: versiones al día y con atributo integrity (SRI) para verificar lo que llega del CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark barra">
  <a class="navbar-brand" href="<?= base_url($u ? 'panel.php' : 'index.php') ?>">🌿 <?= APP_NOMBRE ?></a>
  <div class="collapse navbar-collapse show">
    <ul class="navbar-nav mr-auto">
      <?php foreach ($u ? $menus[$u['rol']] : [] as $ruta => $txt): ?>
        <li class="nav-item"><a class="nav-link" href="<?= base_url($ruta) ?>"><?= e($txt) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php if ($u): ?>
      <span class="navbar-text mr-3 text-white"><?= e($u['nombre']) ?> · <small><?= e($u['rol']) ?></small></span>
      <a class="btn btn-sm btn-outline-light mr-2" href="<?= base_url('cambiar_clave.php') ?>">Contraseña</a>
      <a class="btn btn-sm btn-light" href="<?= base_url('logout.php') ?>">Salir</a>
    <?php else: ?>
      <a class="btn btn-sm btn-light" href="<?= base_url('login.php') ?>">Ingresar</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container my-4">
<?php if ($f = flash()): ?>
  <div class="alert alert-<?= e($f[1]) ?>"><?= e($f[0]) ?></div>
<?php endif; ?>
