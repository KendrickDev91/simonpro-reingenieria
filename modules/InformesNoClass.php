<?php
$xajax->registerFunction ( "InformeUno" ); //mi_trabajo


function InformeUno() {
	$pro_cod = $_GET ["pro_cod"];
	
	$objResponse = new xajaxResponse ( );
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	$informe = new Informes ( $_SESSION ["usuario"] ["usu_cod"]);
	
	$informe->getPanelInformes ( $objResponse, $pro_cod ,$_SESSION ["usuario"] ["usu_cod"]);
	
	return $objResponse;
}
?>