<?php

/**
 * Parte en la que se ocupa de los permisos a los modulos generados por 
 * Phpmaker, desde ahora 10 Marzo de 2010, 11:30 se permite una integracion completa con el sistema
 * @var unknown_type
 */

$_SESSION ["var_http_ref"] = $_SERVER ['PHP_SELF'];

require_once '../lib/mysql/mysql.php';

require_once '../functions/permisos.func.php';

if (! isset ( $_SESSION ["usuario"] ["usu_cod"] )) 

{
	
	header ( "Location: " . $str_path_inc . "login.php" );
	
	exit ();

} else {
	
	if (check_access_opc ( 16 ) == FALSE) {
		
		$msg = "No tiene permisos para ver las configuraciones, es redireccionado a la pagina anterior";
		
		echo "<script language=\"javascript\" type=\"text/javascript\">";
		
		echo "window.history.back();alert('" . $msg . "');";
		
		echo "</script>";
	
	}

}

?>
