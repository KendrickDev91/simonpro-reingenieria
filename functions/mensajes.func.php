<?php

####################################################################

# Funciones para visualizar mensajes

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

// muestra mensaje de error

//------------------------------------------------------------

$xajax->registerFunction ( "msg_prohibited" );

function msg_prohibited($msg_no_view, $msg_width = 290, $msg_height = 70, $back = 'false') 

{
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<table border='1' class='table_box'>";
	
	$my_return .= "<tr><td rowspan='2'><img width='64px' src='" . $str_path_inc . "images/prohibited.gif'></td><td>";
	
	$my_return .= $msg_no_view;
	
	$my_return .= "</td></tr>";
	
	$my_return .= "<tr><td align='center'>";
	
	$history = "";
	if ($back == 'true')
		$history = "window.history.back();";
	
	$my_return .= "<input class='btn_normal' type='button' value='Aceptar' onclick=\"hm('box');$history\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para salir" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box'," . $msg_width . "," . $msg_height . ")" );
	
	return $objResponse;

}

//------------------------------------------------------------

// muestra mensaje de información

//------------------------------------------------------------

$xajax->registerFunction ( "msg_information" );

function msg_information($msg_inf, $msg_width = 290, $msg_height = 70, $back = 'false') 

{
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<table border='1' class='table_box'>";
	
	$my_return .= "<tr><td rowspan='2'><img width='64px' src='" . $str_path_inc . "images/info.gif'></td><td>";
	
	$my_return .= $msg_inf;
	
	$my_return .= "</td></tr>";
	
	$my_return .= "<tr><td align='center'>";
	
	$history = "";
	if ($back == 'true')
		$history = "window.history.back();";
	
	$my_return .= "<input class='btn_normal' type='button' value='Aceptar' onclick=\"hm('box');$history\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para salir" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box'," . $msg_width . "," . $msg_height . ")" );
	
	return $objResponse;

}

?>