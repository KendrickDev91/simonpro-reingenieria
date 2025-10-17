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

require_once $str_path_inc . 'functions/usuario_info.func.php';

require_once $str_path_inc . 'functions/mensajes.func.php';

//FUNCIONES PARA LOS MÓDULOS

require_once $str_path_inc . 'modules/proyectos.func.php';

//FUNCIONES INDICADORES DE PROYECTO
require_once $str_path_inc . "modules/comun.componentes.func.php";
require_once $str_path_inc . "modules/proyecto.actividades.php";

//FUNCIONES PARA HITOSrequire_once $str_path_inc . "modules/ProyectoHito.php";

//FUNCIONES PARA INFORMErequire_once $str_path_inc . "modules/Informes.php";

//FUNCIONES PARA BENFICIARIOSrequire_once $str_path_inc . "modules/Beneficiarios.php";

?>