<?php

$xajax->registerFunction ( "edit_realizar_pago_real" );

function edit_realizar_pago_real($plp_cod, $pro_cod,$tra_cod=NULL) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$msg = "";
	
	//$objResponse->alert("Se llega con los siguientes datos: $planif_pago_cod,$pro_cod,$pfi_cod ");
	

	if ($msg != "") {
		
		$objResponse->alert ( "Se tiene los siguientes problemas: " . $msg );
	
	} else {
		
		//todo bien por el momento se puede mostrar el formulario
		
		if($dbx->get("SELECT * FROM pago WHERE pag_tra_cod=$tra_cod ") && (isset($tra_cod) && $tra_cod!=0))
			{
				
				$pag_cod = $dbx->field("pag_cod");
				$pag_tra_cod = $dbx->field("pag_tra_cod");
				if($dby->get("SELECT * FROM transaccion_contable WHERE tra_cod=$pag_tra_cod AND tra_est=1"))
				{
					foreach ( $dby->fields as $index => $value ) 
					{
						if (! is_integer ( $index )) 
						{
							eval ( "\$" . $index . "=\"" . $dby->field ( $index ) . "\";" );
						}
					}
					$tra_mon = round($tra_mon,2);
					$tra_tca = number_format($tra_tca,2);
					
				}

				$title = "EDITAR PAGO";

			}else{

				$tra_cat = "";

				$tra_col = "";
				
				$tra_fon = "";
				
				$tra_tip = "";
				
				$tra_num = "0";
				
				$tra_fec = "";
				
				$tra_mon = "0";
				
				$tra_tca = "";
				
				$tra_glosa = "";

				$title = "NUEVO PAGO";

			}

			if(isset($tra_fec) && $tra_fec!=""){

					$valoresPrimera = explode ("-", $tra_fec);

					$fip_year    = $valoresPrimera[0];

					$fip_month  = $valoresPrimera[1];

					$fip_day   = $valoresPrimera[2];

				}else{
		
		$fip_year = date ( "Y" );
		
		$fip_month = date ( "m" );
		
		$fip_day = date ( "d" );
		
		}
		
		
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_pago_trans\" id=\"frm_pago_trans\" onSubmit=\"return false;\">";
		
		if ($plp_cod != 0) {
			
			$my_return .= "<input name='plp_cod' type='hidden' value='" . $plp_cod . "'>";
		
		}
		
		if (isset($tra_cod) && $tra_cod != 0) {
			
			$my_return .= "<input name='tra_cod' type='hidden' value='" . $tra_cod . "'>";
		
		}
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_pago_pago','frm_pago_trans');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Campo Categoria Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_cat' value='0' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Campo Columna</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_col' value='0' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fondo del pago</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input  name='tra_fon' value='Pago' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "\n<select name='tra_tip' title='box' >\n";
		
		$m_tie2 = array ("1" => "Ingreso", "2" => "Egreso" );
		
		foreach ( $m_tie2 as $indice => $contenido ) {
			
			$selected = "";
			
			if (isset ( $tra_tip ) && intval ( $tra_tip ) == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>pago Numero</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_num' value='$tra_num' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha Pago</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<select name=\"fip_day\" title='box'>";
		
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
		
		$my_return .= "<select name=\"fip_month\" title='box'>";
		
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
		
		$my_return .= "<select name=\"fip_year\" title='box'>";
		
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
		
		$my_return .= "<td align='left'><strong>Monto del Pago</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_mon' value='$tra_mon' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Cambio</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_tca' value='$tra_tca' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left' width='100px'><strong>Glosa:</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong>";
		
		$my_return .= "<textarea rows=\"3\" name='tra_glosa' style='width:250px;' type='text' >$tra_glosa</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		//$objResponse->assign ( "box", "innerHTML", $my_return );
		
		//$objResponse->call ( "sm('box',350,320)" );
	
		getDialogShowGRALComun($objResponse,"box",$my_return,"$title",350);
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_pago_pago" );

function save_pago_pago($data) {
	
	$objResponse = new xajaxResponse ( );
	$pro_cod = $data ["pro_cod"];
	$plp_cod = $data ["plp_cod"];
	$cumplido = FALSE;
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$mensaje = "";
	$flag = false;
	$msg_error = "";
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") {
		$mensaje .= "- Por favor ingrese La fecha de desembolso esperado!\n";
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) {
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	}
	
	$ultima_fecha_pago = $dbx->getval ( "fecha", "SELECT MAX(tc.`tra_fec`)AS fecha FROM `transaccion_contable` tc, pago p
				WHERE pp.`plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
	if(isset($data['tra_cod']))
	{
		$cantidadRemplazar = $dbx->getval ( "tra_mon", "SELECT tra_mon FROM transaccion_contable
				WHERE tra_est=1 AND tra_cod=".$data['tra_cod'] );
	}
	
	
	if ($ultima_fecha_pago == "NULL" || ! isset ( $ultima_fecha_pago ))
		$ultima_fecha_pago = "1990-1-1";
	
	$fechaingresada = $data ["fip_year"] . "-" . $data ["fip_month"] . "-" . $data ["fip_day"];
	$calculador = new clsWorkDays ( );
	$nrodiasingresoinicio = $calculador->days_diff ( $fechaingresada, $ultima_fecha_pago );
	if ($ultima_fecha_pago > 0) {
		$mensaje .= "- La fecha ingresada no puede ser inferior a la fecha del ultimo pago!\n";
	}
	
	if (! isset ( $data ["tra_mon"] ) || $data ["tra_mon"] == "0" || strlen ( $data ["tra_mon"] ) < 1) {
		$mensaje .= "- Por favor ingrese un monto para el pago.\n";
	} else {
		
		$montoentrante = $data ["tra_mon"];
		
		$montoanterior = $dbx->getval ( "acumulado", "SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `pago` p
					WHERE p.`pag_plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
				
		
		if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
			$montoanterior = "0";
		
		$monto_plp = $dbx->getval ( "monto", "SELECT pp.`plp_mon`AS monto FROM `planificacion_pago` pp
					WHERE pp.`plp_cod`=$plp_cod" );
		if (isset ( $cantidadRemplazar )) {
			$montoanterior=$montoanterior - $cantidadRemplazar;
			if ($montoanterior + $montoentrante > $monto_plp) {
				$mensaje .= "El monto ingresado excede Monto del financiamiento seleccionado ($montoanterior - $cantidadRemplazar) + $montoentrante\n" ;
			}
		} else {
			if ($montoanterior + $montoentrante > $monto_plp) {
				$mensaje .= "El monto ingresado excede Monto del financiamiento seleccionado \n";
			}
		}
		if ($montoanterior + $montoentrante >= $monto_plp) {
			$cumplido = TRUE;
		}
		
	
	}
	if (!(isset($data["tra_tca"]) && $data["tra_tca"]> 0)) {
		$mensaje .= "- No ingreso el tipo de cambio!\n";
	}
	if ($data ["tra_glosa"] == "") {
		$mensaje .= "- Por favor ingrese alguna GLOSA al Pago.\n";
	}
	
	if ($mensaje != "") {
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	} else {
		if(isset($data["tra_cod"])){$type="edit";}else{$type="new";}

		switch ($type) {
			case "new":
				$data ["tra_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
				
				$dbx->insert ( "transaccion_contable" );
				
				foreach ( $data as $index => $value ) {
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				
				if (! $dbx->insert ()) {
					$msg_error .= "No se pudo guardar el Pago realizado(Nivel 1).";
				
				} else {
					
					//se guarda bien
					$data_pago ['pag_tra_cod'] = mysql_insert_id ();
					$data_pago ['pag_plp_cod'] = $plp_cod;
					$dbx->insert ( "pago" );
					
					foreach ( $data_pago as $index => $value ) 
					{
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					}
					
					if (! $dbx->insert ()) 
					{
						$dby->delete ( "transaccion_contable", "tra_cod=" . $data_pago ['pag_tra_cod'] );
						
						$msg_error .= "No se pudo guardar el Pago realizado(Nivel 2).";
						logError("save_pago_pago","ERROR:PROYECTO006","No se pudo guardar el Pago realizado(Nivel 2).",$data,NULL,$dbx->str_error,$dbx->sql);
					
					} else {
						//se guardo el PAGO muy  bien
						
						/*******************LOG**********************/
						include 'ControlLogs.php';
						$controlLogs=new ControlLogs();
						$controlLogs->saveLogProyecto("Se guardo un pago satisfactorio",
						$_SESSION["usuario"]["usu_cod"],$pro_cod,"Nuevo pago transaccion",$data);
						/********************************************/
						
						
						if ($cumplido) 
							$data_plp ['plp_est'] = 1;
						else $data_plp ['plp_est'] = 0;
						
						$dbx->update ( "planificacion_pago", "plp_cod=$plp_cod" );
						foreach ( $data_plp as $index => $value ) 
						{
							$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
						}
						if (! $dbx->update ()) {
							$msg_error = "No se pudo cambiar el estado del financiamiento seleccionado a CUMPLIDO";
							logError("save_pago_pago","ERROR:PROYECTO007",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
						}
						
						
					}
				
				}
				break;
		
		case "edit":
						
			$data ["tra_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
			$dbx->update( "transaccion_contable" ,"tra_cod=".$data['tra_cod']);
			foreach ( $data as $index => $value ) {
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			}
			
			if (! $dbx->update ()) {
				$msg_error .= "No se pudo actualizar el Pago realizado(Nivel 1).\n";
				logError("save_pago_aporte","ERROR:PROYECTO011","No se pudo actualizar el apgo realizado.",$data,NULL,$dbx->str_error,$dbx->sql);
			
			} else {
				
				//se guardo el PAGO muy  bien
				/*******************LOG**********************/
				include 'ControlLogs.php';
				$controlLogs=new ControlLogs();
				$controlLogs->saveLogProyecto("Se edito un pago satisfactorio",
				$_SESSION["usuario"]["usu_cod"],$pro_cod,"Editar pago transaccion",$data);
				/********************************************/
				
				
				if ($cumplido) {
					$data_plp ['plp_est'] = 1;
					$dbx->update ( "planificacion_pago", "plp_cod=$plp_cod" );
					foreach ( $data_plp as $index => $value ) {
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					}
					
					if (! $dbx->update ()) {
						
						$msg_error = "No se pudo cambiar el estado del financiamiento seleccionado a CUMPLIDO";
						logError("save_pago_aporte","ERROR:PROYECTO008",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
					
					}
				}
			
		
		}
						
						
					break;
				}

		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}
function seborraPlanificacionFinanciamiento($plp_cod) {
	$dbx = new MySQL ( );
	if ($dbx->query ( "SELECT tc.`tra_mon`,tc.`tra_fec` FROM `transaccion_contable` tc, `pago` p
					WHERE p.`pag_plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1 ORDER BY tc.`tra_fec`" )) {
		return FALSE;
	} else {
		return TRUE;
	}

}
function seborraPlanificacionAporte($pap_cod) {
	$dbx = new MySQL ( );
	if ($dbx->query ( "SELECT tc.`tra_mon`,tc.`tra_fec` FROM `transaccion_contable` tc, `aporte` p
					WHERE p.`apo_pap_cod`=$pap_cod AND p.`apo_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1 ORDER BY tc.`tra_fec`" )) {
		return FALSE;
	} else {
		return TRUE;
	}

}
function getPagosRealizados($plp_cod, $total_pago_planificado,$pro_cod) {
	
	$dbx = new MySQL ( );
	$queryMmontoanterior="SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `pago` p
					WHERE p.`pag_plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.tra_est=1";
	$montoanterior = $dbx->getval ( "acumulado", $queryMmontoanterior );
	
	if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
		
		$montoanterior = "0";
	
	$acumulado = number_format ( $montoanterior, 2 ) . " / " . number_format ( $total_pago_planificado, 2 );
	
	$registro_pagos = "";
	
	$n = 1;
	
	$querypagos="SELECT tc.`tra_cod`,tc.`tra_mon`,tc.`tra_fec` FROM `transaccion_contable` tc, `pago` p
					WHERE p.`pag_plp_cod`=$plp_cod AND p.`pag_tra_cod`=tc.`tra_cod` AND tc.tra_est=1 ORDER BY tc.`tra_fec`";
	if ($dbx->query ( $querypagos )) {
		
		$registro_pagos .= "<table width='100%' cellpadding='0' cols='2' cellspacing='0' border='0'>";
		
		while ( $dbx->get () ) {
			$registro_pagos .= "<tr>";
			
			if ($n == 1) {
				if ($montoanterior == $total_pago_planificado)
					$color_compl = "style='color:#0C3';";
				else
					$color_compl = "";
				$registro_pagos .= "<td width='40%' $color_compl>$acumulado</td>";
			} else
				$registro_pagos .= "<td></td>";
			
			$datoPago=number_format ( $dbx->field ( 'tra_mon' ), 2 ) . "  [ " . formatoFechaBoliviano ( $dbx->field ( 'tra_fec' ) ). " ]";
			$registro_pagos .= "<td align='right'>" . $datoPago  ;
			
			if (check_access_opc ( 132 ) == TRUE) 
			{
				$link_modificar = "<span class='my_href' onclick='xajax_edit_realizar_pago_real($plp_cod,$pro_cod,".$dbx->field ( 'tra_cod' ).");'><img src='images/editar.gif' width='12px' height='12px' border='0' /></span>";
				$registro_pagos .= "<td class='tdCenter'>$link_modificar</td>";
			}
			if (check_access_opc ( 134 ) == TRUE)
			{
				$link_eliminar = "<span class='my_href' onclick='xajax_conf_del_pago_realizado($plp_cod, $pro_cod,".$dbx->field ( 'tra_cod' ).",\"$datoPago\");'><img src='images/eliminar.gif' border='0' /></span>";
							
				$registro_pagos .= "<td class='tdCenter'>$link_eliminar</td>";
						
			}
			$registro_pagos .=  "</td>";
			
			$registro_pagos .= "<tr>";
			$n ++;
		}
		$registro_pagos .= "</table>";
	
	} else {
		$registro_pagos .= "$acumulado&nbsp;&nbsp;&nbsp;(SinPagos)";
	}
	
	return $registro_pagos;

}

$xajax->registerFunction ( "conf_del_pago_realizado" );

function conf_del_pago_realizado($plp_cod, $pro_cod,$tra_cod,$datoPago="") {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if (check_access_opc ( 134 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR EL PAGO SELECCIONADO!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		$my_return = "";
		$my_return .= "<form  name=\"frm_pago\" id=\"frm_pago\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='plp_cod' type='hidden' value='" . $plp_cod . "'>\n";
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>\n";
		$my_return .= "<input name='tra_cod' type='hidden' value='" . $tra_cod . "'>\n";
		
		$my_return .= "<input name='dato_pago' type='hidden' value='" . $datoPago . "'>\n";
		
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td colspan='2'><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el pago seleccionado <strong>$datoPago</strong>" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='left' colspan='1'>";
		
		$my_return .= "<strong style='font-size:0.8em;'>Escriba una descripci&oacute;n del por que esta borrando el pago realizado.</strong><br/>";
		
		$my_return .= "<textarea name='des_delete_pago' cols='60' rows='4'></textarea>";
		
		$my_return .= "<td></tr>";
		
		$my_return .= "<tr><td align='center' colspan='2'>";
		
		
		
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');my_submit('del_pago_realizado','frm_pago');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('box',520,190)" );
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_pago_realizado" );

function del_pago_realizado($data) {
	
	$objResponse = new xajaxResponse ( );
	if($data["des_delete_pago"]=="")
		$objResponse->alert("Por favor ingrese el comentario del porque esta borrando esta transaccion.");
	else{
		$dbx = new MySql ( );
		$plp_cod=$data["plp_cod"];
		$pro_cod=$data["pro_cod"];
		$tra_cod=$data["tra_cod"];
		$descripcionBorre=$data["des_delete_pago"];
		
		/*******************LOG**********************/	
		$tra_mon=$dbx->getval("tra_mon","SELECT tra_mon FROM transaccion_contable WHERE tra_cod=$tra_cod");
		if($dbx->get("SELECT c.con_nom,pp.plp_mon FROM planificacion_pago pp,proyecto_financiador pf,contacto c 
			WHERE pp.plp_cod=$plp_cod AND pp.plp_pfi_cod=pf.pfi_cod AND pf.pfi_fin_cod=c.con_cod"))
			{
				$finan=$dbx->field("con_nom");
				$monto=$dbx->field("plp_mon");
			}
			
		logOperacion("del_pago_realizado","transaccion de pago($tra_mon) borrada del financiador ($finan [$monto])",$data,NULL);
		/********************************************/
		
		
		
		
		
		$dbx->update("transaccion_contable", "tra_cod=$tra_cod");
		$dbx->edit("tra_est","0");
		$dbx->edit("tra_del",htmlentities(utf8_decode($descripcionBorre)));
		if (! $dbx->update ()) {
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL PAGO" ) );
			logError("save_pago_pago","ERROR:PROYECTO009","NO SE PUDO ELIMINAR EL PAGO",$data,NULL,$dbx->str_error,$dbx->sql);
	//		$objResponse->alert ( $dbx->str_error );
		} else {
				$objResponse->call ( "xajax_cargar_financiamiento(" . $pro_cod . ")" );
		}
	}
	return $objResponse;

}

/*****************************APORTE****************************/

$xajax->registerFunction ( "edit_realizar_aporte_real" );

function edit_realizar_aporte_real($pap_cod, $pro_cod,$tra_cod=NULL) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$msg = "";
	
	if ($msg != "") {
		
		$objResponse->alert ( "Se tiene los siguientes problemas: " . $msg );
	
	} else {
		
		if($dbx->get("SELECT * FROM transaccion_contable WHERE tra_cod=$tra_cod ") && (isset($tra_cod) && $tra_cod!=0))
			{
				
				//$apo_cod = $dbx->field("apo_cod");
				//$apo_tra_cod = $dbx->field("apo_tra_cod");
				/*if($dby->get("SELECT * FROM transaccion_contable WHERE tra_cod=$apo_tra_cod AND tra_est=1"))
				{*/
					foreach ( $dbx->fields as $index => $value ) 
					{
						if (! is_integer ( $index )) 
						{
							eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
						}
					}
					$tra_mon = round($tra_mon,2);
					$tra_tca = number_format($tra_tca,2);
					
				/*}*/

				$title = "EDITAR APORTE";

			}else{

				$tra_cat = "";

				$tra_col = "";
				
				$tra_fon = "";
				
				$tra_tip = "";
				
				$tra_num = "0";
				
				$tra_fec = "";
				
				$tra_mon = "0";
				
				$tra_tca = "";
				
				$tra_glosa = "";

				$title = "NUEVO APORTE";

			}
		

		
		if(isset($tra_fec) && $tra_fec!=""){

					$valoresPrimera = explode ("-", $tra_fec);

					$fip_year    = $valoresPrimera[0];

					$fip_month  = $valoresPrimera[1];

					$fip_day   = $valoresPrimera[2];

				}else{
		
		$fip_year = date ( "Y" );
		
		$fip_month = date ( "m" );
		
		$fip_day = date ( "d" );
		
		}
		
		
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_aporte_trans\" id=\"frm_aporte_trans\" onSubmit=\"return false;\">";
		
		if ($pap_cod != 0) {
			
			$my_return .= "<input name='pap_cod' type='hidden' value='" . $pap_cod . "'>";
		
		}
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_pago_aporte','frm_aporte_trans');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Campo Categoria Proyecto</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_cat' value='0' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Campo Columna</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_col' value='0' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fondo del pago</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input  name='tra_fon' value='Aporte' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "\n<select name='tra_tip' title='box' >\n";
		
		$m_tie2 = array ("1" => "Ingreso", "2" => "Egreso" );
		
		foreach ( $m_tie2 as $indice => $contenido ) {
			
			$selected = "";
			if (isset ( $tra_tip ) && intval ( $tra_tip ) == $indice)
				$selected = "selected='selected'";
			
			$my_return .= "<option " . $selected . " value='" . $indice . "'>" . $contenido . "</option>";
		
		}
		
		$my_return .= "</select>\n";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>pago Numero</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_num' value='$tra_num' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha de Aporte</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<select name=\"fip_day\" title='box'>";
		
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
		
		$my_return .= "<select name=\"fip_month\" title='box'>";
		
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
		
		$my_return .= "<select name=\"fip_year\" title='box'>";
		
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
		
		$my_return .= "<td align='left'><strong>Monto del Pago</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_mon' value='$tra_mon' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Tipo de Cambio</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "<input name='tra_tca' value='$tra_tca' style='width:100px;' type='text' /></td>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left' width='100px'><strong>Glosa:</strong></td>";
		
		$my_return .= "<td align='left'><strong></strong>";
		
		$my_return .= "<textarea rows=\"3\" name='tra_glosa' style='width:250px;' type='text' >$tra_glosa</textarea></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		//$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
		
		//$objResponse->call ( "sm('box',350,320)" );
		
		getDialogShowGRALComun($objResponse,"box",$my_return,"$title",350);
	
	}
	
	return $objResponse;

}


$xajax->registerFunction ( "save_pago_aporte" );

function save_pago_aporte($data) {
	
	$objResponse = new xajaxResponse ( );
	
	$pro_cod = $data ["pro_cod"];
	
	$pap_cod = $data ["pap_cod"];
	
	//$objResponse->alert("procod:$pro_cod    pap_cod:$pap_cod");
	$cumplido = FALSE;
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$flag = false;
	
	$msg_error = "";
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$mensaje .= "- Por favor ingrese La fecha de desembolso esperado!\n";
	
	}
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] )) 

	{
		
		$data ["fip_day"] = get_max_dia_mes ( $data ["fip_month"], $data ["fip_year"] );
	
	}
	
	//comparamos que la fecha ingresada no sea menor a la fecha de inicio ni mayor a la fecha de fin
	

	$ultima_fecha_pago = $dbx->getval ( "fecha", "SELECT MAX(tc.`tra_fec`)AS fecha FROM `transaccion_contable` tc, aporte a
				WHERE a.`apo_pap_cod`=$pap_cod AND a.`pag_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
	
	if ($ultima_fecha_pago == "NULL" || ! isset ( $ultima_fecha_pago ))
		$ultima_fecha_pago = "1990-1-1";
	
	$fechaingresada = $data ["fip_year"] . "-" . $data ["fip_month"] . "-" . $data ["fip_day"];
	
	$calculador = new clsWorkDays ( );
	
	$nrodiasingresoinicio = $calculador->days_diff ( $fechaingresada, $ultima_fecha_pago );
	
	if ($ultima_fecha_pago > 0) {
		
		$mensaje .= "- La fecha ingresada no puede ser inferior a la fecha del ultimo aporte!\n";
	
	}
	
	if (! isset ( $data ["tra_mon"] ) || $data ["tra_mon"] == "0" || strlen ( $data ["tra_mon"] ) < 1) {
		
		$mensaje .= "- Por favor ingrese un monto para el pago del aporte.\n";
	
	} else {
		
		$montoentrante = $data ["tra_mon"];
		
		$montoanterior = $dbx->getval ( "acumulado", "SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `aporte` a
					WHERE a.`apo_pap_cod`=$pap_cod AND a.`apo_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
		
		if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
			
			$montoanterior = "0";
		
		$monto_pap = $dbx->getval ( "monto", "SELECT pa.`pap_mon`AS monto FROM `planificacion_aporte` pa
					WHERE pa.`pap_cod`=$pap_cod" );
		//$objResponse->alert("$montoanterior+ $montoentrante> $monto_pap");
		

		if ($montoanterior + $montoentrante > $monto_pap) {
			
			$mensaje .= "El monto ingresado excede Monto del Aporte seleccionado \n";
		
		}
		
		if ($montoanterior + $montoentrante == $monto_pap) {
			$cumplido = TRUE;
		}
	
	}
	
	if ($data ["tra_glosa"] == "") {
		
		$mensaje .= "- Por favor ingrese alguna GLOSA al Aporte.\n";
	
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		/*if(isset($data["plp_cod"])){$type="edit";}else{$type="new";}

				switch ($type) {

					case "new":*/
		
		$data ["tra_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
		
		$dbx->insert ( "transaccion_contable" );
		
		foreach ( $data as $index => $value ) 

		{
			
			$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
		
		}
		
		if (! $dbx->insert ()) 

		{
			
			$msg_error .= "No se pudo guardar el Pago del Aporte realizado(Nivel 1).\n" . $dbx->str_error . "\n" . $dbx->sql;
		
		} else {
			//se guarda bien
			$data_pago ['apo_tra_cod'] = mysql_insert_id ();
			$data_pago ['apo_pap_cod'] = $pap_cod;
			$dbx->insert ( "aporte" );
			
			foreach ( $data_pago as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				$dby->delete ( "transaccion_contable", "tra_cod=" . $data_pago ['apo_tra_cod'] );
				$msg_error .= "No se pudo guardar el Pago del aporte realizado(Nivel 2).\n";
				logError("save_pago_aporte","ERROR:PROYECTO010","No se pudo guardar el Pago del aporte realizado(Nivel 2).",$data,NULL,$dbx->str_error,$dbx->sql);
			
			} else {
				//se guardo el PAGO muy  bien
				/*******************LOG**********************/
				include 'ControlLogs.php';
				$controlLogs=new ControlLogs();
				$controlLogs->saveLogProyecto("Se guardo un aporte satisfactorio",
				$_SESSION["usuario"]["usu_cod"],$pro_cod,"guardado de aporte",$data);
				/********************************************/
				
				
				if ($cumplido) {
					$data_pap ['pap_sta'] = 1;
					
					$dbx->update ( "planificacion_aporte", "pap_cod=$pap_cod" );
					
					foreach ( $data_pap as $index => $value ) 

					{
						
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					
					if (! $dbx->update ()) {
						
						$msg_error = "No se pudo cambiar el estado del aporte seleccionado a CUMPLIDO";
						logError("save_pago_aporte","ERROR:PROYECTO010",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
					
					}
				
				}
			}
		
		}
		
	
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_financiamiento(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}




$xajax->registerFunction ( "conf_del_aporte_realizado" );

function conf_del_aporte_realizado($pap_cod, $pro_cod,$tra_cod,$datoPago="") {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if (check_access_opc ( 134 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR EL PAGO SELECCIONADO!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		$my_return = "";
		$my_return .= "<form  name=\"frm_pago\" id=\"frm_pago\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='pap_cod' type='hidden' value='" . $pap_cod . "'>\n";
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>\n";
		$my_return .= "<input name='tra_cod' type='hidden' value='" . $tra_cod . "'>\n";
		
		$my_return .= "<input name='dato_pago' type='hidden' value='" . $datoPago . "'>\n";
		
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td colspan='2'><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el pago de aporte seleccionado <strong>$datoPago</strong>" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='left' colspan='1'>";
		
		$my_return .= "<strong style='font-size:0.8em;'>Escriba una descripci&oacute;n del por que esta borrando el pago de aporte realizado.</strong><br/>";
		
		$my_return .= "<textarea name='des_delete_aporte' cols='60' rows='4'></textarea>";
		
		$my_return .= "<td></tr>";
		
		$my_return .= "<tr><td align='center' colspan='2'>";
		
		
		
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');my_submit('del_aporte_realizado','frm_pago');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('box',520,190)" );
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_aporte_realizado" );

function del_aporte_realizado($data) {
	
	$objResponse = new xajaxResponse ( );
	if($data["des_delete_aporte"]=="")
		$objResponse->alert("Por favor ingrese el comentario del porque esta borrando esta transaccion.");
	else{
		$dbx = new MySql ( );
		$pap_cod=$data["pap_cod"];
		$pro_cod=$data["pro_cod"];
		$tra_cod=$data["tra_cod"];
		$descripcionBorre=$data["des_delete_aporte"];
		
		/*******************LOG**********************/	
		$tra_mon=$dbx->getval("tra_mon","SELECT tra_mon FROM transaccion_contable WHERE tra_cod=$tra_cod");
		$monto=-1000;
		if($dbx->get("SELECT pp.pap_mon FROM planificacion_aporte pp
			WHERE pp.pap_cod=$pap_cod"))
			{
				$monto=$dbx->field("pap_mon");
			}
			
		logOperacion("del_aporte_realizado","transaccion del aporte($tra_mon) de ($monto)",$data,NULL);
		/********************************************/
		
		
		
		
		
		$dbx->update("transaccion_contable", "tra_cod=$tra_cod");
		$dbx->edit("tra_est","0");
		$dbx->edit("tra_del",htmlentities(utf8_decode($descripcionBorre)));
		if (! $dbx->update ()) {
			$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL APORTE" ) );
			logError("del_aporte_realizado","ERROR:PROYECTO023","NO SE PUDO ELIMINAR EL PAGO de APORTE",$data,NULL,$dbx->str_error,$dbx->sql);
	//		$objResponse->alert ( $dbx->str_error );
		} else {
				$objResponse->call ( "xajax_cargar_financiamiento(" . $pro_cod . ")" );
		}
	}
	return $objResponse;

}

function getAportesRealizados($pap_cod, $total_aporte_planificado,$pro_cod) {
	
	$dbx = new MySQL ( );
	
	$montoanterior = $dbx->getval ( "acumulado", "SELECT SUM(tc.`tra_mon`)AS acumulado FROM `transaccion_contable` tc, `aporte` a
					WHERE a.`apo_pap_cod`=$pap_cod AND a.`apo_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1" );
	
	if ($montoanterior == "NULL" || ! isset ( $montoanterior ))
		
		$montoanterior = "0";
	
	$acumulado = number_format ( $montoanterior, 2 ) . " / " . number_format ( $total_aporte_planificado, 2 );
	
	$registro_pagos = "";
	
	$n = 1;
	
	if ($dbx->query ( "SELECT tc.`tra_cod`,tc.`tra_mon`,tc.`tra_fec` FROM `transaccion_contable` tc, `aporte` a
					WHERE a.`apo_pap_cod`=$pap_cod AND a.`apo_tra_cod`=tc.`tra_cod` AND tc.`tra_est`=1 ORDER BY tc.`tra_fec`" )) {
		
		$registro_pagos .= "<table width='100%' cellpadding='0' cols='2' cellspacing='0' border='0'>";
		
		while ( $dbx->get () ) {
			$registro_pagos .= "<tr>";
			
			if ($n == 1) {
				if ($montoanterior == $total_aporte_planificado)
					$color_compl = "style='color:#0C3';";
				else
					$color_compl = "";
				$registro_pagos .= "<td width='40%' $color_compl>$acumulado</td>";
			} else
				$registro_pagos .= "<td></td>";
			
			$datoPago=number_format ( $dbx->field ( 'tra_mon' ), 2 ) . "  [ " . formatoFechaBoliviano ( $dbx->field ( 'tra_fec' ) ) . " ]";
			$registro_pagos .= "<td align='right'>" . $datoPago . "</td>";
			
			
			if (check_access_opc ( 136 ) == TRUE) 
			{
				$link_modificar = "<span class='my_href' onclick='xajax_edit_realizar_aporte_real($pap_cod,$pro_cod,".$dbx->field ( 'tra_cod' ).");'><img src='images/editar.gif' width='12px' height='12px' border='0' /></span>";
				$registro_pagos .= "<td class='tdCenter'>$link_modificar</td>";
			}
			if (check_access_opc ( 137 ) == TRUE)
			{
				$link_eliminar = "<span class='my_href' onclick='xajax_conf_del_aporte_realizado($pap_cod, $pro_cod,".$dbx->field ( 'tra_cod' ).",\"$datoPago\");'><img src='images/eliminar.gif' border='0' /></span>";
							
				$registro_pagos .= "<td class='tdCenter'>$link_eliminar</td>";
						
			}
			
			
			$registro_pagos .= "<tr>";
			$n ++;
		}
		$registro_pagos .= "</table>";
	
	} else {
		$registro_pagos .= "$acumulado&nbsp;&nbsp;&nbsp;(SinPagos)";
	}
	
	return $registro_pagos;

}

?>