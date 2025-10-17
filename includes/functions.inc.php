<?php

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

require_once $str_path_inc . 'functions/tipo_objeto.func.php';

require_once $str_path_inc . 'functions/objeto.func.php';

require_once $str_path_inc . 'functions/opciones.func.php';

require_once $str_path_inc . 'functions/grupos.func.php';

require_once $str_path_inc . 'includes/oferente_coordinador.permisos.php';

require_once $str_path_inc . 'functions/usuarios.func.php';

require_once $str_path_inc . 'functions/usuario_info.func.php';

require_once $str_path_inc . 'functions/mensajes.func.php';

//FUNCIONES PARA LOS MÓDULOS


require_once $str_path_inc . 'modules/financiador.func.php';

require_once $str_path_inc . 'modules/proyectos.func.php';

require_once $str_path_inc . 'modules/informes.func.php';




