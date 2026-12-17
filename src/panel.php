<?php
require_once __DIR__ . '/includes/auth.php';
$u = requiere_login();
$destinos = ['paciente' => 'paciente/inicio.php', 'admisiones' => 'admisiones/inicio.php', 'medico' => 'medico/inicio.php',
             'bacteriologo' => 'laboratorio/inicio.php', 'administrador' => 'admin/inicio.php'];
redirigir($destinos[$u['rol']]);
