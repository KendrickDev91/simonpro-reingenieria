<?php

/**
 * a qui se almacenan todas las funcionalidades de la parte de etapas y requisitos
 */

$xajax->registerFunction ( "load_etapas" );

function load_etapas($ppt_cod) {
	
	$dbx = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	if (check_access_opc ( 49 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Etapas de este proceso";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		//$my_return.="<fieldset class=\"field_title\"><table width='100%' class='table_box' border=0><tr><td width=\"100%\" style=\"color: #333333; font-size: 14px\"><strong>&raquo; Etapas del Proceso</strong></td></tr></table></fieldset>";		

		$colspan = 4;
		
		$name = $dbx->getval ( "ppt_nom", "SELECT ppt_nom FROM proyecto_proceso WHERE ppt_cod=$ppt_cod " );
		
		$my_title = "<table width='100%'  border='0' class='table'>";
		
		$my_title .= "<tr>";
		
		$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
		
		$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
		
		$my_title .= "<table width='100%' class='table_box' border=0><tr>";
		
		$my_title .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Etapas del Proceso: $name</strong></span></td>";
		
		$my_title .= "</tr></table>";
		
		$my_title .= "</fieldset>";
		
		$my_title .= "</td>";
		
		$my_title .= "</tr>";
		
		$my_title .= "</table>";
		
		$my_return .= $my_title;
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Etapa</th>";
		
		$my_return .= "<th>Fecha Inicio</th>";
		
		$my_return .= "<th>Fecha Fin Real</th>";
		
		$my_return .= "<th>Fecha Fin Estimada</th>";
		
		$my_return .= "<th>Restantes<br>DíasHabi.</th>";
		
		$my_return .= "<th>Retraso<br>DíasHabi.</th>";
		
		$my_return .= "<th>Estado</th>";
		
		$my_return .= "<th>Observaciones</th>";
		
		/*if(check_access_opc(130)==TRUE)
			{
			$my_return.="<th width='50px' style='font-size:9px'>Imprimir</th>";
			}*/
		
		if (check_access_opc ( 55 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Ver Requisitos.</th>";
		
		}
		
		if (check_access_opc ( 54 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar Etapa.</th>";
		
		}
		
		/*if(check_access_opc(156)==TRUE)
		{
			$my_return.="<th width='50px' style='font-size:9px'>Editar Fechas</th>";
		}*/
		
		$dby = new MySql ( );
		
		$my_sql = "SELECT * FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod ORDER BY pre_cod ";
		
		if ($dbx->query ( $my_sql )) {
			
			$n = 1;
			
			while ( $dbx->get () ) {
				
				$estado = getMyEstadoGen ( $dbx->field ( "pre_est" ) );
				
				$fechainicio = getTextoSugerido ( $dbx->field ( "pre_fe1" ) );
				
				$fechaestimada = $dbx->field ( "pre_fe1" );
				
				$fechafinreal = $dbx->field ( "pre_fe2" );
				
				$fechafinestimada = $dbx->field ( "pre_fe3" );
				
				$sta = intval ( $dbx->field ( "pre_est" ) );
				
				$date = new clsWorkDays ( );
				
				if ($sta != 1) {
					
					$fechaactual = date ( "Y-m-d", time () );
					
					$restantes = $date->days_diff ( $fechaactual, $fechafinestimada );
					
					if ($restantes <= 0) {
						
						$retraso = $date->days_diff ( $fechafinestimada, $fechaactual );
					
					} else {
						
						$retraso = 0;
					
					}
				
				} else {
					
					$fechaactual = $fechafinreal;
					
					$restantes = $date->days_diff ( $fechaactual, $fechafinestimada );
					
					if ($restantes <= 0) {
						
						$retraso = $date->days_diff ( $fechafinestimada, $fechaactual );
					
					} else {
						
						$retraso = 0;
					
					}
				
				}
				
				$texto = $dbx->field ( "pre_obs" );
				
				$pre_cod = $dbx->field ( "pre_cod" );
				
				$pet_cod = $dbx->field ( "pre_pet_cod" );
				
				$mysql2 = "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pet_cod ";
				
				$nombretapa = $dby->getval ( "pet_nom", $mysql2 );
				
				if ($_SESSION ["etapa_req_cod"] == $pre_cod) {
					
					$valor = "bgcolor='yellow'";
				
				} else {
					
					$valor = "bgcolor='white'";
				
				}
				
				$my_return .= "<tr $valor>";
				
				$my_return .= "<td align='center'>" . $n ++ ."</td>";
				
				$my_return .= "<td align='left'>" . $nombretapa . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano($fechainicio) . "</td>";
				
				if ($fechafinreal == "0000-00-00") {
					
					$fechafinreal = "";
				
				}
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano($fechafinreal) . "</td>";
				
				$my_return .= "<td align='left'>" . formatoFechaBoliviano($fechafinestimada) . "</td>";
				
				$my_return .= "<td align='left'>" . $restantes . "</td>";
				
				$my_return .= "<td align='left'>" . $retraso . "</td>";
				
				$my_return .= "<td align='left'>" . $estado . "</td>";
				
				$my_return .= "<td align='left'>" . char_normalize_inversa($texto) . "</td>";
				
				

				if (check_access_opc ( 55 ) == TRUE) 

				{
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Ver los Requisitos y Documentos de la etapa: " . ($n - 1) ) . "\" onclick=\"xajax_load_requisitos(" . $pre_cod . "," . ($n - 1) . ");xajax_load_documentos_etapa(" . $dbx->field ( "pre_ppt_cod" ) . "," . $pre_cod . "," . ($n - 1) . ");\"><img src='images/documentos.gif' border='0' /></span></td>";
				
				}
				
				if (check_access_opc ( 54 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Requisitos y Documentos de la etapa: " . ($n - 1) ) . "\" onclick=\"xajax_conf_del_etapa_req_doc(" . $pre_cod . "," . $dbx->field ( "pre_ppt_cod" ) . "," . ($n - 1) . ",'$nombretapa');\"><img src='images/eliminar.gif' border='0' /></span></td>";
				
				}
			
				
				$my_return .= "</tr>";
			
			}
		
		} else {
			
			$my_return = "<table width='100%' border='0' class='table'><tr><td>Error no se crearon las etapas del tipo de proceso.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		//$objResponse->clear("divRequerimientos","innerHTML");		

		//$objResponse->clear("divDocumentosEtapas","innerHTML");		

		$objResponse->assign ( "divEtapas", "innerHTML", $my_return );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( 'edit_etapa' );

function edit_etapa($pre_cod, $ppt_cod) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("Se llega con los siguientes datos $prq_cod,$pre_cod,$numero");	

	if (check_access_opc ( 53 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR una Etapa!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		if ($dbx->get ( "SELECT * FROM proyecto_etapa WHERE pre_cod=$pre_cod " )) {
			
			foreach ( $dbx->fields as $index => $value ) 

			{
				
				if (! is_integer ( $index )) 

				{
					
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				}
			
			}
			
			$nombreetapa = $dby->getval ( "pet_nom", "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pre_pet_cod " );
			
			$my_return .= "<form name=\"frm_etapa\" id=\"frm_etapa\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='pre_cod' type='hidden' value='" . $pre_cod . "'>";
			
			$my_return .= "<input name='ppt_cod' type='hidden' value='" . $ppt_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4'>ETAPA: " . $nombreetapa . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4' align='right'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_etapa','frm_etapa');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='pre_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Requisito" ) . "\">$pre_obs</textarea></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
			
			$objResponse->call ( "sm('mbox',400,120)" );
		
		} else {
			
			$msg = utf8_encode ( "No se encuentran los datos del Requerimiento a ser editado!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( 'save_etapa' );

function save_etapa($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$msg_error = "";
	
	$pre_cod = $data ["pre_cod"];
	
	$ppt_cod = $data ["ppt_cod"];
	
	if ($data ["pre_obs"] == "") {
		
		$msg_error = "Es necesario que el usuario coloque observaciones a acerca de la etapa";
	
	}
	
	if (isset ( $msg_error ) && $msg_error != "") {
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
		$objResponse->alert ( utf8_encode ( $msg_error ) );
	
	} else {
		
		$dbx->update ( "proyecto_etapa", "pre_cod=" . $data ["pre_cod"] );
		
		foreach ( $data as $index => $value ) 

		{
			
			$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
		
		}
		
		if (! $dbx->update ()) {
			
			$msg_error = "No se pudo actualizar la Etapa";
		
		}
	
	}
	
	if (isset ( $msg_error ) && $msg_error == "") 

	{
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_etapas($ppt_cod)', 1)" );
	
	} else {
		
		$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( 'load_requisitos' );

function load_requisitos($pre_cod, $numero) {
	
	$dbx = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dbx = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$_SESSION ["etapa_req_cod"] = $pre_cod;
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("se llega aqui con $pre_cod");	

	if (check_access_opc ( 55 ) == FALSE) {
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Requisitos de esta Etapa";
		
		$objResponse->assign ( "divRequerimientos", "innerHTML", utf8_encode ( $msg ) );
		
		return $objResponse;
	
	} else {
		
		$my_return = "";
		
		$pet_cod = $dbx->getval ( "pre_pet_cod", "SELECT pre_pet_cod FROM proyecto_etapa WHERE pre_cod=$pre_cod " );
		
		$name = $dbx->getval ( "pet_nom", "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pet_cod " );
		
		$colspan = 4;
		
		$my_title = "<table width='100%'  border='0' class='table'>";
		
		$my_title .= "<tr>";
		
		$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
		
		$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
		
		$my_title .= "<table width='100%' class='table_box' border=0><tr>";
		
		$my_title .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Requerimientos de la Etapa $name</strong></span></td>";
		
		$my_title .= "</tr></table>";
		
		$my_title .= "</fieldset>";
		
		$my_title .= "</td>";
		
		$my_title .= "</tr>";
		
		$my_title .= "</table>";
		
		$my_return .= $my_title;
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Requisito</th>";
		
		$my_return .= "<th>Fecha</th>";
		
		$my_return .= "<th>Estado</th>";
		
		$my_return .= "<th>Observaciones</th>";
		
		if (check_access_opc ( 56 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar Requisito.</th>";
		
		}
		
		if (check_access_opc ( 57 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar Requisito.</th>";
		
		}
		
		$my_query = "SELECT proyecto_requisito.*,etr_nom FROM proyecto_requisito,etapa_requisitos WHERE proyecto_requisito.prq_etr_cod=etapa_requisitos.etr_cod AND prq_pre_cod=$pre_cod ";
		
		if ($dbx->query ( $my_query )) {
			
			$n = 1;
			
			while ( $dbx->get () ) {
				
				$nro = $numero . "." . $n;
				
				$estado = getMyEstadoGen ( $dbx->field ( "prq_cum" ) );
				
				$nombreetapa = $dbx->field ( "etr_nom" );
				
				$prq_cod = $dbx->field ( "prq_cod" );
				
				$ppt_cod = $dbx->field ( "prq_ppt_cod" );
				
				$fecha = getTextoSugerido ( $dbx->field ( "prq_fec" ) );
				
				$texto = $dbx->field ( "prq_obs" );
				
				$my_return .= "<tr id='prq_cod_'" . $prq_cod . ">";
				
				$my_return .= "<td align='center'>" . $nro . "</td>";
				
				$my_return .= "<td align='left'>" . $nombreetapa . "</td>";
				
				$my_return .= "<td align='left'>" . $fecha . "</td>";
				
				$my_return .= "<td align='left'>" . $estado . "</td>";
				
				$my_return .= "<td align='left'>" . $texto . "</td>";
				
				if (check_access_opc ( 56 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el requisito : " . $nro ) . "\" onclick=\"xajax_edit_requisito($prq_cod,$pre_cod,$numero);\"><img src='images/editar.gif' border='0' /></span></td>";
				
				}
				if (check_access_opc ( 57 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el requisito : " . $nro ) . "\" onclick=\"xajax_conf_del_requisito_etapa($prq_cod,$pre_cod,$numero);\"><img src='images/eliminar.gif' border='0' /></span></td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
		
		} else {
			
			$msg = "No existen registros de REQUERIMIENTOS para esta etapa";
			
			$objResponse->assign ( "divRequerimientos", "innerHTML", utf8_encode ( $msg ) );
			
			return $objResponse;
		
		}
	
	}
	
	$my_return .= "</table>";
	
	//$my_return = "LLegan los datos = $pre_cod y $numero";	

	$objResponse->call ( "setTimeout('xajax_load_etapas($ppt_cod)', 1)" );
	
	$objResponse->assign ( "divRequerimientos", "innerHTML", $my_return );
	
	return $objResponse;

}


$xajax->registerFunction ( "conf_del_etapa_req_doc" );

function conf_del_etapa_req_doc($pre_cod, $pre_ppt_cod, $numero, $nombretapa) {
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 54 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR ETAPAS!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar la ETAPA:<br>&raquo; (" . $numero . ")$nombretapa ?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_etapa_req_doc($pre_cod,$pre_ppt_cod,$numero,'$nombretapa');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "del_etapa_req_doc" );

function del_etapa_req_doc($pre_cod, $pre_ppt_cod, $numero, $nombretapa) {
	
	//$ext_file = "file";
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	//$dbz = new MySql ( );
	
	$msg_error = "";
	
	if ($dbx->query ( "SELECT pr.`prq_cod` FROM proyecto_requisito pr WHERE  pr.`prq_pre_cod`=$pre_cod" )) {
		while ( $dbx->get () ) {
			$prq_cod = $dbx->field ( 'prq_cod' );
			
			$consulta = "SELECT mo.`mod_cod`,doc.`doc_cod`,doc.`doc_nom` 								FROM modulo mo, documento doc								WHERE mo.`mod_doc_cod`=doc.`doc_cod` 								AND mo.`mod_nom_mut`='proyecto_requisito' AND mo.`mod_cod_mut`=$prq_cod";
			//$objResponse->alert("$consulta");			if ($dby->query ( $consulta )) {
				
				while ( $dby->get () ) {
					//$mod_cod = $dby->field ( "mod_cod" );
					
					$doc_cod = $dby->field ( "doc_cod" );
					archivarBorrarFileProceso($doc_cod);
					/*if ($dbz->delete ( "modulo", "mod_cod=" . $mod_cod )) {
						
						if ($dbz->delete ( "documento", "doc_cod=" . $doc_cod )) {
							$file_borrar = "documentos/$doc_cod.$ext_file";
							@unlink ( $file_borrar );
						
						} else
							$msg_error .= "DOCUMENTO COD: $doc_cod\n";
					
					} else {
						
						$msg_error .= "MODULO COD: $mod_cod\n";
					}*/
				
				}
			
			}
			$dby->delete ( "proyecto_requisito", "prq_cod=" . $prq_cod );
		
		}
	
	}
	
	if ($msg_error != "") {
		$objResponse->alert ( $msg_error );
	} else {
		if (! $dbx->delete ( "proyecto_etapa", "pre_cod=$pre_cod" )) {
			$objResponse->alert ( "No se pudo borrar esta etapa." );
		} else {
			$objResponse->alert ( "TODO OK-SE BORRO CON EXITO" );
			$objResponse->clear ( "divDocumentosEtapas", "innerHTML" );
			$objResponse->clear ( "divRequerimientos", "innerHTML" );
			$objResponse->call ( "setTimeout('xajax_load_etapas($pre_ppt_cod)', 1)" );
		}
	}
	

	return $objResponse;

}

$xajax->registerFunction ( "edit_requisito" );

function edit_requisito($prq_cod, $pre_cod, $numero) {
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("Se llega con los siguientes datos $prq_cod,$pre_cod,$numero");	

	if (check_access_opc ( 56 ) == FALSE) 

	{
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para EDITAR un Requerimiento!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		
		if ($dbx->get ( "SELECT * FROM proyecto_requisito WHERE prq_cod=$prq_cod " )) {
			
			foreach ( $dbx->fields as $index => $value ) 

			{
				
				if (! is_integer ( $index )) 

				{
					
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				}
			
			}
			
			$nombrereq = $dby->getval ( "etr_nom", "SELECT etr_nom FROM etapa_requisitos WHERE etr_cod=$prq_etr_cod " );
			
			if (isset ( $prq_fec ) && $prq_fec != "") {
				
				$valoresPrimera = explode ( "-", $prq_fec );
				
				$fip_year = $valoresPrimera [0];
				
				$fip_month = $valoresPrimera [1];
				
				$fip_day = $valoresPrimera [2];
			
			} else {
				
				$fip_year = date ( "Y" );
				
				$fip_month = date ( "m" );
				
				$fip_day = date ( "d" );
			
			}
			
			$my_return .= "<form name=\"frm_requisito\" id=\"frm_requisito\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='prq_cod' type='hidden' value='" . $prq_cod . "'>";
			
			$my_return .= "<input name='pre_cod' type='hidden' value='" . $pre_cod . "'>";
			
			$my_return .= "<input name='ppt_cod' type='hidden' value='" . $prq_ppt_cod . "'>";
			
			$my_return .= "<input name='numero' type='hidden' value='" . $numero . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4'>REQUISITO: " . $nombrereq . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='4' align='right'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_requisito','frm_requisito');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<a href='#' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></a>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<td align='right'><strong>Estado</strong></td>";
			
			$my_return .= "<td align='left'>";
			
			$my_return .= "<select name=\"prq_cum\" title='mbox'>";
			
			$prq_cum = intval ( $prq_cum );
			
			switch ($prq_cum) {
				
				case - 1 :
					
					$my_return .= "<option selected=\"selected\" value='-1'>N/A</option>";
					
					$my_return .= "<option value='0'>No Cumplida</option>";
					
					$my_return .= "<option value='1'>Cumplida</option>";
					
					break;
				
				case 0 :
					
					$my_return .= "<option value='-1'>N/A</option>";
					
					$my_return .= "<option selected=\"selected\" value='0'>No Cumplida</option>";
					
					$my_return .= "<option value='1'>Cumplida</option>";
					
					break;
				
				case 1 :
					
					$my_return .= "<option value='-1'>N/A</option>";
					
					$my_return .= "<option value='0'>No Cumplida</option>";
					
					$my_return .= "<option selected=\"selected\" value='1'>Cumplida</option>";
					
					break;
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Fecha</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'>";
			
			$my_return .= "<select name=\"fip_day\" title='mbox'>";
			
			for($i = 1; $i <= 31; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fip_day ) && intval ( $fip_day ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fip_month\" title='mbox'>";
			
			for($i = 1; $i <= 12; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fip_month ) && intval ( $fip_month ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fip_year\" title='mbox'>";
			
			for($i = date ( "Y" ) - 2; $i <= date ( "Y" ) + 10; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fip_year ) && intval ( $fip_year ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'><textarea rows=\"3\" name='prq_obs' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCIÓN del Requisito" ) . "\">$prq_obs</textarea></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
			
			$objResponse->call ( "sm('mbox',400,180)" );
		
		} else {
			
			$msg = utf8_encode ( "No se encuentran los datos del Requerimiento a ser editado!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_requisito_etapa" );

function conf_del_requisito_etapa($prq_cod, $pre_cod, $numero) {
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("Se llega con los siguientes datos $doc_cod,$numero,$pre_cod,$n,$ppt_cod ");	

	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 57 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR REQUISITOS!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else {
		
		if ($dbx->get ( "SELECT prq_etr_cod FROM proyecto_requisito WHERE prq_cod=$prq_cod " )) {
			$nombrereq = $dby->getval ( "etr_nom", "SELECT etr_nom FROM etapa_requisitos WHERE etr_cod=" . $dbx->field ( 'prq_etr_cod' ) );
		}
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Documento:<br>&raquo; (" . $nombrereq . ") ?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_requisito_etapa($prq_cod,$pre_cod,$numero,'$nombrereq');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "del_requisito_etapa" );

function del_requisito_etapa($prq_cod, $pre_cod, $numero, $nombrereq) {
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//eliminamos el registro de la tabla intermedia primero	

	if (! $dbx->delete ( "proyecto_requisito", "prq_cod=" . $prq_cod )) {
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL REQUISITO $nombrereq" );
	
	} else {
		//$objResponse->alert("Se elimino el requisito con exito");		$objResponse->call ( "setTimeout('xajax_load_requisitos($pre_cod,$numero)', 1)" );
	}

	
	return $objResponse;

}

$xajax->registerFunction ( "save_requisito" );

function save_requisito($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$msg_error = "";
	
	$my_query = "SELECT ppt_fe1 FROM proyecto_proceso WHERE ppt_cod=" . $data ["ppt_cod"];
	
	$fechainicioproceso = $dbx->getval ( "ppt_fe1", $my_query );
	
	$my_query = "SELECT ppt_fe2 FROM proyecto_proceso WHERE ppt_cod=" . $data ["ppt_cod"];
	
	$fechafinproceso = $dbx->getval ( "ppt_fe2", $my_query );
	
	$pre_cod = $data ["pre_cod"];
	
	$pre_cod2 = $pre_cod;
	
	$numero = $data ["numero"];
	
	$ppt_cod = $data ["ppt_cod"];
	
	$valoresPrimera = explode ( "-", $fechainicioproceso );
	
	$fecip_year = $valoresPrimera [0];
	
	$fecip_month = $valoresPrimera [1];
	
	$fecip_day = $valoresPrimera [2];
	
	if (isset ( $fechafinproceso ) && $fechafinproceso != "") {
		
		$valoresSegunda = explode ( "-", $fechafinproceso );
		
		$fecfp_year = $valoresSegunda [0];
		
		$fecfp_month = $valoresSegunda [1];
		
		$fecfp_day = $valoresSegunda [2];
		
		$tipo = 0;
	
	} else {
		
		$tipo = 1;
	
	}
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$msg_error .= "- Porfavor ingrese la FECHA de del requerimiento!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	//verificamos que la fecha de inicio no sea anterior a la fecha de inicio del proceso ni mayor que la fecha de fin 	

	if ((gregoriantojd ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] ) - gregoriantojd ( $fecip_month, $fecip_day, $fecip_year )) < 0) {
		
		$msg_error .= "- La fecha debe ser posterior a la de inicio del proceso $fechainicioproceso \n";
	
	}
	
	/*if($tipo==0){
		if( (gregoriantojd($fecfp_month,$fecfp_day,$fecfp_year)-gregoriantojd($data["fip_month"],$data["fip_day"],$data["fip_year"])) < 0)
		{
			$msg_error.="- La fecha debe ser anterior a la de finalizacion del proceso $fechafinproceso \n";
		}
	}*/
	
	if (isset ( $msg_error ) && $msg_error != "") {
		
		$msg_error = "Se necesitan los siguientes datos:\n" . $msg_error;
		
	//$objResponse->alert(utf8_encode($msg_error));	

	} else {
		
		$dbx->update ( "proyecto_requisito", "prq_cod=" . $data ["prq_cod"] );
		
		$prq_fec = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		
		$data ["prq_fec"] = $prq_fec;
		
		//$data["prq_fec"]= $prq_fec;			

		foreach ( $data as $index => $value ) 

		{
			
			$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
		
		}
		
		if (! $dbx->update ()) {
			
			$msg_error .= "No se pudo actualizar El requerimiento";
		
		} else {
			
			//modificamos el estado de el proceso			

			$dba = new MySql ( );
			
			if ($dba->get ( "SELECT * FROM proyecto_etapa WHERE pre_cod=$pre_cod2 " )) {
				
				$datos = array ();
				
				foreach ( $dba->fields as $index => $value ) 

				{
					
					if (! is_integer ( $index )) 

					{
						
						eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
					
					}
				
				}
				
				//ya tenemos a disposicion las variables de proyecto etapa				

				$nrodereqnocumplidos = $dba->getval ( "no_cumplidas", "SELECT COUNT(prq_cod) AS no_cumplidas FROM proyecto_requisito WHERE prq_pre_cod=$pre_cod2 AND prq_cum=0 " );
				
				$nrodereqtotal = $dba->getval ( "total", "SELECT COUNT(prq_cod) AS total FROM proyecto_requisito WHERE prq_pre_cod=$pre_cod2 " );
				
				$nrodereqnoaplica = $dba->getval ( "no_aplica", "SELECT COUNT(prq_cod) AS no_aplica FROM proyecto_requisito WHERE prq_pre_cod=$pre_cod2 AND prq_cum=-1 " );
				
				if ($nrodereqnocumplidos == "" || intval ( $nrodereqnocumplidos ) == 0) {
					
					//ya no hay tareas pendientes					

					$datos ["pre_est"] = 1;
				
				} else {
					
					$datos ["pre_est"] = 0;
				
				}
				
				if ($nrodereqtotal != "" && $nrodereqnoaplica != "" && intval ( $nrodereqnoaplica ) == intval ( $nrodereqtotal )) {
					
					$datos ["pre_est"] = - 1;
				
				}
				
				if ($datos ["pre_est"] == 1 || $datos ["pre_est"] == - 1) {
					
					$mayorfecha = $dba->getval ( "total2", "SELECT MAX(prq_fec) AS total2 FROM proyecto_requisito WHERE prq_pre_cod=$pre_cod2 " );
					
					//$datos["pre_fe1"] = $menorfecha;					

					$datos ["pre_fe2"] = $mayorfecha;
				
				} else {
					
				//$datos["pre_fe2"] = null;//YYY				

				}
				
				$dba->update ( "proyecto_etapa", "pre_cod=" . $pre_cod2 );
				
				//$objResponse->alert("precod $ppt_cod ");				

				foreach ( $datos as $indice => $valor ) {
					
					$dba->edit ( $indice, htmlentities ( utf8_decode ( $valor ) ) );
				
				}
				
				if (! $dba->update ()) {
					
					$msg_error .= "No se pudo actualizar La Etapa.\n";
				
				} else {
					
					//actualizar el proceso unicamente el estado					

					$nroetapasnoconcluidas = $dba->getval ( "no_cumplidas", "SELECT COUNT(pre_cod) AS no_cumplidas FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=0 " );
					
					$nroetapasnoaplica = $dba->getval ( "no_aplica", "SELECT COUNT(pre_cod) AS no_aplica FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod AND pre_est=-1 " );
					
					$nroetapastotales = $dba->getval ( "total", "SELECT COUNT(pre_cod) AS total FROM proyecto_etapa WHERE pre_ppt_cod=$ppt_cod " );
					
					if ($nroetapasnoconcluidas == "" || intval ( $nroetapasnoconcluidas ) == 0) {
						
						$estado = 1;
					
					} else {
						
						$estado = 0;
					
					}
					
					if ($nroetapastotales != "" && $nroetapasnoaplica != "" && intval ( $nroetapastotales ) == intval ( $nroetapasnoaplica )) {
						
						$estado = 1;
					
					}
					
					$dba->update ( "proyecto_proceso", "ppt_cod=$ppt_cod " );
					
					$dba->edit ( "ppt_sta", $estado );
					
					if ($estado == 1) {
						
						$mayorfecha2 = $dba->getval ( "total2", "SELECT MAX(prq_fec) AS total2 FROM proyecto_requisito WHERE prq_ppt_cod=$ppt_cod " );
						
						$dba->edit ( "ppt_fe2", $mayorfecha2 );
					
					} else {
						
					//$dba->edit("ppt_fe2","");//YYY					

					}
					
					if (! $dba->update ()) {
						
						$msg_error .= "No se pudo actualizar el Proceso\n.";
					
					} else {
						
					// todo salio bien					

					}
				
				}
			
			}
		
		}
	
	}
	
	if (isset ( $msg_error ) && $msg_error == "") 

	{
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_etapas($ppt_cod)', 1)" );
		
		$objResponse->call ( "setTimeout('xajax_load_requisitos($pre_cod2,$numero)', 10)" );
	
	} else {
		
		$objResponse->alert ( utf8_encode ( $msg_error ) . "\nError encontrado:\n" . $dbx->str_error );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( 'load_documentos_etapa' );

function load_documentos_etapa($ppt_cod, $pre_cod, $numero) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	global $mod_cod;
	
	$usu_cod = $_SESSION ["usuario"] ["usu_cod"];
	
	if (check_access_opc ( 58 ) == FALSE) {
		
		$msg = "No tiene los permisos suficientes para visualizar los Documentos de la Etapa";
		
		$objResponse->assign ( "divDocumentosEtapas", "innerHTML", utf8_encode ( $msg ) );
		
		return $objResponse;
	
	} else {
		
		$my_return = "";
		
		$colspan = 4;
		
		$pet_cod = $dbx->getval ( "pre_pet_cod", "SELECT pre_pet_cod FROM proyecto_etapa WHERE pre_cod=$pre_cod " );
		
		$name = $dbx->getval ( "pet_nom", "SELECT pet_nom FROM proceso_etapa WHERE pet_cod=$pet_cod " );
		
		$my_title = "<table width='100%'  border='0' class='table'>";
		
		$my_title .= "<tr>";
		
		$my_title .= "<td style=\"border:0px;\" colspan='" . $colspan . "' align=\"center\" valign=\"top\">";
		
		$my_title .= "<fieldset class=\"field_title\" style=\"width:100%\">";
		
		$my_title .= "<table width='100%' class='table_box' border=0><tr>";
		
		$my_title .= "<td align='left' width='100%'><span style=\"font-size:14px;\"><strong>&raquo; Documentos de la Etapa $name</strong></span></td>";
		
		if (check_access_opc ( 59 ) == TRUE) 

		{
			
			$my_title .= "<td><input onClick=\"xajax_edit_documentos_etapa(" . $pre_cod . ",0," . $numero . "," . $ppt_cod . ");\" class='my_button' type='button' value='Agregar documento' /></td>";
		
		}
		
		$my_title .= "<td>&nbsp;&nbsp;<span class='my_href' onclick=\"document.getElementById('divDocumentosEtapas').innerHTML='';\" onMouseOver=\"" . get_my_tiptext ( "Cerrar documentos" ) . "\"><img border=0 src='images/cerrar.gif' /></span></td>";
		
		$my_title .= "</tr></table>";
		
		$my_title .= "</fieldset>";
		
		$my_title .= "</td>";
		
		$my_title .= "</tr>";
		
		$my_title .= "</table>";
		
		$my_return .= $my_title;
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Nombre</th>";
		
		$my_return .= "<th>Fecha</th>";
		
		$my_return .= "<th>Descripci&oacute;n</th>";
		
		$my_return .= "<th>Responsable</th>";
		
		if (check_access_opc ( 60 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Descargar</th>";
		
		}
		
		if (check_access_opc ( 62 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 61 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		/*
			 * ya se tiene el codigo de modulo y el de proceso junto con el de proyecto etapa
			 * primero se recuperan los documentos asociados a cada etapa del proceso de la tabla proyecto_etapa_documento y luego se lista cada uno de ellos a partir de 
			 * 
			 */
		
		$my_query = "SELECT pr.`prq_cod`,er.`etr_nom`  FROM proyecto_requisito pr, etapa_requisitos er				WHERE pr.`prq_etr_cod`=er.`etr_cod` AND prq_pre_cod=$pre_cod";
		
		if ($dbx->query ( $my_query )) {
			
			$n = 1;
			$doc_cods=array();
			while ( $dbx->get () ) {
				
				//ahora sacamos los datos de cada documento				$codigo_req = $dbx->field ( 'prq_cod' );
				$query="SELECT mo.`mod_cod`,doc.`doc_cod`,doc.`doc_nom`,doc.`doc_fec`,doc.`doc_des`,doc.`doc_fil`,doc.`doc_usu_cod`
								FROM modulo mo, documento doc
								WHERE mo.`mod_doc_cod`=doc.`doc_cod` 
								AND mo.`mod_nom_mut`='etapa' AND mo.`mod_cod_mut`=$codigo_req AND doc.doc_sta=1 ORDER BY doc.doc_fec" ;
//				$objResponse->alert($query);
				if ($dby->query ($query )) {
					
					while ( $dby->get () ) {
						$mod_cod = $dby->field ( "mod_cod" );
						
						$doc_cod = $dby->field ( "doc_cod" );
						
						$doc_nombre = $dby->field ( "doc_nom" );
						
						$doc_fecha = $dby->field ( "doc_fec" );
						
						$doc_des = $dby->field ( "doc_des" );
						
						$doc_fil = $dby->field ( "doc_fil" );
						
						$doc_usu_cod = $dby->field ( "doc_usu_cod" );
						
						$nombre_usuario = $dbz->getval ( "nombre", "SELECT CONCAT(s.`usu_nom`,' ',s.`usu_app`,' ',s.`usu_apm`) as nombre FROM `seg_usuarios` s WHERE s.`usu_cod`=$doc_usu_cod" );
						
						$numbershowed = $numero . "(" . $n . ")";
						
						$l11n = '' . $dbx->field ( "doc_fil" ) . '';
						
						$my_return .= "<tr id='doc_cod_'" . $doc_cod . ">";
						
						$my_return .= "<td align='center'>" . $numbershowed . "</td>";
						
						$my_return .= "<td align='left'>" . $doc_nombre . "</td>";
						
						$my_return .= "<td align='left'>" . $doc_fecha . "</td>";
						
						$my_return .= "<td align='left'>" . $doc_des . "</td>";
						
						$my_return .= "<td align='left'>" . $nombre_usuario . "</td>";
						
						//$objResponse->alert("$doc_cod,$pre_cod,$numero,$numbershowed,$ppt_cod");						

						if (check_access_opc ( 60 ) == TRUE) 

						{
							
							$file_donwload = selfContext()."documentos/procesos/$doc_fil";
							
							
							$nombre_img= "floppy_red.gif";
							if(existeArchivoEnServidor("documentos/procesos/$doc_fil"))
								$nombre_img="floppy.gif";
							
							$objResponse->call("downloader($doc_cod);");
							$doc_cods[]=$doc_cod;
							
							$link_descargar = "<a id='download_$doc_cod'  url='$file_donwload' title='$doc_nombre' class='my_href download' href='javascript:downloader($doc_cod)'  ><img src='images/$nombre_img' border='0' /></a>";
							$my_return .= "<td class='tdCenter'>$link_descargar</td>";
						
						}
						
						if (check_access_opc ( 62 ) == TRUE) 

						{
							
							$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Documento: " . $doc_nombre ) . "\" onclick='xajax_edit_documentos_etapa(" . $pre_cod . "," . $n . "," . $numero . "," . $ppt_cod . ", $doc_cod);'><img src='images/editar.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_modificar</td>";
						
						}
						
						if (check_access_opc ( 61 ) == TRUE) 

						{
							
							$link_eliminar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Documento: " . $doc_nombre ) . "\" onclick='xajax_conf_del_documentos_etapa($mod_cod,$doc_cod,$numero,$pre_cod,$n,$ppt_cod,\"$numbershowed\");'><img src='images/eliminar.gif' border='0' /></span>";
							
							$my_return .= "<td class='tdCenter'>$link_eliminar</td>";
						
						}
						
						$my_return .= "</tr>";
					}
				
				}
				
				$n ++;
			
			}
		
		} else {
			
			$my_return .= "<tr><td>No hay Documentos en la etapa correspondiente</td></tr>";
		
		}
	
	}
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "divDocumentosEtapas", "innerHTML", $my_return );
	
	foreach ($doc_cods as $index=>$valor)
		$objResponse->call("downloader($valor)");
	
	return $objResponse;

}

$xajax->registerFunction ( "conf_del_documentos_etapa" );

function conf_del_documentos_etapa($mod_cod, $doc_cod, $numero, $pre_cod, $n, $ppt_cod, $numbershowed) {
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("Se llega con los siguientes datos $doc_cod,$numero,$pre_cod,$n,$ppt_cod ");	

	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 61 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Documentos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else {
		
		$doc_nom = "";
		
		if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod=" . $doc_cod )) 

		{
			
			$doc_nom = $dbx->field ( "doc_nom" );
		
		}
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Documento:<br>&raquo; (" . $numbershowed . ") " . $doc_nom . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_documentos_etapa($mod_cod,$doc_cod,$numero,$pre_cod,$n,$ppt_cod);\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_documentos_etapa" );

function del_documentos_etapa($mod_cod, $doc_cod, $numero, $pre_cod, $n, $ppt_cod) {
	
	/*$dbx = new MySql ( );
	
	$ext_file = "file";*/
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	archivarBorrarFileProceso($doc_cod);
	
	$objResponse->call ( "xajax_load_documentos_etapa($ppt_cod,$pre_cod,$numero)" );
	//eliminamos el registro de la tabla intermedia primero	
/*
	if (! $dbx->delete ( "modulo", "mod_cod=" . $mod_cod )) {
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL MODULO RELACIONADO CON EL DOCUMENTO" );
	
	} else {
		
		if (! $dbx->delete ( "documento", "doc_cod=" . $doc_cod )) {
			
			$objResponse->alert ( "NO SE PUDO ELIMINAR EL DOCUMENTO fase 2" );
		
		} else {
			
			@unlink ( "documentos/$doc_cod" . ".$ext_file" );
			
			$objResponse->call ( "setTimeout('xajax_load_documentos_etapa($ppt_cod,$pre_cod,$numero)', 1)" );
		
		}
	
	}
	*/
	return $objResponse;

}

$xajax->registerFunction ( "edit_documentos_etapa" );

function edit_documentos_etapa( $pre_cod, $n, $number, $ppt_cod , $doc_cod) {
	
	//se llega a esta parte para editar los documentos	

	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if (isset ( $_SESSION ["documentos"] ["doc_cod"] ))
		unset ( $_SESSION ["documentos"] ["doc_cod"] );
	
	if (isset ( $_SESSION ["documentos"] ["doc_mod_cod"] ))
		unset ( $_SESSION ["documentos"] ["doc_mod_cod"] );
	
	if (isset ( $_SESSION ["documentos"] ["doc_pre_cod"] ))
		unset ( $_SESSION ["documentos"] ["doc_pre_cod"] );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );

	if (check_access_opc ( 62 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR los Documentos!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		$nombre="";
		$descripcion="";
		$doc_ver="1";
		$doc_sta="1";
		$doc_fil="";
		if ($dbx->get ( "SELECT * FROM documento WHERE doc_cod = $doc_cod " )) {
			
			$doc_nom = $dbx->field ( "doc_nom" );
			
			$doc_fil = $dbx->field ( "doc_fil" );
			
			$doc_ver = $dbx->field ( "doc_ver" );
			
			$doc_sta = $dbx->field ( "doc_sta" );
			
			$doc_des = $dbx->field ( "doc_des" );
			
			$ext_file = "." . substr ( strrchr ( $nombre, '.' ), 1 );
			
			$solonombre = str_replace ( $ext_file, '', $nombre );
		} else {
			if($dbx->str_error!="")
				logError("edit_documentos_etapa","ERROR:ETAPAREQ001","El codigo del documento esta llegando nulo o la consulta tiene errores");
		
		}
			
			$my_return = "";
			
			$my_return .= "<form method=\"post\" enctype=\"multipart/form-data\" name=\"frm_documentos_etapa\" id=\"frm_documentos_etapa\" action=\"modules/documentos.upload.php\" onSubmit=\"return false;\"  target=\"_blank\">"; //target=\"iframeUpload\">";			

			$my_return .= "<input name='doc_cod' type='hidden' value='" . $doc_cod . "'>";
			
			$my_return .= "<input name='pre_cod' id='pre_cod' type='hidden' value='" . $pre_cod . "'>";
			
			//$my_return.="<input name='extension' type='hidden' value='".$ext_file."'>";			

			$my_return .= "<input name='n' type='hidden' value='" . $n . "'>";
			
			$my_return .= "<input name='ppt_cod' id='ppt_cod' type='hidden' value='" . $ppt_cod . "'>";
			
			$my_return .= "<input name='doc_cod' id='doc_cod' type='hidden' value='" . $doc_cod . "'>";
	
			$my_return .= "<input id='doc_ver' name='doc_ver' type='hidden' value='$doc_ver'>";
				
			$my_return .= "<input id='doc_sta' name='doc_sta' type='hidden' value='$doc_sta'>";
				
			$my_return .= "<input id='doc_fil' name='doc_fil' type='hidden' value='$doc_fil'>";
			
			$my_return .= "<input id='number' name='number' type='hidden' value='$number'>";
			
			$my_return .= "<input id='destino_file' name='destino_file' type='hidden' value='proceso'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>EDITAR EL DOCUMENTO: $n($number) </th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2' align='right'>";
			
			$my_return .= "<span class='my_href' onClick=\"my_submit('save_documentos_proceso','frm_documentos_etapa');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
		
			$my_return .= "<td align='right' width='100px'><strong>Requisito</strong></td>";
			
			$my_return .= "<td align='left'>";
			
			$my_return .= "<select id='prq_cod' name='prq_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione un requisito de la etapa vigente" ) . "\">";
			
			if ($dbx->query ( "SELECT pr.`prq_cod`,er.`etr_nom`  FROM proyecto_requisito pr, etapa_requisitos er
						WHERE pr.`prq_etr_cod`=er.`etr_cod` AND prq_pre_cod=$pre_cod" )) {
				while ( $dbx->get () ) {
					$my_return .= "<option value='" . $dbx->field ( 'prq_cod' ) . "'>" . $dbx->field ( 'etr_nom' ) . "</option>";
				}
			}
			
			$my_return .= "</select>";
			
			$my_return .= "</td></tr>";
			
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Archivo</strong></td>";
			
			$my_return .= "<td align='left'>
				<input type=\"file\" style='width:250px;' name=\"fileUpload\" id=\"fileUpload\" />
			</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td></td>";
			
			$my_return .= "<td colspan='2' align='left'>(*) Seleccione un nuevo archivo si desea cambiar el actual.</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Nombre</strong></td>";
			
			$my_return .= "<td align='left'><input id='doc_nom' name='doc_nom' value='$doc_nom' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese el NOMBRE del Documento" ) . "\"></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Descripción</strong></td>";
			
			$my_return .= "<td align='left'><textarea rows=\"3\" name='doc_des' id='doc_des' style='width:250px;' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese la DESCRIPCION del Documento" ) . "\">$doc_des</textarea></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "<iframe style=\"display:none\" name=\"iframeUpload\"></iframe>";
			
			$my_return .= "</form>";
			
			$objResponse->assign ( "mbox", "innerHTML", html_entity_decode( $my_return ) );
			
			$objResponse->call ( "sm('mbox',450,300)" );
			
			$objResponse->script("uploader(-1)");
		
		
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_documentos_proceso" );

function save_documentos_proceso($data) {
	
	$objResponse = new xajaxResponse ( );
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	$msg_error = "";
	if (!isset($data ["prq_cod"]) || $data ["prq_cod"] == "") {
		$msg_error .= "- El codigo de la etapa es nulo, comuniquese con el administrador del sistema para solucionar este problema.";
		logError("save_documentos_proceso","ERROR:ETAPAREQ002","El codigo de la etapa es nulo",$data);
	}
	if (! isset ( $data ["doc_cod"] ) && $data ["fileUpload"] == "") {
		$msg_error .= "- Seleccione el ARCHIVO a subir\n";
	}
	if ($data ["doc_nom"] == "") {
		$msg_error .= "- Ingrese el NOMBRE del Documento";
	}
	if (isset ( $msg_error ) && $msg_error != "") {
		$msg_error = "Ocurrieron los siguientes errores\n" . $msg_error;
		$objResponse->alert ( $msg_error );
	
	} 
	else {
		$seSube=FALSE;
		$pre_cod=$data['pre_cod'];
		$path=selfPath()."documentos/procesos";
		if(!is_dir($path )){
			if(@mkdir($path, 0700))
				$seSube=TRUE;
			else logError("save_documentos_proceso","ERROR:ETAPAREQ003","No se pudo crear una carpeta para guardar archivos",$data);
		}
		else $seSube=TRUE;
		
		if($seSube)
		{
			$dbx=new MySQL();
			$existenciaArchivo=getValidarArchivo($dbx,$data["doc_cod"],$data["doc_fil"]);
			switch ($existenciaArchivo)
			{
				case -1:logError("save_documentos_proceso","ERROR:PROYECTO004","Ocurrio un problema al tratar de subir el archivo.",$data,$objResponse);
				break;
				case 0:$objResponse->call("archivoNuevo()");
				break;
				case 1:$objResponse->call("mantenerArchivo()");
				break;
				case 2:$objResponse->call("remplazarArchivo()");
				break;
				default:logError("save_documentos_proceso","ERROR:PROYECTO005","Operacion desconocida",$data,$objResponse);
			
			}
		}	
	}
	return $objResponse;

}


$xajax->registerFunction ( "saveUploadCorrectProceso" );
function saveUploadCorrectProceso($pre_cod,$ppt_cod,$number,$prq_cod,$doc_cod,$doc_nom,$doc_des,$doc_ver,$name=NULL,$ext=NULL,$size=NULL)
{
	$data=array();
	$msg_error="";
	$objResponse = new xajaxResponse ( );
	$dbx = new MySql ( );
	$type = "new";
	if (isset ( $doc_cod ) && $doc_cod!="" && intval($doc_cod)>0)
		$type = "edit";
		
	switch ($type) {
			case "new" :
				$data ["doc_nom"] = $doc_nom;
				$data ["doc_fec"] = date ( "Y:m:d H:i:s", time () );
				if($name)
					$data ["doc_fil"] = str_replace(" ","_",$name);
				$data ["doc_usu_cod"] = $_SESSION ["usuario"] ["usu_cod"];
				$data ["doc_des"] = $doc_des;
				$data ["doc_ver"] = $doc_ver;
				
				
				$dbx->insert ( "documento" );
				
				foreach ( $data as $index => $value ) {
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				
				if (! $dbx->insert ()){
					$msg_error = "No se pudo guardar el Documento";
					logError("saveUploadCorrectProceso","ERROR:ETAPAREQ008",$msg_error."[".$dbx->sql."]",$data);
				} else {
					
					$doc_cod = mysql_insert_id ();
					archivarFileProceso($doc_cod,1);
					$dbx->insert ( "modulo" );
					$dbx->add ( "mod_doc_cod", $doc_cod );
					$dbx->add ( "mod_nom_mut", "etapa" );
					$dbx->add ( "mod_cod_mut", $prq_cod );
					if (! $dbx->insert ()) {
						$msg_error = "No se pudo guardar la referencia que \ntiene este documento hacia la etapa que selecciono.";
						logError("saveUploadCorrectProceso","ERROR:ETAPAREQ009",$msg_error."[".$dbx->str_error."]",$data);
					}
				}
				
				break;
			
			case "edit" :
				
				$data ["doc_nom"] = $doc_nom;
				if($name)
					$data ["doc_fil"] = str_replace(" ","_",$name);
				$data ["doc_des"] = $doc_des;
				$data ["doc_ver"] = $doc_ver;

				$dbx->update ( "documento", "doc_cod=" . $doc_cod);
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->update ()) {
					
					$msg_error = "Error al intentar modificar el documento";
					logError("saveUploadCorrectProceso","ERROR:ETAPAREQ010",$msg_error,$data);
				
				}
				
				$_SESSION ["documentos"] ["doc_cod"] = $doc_cod;
				
				break;
		
		}
		if ($msg_error != "")
				$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
			else {
				$objResponse->call ( "hm('mbox')" );
				
				$objResponse->clear ( "mbox", "innerHTML" );
				
				$objResponse->call ( "setTimeout('xajax_load_documentos_etapa(" . $ppt_cod . "," . $pre_cod . "," . $number . ")', 10)" );
			
			}
			
	
	return $objResponse;
		

}


$xajax->registerFunction ( "archivarFileProceso" );

function archivarFileProceso($doc_cod,$estado) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		$doc_fil=$dbx->field("doc_fil");
		//$doc_ver=$dbx->field("doc_ver");
		if($estado==1 )
			rename("documentos/procesos/$doc_fil","documentos/procesos/".$doc_cod."_".$doc_fil);
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta",$estado);
		if($estado==1)
			$dbx->edit("doc_fil",$doc_cod."_".$doc_fil);
		if(!$dbx->update())
			logError("archivarFileProceso","ERROR:ETAPAREQ007","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarFileProceso","ERROR:ETAPAREQ007","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}
$xajax->registerFunction ( "archivarBorrarFileProceso" );

function archivarBorrarFileProceso($doc_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	if($dbx->get("SELECT doc_fil,doc_ver FROM documento WHERE doc_cod=$doc_cod"))
	{
		//$doc_fil=$dbx->field("doc_fil");
		//$doc_ver=$dbx->field("doc_ver");
		$dbx->update("documento","doc_cod=$doc_cod");
		$dbx->edit("doc_sta",0);
		if(!$dbx->update())
			logError("archivarBorrarFileProceso","ERROR:ETAPAREQ006","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	}
	else logError("archivarBorrarFileProceso","ERROR:ETAPAREQ006","No Se pudo cambiar el estado de un documento.".$dbx->str_error,NULL,$objResponse);
	return $objResponse;
}

