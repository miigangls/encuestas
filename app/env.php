<?php

/*=============================================
Carga de variables de entorno desde .env
Prioridad: variables del sistema > archivo .env
=============================================*/

function env_load($dir){

	static $loaded = false;

	if($loaded){
		return;
	}

	$loaded = true;

	$candidates = array(
		$dir.'/.env',
		dirname($dir).'/.env'
	);

	foreach($candidates as $file){

		if(is_readable($file)){

			$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

			foreach($lines as $line){

				$line = trim($line);

				if($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false){
					continue;
				}

				list($key, $value) = explode('=', $line, 2);

				$key = trim($key);
				$value = trim($value);

				if(getenv($key) === false){
					putenv($key.'='.$value);
					$_ENV[$key] = $value;
				}

			}

			break;

		}

	}

}

function env_val($key, $default = ''){

	$value = getenv($key);

	return $value === false ? $default : $value;

}

env_load(dirname(__DIR__));
