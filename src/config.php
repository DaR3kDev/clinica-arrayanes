<?php
// Configuración general de Arrayanes Citas
// I-03: los errores no se muestran en la página; se registran. Para ver
// errores en desarrollo, poner APP_DEBUG=1 en el entorno (nunca en producción).
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('America/Bogota');

define('APP_NOMBRE', 'Arrayanes Citas');
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'arrayanes');
define('DB_USER', getenv('DB_USER') ?: 'root');
// I-13: la contraseña de la base no se escribe en el código; viene del entorno (.env)
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_DSN', getenv('DB_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4');
define('RUTA_RESULTADOS', __DIR__ . '/uploads/resultados/');
define('RUTA_CORREOS', __DIR__ . '/../correos_enviados.log'); // simulación del servidor de correo
