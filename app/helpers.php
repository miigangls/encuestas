<?php

/*=============================================
Funciones de ayuda
=============================================*/

/* Escapa texto para imprimirlo en HTML */
function e($texto){
	return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/* Redirige a otra página */
function redirect($url){
	header('Location: '.$url);
	exit;
}

/* Mensajes flash guardados en sesión */
function flash($key, $value = null){

	if(session_status() === PHP_SESSION_NONE){
		session_start();
	}

	if($value === null){

		$msg = isset($_SESSION['flash'][$key]) ? $_SESSION['flash'][$key] : null;
		unset($_SESSION['flash'][$key]);

		return $msg;

	}

	$_SESSION['flash'][$key] = $value;

}

/* Porcentaje de votos de una opción */
function porcentaje($votos, $total){

	if($total == 0){
		return 0;
	}

	return round(($votos / $total) * 100);

}
