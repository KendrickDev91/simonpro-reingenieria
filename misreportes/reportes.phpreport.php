<?php
$xajax->registerFunction ( "cambiar_reporte_phpreport" );
function cambiar_reporte_phpreport($nom_report,$titulo) 

{
	$objResponse = new xajaxResponse ( );
	if($nom_report=="phpreport_00")
		cargar_phpreport("phpreport/VistaProyecto_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_01")
		cargar_phpreport("phpreport/ComuXProg_Reporte01smry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_02")
		cargar_phpreport("phpreport/MuniXPro_Reportectb.php",$titulo,$objResponse);
	if($nom_report=="phpreport_03")
		cargar_phpreport("phpreport/DemandanteOferente_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_04")
		cargar_phpreport("phpreport/CoverGeograficaReport_v01smry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_05")
		cargar_phpreport("phpreport/AporteXProyecto_Reportesmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_06")
		cargar_phpreport("phpreport/FinanciadoresXProyecto_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_07")
		cargar_phpreport("phpreport/FinanciamientoGral_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_08")
		cargar_phpreport("phpreport/ContactoPersonas_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_09")
		cargar_phpreport("phpreport/BeneficiarioUbiGeo_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_10")
		cargar_phpreport("phpreport/ProgramaProyectoBeneficiario_01smry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_11")
		cargar_phpreport("phpreport/FinanciadoresTotales_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_12")//01 procesos
		cargar_phpreport("phpreport/VistaProceso_Reportsmry.php",$titulo,$objResponse);
	if($nom_report=="phpreport_13")//01 procesos
		cargar_phpreport("phpreport/beneficiarioProyTodosReportsmry.php",$titulo,$objResponse);
	
	
	return $objResponse;
}

/**************************CONTENIDO PHPREPORT****************************************/

function cargar_phpreport($url_mostrar,$titulo,$objResponse) {
	
	/*$my_return_atras = "<fieldset class=\"field_view\"><input  type='button' 
		value='Volver al Menú' style='width:200px;' onClick=\"javascript:location.href='reportes.php'\" /></fieldset><br/>\n";
		$objResponse->assign ( "divReportesMenu", "innerHTML", $my_return_atras );*/
	$titulo=strtoupper($titulo);
	$my_return = "";
	
	$my_return .= "<table width='90%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' >$titulo</th>";
	
	$my_return .="<td width='10%' align='right'><input style='width:200px;' type='button' 
		value='Volver al Men&uacute;'  onClick=\"javascript:location.href='reportes.php'\" /></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='90%' border='0' class='table'>\n";
	
	$my_return .= "<tr><td>";
	
	$my_return .= "<iframe  name='phpreport' width='100%' height='1400px' align='middle' src='$url_mostrar' ></iframe>";
	
	$my_return .= "</td></tr>";

	$my_return .= "</table>";
	
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->clear ( "divReportesMenu", "innerHTML" );
	$objResponse->assign ( "divReportes", "innerHTML", utf8_decode($my_return) );

}

?>