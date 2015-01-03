<?php

require_once __DIR__.'/env.php';

/*=============================================
Configuración general del sistema
=============================================*/

define('APP_NAME', 'Encuestas');

define('DB_HOST', env_val('DB_HOST', 'localhost'));
define('DB_NAME', env_val('DB_NAME', 'encuestasdb'));
define('DB_USER', env_val('DB_USER', 'root'));
define('DB_PASS', env_val('DB_PASS', ''));

date_default_timezone_set('America/Bogota');
