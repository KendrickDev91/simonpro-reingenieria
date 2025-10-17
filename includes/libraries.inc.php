<?php
if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
?>
<?php

if (! isset ( $str_path_inc ))
	$str_path_inc = "";

require_once ($str_path_inc . 'lib/xajax/xajax_core/xajax.inc.php');

require_once $str_path_inc . 'lib/mysql/mysql.php';

require_once $str_path_inc . 'lib/clsWorkDays.php';

$xajax = new xajax ( );

$xajax->setCharEncoding ( 'ISO-8859-1' );

//$xajax->decodeUTF8InputOn();

$db = new MySql ( );

$db->paginate = FALSE;

$db->type_str = "NONE";

?>