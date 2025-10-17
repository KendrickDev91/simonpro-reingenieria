<?php

$_SESSION ["var_http_ref"] = $_SERVER ['PHP_SELF'];

if (! isset ( $_SESSION ["usuario"] ["usu_cod"] )) 

{
	header ( "Location: " . $str_path_inc . "login.php" );
	exit ();
}
?>