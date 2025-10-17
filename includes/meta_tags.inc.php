<?php
if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
?>



<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<!--<meta HTTP-EQUIV="Page-Enter" CONTENT="RevealTrans(Duration=1, Transition=21)">-->

<meta http-equiv="Page-Exit"
	content="progid:DXImageTransform.Microsoft.Fade(Duration=1)" />

<meta name="description" content="Página de permisos de acceso!">

<meta name="keywords" content="permisos, acceso, control, login">

<meta name="language" content="es">

<meta Name="revisit" CONTENT="1 days">

<meta name="rating" content="General">

<meta name="author" content="Cesar A. Rocha C.">

<meta name="owner" content="FDTA-Valles">

<meta name="robots" content="all | index | follow">

<?php

if (isset ( $nombre_modulo ))
	
	$titulo = $nombre_sistema . " - " . $nombre_modulo;

elseif (isset ( $nombre_sistema ))
	
	$titulo = $nombre_sistema;

else
	
	$titulo = "Sistema Sin Nombre v1.0000";

?>

<title><?php
echo $titulo;
?></title>