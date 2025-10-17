<?php

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//Última modificación del sistema	

$_ultima_modificacion = filemtime ( __FILE__ );

$_ultima_modificacion = date ( "d/m/Y h:i:s a", $_ultima_modificacion );

//Nombre y Versión del Sistema

$_version_sistema = "2.0";

$_nombre_sistema = "SIMON";

$nombre_sistema = $_nombre_sistema. " v" . $_version_sistema;

$creditos_reportes = $nombre_sistema . " - ®©". date ( "Y" ) . " FDTA-Vallesss. - " . my_now () . " - " . my_hour ();
?>