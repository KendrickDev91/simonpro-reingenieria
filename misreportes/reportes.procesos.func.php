<?php
/*******************************REPORTE PROCESO***********************************/
$xajax->registerFunction ( "report_proceso_01_inputs" );

function report_proceso_01_inputs() {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$my_return = "";
	
	$my_return .= "<br/><br/>";
	
	$my_return .= "<form name=\"frm_report_proceso_inputs\" id=\"frm_report_proceso_inputs\" onSubmit=\"return false;\">";
	
	$my_return .= "<table align='center' width='90%' class='table' border='0' >";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Proceso:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='ppt_nom' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sessionar_report_proceso_01','frm_report_proceso_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Código de Referencia:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='ppt_ref' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sessionar_report_proceso_01','frm_report_proceso_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right'  style='border:0 none;' ><strong>Tipo de Proceso:</strong></td>";
	$my_return .= "<td align='left'  style='border:0 none;'>";
	if ($dbx->query ( "SELECT prt_cod,prt_nom FROM `proceso_tipo` " )) {
		$my_return .= "<select name='ppt_prt_cod'>";
		$my_return .= "<option value=''>Todos</option>";
		while ( $dbx->get () ) {
			$my_return .= "<option value='" . $dbx->field ( 'prt_cod' ) . "'>" . $dbx->field ( 'prt_nom' ) . "</option>";
		}
		$my_return .= "</select>";
	} else
		$my_return .= "Sin registros.";
	$my_return .= "</td>\n";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Proyecto Relacionado:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='nom_proy' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sessionar_report_proceso_01','frm_report_proceso_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr >";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>POA:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>
		<input name='ppt_poa' type='text' size='40' maxlength='100'
		onKeyPress=\"
		if(event.keyCode=='13'){
		my_submit('sessionar_report_proceso_01','frm_report_proceso_inputs');
		}
		\"/></td>\n";
	
	$my_return .= "<td align='right' width='25%' style='border:0 none;' ><strong>Estado:</strong></td>";
	$my_return .= "<td align='left'  width='25%' style='border:0 none;'>";
	$my_return .= "\n<select name='ppt_sta' >\n";
	$my_return .= "<option  value=''></option>\n";
	$my_return .= "<option  value='-1'>Cancelado</option>\n";
	$my_return .= "<option  value='1'>Completado</option>\n";
	$my_return .= "<option  value='0'>En Proceso</option>\n";
	
	$my_return .= "\n</select>\n";
	
	$my_return .= "</td>\n";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<input  type='button' 
		value='Buscar' onClick=\"my_submit('sessionar_report_proceso_01','frm_report_proceso_inputs');\" />\n";
	
	$my_return .= "</form>";
	
	$my_return .= "<br/><br/>";
	
	$objResponse->assign ( "divBusquedaReportes", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "sessionar_report_proceso_01" );

function sessionar_report_proceso_01($data) {
	$objResponse = new xajaxResponse ( );
	
	$add_busqueda = "";
	
	if (isset ( $data ['ppt_nom'] ) && $data ['ppt_nom'] != "")
		$add_busqueda .= " AND ppt_nom LIKE '%" . $data ['ppt_nom'] . "%'";
	
	if (isset ( $data ['ppt_ref'] ) && $data ['ppt_ref'] != "")
		$add_busqueda .= " AND ppt_ref LIKE '%" . $data ['ppt_ref'] . "%'";
	
	if (isset ( $data ['ppt_prt_cod'] ) && $data ['ppt_prt_cod'] != "")
		$add_busqueda .= " AND ppt_prt_cod = " . $data ['ppt_prt_cod'];
	
	if (isset ( $data ['nom_proy'] ) && $data ['nom_proy'] != "")
		$add_busqueda .= " AND nom_proy LIKE'%" . $data ['nom_proy'] . "%'";
	
	if (isset ( $data ['ppt_poa'] ) && $data ['ppt_poa'] != "")
		$add_busqueda .= " AND ppt_poa= " . $data ['ppt_poa'];
	
	if (isset ( $data ['ppt_sta'] ) && $data ['ppt_sta'] != "")
		$add_busqueda .= " AND ppt_sta= " . $data ['ppt_sta'];
	
	$add_busqueda = cambiarComillas ( TRUE, $add_busqueda );
	
	$objResponse->call ( "xajax_report_proceso_01('$add_busqueda')" );
	
	return $objResponse;
}

/**************************PROCESO REPORTE GRAL****************************************/
$xajax->registerFunction ( "report_proceso_02" );
function report_proceso_02($add_busqueda) {
	/*               1 2 3 4 5 6 7 8 9 10 11 12*/
	$chekeados = array (1, 1, 1, 0, 0, 1, 0, 0, 0, 0, 0, 1 );
	$mi_consulta = "SELECT * FROM vista_proceso WHERE ppt_cod=ppt_cod
		$add_busqueda ORDER BY ppt_poa";
	$objResponse = new xajaxResponse ( );
	report_proceso_Gral ( $add_busqueda, $mi_consulta, $objResponse, $chekeados );
	return $objResponse;
}
$xajax->registerFunction ( "report_proceso_03" );
function report_proceso_03($add_busqueda) {
	/*               1 2 3 4 5 6 7 8 9 10 11 12*/
	$chekeados = array (1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 1 );
	$mi_consulta = "SELECT * FROM vista_proceso WHERE ppt_cod=ppt_cod
		$add_busqueda ORDER BY ppt_prt_cod";
	$objResponse = new xajaxResponse ( );
	report_proceso_Gral ( $add_busqueda, $mi_consulta, $objResponse, $chekeados );
	return $objResponse;
}
$xajax->registerFunction ( "report_proceso_04" );
function report_proceso_04($add_busqueda) {
	/*               1 2 3 4 5 6 7 8 9 10 11 12*/
	$chekeados = array (1, 1, 1, 1, 0, 0, 1, 0, 0, 0, 0, 1 );
	$mi_consulta = "SELECT * FROM vista_proceso WHERE ppt_cod=ppt_cod
		$add_busqueda ORDER BY ppt_prt_cod";
	$objResponse = new xajaxResponse ( );
	report_proceso_Gral ( $add_busqueda, $mi_consulta, $objResponse, $chekeados );
	return $objResponse;
}

$xajax->registerFunction ( "report_proceso_05" );
function report_proceso_05($add_busqueda) {
	/*               1 2 3 4 5 6 7 8 9 10 11 12*/
	$chekeados = array (1, 1, 1, 1, 0, 0, 0, 1, 1, 1, 0, 1 );
	$mi_consulta = "SELECT *,DATEDIFF(ppt_fe3, ppt_fe2) AS restante FROM vista_proceso
		 WHERE ppt_cod=ppt_cod AND ((ppt_fe3 - ppt_fe2) < 0) $add_busqueda ORDER BY restante";
	$objResponse = new xajaxResponse ( );
	report_proceso_Gral ( $add_busqueda, $mi_consulta, $objResponse, $chekeados );
	return $objResponse;
}
$xajax->registerFunction ( "report_proceso_06" );
function report_proceso_06($add_busqueda) {
	/*               1 2 3 4 5 6 7 8 9 10 11 12*/
	$chekeados = array (1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 1, 1 );
	$mi_consulta = "SELECT * FROM vista_proceso
		 WHERE ppt_cod=ppt_cod  $add_busqueda ORDER BY ppt_nom";
	$objResponse = new xajaxResponse ( );
	report_proceso_Gral_Requisitos ( $add_busqueda, $mi_consulta, $objResponse, $chekeados );
	return $objResponse;
}

$xajax->registerFunction ( "report_proceso_Gral" );

function report_proceso_Gral($add_busqueda, $mi_consulta, $objResponse, $chekeados) {
	if (isset ( $add_busqueda )) {
		$add_busqueda = cambiarComillas ( FALSE, $add_busqueda );
	
	}
	
	$dbx = new MySql ( );
	
	$dby = new MySQL ( );
	
	$my_return = "";
	
	//$my_return.= "Nombre del nueño".$_SESSION["usuario"]["name"];
	

	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='80%'>PROYECTOS EN PROCESO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$header = array ('Nro', 'Codigo de Referencia', 'Nombre', 'Tipo de Proceso', 'Proyecto Relacionado', 'POA', "Etapas Cumplidas", 'Fecha de inicio', 'Fecha Final', 'Fecha Final Estimada', 'Dias restantes', 'Observaciones', 'Estado' );
	$cont_temporal = 0;
	
	foreach ( $header as $index => $value ) {
		$checked = "";
		if (isset ( $chekeados [$cont_temporal] )) {
			if ($chekeados [$cont_temporal] == 1) {
				chekear ( 'true', $cont_temporal, count ( $header ) - 1 );
				$checked = "checked";
			} else
				chekear ( 'false', $cont_temporal, count ( $header ) - 1 );
		} else
			chekear ( 'false', $cont_temporal, count ( $header ) );
		
		if ($value == 'Nro')
			$my_return .= "<th width='35px'>$value
							<br/><input name='check_$cont_temporal' type='checkbox'  $checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' />
							</th>\n";
		else
			$my_return .= "<th>$value
						<br/><input name='check_$cont_temporal' type='checkbox'  $checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' />" . ($cont_temporal + 1) . "
						</th>\n";
		$cont_temporal ++;
	}
	
	$my_return .= "</tr>";
	
	$n = 1;
	
	if ($dbx->query ( $mi_consulta )) {
		
		//cargamos la planificacion del financiamiento
		$data = array ();
		while ( $dbx->get () ) {
			$ppt_cod = $dbx->field ( 'ppt_cod' );
			$ppt_ref = $dbx->field ( 'ppt_ref' );
			$ppt_nom = $dbx->field ( 'ppt_nom' );
			$ppt_prt_cod = $dbx->field ( 'ppt_prt_cod' );
			$nom_proy = $dbx->field ( 'nom_proy' );
			$ppt_poa = $dbx->field ( 'ppt_poa' );
			$ppt_fe1 = $dbx->field ( 'ppt_fe1' );
			$ppt_fe2 = $dbx->field ( 'ppt_fe2' );
			$ppt_fe3 = $dbx->field ( 'ppt_fe3' );
			$ppt_obs = $dbx->field ( 'ppt_obs' );
			$ppt_sta = $dbx->field ( 'ppt_sta' );
			$ppt_sta_ori = $ppt_sta;
			
			$tipo_proceso = $dby->getval ( "prt_nom", "SELECT prt_nom FROM proceso_tipo WHERE prt_cod=$ppt_prt_cod" );
			
			$m_sta = array ();
			$m_sta ["-1"] = "Cancelado";
			$m_sta ["1"] = "Completado";
			$m_sta ["0"] = "En Proceso";
			
			foreach ( $m_sta as $indice => $valor ) {
				if ($indice == $ppt_sta) {
					$ppt_sta = $valor;
					break;
				}
			}
			
			$dbm = new MySql ( );
			
			$nroetapasnoconcluidas = intval ( $dbm->getval ( "no_cumplidas", "SELECT COUNT(pre_cod) AS no_cumplidas FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=0 " ) );
			
			$nroetapasnoaplica = intval ( $dbm->getval ( "no_aplica", "SELECT COUNT(pre_cod) AS no_aplica FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=-1 " ) );
			
			$nroetapastotales = intval ( $dbm->getval ( "total", "SELECT COUNT(pre_cod) AS total FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " ) );
			
			$nroetapasconcluidas = $nroetapastotales - ($nroetapasnoconcluidas + $nroetapasnoaplica);
			
			$relativo = $nroetapasconcluidas + $nroetapasnoaplica;
			
			$avance = ($relativo / $nroetapastotales) * 100;
			
			$tiptext = "Avance del Proceso ( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
			
			$etapas_y_porcentaje = "( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
			
			$avance = number_format ( $avance, 0 );
			
			$calculador = new clsWorkDays ( );
			
			if ($ppt_sta_ori == 1) {
				
				$fechaactual = date ( $ppt_fe2 );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
				
				//$objResponse->alert("nres:$nrodiasrestantes    FEC_ACT:($ppt_fe2)$fechaactual,_________FECP:($ppt_fe3)$fechaprevista");
				

				if ($nrodiasrestantes == 0) {
					
					$nrodiasrestantes = "-" . $calculador->days_diff ( $fechaprevista, $fechaactual );
				
				}
			
			} else {
				
				$fechaactual = date ( "Y-m-d", time () );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
			
			}
			
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" >";
			
			$data2 = array ();
			
			$data2 [] = getNBSP_pdf ( $n );
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_ref );
			$my_return .= "<td>" . getNBSP ( $ppt_ref ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_nom );
			$my_return .= "<td>" . getNBSP ( $ppt_nom ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $tipo_proceso );
			$my_return .= "<td>" . getNBSP ( $tipo_proceso ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $nom_proy );
			$my_return .= "<td>" . getNBSP ( $nom_proy ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_poa );
			$my_return .= "<td>" . getNBSP ( $ppt_poa ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $etapas_y_porcentaje );
			$my_return .= "<td>" . getNBSP ( $etapas_y_porcentaje ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe1 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe1 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe2 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe2 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe3 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe3 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $nrodiasrestantes );
			$my_return .= "<td>" . getNBSP ( $nrodiasrestantes ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_obs );
			$my_return .= "<td>" . getNBSP ( $ppt_obs ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_sta );
			$my_return .= "<td>" . getNBSP ( $ppt_sta ) . "</td>";
			
			$data [] = $data2;
			
			$my_return .= "</tr>";
			$n ++;
		
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$envio_header = urlencode ( serialize ( $header ) );
	$envio_data = urlencode ( serialize ( $data ) );
	
	$my_return .= "<a target='_blank' href='misreportes/printing.php?headers=$envio_header&datos=$envio_data' align='right' >Generar PDF</a>";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<a target='_blank' href='misreportes/printing_excel.php?headers=$envio_header&datos=$envio_data' align='right' >Generar EXCEL</a>";
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->assign ( "divReportes", "innerHTML", $my_return );
	
	return $objResponse;

}

function report_proceso_Gral_Requisitos($add_busqueda, $mi_consulta, $objResponse, $chekeados) {
	if (isset ( $add_busqueda )) {
		$add_busqueda = cambiarComillas ( FALSE, $add_busqueda );
	
	}
	
	$dbx = new MySql ( );
	
	$dby = new MySQL ( );
	
	$my_return = "";
	
	//$my_return.= "Nombre del nueño".$_SESSION["usuario"]["name"];
	

	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='80%'>PROYECTOS EN PROCESO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$header = array ('Nro', 'Codigo de Referencia', 'Nombre', 'Tipo de Proceso', 'Proyecto Relacionado', 'POA', "Etapas Cumplidas", 'Fecha de inicio', 'Fecha Final', 'Fecha Final Estimada', 'Requisitos', 'Observaciones', 'Estado' );
	$cont_temporal = 0;
	
	foreach ( $header as $index => $value ) {
		$checked = "";
		if (isset ( $chekeados [$cont_temporal] )) {
			if ($chekeados [$cont_temporal] == 1) {
				chekear ( 'true', $cont_temporal, count ( $header ) - 1 );
				$checked = "checked";
			} else
				chekear ( 'false', $cont_temporal, count ( $header ) - 1 );
		} else
			chekear ( 'false', $cont_temporal, count ( $header ) );
		
		if ($value == 'Nro')
			$my_return .= "<th width='35px'>$value
							<br/><input name='check_$cont_temporal' type='checkbox'  $checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' />
							</th>\n";
		else
			$my_return .= "<th>$value
						<br/><input name='check_$cont_temporal' type='checkbox'  $checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' />
						</th>\n";
		$cont_temporal ++;
	}
	
	$my_return .= "</tr>";
	
	$n = 1;
	
	if ($dbx->query ( $mi_consulta )) {
		
		//cargamos la planificacion del financiamiento
		$data = array ();
		while ( $dbx->get () ) {
			$ppt_cod = $dbx->field ( 'ppt_cod' );
			$ppt_ref = $dbx->field ( 'ppt_ref' );
			$ppt_nom = $dbx->field ( 'ppt_nom' );
			$ppt_prt_cod = $dbx->field ( 'ppt_prt_cod' );
			$nom_proy = $dbx->field ( 'nom_proy' );
			$ppt_poa = $dbx->field ( 'ppt_poa' );
			$ppt_fe1 = $dbx->field ( 'ppt_fe1' );
			$ppt_fe2 = $dbx->field ( 'ppt_fe2' );
			$ppt_fe3 = $dbx->field ( 'ppt_fe3' );
			$ppt_obs = $dbx->field ( 'ppt_obs' );
			$ppt_sta = $dbx->field ( 'ppt_sta' );
			$ppt_sta_ori = $ppt_sta;
			
			$tipo_proceso = $dby->getval ( "prt_nom", "SELECT prt_nom FROM proceso_tipo WHERE prt_cod=$ppt_prt_cod" );
			
			$m_sta = array ();
			$m_sta ["-1"] = "Cancelado";
			$m_sta ["1"] = "Completado";
			$m_sta ["0"] = "En Proceso";
			
			foreach ( $m_sta as $indice => $valor ) {
				if ($indice == $ppt_sta) {
					$ppt_sta = $valor;
					break;
				}
			}
			
			$dbm = new MySql ( );
			
			$nroetapasnoconcluidas = intval ( $dbm->getval ( "no_cumplidas", "SELECT COUNT(pre_cod) AS no_cumplidas FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=0 " ) );
			
			$nroetapasnoaplica = intval ( $dbm->getval ( "no_aplica", "SELECT COUNT(pre_cod) AS no_aplica FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=-1 " ) );
			
			$nroetapastotales = intval ( $dbm->getval ( "total", "SELECT COUNT(pre_cod) AS total FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " ) );
			
			$nroetapasconcluidas = $nroetapastotales - ($nroetapasnoconcluidas + $nroetapasnoaplica);
			
			$relativo = $nroetapasconcluidas + $nroetapasnoaplica;
			
			$avance = ($relativo / $nroetapastotales) * 100;
			
			$tiptext = "Avance del Proceso ( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
			
			$etapas_y_porcentaje = "( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
			
			$avance = number_format ( $avance, 0 );
			
			$requisitos = "";
			$dbz = new MySQL ( );
			if ($dbm->query ( "SELECT pre_cod,pre_obs FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod" )) {
				$conta = 1;
				while ( $dbm->get () ) {
					$requisitos .= "<font color='#0033FF' size='-2'>Etapa <font color='#FF0000'>$conta</font>(" . $dbm->field ( 'pre_obs' ) . ")</font><br/>";
					$consulta = "SELECT proyecto_requisito.*,etr_nom FROM proyecto_requisito,etapa_requisitos 
							WHERE proyecto_requisito.prq_etr_cod=etapa_requisitos.etr_cod AND prq_pre_cod=" . $dbm->field ( 'pre_cod' ) . " AND proyecto_requisito.prq_cum=1";
					/*$consulta="SELECT prq_obs,prq_fec FROM `proyecto_requisito` WHERE prq_pre_cod=".$dbm->field('pre_cod')." AND prq_cum=1";*/
					if ($dbz->query ( $consulta )) {
						while ( $dbz->get () ) {
							
							$requisitos .= "\t\t\t[" . $dbz->field ( 'etr_nom' ) . "(" . $dbz->field ( 'prq_fec' ) . ")]<br/>";
						}
					}
					$conta ++;
					$requisitos .= "<br/>";
				
				}
			
			}
			
			$calculador = new clsWorkDays ( );
			
			if ($ppt_sta_ori == 1) {
				
				$fechaactual = date ( $ppt_fe2 );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
				
				//$objResponse->alert("nres:$nrodiasrestantes    FEC_ACT:($ppt_fe2)$fechaactual,_________FECP:($ppt_fe3)$fechaprevista");
				

				if ($nrodiasrestantes == 0) {
					
					$nrodiasrestantes = "-" . $calculador->days_diff ( $fechaprevista, $fechaactual );
				
				}
			
			} else {
				
				$fechaactual = date ( "Y-m-d", time () );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
			
			}
			
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" >";
			
			$data2 = array ();
			
			$data2 [] = getNBSP_pdf ( $n );
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_ref );
			$my_return .= "<td>" . getNBSP ( $ppt_ref ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_nom );
			$my_return .= "<td>" . getNBSP ( $ppt_nom ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $tipo_proceso );
			$my_return .= "<td>" . getNBSP ( $tipo_proceso ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $nom_proy );
			$my_return .= "<td>" . getNBSP ( $nom_proy ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_poa );
			$my_return .= "<td>" . getNBSP ( $ppt_poa ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $etapas_y_porcentaje );
			$my_return .= "<td>" . getNBSP ( $etapas_y_porcentaje ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe1 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe1 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe2 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe2 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe3 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe3 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $requisitos );
			$my_return .= "<td>" . getNBSP ( $requisitos ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_obs );
			$my_return .= "<td>" . getNBSP ( $ppt_obs ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_sta );
			$my_return .= "<td>" . getNBSP ( $ppt_sta ) . "</td>";
			
			$data [] = $data2;
			
			$my_return .= "</tr>";
			$n ++;
		
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$envio_header = urlencode ( serialize ( $header ) );
	$envio_data = urlencode ( serialize ( $data ) );
	
	$my_return .= "<a target='_blank' href='misreportes/printing.php?headers=$envio_header&datos=$envio_data' align='right' >Generar PDF</a>";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<a target='_blank' href='misreportes/printing_excel.php?headers=$envio_header&datos=$envio_data' align='right' >Generar EXCEL</a>";
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->assign ( "divReportes", "innerHTML", $my_return );
	
	return $objResponse;

}
/**************************REPORTE PROCESO 01*****************************************/


$xajax->registerFunction ( "report_proceso_01" );

function report_proceso_01($add_busqueda) {
	
	if (isset ( $add_busqueda )) {
		$add_busqueda = cambiarComillas ( FALSE, $add_busqueda );
	
	}
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySQL ( );
	
	$my_return = "";
	
	//$my_return.= "Nombre del nueño".$_SESSION["usuario"]["name"];
	

	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='80%'>PROYECTOS EN PROCESO</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$header = array ('Nro', 'Codigo de Referencia', 'Nombre', 'Tipo de Proceso', 'Proyecto Relacionado', 'POA', "Etapas Cumplidas", 'Fecha de inicio', 'Fecha Final', 'Fecha Final Estimada', 'Dias Restantes', 'Observaciones', 'Estado' );
	$cont_temporal = 0;
	foreach ( $header as $index => $value ) {
		if ($value != 'Completo') {
			
			if ($value == 'Nro')
				$my_return .= "<th width='35px'>$value
							<br/><input name='check_$cont_temporal' type='checkbox'  checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' /></th>\n";
			else
				$my_return .= "<th>$value
						<br/><input name='check_$cont_temporal' type='checkbox'  checked  
							onChange='xajax_chekear(this.checked,$cont_temporal," . (count ( $header ) - 1) . ");' /></th>\n";
			$cont_temporal ++;
		} else {
			$my_return .= "<th width='35px'>$value</th>\n";
		}
	}
	
	$my_return .= "</tr>";
	
	$n = 1;
	
	$mi_consulta = "SELECT * FROM vista_proceso WHERE ppt_cod=ppt_cod $add_busqueda ORDER BY ppt_nom";
	
	if ($dbx->query ( $mi_consulta )) {
		
		//cargamos la planificacion del financiamiento
		$data = array ();
		while ( $dbx->get () ) {
			$ppt_cod = $dbx->field ( 'ppt_cod' );
			$ppt_ref = $dbx->field ( 'ppt_ref' );
			$ppt_nom = $dbx->field ( 'ppt_nom' );
			$ppt_prt_cod = $dbx->field ( 'ppt_prt_cod' );
			$nom_proy = $dbx->field ( 'nom_proy' );
			$ppt_poa = $dbx->field ( 'ppt_poa' );
			$ppt_fe1 = $dbx->field ( 'ppt_fe1' );
			$ppt_fe2 = $dbx->field ( 'ppt_fe2' );
			$ppt_fe3 = $dbx->field ( 'ppt_fe3' );
			$ppt_obs = $dbx->field ( 'ppt_obs' );
			$ppt_sta = $dbx->field ( 'ppt_sta' );
			$ppt_sta_ori = $ppt_sta;
			
			$tipo_proceso = $dby->getval ( "prt_nom", "SELECT prt_nom FROM proceso_tipo WHERE prt_cod=$ppt_prt_cod" );
			
			$m_sta = array ();
			$m_sta ["-1"] = "Cancelado";
			$m_sta ["1"] = "Completado";
			$m_sta ["0"] = "En Proceso";
			foreach ( $m_sta as $indice => $valor ) {
				if ($indice == $ppt_sta) {
					$ppt_sta = $valor;
					break;
				}
			}
			//$objResponse->alert($nom_proy);
			

			//$nom_proy=$dby->getval("pro_nom","SELECT pro_nom FROM proyecto WHERE pro_cod=$ppt_pro_cod");
			

			$dbm = new MySql ( );
			
			$nroetapasnoconcluidas = intval ( $dbm->getval ( "no_cumplidas", "SELECT COUNT(pre_cod) AS no_cumplidas FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=0 " ) );
			
			$nroetapasnoaplica = intval ( $dbm->getval ( "no_aplica", "SELECT COUNT(pre_cod) AS no_aplica FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=-1 " ) );
			
			$nroetapastotales = intval ( $dbm->getval ( "total", "SELECT COUNT(pre_cod) AS total FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " ) );
			
			$nroetapasconcluidas = $nroetapastotales - ($nroetapasnoconcluidas + $nroetapasnoaplica);
			
			$relativo = $nroetapasconcluidas + $nroetapasnoaplica;
			
			$avance = ($relativo / $nroetapastotales) * 100;
			
			/*$tiptext = "Avance del Proceso ( ".$relativo." Etapas concluidas / ".$nroetapastotales." Etapas totales), ".number_format($avance, 2)."% ";*/
			
			$etapas_y_porcentaje = "( " . $relativo . " Etapas concluidas / " . $nroetapastotales . " Etapas totales), " . number_format ( $avance, 2 ) . "% ";
			
			/*$avance = number_format($avance, 0);*/
			
			$calculador = new clsWorkDays ( );
			
			if ($ppt_sta_ori == 1) {
				
				$fechaactual = date ( $ppt_fe2 );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
				
				if ($nrodiasrestantes == 0) {
					
					$nrodiasrestantes = "-" . $calculador->days_diff ( $fechaprevista, $fechaactual );
				
				}
			
			} else {
				
				$fechaactual = date ( "Y-m-d", time () );
				
				$fechaprevista = $ppt_fe3;
				
				$nrodiasrestantes = $calculador->days_diff ( $fechaactual, $fechaprevista );
			
			}
			
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" >";
			
			$data2 = array ();
			
			$data2 [] = getNBSP_pdf ( $n );
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_ref );
			$my_return .= "<td>" . getNBSP ( $ppt_ref ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_nom );
			$my_return .= "<td>" . getNBSP ( $ppt_nom ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $tipo_proceso );
			$my_return .= "<td>" . getNBSP ( $tipo_proceso ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $nom_proy );
			$my_return .= "<td>" . getNBSP ( $nom_proy ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_poa );
			$my_return .= "<td>" . getNBSP ( $ppt_poa ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $etapas_y_porcentaje );
			$my_return .= "<td>" . getNBSP ( $etapas_y_porcentaje ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe1 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe1 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe2 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe2 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_fe3 );
			$my_return .= "<td>" . getNBSP ( $ppt_fe3 ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $nrodiasrestantes );
			$my_return .= "<td>" . getNBSP ( $nrodiasrestantes ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_obs );
			$my_return .= "<td>" . getNBSP ( $ppt_obs ) . "</td>";
			
			$data2 [] = getNBSP_pdf ( $ppt_sta );
			$my_return .= "<td>" . getNBSP ( $ppt_sta ) . "</td>";
			
			$data [] = $data2;
			
			$my_return .= "</tr>";
			$n ++;
		
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$envio_header = urlencode ( serialize ( $header ) );
	$envio_data = urlencode ( serialize ( $data ) );
	
	$my_return .= "<a target='_blank' href='misreportes/printing.php?headers=$envio_header&datos=$envio_data' align='right' >Generar PDF</a>";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<a target='_blank' href='misreportes/printing_excel.php?headers=$envio_header&datos=$envio_data' align='right' >Generar EXCEL</a>";
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->assign ( "divReportes", "innerHTML", $my_return );
	
	return $objResponse;

}

?>