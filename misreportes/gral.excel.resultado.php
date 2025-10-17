<?php
/*******************************CONTACTO CATEGORIA***********************************/
require_once 'CompletoGralExcel.php';
$xajax->registerFunction ( "report_contacto_especial_inputs" );

function report_contacto_especial_inputs() {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$my_return = "";
	
	$my_return .= "<br/><br/>";
	
	$my_return .= "<form name=\"frm_proyecto_excel_inputs\" id=\"frm_proyecto_excel_inputs\" onSubmit=\"return false;\">";
	
	$my_return .= "<table align='center' width='90%' class='table' border='0' >";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='left'  style='border:0 none;' ><strong>Programas:</strong></td>";
	
	$my_return .= "</tr >";
	
	
	$completo=new CompletoGralExcel();
	
	$my_return .= "<tr >";
	
	$programas=$completo->getPrograma();
	$my_return .= "<td align='left'  style='border:0 none;' >";
	
	$my_return .= "TODOS<input name='programa_todos' type='checkbox' value='X' />&nbsp;&nbsp;";
	$cont=0;
	foreach ($programas as $index=>$valor)
	{
		
		$my_return .= "$valor<input name='programa_$cont' type='checkbox' value='$index' />&nbsp;&nbsp;";
		$cont++;
	}
	$my_return .= "</td>";
	$my_return .= "</tr >";
	
	
	
	
	
	
	
	
	
	
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='left'  style='border:0 none;' ><strong>Financiadores Controlados:</strong></td>";
	
	$my_return .= "</tr >";
	
	$my_return .= "<tr >";
	
	$programas=$completo->getFinanciadores("1");
	$my_return .= "<td align='left'  style='border:0 none;' >";
	
	$my_return .= "TODOS<input name='financiador_controlable_todos' type='checkbox' value='X' />&nbsp;&nbsp;";
	$cont=0;
	foreach ($programas as $index=>$valor)
	{
		
		$my_return .= "$valor<input name='financiador_controlable_$cont' type='checkbox' value='$index' />&nbsp;&nbsp;";
		$cont++;
	}
	$my_return .= "</td>";
	$my_return .= "</tr >";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='left'  style='border:0 none;' ><strong>Tipo de Proyecto:</strong></td>";
	
	$my_return .= "</tr >";
	
	$my_return .= "<tr >";
	
	$programas=$completo->getTipodeProyecto();
	$my_return .= "<td align='left'  style='border:0 none;' >";
	
	$my_return .= "TODOS<input name='tipo_proyecto_todos' type='checkbox' value='X' />&nbsp;&nbsp;";
	$cont=0;
	foreach ($programas as $index=>$valor)
	{
		
		$my_return .= "$valor<input name='tipo_proyecto_$cont' type='checkbox' value='$index' />&nbsp;&nbsp;";
		$cont++;
	}
	$my_return .= "</td>";
	$my_return .= "</tr >";
	//-----------------------------------------//
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='left'  style='border:0 none;' ><strong>Estado:</strong></td>";
	
	$my_return .= "</tr >";
	
	$my_return .= "<tr >";
	
	$m_sta=array();
	$m_sta ["-1"] = "En Proceso";
		
	$m_sta ["1"] = "En Ejecucion";
		
	$m_sta ["0"] = "Concluido";
	
	
	$my_return .= "<td align='left'  style='border:0 none;' >";
	
	
	$cont=0;
	foreach ($m_sta as $index=>$valor)
	{
		
		$my_return .= "$valor<input name='estado_$cont' type='checkbox' value='$index' checked/>&nbsp;&nbsp;";
		$cont++;
	}
	$my_return .= "</td>";
	$my_return .= "</tr >";
	//------------------------------------------------------//
	$my_return .= "<tr >";
	
	
	$my_return .= "<td align='left'   style='border:0 none;'><strong>Desde:</strong>
		<input name='desde' type='text' size='30' maxlength='30'
		
		\"/><input type='image' src='images/calendario.jpg' align='middle' onmousedown=\"displayCalendar(frm_proyecto_excel_inputs.desde,'yyyy/mm/dd',this)\"/>
	
	
	<strong>Hasta:</strong>
		<input name='hasta' type='text' size='30' maxlength='30'
		
		\"/><input type='image' src='images/calendario.jpg' align='middle' onmousedown=\"displayCalendar(frm_proyecto_excel_inputs.hasta,'yyyy/mm/dd',this)\"/>";
	
	$my_return .= "<br>El rango de fechas sera tomado en base a la fecha de finalización de los proyectos.";
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	
	
	
	
	
//---------------------------------------------------------------------------------//
	
	$my_return .= "</table>";
	
	$my_return .= "<input  type='button' 
		value='Generar EXCEL' onClick=\"my_submit('vectorizar_formulario_A','frm_proyecto_excel_inputs');\" />\n";
	
	$my_return .= "</form>";
	
	$my_return .= "<br/><br/>";
	
	$objResponse->assign ( "divBusquedaReportes", "innerHTML", $my_return );
	
	return $objResponse;

}



$xajax->registerFunction ( "vectorizar_formulario_A" );

function vectorizar_formulario_A($data) {
	if($data['desde']=="")
		$data['desde']="0";
	if($data['hasta']=="")
		$data['hasta']="0";
		
	$programa=array();
	$financiador_controlable=array();
	$financiador_no_controlable=array();
	$tipo_proyecto=array();
	$estado=array();
	
	$objResponse = new xajaxResponse ( );
	$datos="";
	foreach ($data as $index=>$valor)
	{
		
		if (preg_match ( "/(programa)/i", $index ))
			$programa[]=$valor;
		if (preg_match ( "/(financiador_controlable)/i", $index ))
			$financiador_controlable[]=$valor;
		if (preg_match ( "/(financiador_no_controlable)/i", $index ))
			$financiador_no_controlable[]=$valor;
		if (preg_match ( "/(tipo_proyecto)/i", $index ))
			$tipo_proyecto[]=$valor;
		if (preg_match ( "/(estado)/i", $index ))
			$estado[]=$valor;
		
		
		//$datos.="$index=>$valor\n";
	}
	$desde=$data['desde'];
	$hasta=$data['hasta'];
	/*$datos="";
	foreach ($programa as $index=>$valor)
	{
		$datos.="$valor--";
	}
	$datos.="\n";
	foreach ($financiador_controlable as $index=>$valor)
	{
		$datos.="$valor--";
	}
	$datos.="\n";
	foreach ($financiador_no_controlable as $index=>$valor)
	{
		$datos.="$valor--";
	}
	$datos.="\n";
	foreach ($tipo_proyecto as $index=>$valor)
	{
		$datos.="$valor--";
	}
	$datos.="\n";
	$objResponse->alert($datos);*/
	$programa=urlencode(serialize($programa));
	$financiador_controlable=urlencode(serialize($financiador_controlable));
	$financiador_no_controlable=urlencode(serialize($financiador_no_controlable));
	$tipo_proyecto=urlencode(serialize($tipo_proyecto));
	$estado=urlencode(serialize($estado));
	$objResponse->call("redireccionar_programas_excel('$programa','$financiador_controlable','$financiador_no_controlable','$tipo_proyecto','$desde','$hasta','$estado')");
	
	
	return $objResponse;
}
?>