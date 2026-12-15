<?php
require_once __DIR__ . '/includes/auth.php';
unset($_SESSION['usuario']);
redirigir('login.php');
