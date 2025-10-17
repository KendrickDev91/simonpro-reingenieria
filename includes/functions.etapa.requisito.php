<?php

/**
 * functions.etapa.requisito.php
 * editado en March 17 2010
 * by J.A.C.S.
 * 
 */

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );

if (! isset ( $str_path_inc ))
	$str_path_inc = "";
	
//FUNCIONES GENERALES

require_once $str_path_inc . 'includes/php_functions.inc.php';

require_once $str_path_inc . 'includes/php_functions2.inc.php';

//FUNCIONES PARA LOS MÓDULOS DE SEGURIDAD

require_once $str_path_inc . 'functions/permisos.func.php';

require_once $str_path_inc . 'functions/login_check.func.php';

require_once $str_path_inc . 'functions/modulos.func.php';

require_once $str_path_inc . 'functions/usuario_info.func.php';

require_once $str_path_inc . 'functions/mensajes.func.php';

//FUNCIONES PARA LOS MÓDULOS

require_once $str_path_inc . 'modules/etapas.requisitos.func.php';

