<?php

/************************APROBACION Y REFORMULACION DE PLAN DE HITOS**************************/
$xajax->registerFunction ( "aprobacionHitos" );

function aprobacionHitos($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Esta seguro que desea <b>APROBAR</b> el PLAN de HITOS actual?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Aprobar' onclick=\"hm('mbox');xajax_save_aprobacionHitos($pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para APROBAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "reformulacionHitos" );

function reformulacionHitos($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Esta seguro que desea <b>REFORMULAR</b> el PLAN de HITOS actual?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Reformular' onclick=\"hm('mbox');xajax_save_reformulacionHitos($pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para REFORMULAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('mbox',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "save_aprobacionHitos" );

function save_aprobacionHitos($pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	$proyecto_hito = new ProyectoHito ( );
	$mensaje = "";
	$mensaje = $proyecto_hito->aprobarDatosHito ( $pro_cod );
	if ($mensaje != "")
		$objResponse->alert ( "Ocurrieron los siguientes errores.\n" . $mensaje );
	else {
		$objResponse->alert ( "Se aprobo el plan de HITOS satisfactoriamente" );
		$objResponse->redirect ( "proyecto.edit.php?pro_cod=" . $pro_cod . "&list=hit" );
	}
	return $objResponse;
}

$xajax->registerFunction ( "save_reformulacionHitos" );

function save_reformulacionHitos($pro_cod) {
	$objResponse = new xajaxResponse ( );
	
	$proyecto_hito = new ProyectoHito ( );
	$mensaje = "";
	$mensaje = $proyecto_hito->reformulardatosHito ( $pro_cod );
	if ($mensaje != "")
		$objResponse->alert ( "Ocurrieron los siguientes errores.\n" . $mensaje );
	else {
		$objResponse->alert ( "Se reformulo el plan de HITOS satisfactoriamente" );
		$objResponse->redirect ( "proyecto.edit.php?pro_cod=" . $pro_cod . "&list=hit" );
	}
	return $objResponse;
}

/******************************************************************/

/************************LISTA DE INDICADORES FINALES**************************/
$xajax->registerFunction ( "lista_resultados_finales" );

function lista_resultados_finales($pro_cod) {
	$objResponse = new xajaxResponse ( );
	$my_return = "";
	
	
	$dbx = new MySQL ( );
	if ($dbx->query ( "SELECT h.hit_cod FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec" )) {
		$cont = 0;
		
		$my_return .= "<center><h6>Seleccione el número de HITO que desea listar.</h6>";
		$my_return .= "<select name=\"num_hito\" title='mbox' onChange=\"javascript:xajax_generarTablaHTMLResutlados(this.value,$pro_cod);\">";
		$my_return .= "<option  value=\"-1\"></option>";
		while ( $dbx->get () ) {
			$cont ++;
			
			$my_return .= "<option  value=\"" . $dbx->field ( 'hit_cod' ) . "\">HITO " . $cont . "</option>";
		
		}
		$my_return .= "</select>";
		$my_return .= "<center>";
		$my_return .= "<div id=\"div_resutlados\" ></div>";
		$my_return .= "</center>";
	} else
		$my_return .= "No existen hitos creados para este proyecto.";
	$objResponse->assign ( "divHitos", "innerHTML", $my_return );
	return $objResponse;
}

/*************************Nueva version de arbol******************************/

	function getDataArbolHitos( $pro_cod) {
		
		$dbx = new MySql ( );
		$dby = new MySql ( );
		$dbr = new MySQL ( );
		
		$contadorNivel2=0;
		$my_tree="";
		if ($dbr->get ( "SELECT n1.`ni1_cod`,n1.`ni1_lba` FROM nivel1 n1 WHERE n1.`ni1_pro_cod`=$pro_cod" )) {
			$ni1_cod = $dbr->field ( 'ni1_cod' );
			$tituloRoot="OBJETIVO GENERAL";
			$my_tree.="<ul>";
			$my_tree.="<li id='root' rel='root' ids='$ni1_cod' nivel='1' pro='$pro_cod' niv='$ni1_cod' title='$tituloRoot' ><a href='#'>Objetivo General</a>";
			$my_tree.="<ul>";
				/********NIVEL 2*****/
				if ($dbx->query ( "SELECT n2.`ni2_cod`,n2.`ni2_lba`,pc.`pci_nom`,n2.`ni2_ord` FROM nivel2 n2, proyecto_ciclo pc 
				WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY (n2.`ni2_ord` ) ASC,(n2.`ni2_cod` ) ASC" )) {
					
					while ( $dbx->get () ) {
						$contadorNivel2++;
						$ni2_cod = $dbx->field ( 'ni2_cod' );
						$pci_nom = $dbx->field ( 'pci_nom' );
						$ni2_ord = intval($dbx->field ( 'ni2_ord' ));
						$tituloIntermedio="$pci_nom (".$contadorNivel2.")";
						$my_tree.="<li id='folder_$ni2_cod' ids='$ni2_cod' rel='intermedio' nivel='2' pro='$pro_cod' niv='$ni2_cod' title='$tituloIntermedio'><a href='#'>$tituloIntermedio</a>";
						
						/********NIVEL 3*****/
						if ($dby->query ( "SELECT n3.`ni3_cod`,n3.`ni3_lba` FROM nivel3 n3 WHERE n3.`ni3_ni2_cod`=$ni2_cod ORDER BY n3.`ni3_ord` ASC,n3.`ni3_cod` ASC" )) {
							$contadorNivel3=1;
							$my_tree.="<ul>";
							while ( $dby->get () ) {
								
								$ni3_cod = $dby->field ( 'ni3_cod' );
								$tituloResultado="Indicador $contadorNivel3";
								$my_tree.="<li id='indicador_n3_$ni3_cod' ids='$ni3_cod' rel='resultado' nivel='3' pro='$pro_cod' niv='$ni3_cod' title='$tituloResultado'  ><a href='#'>$tituloResultado</a></li>";
								//$proyectohito->generarNuevosHitos ( $objResponse, $dbu, $pro_cod, $ni3_cod, $ni3_lba, 3, $cod_hitos );
								$contadorNivel3++;
							}
							$my_tree.="</ul>";
						}
						$my_tree.="</li>";
					
					}
					
				}
			
			$my_tree.="</ul>";
			$my_tree.="</li>";
			$my_tree.="</ul>";
		}
		return $my_tree;
	}
	
	
	
	/*******************************************************/
/******************************************************************/
$xajax->registerFunction ( "generarTablaHTMLResutlados" );
function generarTablaHTMLResutlados($num_hito, $pro_cod, $completo = 1) {
	
	if ($completo)
		$completo = TRUE;
	else
		$completo = FALSE;
	$objResponse = new xajaxResponse ( );
	$dbx = new MySQL ( );
	/******************Datos APROBACIONES*************************/
	$grupo_nom = getGrupoUsuario ();
	$uso_cod = $dbx->getval ( "uso_cod", "SELECT pr.uso_cod FROM proyecto_responsables pr 
									WHERE  pr.uso_pro_cod=$pro_cod" );
	$esHitoEditable=esHitoEditable($pro_cod);
	
	$checked_coor = "";
	$checked_gere = "";
	$checked_dire = "";
	
	$disabled_coor = "";
	$disabled_gere = "";
	$disabled_dire = "";



	$activar_checks = FALSE;
	if (isset ( $uso_cod ) && $uso_cod != "") {
		$activar_checks = TRUE;
		
		$existe_hito=FALSE;
		$codigo_pre_cod="";
		$query_hito_responsable="SELECT prh.pre_est,prh.pre_cod FROM proyecto_responsables_hitos prh
										WHERE prh.pre_hit_cod=$num_hito AND prh.pre_uso_cod=$uso_cod ORDER BY pre_cod ASC LIMIT 1" ;
										
		if($dbx->get($query_hito_responsable))
		{
			$estado_oferente = $dbx->field("pre_est");
			$codigo_pre_cod=$dbx->field("pre_cod");
			$existe_hito=TRUE;
		}										
		
		
		if (isset ( $estado_oferente ) && $estado_oferente != "") {
			switch ($estado_oferente) {
				case 0 :
					if ($grupo_nom == 'Oferente')
						$disabled_coor = "disabled";
					
					$disabled_gere = "disabled";
					$disabled_dire = "disabled";
					break;
				case 1 :
					$checked_coor = "checked";
					$disabled_coor = "disabled";
					$disabled_dire = "disabled";
					break;
				case 2 :
					$checked_coor = "checked";
					$disabled_coor = "disabled";
					$checked_gere = "checked";
					$disabled_gere = "disabled";
					break;
				case 3 :
					$checked_coor = "checked";
					$disabled_coor = "disabled";
					$checked_gere = "checked";
					$disabled_gere = "disabled";
					$checked_dire = "checked";
					$disabled_dire = "disabled";
					break;
				default :
					$activar_checks = FALSE;
					break;
			}
		
		} else {
			if($existe_hito)
			{
				$dbx->update("proyecto_responsables_hitos","pre_cod=$codigo_pre_cod");
				$dbx->edit("pre_est", "0");
				if(!$dbx->update())
				{
					$activar_checks = FALSE;
					$objResponse->alert("No se pudo obtener los datos de aprobacion,\n comuniquese con el administrador del sistema");
				}
			}
			else
			{
				$dbx->insert ( "proyecto_responsables_hitos" );
				$dbx->add ( "pre_hit_cod", $num_hito );
				$dbx->add ( "pre_uso_cod", $uso_cod );
				$dbx->add ( "pre_est", "0" );
				if (! $dbx->insert ()) {
					$activar_checks = FALSE;
					$objResponse->alert ( "No se pudo inicializar el estado de este HITO" );
				} else {
					
				}
			}
		}
	}
	
	$es_editable_coordinador = "disabled";
		if (($grupo_nom == 'Coordinador' && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
			$es_editable_coordinador = "";
		
		}
		
		$es_editable_oferente = "disabled";
		if ((($grupo_nom == 'Oferente' /*|| $grupo_nom == 'Coordinador'*/) && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
			$es_editable_oferente = "";
		
		}
	
	/***************************************************/
	
	if ($num_hito != - 1) {
		
		$my_return = "";
		
		$data = getDatosHitos ( $num_hito, $pro_cod, $completo, $objResponse );
		if (count ( $data ) > 0) {
			
			/*$es_editable_radios = FALSE;
			
			if (($grupo_nom == 'Coordinador' && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
				$es_editable_radios = TRUE;
			}*/
			
			if ($completo) {
				$my_return .= "Vista Completa<input name='completo' type='radio' value='1' checked onClick='xajax_generarTablaHTMLResutlados($num_hito,$pro_cod,1)'/>";
				$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Solo Planificados<input name='completo' type='radio' value='0'  onClick='xajax_generarTablaHTMLResutlados($num_hito,$pro_cod,0)'/>";
			} else {
				$my_return .= "Vista Completa<input name='completo' type='radio' value='1'  onClick='xajax_generarTablaHTMLResutlados($num_hito,$pro_cod,1)'/>";
				$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Solo Planificados<input name='completo' type='radio' value='0' checked  onClick='xajax_generarTablaHTMLResutlados($num_hito,$pro_cod,0)'/>";
			}
			$my_return .= "<form name=\"frm_comentarios\" id=\"frm_comentarios\" onSubmit=\"return false;\">";
			
			$my_return .= "<table class='table' width='80%'>";
			$my_return .="<tr>";
			$my_return .= "<th style='font-size:12px' width='25%'>Indicadores</th><th style='font-size:12px' width='10%' align='center'>Meta
			</th><th style='font-size:12px' width='10%' align='center'>Resultados</th>";
			
			$my_return .= "<th style='font-size:12px' width='15%'>
				<table><tr><th>CUMPLE</th><th>NO CUMPLE</th><th>PARCIAL</th></tr>
				</table>
				</th>";
			
			$my_return .= "<th style='font-size:12px' width='20%'>Observaciones</th>";
			
			$my_return .= "<th style='font-size:12px' width='20%'>Recomedaciones</th>";
			$my_return .="</tr>";
			
			foreach ( $data as $index => $valor ) {
				$my_return .= "<tr >";
				//$my_return.="<td>".$valor['cod']."</td>";
				if($valor ['cod'] =="otroNivel2")
				{
					$my_return.="<td colspan='6' class='td-indicador-nivel2'>".$valor ['hit'] ."</td>";
				}
				else
				{
				$cumplechecked = "";
				$nocumplechecked = "";
				$parcialchecked = "";
				$disabled = "";
				if ($valor ['cumple'] == 'X') {
					$cumplechecked = "checked";
				}
				if ($valor ['no_cumple'] == 'X') {
					$nocumplechecked = "checked";
				}
				if ($valor ['parcial'] == 'X') {
					$parcialchecked = "checked";
				}
//				if ($es_editable_radios) {
					if ($valor ['resultado'] == "" && $valor ['meta'] == "")
					{
						$disabled = "disabled";
					}
//				} else
//					$disabled = "disabled";
				
					
				$disabledOferente="disabled";
				if($disabled=="" && $es_editable_oferente=="")
					$disabledOferente="";
					
					
				$disabledCoordinador="disabled";
				if($disabled=="" && $es_editable_coordinador=="")
					$disabledCoordinador="";
					
				$radios = "";
				$radios .= "<input name='" . $valor ['cod'] . "-" . $valor ['hit'] . "' type='radio' value='1' $cumplechecked onClick=\"javascript:xajax_actualizar_estadocheck_cumple(this.value,this.name);\" $disabledCoordinador/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input name='" . $valor ['cod'] . "-" . $valor ['hit'] . "' type='radio' value='2' $nocumplechecked onClick=\"javascript:xajax_actualizar_estadocheck_cumple(this.value,this.name);\" $disabledCoordinador/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input name='" . $valor ['cod'] . "-" . $valor ['hit'] . "' type='radio' value='3' $parcialchecked onClick=\"javascript:xajax_actualizar_estadocheck_cumple(this.value,this.name);\" $disabledCoordinador/> &nbsp;&nbsp;";
				

					
				
					
				
					
				$my_return .= "<td style='font-size:12px' align='justify'>" . $valor ['res'] . "</td>";
				$my_return .= "<td style='font-size:12px' align='center'>" . "<input   name='met-" . $valor ['cod'] . "-" . $valor ['hit'] . "' onKeyPress='return vDecimal(event);' style='text-align:center;' type='text' 
				".($esHitoEditable?$disabledCoordinador:"disabled") ."
				value='" . ($valor ['meta']) . "'/>" . 

				"</td>";
				
				
					
				$my_return .= "<td style='font-size:12px'>" . "<input   name='res-" . $valor ['cod'] . "-" . $valor ['hit'] . "' onKeyPress='return vDecimal(event);' style='text-align:center;' type='text' $disabledOferente value='" . ($valor ['resultado']) . "'/>" . 

				"</td>";
				$my_return .= "<td style='font-size:12px' align='center'>" . $radios . "</td>";
				
				
				
				$tooltip_obs=" onClick=\"mostrarDescripcionEmergente('div_dialog_msg',350,'obs-" . $valor ['cod'] . "-" . $valor ['hit'] . "','Observación');\" ";
				$tooltip_reco=" onClick=\"mostrarDescripcionEmergente('div_dialog_msg',350,'rec-" . $valor ['cod'] . "-" . $valor ['hit'] . "','Recomendación');\" ";
				$link_detalle_obs = "<span class='my_href'  $tooltip_obs><img src='images/agenda.gif' border='0' width='15'/></span>";
				$link_detalle_reco = "<span class='my_href'  $tooltip_reco><img src='images/agenda.gif' border='0' width='15'/></span>";
					
				$my_return .= "<td style='font-size:12px' align='center'>" . "<textarea  rows=\"6\" name='obs-" . $valor ['cod'] . "-" . $valor ['hit'] . "'  id='obs-" . $valor ['cod'] . "-" . $valor ['hit'] . "'
				 style='width:170px;' type='text' $disabledOferente>" . setNBSP ( $valor ['obs'] ) . "</textarea>$link_detalle_obs";
				"</td>";
				$my_return .= "<td style='font-size:12px' align='center'>" . 

				"<textarea  rows=\"6\" name='rec-" . $valor ['cod'] . "-" . $valor ['hit'] . "' id='rec-" . $valor ['cod'] . "-" . $valor ['hit'] . "' 
				  style='width:170px;' type='text' $disabledCoordinador>" . setNBSP($valor ['reco']) . "</textarea>$link_detalle_reco";
				
				$valor ['reco'] . "</td>";
				
				}
				$my_return .= "</tr>";
				
				
			}
			if ($es_editable_oferente=="" || $es_editable_coordinador=="") {
				$my_return .= "<tr><td colspan='6' align='center'  style='border:none;'>
				<input onClick=\"my_submit('save_comentarios_hitos','frm_comentarios');\" type='button' class='my_button' style='width:300px;' value='&nbsp;&nbsp;GUARDAR CAMBIOS&nbsp;&nbsp;' /></td></tr>";
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</form>";
			
			$my_return .= "<table class='table' width='80%'><tr>";
			
			if ($activar_checks) {
				
				$pre_cod = $dbx->getval ( "pre_cod", "SELECT prh.pre_cod FROM proyecto_responsables_hitos prh
										WHERE prh.pre_hit_cod=$num_hito AND prh.pre_uso_cod=$uso_cod" );
				
				if ($grupo_nom == 'Oferente') {
					$disabled_coor = "disabled";
					$disabled_gere = "disabled";
					$disabled_dire = "disabled";
				
				}
				if ($grupo_nom == 'Coordinador') {
					$disabled_gere = "disabled";
					$disabled_dire = "disabled";
				
				}
				if ($grupo_nom == 'Gerente') {
					$disabled_coor = "disabled";
					$disabled_dire = "disabled";
					if ($checked_coor == "")
						$disabled_gere = "disabled";
				}
				if ($grupo_nom == 'Director') {
					$disabled_coor = "disabled";
					$disabled_gere = "disabled";
					if ($checked_gere == "")
						$disabled_dire = "disabled";
				}
				
				if ($grupo_nom == 'Configuración') {
					$disabled_coor = "";
					$disabled_gere = "";
					$disabled_dire = "";
				}
				
				$my_return .= "<td align='center' width='30%' style='font-size:12px;border:none;'>
							Responsable Aprueba<input name='name_ofer' id='name_ofer' type='checkbox' value='1' $checked_coor  
							onClick=\"xajax_conf_aprobar_hito($pre_cod,this.value,this.name,$num_hito,$pro_cod,$estado_oferente);\" $disabled_coor /></td>";
				
				$my_return .= "<td align='center' width='30%' style='font-size:12px;border:none;'>
							Gerente Aprueba<input name='name_gere' id='name_gere' type='checkbox' value='2' $checked_gere  
							onClick=\"xajax_conf_aprobar_hito($pre_cod,this.value,this.name,$num_hito,$pro_cod,$estado_oferente);\" $disabled_gere/></td>";
				$my_return .= "<td align='center' width='30%' style='font-size:12px;border:none;'>
							Director Aprueba<input name='name_dire' id='name_dire' type='checkbox' value='3' $checked_dire  
							onClick=\"xajax_conf_aprobar_hito($pre_cod,this.value,this.name,$num_hito,$pro_cod,$estado_oferente);\" $disabled_dire/></td>";
			} else
				$my_return .= "<td>Lo sentimos, pero no se pudo obtener las aprobaciones de este hito</td>";
			$my_return .= "</tr></table>";
		
		} else
			$my_return .= "<br>No se encotraron INDICADORES DISPONIBLES";
		
		$objResponse->assign ( "div_resutlados", "innerHTML", $my_return );
	}
	return $objResponse;
}
/********************PREGUNTAR SI DESE APROBAR Y ACEPTAR EL HITO DEL OFERENTE********************/
$xajax->registerFunction ( "conf_aprobar_hito" );

function conf_aprobar_hito($pre_cod, $nuevo_estado, $nombre_comp, $num_hito, $pro_cod, $estado_oferente) {
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='4'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td>";
	
	$my_return .= "<td>  <strong>Descripción de aprobación</strong><br/><textarea name='aceptacion' id='aceptacion' cols='40' rows='5'></textarea></td></tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td>  <strong>Desea incluir su firma en formato digital?</strong><br/><label>Firma<input type='checkbox' name='firma' id='firma' value='1'/></label></td></tr>";
	
	
	$my_return .= "<tr>";
	
	$my_return .= "<td colspan='2'><span class='txt_normal'>";
	
	$my_return .= "<br><strong>&iquest;Esta seguro que desea APROBAR el HITO?</strong>";
	
	$my_return .= "</span></td></tr>";
	
	$my_return .= "<tr><td align='center' colspan='2'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='&nbsp;&nbsp;SI&nbsp;&nbsp;'  onclick=\"hm('mbox');xajax_aprobar_hito(document.getElementById('aceptacion').value,document.getElementById('firma').checked,$pre_cod,$nuevo_estado,'$nombre_comp',$num_hito,$pro_cod,$estado_oferente)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='&nbsp;&nbsp;NO&nbsp;&nbsp;' onclick=\"hm('mbox');noSetearAprobaciones('$nombre_comp');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "<td/></tr>";
	
	$my_return .= "</table>";
	
	//$objResponse->assign ( "mbox", "innerHTML", $my_return );
	
	//$objResponse->call ( "sm('mbox',380,160)" );
	
	getDialogShowGRALComun($objResponse,"box",$my_return,"APROBACI&Oacute;N",400);
	
	return $objResponse;

}

$xajax->registerFunction ( "aprobar_hito" );

function aprobar_hito($texto_Aceptacion,$sePermiteFirma=0 ,$pre_cod, $nuevo_estado, $nombre_comp, $num_hito, $pro_cod, $estado_oferente) {
	
	$objResponse = new xajaxResponse ( );
//	$objResponse->alert("FIRMA: $sePermiteFirma \ntexto:$texto_Aceptacion");
	if ($nuevo_estado <= $estado_oferente)
		$nuevo_estado = intval ( $nuevo_estado ) - 1;
	if ($nuevo_estado < 0 || $nuevo_estado > 3)
		$nuevo_estado = 0;
	if(isset($texto_Aceptacion) && $texto_Aceptacion!="")
	{	
		guardarHistorialAprobacion($pre_cod,$nuevo_estado,$texto_Aceptacion);
		
		$dbi = new MySQL ( );
		
		$dbi->update ( "proyecto_responsables_hitos", "pre_cod=$pre_cod" );
		$dbi->edit ( "pre_est", $nuevo_estado );
		
		if ($nuevo_estado == 0) {
			$dbi->edit ( "pre_fec_cor", '0000-00-00' );
			$dbi->edit ( "pre_fec_ger", '0000-00-00' );
			$dbi->edit ( "pre_fec_dir", '0000-00-00' );
			
			$dbi->edit ( "pre_fir_cor", '0' );
			$dbi->edit ( "pre_fir_ger", '0' );
			$dbi->edit ( "pre_fir_dir", '0' );
			
			$dbi->edit ( "pre_des_cor", '' );
			$dbi->edit ( "pre_des_ger", '' );
			$dbi->edit ( "pre_des_dir", '' );
		}
		if ($nuevo_estado == 1) {
			$dbi->edit ( "pre_fec_cor", date ( "Y-m-d" ) );
			$dbi->edit ( "pre_fec_ger", '0000-00-00' );
			$dbi->edit ( "pre_fec_dir", '0000-00-00' );
			
			$dbi->edit ( "pre_des_cor", htmlentities ( utf8_decode ( "$texto_Aceptacion" ) ) );
			if($sePermiteFirma=="true")
				$dbi->edit ( "pre_fir_cor", "1" );
			else $dbi->edit ( "pre_fir_ger", "0" );
			$dbi->edit ( "pre_des_ger", '' );
			$dbi->edit ( "pre_des_dir", '' );
		}
		if ($nuevo_estado == 2) {
			
			$dbi->edit ( "pre_fec_ger", date ( "Y-m-d" ) );
			$dbi->edit ( "pre_fec_dir", '0000-00-00' );
			
			$dbi->edit ( "pre_des_ger", htmlentities ( utf8_decode ( "$texto_Aceptacion" ) ) );
			if($sePermiteFirma=="true")
				$dbi->edit ( "pre_fir_ger", "1" );
			else $dbi->edit ( "pre_fir_ger", "0" );
			$dbi->edit ( "pre_des_dir", '' );
		}
		if ($nuevo_estado == 3) {
			$dbi->edit ( "pre_fec_dir", date ( "Y-m-d" ) );
			
			$dbi->edit ( "pre_des_dir", htmlentities ( utf8_decode ( "$texto_Aceptacion" ) ) );
			if($sePermiteFirma=="true")
				$dbi->edit ( "pre_fir_dir", "1" );
			else $dbi->edit ( "pre_fir_ger", "0" );
		}
		
		if (! $dbi->update ()) {
			$objResponse->alert ( "NO se pudo guardar la APROBACIÓN realizada.\n");
			$objResponse->call ( "noSetearAprobaciones('$nombre_comp')" );
			logError("aprobar_hito","ERROR:PROYHITO010","NO se pudo guardar la APROBACIÓN realizada",NULL,NULL,$dbi->str_error,$dbi->sql);
		
		} else {
			guardarLogSegunEstado($nuevo_estado,$pro_cod,$num_hito);
			$objResponse->call ( "xajax_generarTablaHTMLResutlados($num_hito,$pro_cod)" );
		}
	}
	else {
		$objResponse->call("");
		$objResponse->alert("No ingreso su comentario.");
	}
	return $objResponse;

}
function guardarLogSegunEstado($nuevo_estado,$pro_cod,$num_hito)
{
	if ($nuevo_estado == 0) {
			logOperacion("aprobar_hito","Se desbloqueo aprobaciones del proyecto:$pro_cod - Hito:$num_hito");
		}
		if ($nuevo_estado == 1) {
			logOperacion("aprobar_hito","Coordinador aprobo el Hito:$num_hito del proyecto:$pro_cod");
		}
		if ($nuevo_estado == 2) {
			
			logOperacion("aprobar_hito","Gerente aprobo el Hito:$num_hito del proyecto:$pro_cod");
		}
		if ($nuevo_estado == 3) {
			logOperacion("aprobar_hito","Director aprobo el Hito:$num_hito del proyecto:$pro_cod");
		}
}

function guardarHistorialAprobacion($pre_cod,$nuevo_estado,$comentario)
{
	$dbz = new MySQL ( );
	if($nuevo_estado==0)
	{
		$usu_cod=$_SESSION["usuario"]["usu_cod"];
		$usuario=$dbz->getval("usu_nom","SELECT usu_nom FROM seg_usuarios WHERE usu_cod=$usu_cod");
		
		if($dbz->get("SELECT * FROM proyecto_responsables_hitos ph WHERE ph.pre_cod=$pre_cod "))
		{
			$data=array();
			$data["phh_pre_cod"]=$pre_cod;
			$data["phh_obs"]=$comentario;
			$data["phh_fir_cor"]=$dbz->field("pre_fir_cor");
			$data["phh_fir_ger"]=$dbz->field("pre_fir_ger");
			$data["phh_fir_dir"]=$dbz->field("pre_fir_dir");
			$data["phh_des_cor"]=$dbz->field("pre_des_cor");
			$data["phh_des_ger"]=$dbz->field("pre_des_ger");
			$data["phh_des_dir"]=$dbz->field("pre_des_dir");
			$data["phh_rfh"]=date("Y-m-d H:i:s");
			$data["phh_res"]=$usuario;
			
			$dbz->insert("proyecto_responsables_hitos_historial");
			foreach ($data as $index=>$valor)
			{
				$dbz->add($index,$valor);
			}
			if(!$dbz->insert())
				logError("guardarHistorialAprobacion","ERROR:PROYHITO006","No copiar los datos de la aprobacion anterior[".$dbz->str_error."][".$dbz->sql."]",$data);
		}
		else logError("guardarHistorialAprobacion","ERROR:PROYHITO005","No se pudo guardar el historial de aprobaciones[".$dbz->str_error."][".$dbz->sql."]");
		
	}
}
/******************************************************/

/*************************************SAVE BENEFICIARIO DEL PROYECTO*********************************************************/

$xajax->registerFunction ( "save_comentarios_hitos" );

function save_comentarios_hitos($data)
{
	$objResponse = new xajaxResponse ( );
	/*$cc="";
	foreach ( $data as $index => $valor ) {
		$cc.="$index => $valor\n";
	}
	$objResponse->alert($cc);*/
	
	$dbx = new MySql ( );
	
	$conta = 1;
	$msg_error = "";

	$OKsinProblemas=TRUE;
	foreach ( $data as $index => $valor ) {
		unset($meta);
		unset($resultado);
		unset($observacion);
		unset($recomendacion);
		
		$valoresPrimera = explode ( "-", $index );
		
		$columna = $valoresPrimera [0];
		if ($columna == "met" || $columna == "res" || $columna == "obs" || $columna == "rec") {
			
			$ni3_cod = $valoresPrimera [1];
			$hit_cod = $valoresPrimera [2];
			if ($columna == "met") 
				$meta = getValorFiltrado($valor,TRUE);
			if ($columna == "res") 
				$resultado=getValorFiltrado($valor,TRUE);
			if ($columna == "obs")
			{
				$observacion = getValorFiltrado($valor);
			}
			if ($columna == "rec") 
				$recomendacion = getValorFiltrado($valor);
//			$objResponse->alert("$meta || $resultado || $observacion || $recomendacion");
				if(isset($meta) || isset($resultado) || isset($observacion) || isset($recomendacion))
				{
					
					$dbx->update ( "nivel3_hito", "n3h_ni3_cod=$ni3_cod AND n3h_hit_cod=$hit_cod" );
					
					if (isset($meta) )
						$dbx->edit ( "n3h_met", ($meta) );
					if (isset($resultado) )
						$dbx->edit ( "n3h_res", ($resultado) );
					if (isset($observacion) )
						$dbx->edit ( "n3h_obs", htmlentities ( utf8_decode ( $observacion ) ) );
					if (isset($recomendacion))
						$dbx->edit ( "n3h_rec", htmlentities ( utf8_decode ( $recomendacion ) ) );
					
					if (! $dbx->update ()) {
						$msg_error .= "\n- No se pudo guardar la fila $conta";
						logError("save_comentarios_hitos","ERROR:PROYHITO003","No se pudo guardar en la tabla de ingresos de hitos[".$dbx->str_error."][".$dbx->sql."]");
						if($OKsinProblemas)
							$OKsinProblemas=FALSE;
					} else {
					}
				}
				$conta ++;
			
		}
	}
	
	if ($OKsinProblemas)
	{
		if(count($data)>0)
			$msg_error="Se registraron los valores ingresados satisfactoriamente.";
		else $msg_error="No se detecto ningun dato ingresado.";
		$objResponse->alert(utf8_encode($msg_error));
	}
	else $objResponse->alert ( "Ocurrieron los siguientes errores:\n" . ($msg_error) );
	
	
	return $objResponse;
}
function getValorFiltrado($valor=NULL,$esNumero=FALSE)
{
//	if ($valor != "&nbsp;" && $valor != "" && $valor != utf8_encode ( "" ))
	if(isset($valor))
	{
		if($valor=="" && $esNumero)
			$valor="NULL";
		return trim($valor);
	}
	else return NULL;
}
/******************************Actualizar opciones tipo gafete para eventos persona***********************************/

function getDatosHitos($num_hito, $pro_cod, $completo, $objResponse) {
	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	$data = array ();
	
	if ($dbx->query ( "SELECT n2.`ni2_cod`,pc.`pci_nom`,n2.`ni2_ord` FROM nivel2 n2, proyecto_ciclo pc WHERE n2.`ni2_pro_cod`=" . $pro_cod . " AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY (n2.`ni2_ord` ) ASC,(n2.`ni2_cod` ) ASC" )) {
		
		
		
		while ( $dbx->get () ) {
			$banderaCambioNivel2=true;
			
			$data [] = array ("cod" => "otroNivel2", "hit" => $dbx->field('pci_nom')." - Resultado Intermedio ".(round($dbx->field('ni2_ord'),0)+1), "res" => "", "meta" => "", "resultado" => "", "cumple" => "", "no_cumple" => "", "parcial" => "", "obs" => "", "reco" => "" );
			
			if ($dby->query ( "SELECT n3.ni3_cod,n3.ni3_ind,n3.ni3_obs,n3.ni3_lba,n3.ni3_ord,u.uni_nom FROM nivel3 n3,unidad u WHERE u.`uni_cod`=n3.`ni3_uni_cod` AND n3.`ni3_ni2_cod`=" . $dbx->field ( 'ni2_cod' )." ORDER BY n3.`ni3_ord` ASC,n3.`ni3_cod` ASC" )) {
				$banderaCambioNivel2=false;
				
				$contadorNivel3=1;
				while ( $dby->get () ) {
					$uni_nom = $dby->field ( 'uni_nom' );
					$ni3_cod = $dby->field ( 'ni3_cod' );
					$ni3_ind = $dby->field ( "ni3_ind" );
					$ni3_obs = $dby->field ( "ni3_obs" );
					$ni3_lba = $dby->field ( "ni3_lba" );
					$ni3_ord = $dby->field ( "ni3_ord" );
					
					$orden="$contadorNivel3";
					$nombre_resultado = getDatosResultadoFinal ( $ni3_cod, $ni3_ind, $ni3_obs, $ni3_lba,$uni_nom, $orden, $pro_cod );
					$datos_hito = getDatosHito ( $num_hito, $ni3_cod, $pro_cod, $objResponse );
					
					$cod = $hit = $meta = $resultado = $cumple = $no_cumple = $parcial = $observacion = $recomendacion = "";
					
					$cod = $ni3_cod;
					$hit = $num_hito;
					$meta = $datos_hito ['meta'];
					$resultado = $datos_hito ['resultado'];
					$cumple = $datos_hito ['cumple'];
					$no_cumple = $datos_hito ['no_cumple'];
					$parcial = $datos_hito ['parcial'];
					$observacion = $datos_hito ['observacion'];
					$recomendacion = $datos_hito ['recomendacion'];
					
					if (! $completo) {
						if ($meta != "" || $resultado != "")
							$data [] = array ("cod" => $cod, "hit" => $hit, "res" => $nombre_resultado, "meta" => $meta, "resultado" => $resultado, "cumple" => $cumple, "no_cumple" => $no_cumple, "parcial" => $parcial, "obs" => $observacion, "reco" => "$recomendacion" );
					
					} else {
						$data [] = array ("cod" => $cod, "hit" => $hit, "res" => $nombre_resultado, "meta" => $meta, "resultado" => $resultado, "cumple" => $cumple, "no_cumple" => $no_cumple, "parcial" => $parcial, "obs" => $observacion, "reco" => "$recomendacion" );
					}
					$contadorNivel3++;
				}
			
			}
		
		}
	}
	
	return $data;
}
function getDatosResultadoFinal($ni3_cod, $ni3_ind, $ni3_obs, $ni3_lba, $unidad, $orden ,$pro_cod) {
	//$codi_hito_sql = " AND n1.ni3_cod=$ni3_cod ";
	$resultado_dato = "";
	
	if (! isset ( $ni3_ind ))
		$ni3_ind = "";
	if (! isset ( $ni3_obs ))
		$ni3_obs = "";
	
	if (isset ( $ni3_lba ))
		$ni3_lba = round ( $ni3_lba, 2 );
	else
		$ni3_lba = "0";
	if (! isset ( $unidad ))
		$unidad = "";
	$resultado_dato .= "<fieldset>Indicador $orden</fieldset><b>Ind.:</b>$ni3_ind<br>
	<b>Obs:</b>$ni3_obs<br><br><i><b>L.Base:</b>$ni3_lba</i><br><i><b>Unidad:</b>$unidad</i>";
	/*$dbx = new MySQL ( );
	$my_query = "SELECT n1.*,u.`uni_nom` FROM nivel3 n1,unidad u WHERE n1.ni3_pro_cod=$pro_cod AND u.`uni_cod`=n1.`ni3_uni_cod`" . $codi_hito_sql . " LIMIT 1";
	
	if ($dbx->query ( $my_query )) 

	{
		while ( $dbx->get () ) 

		{
			$ni1_cod = $dbx->field ( "ni3_cod" );
			
			$ni1_ind = $dbx->field ( "ni3_ind" );
			$ni1_obs = $dbx->field ( "ni3_obs" );
			$ni1_lba = $dbx->field ( "ni3_lba" );
			if (! isset ( $ni1_ind ))
				$ni1_ind = "";
			if (! isset ( $ni1_obs ))
				$ni1_obs = "";
			
			if (isset ( $ni1_lba ))
				$ni1_lba = round ( $ni1_lba, 2 );
			else
				$ni1_lba = "0";
			
			$uni_nom = $dbx->field ( "uni_nom" );
			$resultado_dato .= "<fieldset>Indicador $orden</fieldset><b>Ind.:</b>$ni1_ind<br><b>Obs:</b>$ni1_obs<br><br><i><b>L.Base:</b>$ni1_lba</i><br><i><b>Unidad:</b>$uni_nom</i>";
		}
	
	}*/
	return $resultado_dato;
}
function getDatosHito($num_hito, $ni3_cod, $pro_cod, $objResponse) {
	$datos_hito = array ();
	$dbx = new MySQL ( );
	$dbi = new MySQL ( );
	$my_query = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel3_hito n1,unidad u, hito h
				WHERE n1.`n3h_ni3_cod`=$ni3_cod AND u.`uni_cod`=n1.`n3h_uni_cod` AND h.`hit_cod`=n1.`n3h_hit_cod`
				ORDER BY h.`hit_fec` ASC";
	
	$hitos_temp = array ();
	
	if ($dbi->query ( "SELECT h.hit_cod FROM hito h WHERE h.hit_pro_cod=$pro_cod ORDER BY h.hit_fec" )) {
		while ( $dbi->get () )
			$hitos_temp [] = $dbi->field ( 'hit_cod' );
	}
	
	if ($dbx->query ( $my_query )) {
		
		$n = 0;
		
		while ( $dbx->get () ) {
			
			if ($hitos_temp [$n] == $num_hito) {
				
				$n1h_ni1_cod = $dbx->field ( "n3h_ni3_cod" );
				$n1h_hit_cod = $dbx->field ( "n3h_hit_cod" );
				//$n1h_lba = $dbx->field ( "n3h_lba" );
				$n1h_met = $dbx->field ( "n3h_met" );
				$n1h_res = $dbx->field ( "n3h_res" );
				$n1h_obs = $dbx->field ( "n3h_obs" );
				$n1h_rec = $dbx->field ( "n3h_rec" );
				$n1h_cum = $dbx->field ( "n3h_cum" );
				//$uni_nom = $dbx->field ( "uni_nom" );
				//$hit_fec = $dbx->field ( "hit_fec" );
				

				if (isset ( $n1h_met ))
					$n1h_met = round ( $n1h_met, 2 );
				else
					$n1h_met = "";
				if (isset ( $n1h_res ))
					$n1h_res = round ( $n1h_res, 2 );
				else
					$n1h_res = "";
				
				if (isset ( $n1h_obs ))
					$n1h_obs = char_normalize_inversa ( $n1h_obs );
				else
					$n1h_obs = "";
				if (isset ( $n1h_rec ))
					$n1h_rec = char_normalize_inversa ( $n1h_rec );
				else
					$n1h_rec = "";
				
				$cumple = "";
				$no_cumple = "";
				$parcial = "";
				if (isset ( $n1h_cum ) && $n1h_met != "" || $n1h_res != "") {
					switch ($n1h_cum) {
						case "1" :
							$cumple = "X";
							break;
						case "2" :
							$no_cumple = "X";
							break;
						case "3" :
							$parcial = "X";
							break;
						default :
							break;
					}
				} else
					$n1h_cum = "0";
					/*	else
					{
						if(isset($n1h_met) && isset($n1h_res) )
						{
							if($n1h_res>=$n1h_met)
								$cumple="X";
							else
							{
								$diferencia=round($n1h_met/3,0);
								if($n1h_res<$n1h_met && $n1h_res>=$n1h_met-$diferencia)
									$parcial="X";
								else $no_cumple="X";
							}
						}
					}*/
				
				$datos_hito = array ("cod" => "$n1h_ni1_cod", "hit" => "$n1h_hit_cod", "meta" => $n1h_met, "resultado" => $n1h_res, "cumple" => $cumple, "no_cumple" => $no_cumple, "parcial" => $parcial, "observacion" => $n1h_obs, "recomendacion" => $n1h_rec );
				break;
			}
			$n ++;
		
		}
	
	}
	if (count ( $datos_hito ) == 0)
		$datos_hito = array ("cod" => "", "hit" => "", "meta" => "", "resultado" => "", "cumple" => "", "no_cumple" => "", "parcial" => "", "observacion" => "" );
	return $datos_hito;
}

$xajax->registerFunction ( "actualizar_estadocheck_cumple" );
function actualizar_estadocheck_cumple($estado, $id_radio) {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$valoresPrimera = explode ( "-", $id_radio );
	
	$n3h_ni3_cod = $valoresPrimera [0];
	$n3h_hit_cod = $valoresPrimera [1];
	//$objResponse->alert("cod:$n3h_ni3_cod  hit:$n3h_hit_cod");	
	$dbx->update ( "nivel3_hito", "n3h_ni3_cod=$n3h_ni3_cod AND n3h_hit_cod=$n3h_hit_cod" );
	$dbx->edit ( "n3h_cum", "$estado" );
	if (! $dbx->update ())
	{
		logError("actualizar_estadocheck_cumple","ERROR:PROYHITO001","No se pudo guardar el cambio",NULL,$objResponse);
//		$objResponse->alert ( "No se pudo guardar." );
	}
	return $objResponse;

}
/***********************************************/
function setNBSP($dato) {
	if (isset ( $dato )) {
		if ($dato == "")
			return "&nbsp;";
		else
			return $dato;
	} else
		return "&nbsp;";
}
/****************************************************/
$xajax->registerFunction ( "edit_objetivo_gral" );

function edit_objetivo_gral($pro_cod, $orden_nivel, $esnuevo = TRUE, $cod_nivel2 = -1) {
	
	switch ($orden_nivel) {
		case "nivel1" :
			$num_nivel = 1;
			break;
		case "nivel2" :
			$num_nivel = 2;
			break;
		case "nivel3" :
			$num_nivel = 3;
			break;
		default :
			$num_nivel = 0;
			break;
	}
	
	$objResponse = new xajaxResponse ( );
	
	if ($num_nivel == 1) {
		$_SESSION ["numero_nivel"] = "nivel1";
		$_SESSION ["nivel_nix_cod"] = - 1;
	}
	
	if ($num_nivel == 0) {
		$msg = "No se pudo reconocer el nivel que se desea editar";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	} else {
		
		$dbx = new MySQL ( );
		
		$flag = false;
		
		$cant_niv1 = $dbx->getval ( "cantidad", "SELECT SUM(n1.ni" . $num_nivel . "_cod) AS cantidad FROM nivel" . $num_nivel . " n1 WHERE n1.ni" . $num_nivel . "_pro_cod=$pro_cod" );
		
		if ($cant_niv1 == "" || $cant_niv1 == null)
			$ni1_cod = 0;
		else {
			if ($num_nivel != 1)
				$consulta = "SELECT n1.ni" . $num_nivel . "_cod FROM nivel" . $num_nivel . " n1 WHERE n1.ni" . $num_nivel . "_pro_cod=$pro_cod AND n1.ni" . $num_nivel . "_cod=$cod_nivel2";
			else
				$consulta = "SELECT n1.ni" . $num_nivel . "_cod FROM nivel" . $num_nivel . " n1 WHERE n1.ni" . $num_nivel . "_pro_cod=$pro_cod";
				//$objResponse->alert($consulta);
			if ($dbx->get ( $consulta )) {
				$ni1_cod = $dbx->field ( "ni" . $num_nivel . "_cod" );
			}
		}
		
		if ($esnuevo == 'true') // indica si la venta que aparece siempre sera nueva
		{
			if ($num_nivel != 1) {
				$ni1_cod = 0;
			
			}
		}
		if ($ni1_cod == 0) {
			
			if (check_access_opc ( 78 ) == FALSE) {
				
				$msg = "No tiene los permisos suficientes para INSERTAR OBJETIVO GENERAL!";
				
				$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
			
			} else {
				
				$flag = true;
			
			}
		
		} else {
			
			if (check_access_opc ( 77 ) == FALSE) 

			{
				
				$msg = "No tiene los permisos suficientes para EDITAR EL OBJETIVO GENERAL!";
				
				$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
			
			} else {
				
				$flag = true;
			
			}
		
		}
		
		//puede editar o insertar =)
		
		if ($flag) {
			
			if ($dbx->get ( "SELECT *
		 				FROM nivel" . $num_nivel . " n1
						WHERE n1.ni" . $num_nivel . "_pro_cod=$pro_cod AND n1.ni" . $num_nivel . "_cod='$ni1_cod'" ) && $ni1_cod != 0) {
				
				$ni1_obj = $dbx->field ( "ni" . $num_nivel . "_obj" );
				$ni1_ind = $dbx->field ( "ni" . $num_nivel . "_ind" );
				$ni1_obs = $dbx->field ( "ni" . $num_nivel . "_obs" );
				$ni1_lba = $dbx->field ( "ni" . $num_nivel . "_lba" );
				$ni1_uni_cod = $dbx->field ( "ni" . $num_nivel . "_uni_cod" );
				if ($num_nivel == 2) {
					$ni2_pci_cod = $dbx->field ( "ni2_pci_cod" );
					$ni2_ord = $dbx->field ( "ni2_ord" );
				}
				if ($num_nivel == 3)
					$ni3_ni2_cod = $dbx->field ( "ni3_ni2_cod" );
				
				switch ($num_nivel) {
					case 1 :
						$titulo = "EDITAR OBJETIVO GENERAL";
						break;
					case 2 :
						$titulo = "EDITAR OBJETIVO ESPECIFICO " . $_SESSION ["TITULO_ACTUAL"];
						break;
					case 3 :
						$titulo = "EDITAR INDICADOR " . $_SESSION ["TITULO_ACTUAL"];
						break;
					default :
						$titulo = "OCURRIO UN ERROR COMUNIQUESE CON EL ADMINISTRADOR.";
						break;
				}
			
			} else {
				
				$ni1_obj = "";
				$ni1_ind = "";
				$ni1_obs = "";
				$ni1_lba = "";
				$ni1_uni_cod = "";
				switch ($num_nivel) {
					case 1 :
						$titulo = "NUEVO OBJETIVO GENERAL";
						break;
					case 2 :
						$titulo = "NUEVO RESULTADO INTERMEDIO";
						break;
					case 3 :
						$titulo = "NUEVO INDICADOR";
						break;
				}
			}
			
			$my_return .= "<form name=\"frm_objetivo_gral\" id=\"frm_objetivo_gral\" onSubmit=\"return false;\">";
			
			if ($ni1_cod != 0) {
				
				$my_return .= "<input name='ni" . $num_nivel . "_cod' type='hidden' value='" . $ni1_cod . "'>";
			
			}
			if ($num_nivel == 3) {
				if (isset ( $ni3_ni2_cod ))
					$my_return .= "<input name='ni3_ni2_cod' type='hidden' value='" . $ni3_ni2_cod . "'>";
				else
					$my_return .= "<input name='ni3_ni2_cod' type='hidden' value='" . $cod_nivel2 . "'>";
			
			}
			$my_return .= "<input name='titulo' type='hidden' value='" . $titulo . "'>";
			$my_return .= "<input name='num_nivel' type='hidden' value='" . $num_nivel . "'>";
			
			$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
			$my_return .= "<input name='ni" . $num_nivel . "_pro_cod' type='hidden' value='" . $pro_cod . "'>";
			
			$my_return .= "<table width='100%' cols='1' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>$titulo</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan=	'1' align='right'>";
			
			$my_return .= "<a href='#' onClick=\"my_submit('save_objetivo_gral','frm_objetivo_gral');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			if ($num_nivel != 3) {
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'><strong>Objetivo:</strong></td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr><td>";
				
				$my_return .= "<textarea name='ni" . $num_nivel . "_obj' cols='60' rows='4'>$ni1_obj</textarea>";
				
				$my_return .= "</td></tr>";
			}
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Indicadores:</strong></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr><td>";
			
			$my_return .= "<textarea name='ni" . $num_nivel . "_ind' cols='60' rows='4'>$ni1_ind</textarea>";
			
			$my_return .= "</td></tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Observacion:</strong></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr><td>";
			
			$my_return .= "<textarea name='ni" . $num_nivel . "_obs' cols='60' rows='4'>$ni1_obs</textarea>";
			
			$my_return .= "</td></tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Linea Base:</strong></td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr><td>";
			
			$my_return .= "<input name='ni" . $num_nivel . "_lba' type='text' value='" . round ( $ni1_lba, 2 ) . "'/>";
			
			$my_return .= "</td></tr><tr>";
			
			$my_return .= "<td align='left'><strong>Unidad:</strong></td>";
			
			$my_return .= "</tr><tr><td>";
			
			///----
			

			if ($dbx->query ( "SELECT * FROM unidad ORDER 	BY uni_nom ASC" )) 

			{
				
				$my_return .= "<select name='ni" . $num_nivel . "_uni_cod' title='mbox'>\n";
				while ( $dbx->get () ) 

				{
					$selected = "";
					
					if ($dbx->field ( "uni_cod" ) == $ni1_uni_cod)
						$selected = "selected='selected'";
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "uni_cod" ) . "'>" . $dbx->field ( "uni_nom" ) . "(" . $dbx->field ( "uni_abr" ) . ")</option>\n";
				
				}
				
				$my_return .= "</select>\n";
			
			} else
				$my_return .= "No existen medidas disponibles.";
				
			///-----
			$my_return .= "</td></tr>";
			
			if ($num_nivel == 2) {
				$my_return .= "<tr><td align='left'><strong>Fase:</strong></td>";
				
				$my_return .= "</tr><tr><td>";
				
				if ($dbx->query ( "SELECT * FROM proyecto_ciclo ORDER 	BY pci_cod ASC" )) 

				{
					
					$my_return .= "<select name='ni2_pci_cod' title='mbox'>\n";
					while ( $dbx->get () ) 

					{
						$selected = "";
						
						if ($dbx->field ( "pci_cod" ) == $ni2_pci_cod)
							$selected = "selected='selected'";
						
						$my_return .= "<option " . $selected . " value='" . $dbx->field ( "pci_cod" ) . "'>" . $dbx->field ( "pci_nom" ) . "</option>\n";
					
					}
					
					$my_return .= "</select>\n";
				
				} else
					$my_return .= "No existen CICLOS disponibles.";
				
				$maxval = $dbx->getval ( "maxorden", "SELECT max(n2.`ni2_ord`)as maxorden
			        FROM nivel2 n2, proyecto_ciclo pc 
			        WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod`" );
				
				if (! isset ( $maxval ) || $maxval == "")
					$maxval = "0";
				
				$maxval = intval ( $maxval ) + 1;
				
				if (intval ( $ni2_ord ) < $maxval && isset ( $ni2_ord ))
					$maxval = $ni2_ord;
				
				$maxval = round ( $maxval, 0 );
				$my_return .= "&nbsp;<strong>Orden:</strong>";
				
				$my_return .= "<input name='ni2_ord' onKeyPress='return vDecimal(event);' type='text' value='$maxval'/>";
				
				$my_return .= "</td></tr>";
			}
			
			$my_return .= "</table>";
			$my_return .= "</form>";
			
			$objResponse->assign ( "mbox", "innerHTML", $my_return );
			
			if ($num_nivel == 1)
				$objResponse->call ( "sm('mbox',460,460)" );
			else {
				if ($num_nivel == 2)
					$objResponse->call ( "sm('mbox',460,500)" );
				else
					$objResponse->call ( "sm('mbox',460,350)" );
			}
		
		}
	
	}
	
	return $objResponse;

}
$xajax->registerFunction ( "save_objetivo_gral" );

function save_objetivo_gral($data) {
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$num_nivel = $data ["num_nivel"];
	
	$pro_cod = $data ["pro_cod"];
	
	$ni1_obj = $data ["ni" . $num_nivel . "_obj"];
	$ni1_ind = $data ["ni" . $num_nivel . "_ind"];
	$ni1_obs = $data ["ni" . $num_nivel . "_obs"];
	$ni1_lba = $data ["ni" . $num_nivel . "_lba"];
	
	$titulo = $data ["titulo"];
	if(!isset($titulo) || $titulo=="")
		$titulo=".";
	
	if ($num_nivel == 2) {
		
		$ni2_ord = $data ["ni2_ord"];
		if (isset ( $data ["ni2_cod"] ))
			$ni2_cod = $data ["ni2_cod"];
		else
			unset ( $ni2_cod );
		
		$ni2_pci_cod = $data ["ni2_pci_cod"];
		$nombreProyectoCiclo=$dbx->getval("pci_nom","SELECT pci_nom FROM proyecto_ciclo WHERE pci_cod=$ni2_pci_cod" ) ;
		if ($dbx->query ( "SELECT n1.`ni1_cod` FROM nivel1 n1 WHERE n1.`ni1_pro_cod`=$pro_cod LIMIT 1" )) {
			while ( $dbx->get () )
				$data ["ni2_ni1_cod"] = $dbx->field ( "ni1_cod" );
		}
	}
	
	$mensaje = "";
	
	$flag = true;
	
	$msg_error = "";
	$hitCods=array();
	if ($dbx->query ( "SELECT hit_cod FROM hito WHERE hit_pro_cod=$pro_cod" )) {
		while ($dbx->get())
		$hitCods[]=$dbx->field("hit_cod");
	}
			
	if (count($hitCods)<=0)
		$mensaje .= "Este proyecto no cuenta con hitos asignados.\n";
	
	if (! (isset ( $ni1_obj ) && $ni1_obj != "") && $num_nivel != 3)
		$mensaje .= "El campo OBJETIVO no puede quedar vacio.\n";
	if (! (isset ( $ni1_ind ) && $ni1_ind != ""))
		$mensaje .= "El campo INDICADORES no puede quedar vacio.\n";
	if (! (isset ( $ni1_obs ) && $ni1_obs != ""))
		$mensaje .= "El campo OBSERVACION no puede quedar vacio.\n";
	if (! (isset ( $ni1_lba ) && $ni1_lba != ""))
		$mensaje .= "El campo LINEA BASE no puede quedar vacio.\n";
	if ((! isset ( $ni2_ord ) || $ni2_ord == "" || $ni2_ord == "0") && $num_nivel == 2)
		$mensaje .= "El campo de orden solo puede ser numero entero excluyendo al cero.";
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["ni" . $num_nivel . "_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		switch ($type) {
			
			case "new" :
				
				if ($num_nivel == 3) {
					$ni2_cod=$data ["ni3_ni2_cod"];
					$maxni3ord=$dbx->getval("maxni3ord","SELECT MAX(ni3_ord)as maxni3ord FROM nivel3 WHERE ni3_ni2_cod=$ni2_cod" ) ;
						
					if(!isset($maxni3ord) || $maxni3ord=="")
						$maxni3ord=1;
					else $maxni3ord++;
					$data["ni3_ord"]=$maxni3ord;
				}
				
				
				
				$data ["ni2_ord"] = intval ( $ni2_ord ) - 1;
				$dbx->insert ( "nivel" . $num_nivel );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbx->insert ()) 

				{
					
					if ($dbx->str_error == "Field 'ni2_ni1_cod' doesn't have a default value")
						$msg_error .= "\n- Primero defina los valores del OBJETIVO GENERAL.";
					else{
						$msg_error .= "\n- No se pudo guardar los datos.";
						logError("save_objetivo_gral","ERROR:PROYHITO007",$msg_error,$data,NULL,$dbx->str_error,$dbx->sql);
					}
				} else {
					
					$niv_cod=mysql_insert_id();
					asignarHitosANivel($objResponse,$dbx,$pro_cod,$niv_cod,$ni1_lba, $num_nivel,$hitCods,isset($data ["ni2_ord"])?$data ["ni2_ord"]:"NOORD");
				
				}
				
				break;
			
			case "edit" :
				$niv_cod= $data ["ni" . $num_nivel . "_cod"];
				$dby->update ( "nivel" . $num_nivel, "ni" . $num_nivel . "_cod=" . $niv_cod);
				
				foreach ( $data as $index => $value ) 

				{
					$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dby->update ()) {
					
					$objResponse->alert ( $dby->str_error );
					$msg_error .= "\n- Error al intentar modificar los datos.";
					logError("save_objetivo_gral","ERROR:PROYHITO008",$msg_error,$data,NULL,$dby->str_error,$dby->sql);
				
				} else {
					
					asignarHitosANivel($objResponse,$dbx,$pro_cod,$niv_cod,$ni1_lba, $num_nivel,$hitCods,isset($data ["ni2_ord"])?$data ["ni2_ord"]:"NOORD");
				
				}
				
				break;
		
		}
		
		if ($msg_error == "") {
			$objResponse->call ( "hm('mbox')" );
			$objResponse->clear ( "mbox", "innerHTML" );
			$objResponse->clear ( "content_div_hitos", "innerHTML" );
			$objResponse->assign ( "content_div_hitos", "innerHTML", "ACTUALIZANDO DATOS, ESPERE POR FAVOR..." );
			
			switch ($type) {
			
			case "new" :
				$idRamaTree="";
				$tituloRama="";
				if($num_nivel==1)
					$idRamaTree="-1";	
				if($num_nivel==2)
				{
					$idRamaTree="#root";
					if (isset($nombreProyectoCiclo))
						$tituloRama="$nombreProyectoCiclo(NUEVO)";
				}
				if($num_nivel==3)
				{
					$idRamaTree="#".$_SESSION ["rama_actual"];
					$tituloRama="INDICADOR(NUEVO)";	
				}	
				$objResponse->call ("addNodeTree('$idRamaTree','$tituloRama')");			
				$objResponse->call ("xajax_cargar_objetivo_gral($pro_cod,'nivel$num_nivel',$niv_cod,'(NUEVO)')");
				
				
				break;
			case "edit" :
				$objResponse->call ("xajax_cargar_objetivo_gral($pro_cod,'nivel$num_nivel',$niv_cod,'$titulo')");
				break;
			}
		
		} else {
			$objResponse->alert ( "Se encuentran los siguientes errores: \n" . utf8_encode ( $msg_error ) );
		}
	
	}
	
	return $objResponse;

}
function asignarHitosANivel($objResponse,$dbx,$pro_cod,$niv_cod,$ni1_lba, $num_nivel,$hitCods,$ni2_ord="NOCODE")
{
	$proyectohito = new ProyectoHito ( );
	foreach ($hitCods as $index=>$valor)				
		$proyectohito->generarNuevosHitos($objResponse, $dbx,  $niv_cod, $ni1_lba, $num_nivel,$valor);
					//se guarda bien
	/*if ($num_nivel == 2) {
		if ($ni2_ord!="NOORD")
			ordenarNivel2 ( $pro_cod, $ni2_ord, $niv_cod, $objResponse );
	}*/
	
}

/******************ORDENAR NIVEL 2*******************************/
/*function ordenarNivel2($pro_cod, $ni2_ord, $ni2_cod, $objResponse) {
	
	$dbx = new MySQL ( );
	$dbz = new MySQL ( );
	$maxval = $dbx->getval ( "maxorden", "SELECT max(n2.`ni2_ord`)as maxorden
			        FROM nivel2 n2, proyecto_ciclo pc 
			        WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod`" );
	
	if ($ni2_ord <= $maxval && isset ( $ni2_ord )) {
		if ($dbx->query ( "SELECT n2.`ni2_cod`,n2.`ni2_ord`
			        FROM nivel2 n2, proyecto_ciclo pc 
			        WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod` AND n2.`ni2_ord`>=$ni2_ord ORDER BY n2.`ni2_ord`" )) {
			
			while ( $dbx->get () ) {
				if (isset ( $ni2_cod )) {
					if ($ni2_cod != $dbx->field ( 'ni2_cod' )) {
						$dbz->update ( "nivel2", "ni2_cod=" . $dbx->field ( 'ni2_cod' ) );
						$dbz->edit ( "ni2_ord", intval ( $dbx->field ( 'ni2_ord' ) ) + 1 );
						if (! $dbz->update ())
							$objResponse->alert ( "No se pudo actualizar en nivel 2 cod=" . $dbx->field ( 'ni2_cod' ) );
					}
				} else {
					
					$dbz->update ( "nivel2", "ni2_cod=" . $dbx->field ( 'ni2_cod' ) );
					$dbz->edit ( "ni2_ord", intval ( $dbx->field ( 'ni2_ord' ) ) + 1 );
					if (! $dbz->update ())
						$objResponse->alert ( "No se pudo actualizar en nivel 2 cod=" . $dbx->field ( 'ni2_cod' ) );
				
				}
			}
		}
	
	}
	if ($dbx->query ( "SELECT n2.`ni2_cod`,n2.`ni2_ord`
			        FROM nivel2 n2, proyecto_ciclo pc 
			        WHERE n2.`ni2_pro_cod`=$pro_cod AND pc.`pci_cod`=n2.`ni2_pci_cod` ORDER BY n2.`ni2_ord`" )) {
		$conta_temp = 1;
		while ( $dbx->get () ) {
			
			$dbz->update ( "nivel2", "ni2_cod=" . $dbx->field ( 'ni2_cod' ) );
			$dbz->edit ( "ni2_ord", $conta_temp );
			if (! $dbz->update ())
				$objResponse->alert ( "No se pudo actualizar al ordenar el nivel 2 cod=" . $dbx->field ( 'ni2_cod' ) );
			$conta_temp ++;
		}
	}
}*/

/****************************************************/
$xajax->registerFunction ( "cargar_objetivo_gral" );

function cargar_objetivo_gral($pro_cod, $num_nivel, $cod_hito_nivel = -1, $titulo_actual = ".",$idRamaTree="NOID") {
	
	$objResponse = new xajaxResponse ( );
	
	$_SESSION ["numero_nivel"] = $num_nivel;
	$_SESSION ["nivel_nix_cod"] = $cod_hito_nivel;
	$_SESSION ["TITULO_ACTUAL"] = $titulo_actual;
	$_SESSION ["rama_actual"] = $idRamaTree;
	
	$pro_hito = new ProyectoHito ( );
	if ($num_nivel == "nivel1")
		$my_return = $pro_hito->panelObjetivoGral ( $objResponse, $pro_cod, $num_nivel );
	else {
		if ($cod_hito_nivel == - 1) {
			if (isset ( $_SESSION ["numero_nivel"] ) && isset ( $_SESSION ["nivel_nix_cod"] )) {
				$my_return = $pro_hito->panelObjetivoGral ( $objResponse, $pro_cod, $_SESSION ["numero_nivel"], $_SESSION ["nivel_nix_cod"] );
			}
		} else
			$my_return = $pro_hito->panelObjetivoGral ( $objResponse, $pro_cod, $num_nivel, $cod_hito_nivel );
	}
	
	$objResponse->assign ( "content_div_hitos", "innerHTML", $my_return );
	
	return $objResponse;
}

/************************NUMERO DE HITOS********************************************/
$xajax->registerFunction ( "edit_num_hitos" );

function edit_num_hitos($hit_cod, $pro_cod, $hit_num, $hit_fec, $hit_npa) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	
	$flag = false;
	
	if ($hit_cod == 0) {
		$fip_month = date ( 'm' );
		$fip_year = date ( 'Y' );
		$fip_day = date ( 'd' );
		
		if (check_access_opc ( 74 ) == FALSE) {
			
			$msg = "No tiene los permisos suficientes para INSERTAR HITOS!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	} else {
		//$objResponse->alert("fec:$hit_fec");
		$valoresPrimera = explode ( "-", $hit_fec );
		
		$fip_year = $valoresPrimera [0];
		
		$fip_month = $valoresPrimera [1];
		
		$fip_day = $valoresPrimera [2];
		
		//$objResponse->alert("fec:$hit_fec anio:$fip_year");
		

		if (check_access_opc ( 76 ) == FALSE) 

		{
			
			$msg = "No tiene los permisos suficientes para EDITAR HITOS!";
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
		
		} else {
			
			$flag = true;
		
		}
	
	}
	
	//puede editar o insertar =)
	

	if ($flag) {
		
		if ($dbx->get ( "SELECT h.`hit_cod`,h.hit_num,h.hit_fec FROM hito h
					WHERE h.hit_pro_cod=$pro_cod AND h.`hit_cod`='$hit_cod' ORDER BY h.`hit_fec` ASC" ) && $hit_cod != 0) {
			
			$titulo = "EDITAR EL HITO Nro $hit_num";
		
		} else {
			
			$hit_num = $dbx->getval ( "max_num", "SELECT MAX(hit_num) AS max_num FROM hito WHERE hit_pro_cod=$pro_cod" );
			$hit_num = $hit_num + 1;
			
			$titulo = "NUEVO HITO";
		
		}
		
		$my_return .= "<form name=\"frm_num_hitos\" id=\"frm_num_hitos\" onSubmit=\"return false;\">";
		
		if ($hit_cod != 0) {
			
			$my_return .= "<input name='hit_cod' type='hidden' value='" . $hit_cod . "'>";
		
		}
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'/>";
		
		$my_return .= "<input name='hit_num' type='hidden' value='" . $hit_num . "'/>";
		
		$my_return .= "<input name='hit_pro_cod' type='hidden' value='" . $pro_cod . "'/>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right'>";
		
		$my_return .= "<a href='#' onClick=\"my_submit('save_hitos_proyecto','frm_num_hitos');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Numero HITO</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;<strong>$hit_num</strong>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha</strong></td>";
		
		$my_return .= "<td align='left'><strong>:</strong>";
		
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
		
		$my_return .= "<td align='left'><strong>Nro. pago:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<input name='hit_npa' type='text' value='$hit_npa' onKeyPress='return vDecimal(event);'/>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',350,220)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "save_hitos_proyecto" );

function save_hitos_proyecto($data) {
	
	$objResponse = new xajaxResponse ( );
	$pro_cod = $data ["pro_cod"];
	$hit_pro_cod = $data ["hit_pro_cod"];
	$hit_cod = $data ["hit_cod"];
	$hit_num = $data ["hit_num"];
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$mensaje = "";
	
	$flag = true;
	
	$msg_error = "";
	
	if ($data ["fip_month"] == "" || $data ["fip_day"] == "") 

	{
		
		$mensaje .= "- Porfavor ingrese La fecha de hito esperado!\n";
	
	}
	
	$ultima_fecha = $dby->getval ( "max_fecha", "SELECT MAX(h.`hit_fec`) AS max_fecha FROM hito h WHERE h.`hit_pro_cod`=$hit_pro_cod" );
	$calculador = new clsWorkDays ( );
	$valoresPrimera = explode ( "-", $ultima_fecha );
	$fip_year = $valoresPrimera [0];
	$fip_month = $valoresPrimera [1];
	$fip_day = $valoresPrimera [2];
	
	if (! checkdate ( $data ["fip_month"], $data ["fip_day"], $data ["fip_year"] ))
		$mensaje .= "La fecha introducida no es valida";
	else {
		
		if (isset ( $ultima_fecha )) {
			
			$diferencia = $calculador->diasDiffTStamp ( $data ["fip_day"], $data ["fip_month"], $data ["fip_year"], $fip_day, $fip_month, $fip_year );
			

			if (! isset ( $data ["hit_cod"] )) {
				if ($diferencia < 0.5)
					$mensaje .= "La fecha introducida tiene que ser mayor a las fechas de los anteriores HITOS.";
			}
		}
	}
	
	if ($mensaje != "") {
		
		$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
	
	} else {
		
		if (isset ( $data ["hit_cod"] )) {
			$type = "edit";
		} else {
			$type = "new";
		}
		
		//if($dbx->get("SELECT hit_cod FROM hito WHERE hit_cod=".$hit_cod." "))
		//{
		

		switch ($type) {
			
			case "new" :
				
				$data ["hit_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
				$dbx->insert ( "hito" );
				foreach ( $data as $index => $value ) 
				{
					$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				}
				if (! $dbx->insert ()) 
				{
					$msg_error .= "No se pudo guardar el HITO " . $dbx->insert ();
				
				} else {
					
					$proyectohito = new ProyectoHito ( );
					$proyectohito->actualizarHitos ( $objResponse, $pro_cod );
					
				//se guarda bien
				

				}
				
				break;
			
			case "edit" :
				
				$data ["hit_fec"] = $data ["fip_year"] . "/" . $data ["fip_month"] . "/" . $data ["fip_day"];
				
				unset ( $data ["fip_year"] );
				
				unset ( $data ["fip_month"] );
				
				unset ( $data ["fip_day"] );
				
				$dby->update ( "hito", "hit_cod=" . $hit_cod );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dby->update ()) {
					
					$msg_error .= "Error al intentar modificar el HITO ";
				
				} else {
					
					$proyectohito = new ProyectoHito ( );
					$proyectohito->actualizarHitos ( $objResponse, $pro_cod );
				
				}
				
				break;
		
		}
		
		/*}else{

				$msg_error.="Error con el codigo del HITO\n";

			}*/
		
		if ($msg_error == "") {
			
			$objResponse->call ( "hm('mbox')" );
			
			$objResponse->clear ( "mbox", "innerHTML" );
			
			$objResponse->call ( "setTimeout('xajax_cargar_num_hitos(" . $pro_cod . ")', 10)" );
		
		} else {
			
			$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
		
		}
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "cargar_num_hitos" );

function cargar_num_hitos($pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	$pro_hito = new ProyectoHito ( );
	$pro_hito->panelNUmeroHitos2 ( $objResponse, $pro_cod );
	return $objResponse;
}

$xajax->registerFunction ( "conf_del_hito" );

function conf_del_hito($pro_cod, $hit_cod, $hit_num) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 76 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR HITOS!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el HITO Nro: $hit_num" . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_hito_proyecto($hit_cod,$pro_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_hito_proyecto" );

function del_hito_proyecto($hit_cod, $pro_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$max_pos = $dbx->getval ( "max_valor", "SELECT  MAX(h.`hit_num`) AS max_valor FROM hito h WHERE h.`hit_pro_cod`=$pro_cod" );
	if ($dbx->query ( "SELECT h.`hit_cod` FROM hito h WHERE h.`hit_pro_cod`=$pro_cod AND h.`hit_num`=$max_pos AND h.`hit_cod`=$hit_cod" )) {
		
		if (check_access_opc ( 76 ) == FALSE) {
			
			$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un HITO!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
		
		} else {
			
			$dbx->delete ( "proyecto_responsables_hitos", "pre_hit_cod=" . $hit_cod );
			$dbx->delete ( "nivel1_hito", "n1h_hit_cod=" . $hit_cod );
			$dbx->delete ( "nivel2_hito", "n2h_hit_cod=" . $hit_cod );
			$dbx->delete ( "nivel3_hito", "n3h_hit_cod=" . $hit_cod );
			eliminarDocsHitos ( $hit_cod );
			
			if (! $dbx->delete ( "hito", "hit_cod=" . $hit_cod )) {
				
				$msgErr="NO SE PUDO ELIMINAR EL HITO:\n Es posible que un BENEFICIARIO haya sido beneficiado con el HITO que desea borrar.  " ;
				logError("del_hito_proyecto","ERROR:PROYHITO008",$msgErr,NULL,$objResponse,$dbx->str_error,$dbx->sql);
			
			} else {
				
				$objResponse->call ( "setTimeout('xajax_cargar_num_hitos(" . $pro_cod . ")', 10)" );
			
			}
		
		}
	} else
		$objResponse->alert ( utf8_encode ( "PROCEDA A ELIMINAR HITOS DE ULTIMO AL PRIMERO: " ) );
	
	return $objResponse;

}
function eliminarDocsHitos($hit_cod) {
	$dbp = new MySQL ( );
	if ($dbp->query ( "SELECT mod_cod,mod_doc_cod FROM modulo WHERE mod_nom_mut='hito' AND mod_cod_mut=$hit_cod" )) {
		while ( $dbp->get () ) {
			$mod_cod = $dbp->field ( 'mod_cod' );
			$mod_doc_cod = $dbp->field ( 'mod_doc_cod' );
			eliminarDocsHitosFiltrado ( $mod_cod, $mod_doc_cod );
		}
	}
}
function eliminarDocsHitosFiltrado($mod_cod, $doc_cod) {
	
	$dbop = new MySql ( );
	
	$ext_file = ".file";
	
	if (! $dbop->delete ( "modulo", "mod_cod=" . $mod_cod )) {
	
	} else {
		
		if (! $dbop->delete ( "documento", "doc_cod=" . $doc_cod )) {
		
		} else {
			
			@unlink ( "documentos/$doc_cod" . "$ext_file" );
		
		}
	
	}

}
/***********************Eliminar OBJ GRAL,OBJ ESP, RES****************************/

$xajax->registerFunction ( "conf_del_obj_gralespres" );

function conf_del_obj_gralespres($pro_cod, $orden_nivel, $cod_hito_nivel = -1) {
	
	switch ($orden_nivel) {
		case "nivel1" :
			$num_nivel = 1;
			break;
		case "nivel2" :
			$num_nivel = 2;
			break;
		case "nivel3" :
			$num_nivel = 3;
			break;
		default :
			$num_nivel = 0;
			break;
	}
	
	switch ($num_nivel) {
		case 1 :
			$titulo = "OBJETIVO GENERAL";
			break;
		case 2 :
			$titulo = "OBJETIVO ESPECIFICO " . $_SESSION ["TITULO_ACTUAL"];
			break;
		case 3 :
			$titulo = "INDICADOR " . $_SESSION ["TITULO_ACTUAL"];
			break;
		default :
			$titulo = "OCURRIO UN ERROR COMUNIQUESE CON EL ADMINISTRADOR";
			break;
	}
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("DEL 1__:$pro_cod,$orden_nivel,$cod_hito_nivel");
	

	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 79 == FALSE )) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR \"$titulo\"!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea Eliminar el $titulo?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_gralespres($pro_cod,$num_nivel,$cod_hito_nivel)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	}
	
	return $objResponse;

}

$xajax->registerFunction ( "del_gralespres" );

function del_gralespres($pro_cod, $num_nivel, $cod_hito_nivel = -1) {
	
	switch ($num_nivel) {
		case 1 :
			$titulo = "OBJETIVO GENERAL";
			break;
		case 2 :
			$titulo = "OBJETIVO ESPECIFICO " . $_SESSION ["TITULO_ACTUAL"];
			break;
		case 3 :
			$titulo = "INDICADOR " . $_SESSION ["TITULO_ACTUAL"];
			break;
		default :
			$titulo = "OCURRIO UN ERROR COMUNIQUESE CON EL ADMINISTRADOR.";
			break;
	}
	
	$objResponse = new xajaxResponse ( );
	
	//$objResponse->alert("DEL:$pro_cod,$num_nivel,$cod_hito_nivel");
	

	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (check_access_opc ( 79 ) == FALSE) {
		
		$msg = utf8_encode ( "No tiene los permisos suficientes para ELIMINAR un HITO!" );
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 10)" );
	
	} else {
		if ($num_nivel == 2 || $num_nivel == 3) {
			if ($num_nivel == 2) {
				
				$mi_mensaje = "";
				$num = 1;
				//$objResponse->alert("SQL:  SELECT ni3.`ni3_cod` FROM  `nivel3` ni3 WHERE ni3.`ni3_ni2_cod`=$cod_hito_nivel");
				if ($dby->query ( "SELECT ni3.`ni3_cod` FROM  `nivel3` ni3 WHERE ni3.`ni3_ni2_cod`=$cod_hito_nivel" )) {
					while ( $dby->get () ) {
						if (! $dbx->delete ( "nivel3_hito", "n3h_ni3_cod=" . $dby->field ( 'ni3_cod' ) )) {
							//$objResponse->alert(utf8_encode("NO SE PUDIERON ELIMINAR LOS HITOS DE ESTE $titulo: "));
							$mi_mensaje .= "NO SE PUDIERON ELIMINAR LOS HITOS DEl OBJETIVO ESPECICO $num.\n";
							$num ++;
							$objResponse->alert ( $dbx->str_error );
						} else {
							if (! $dbx->delete ( "nivel3", "ni3_cod=" . $dby->field ( 'ni3_cod' ) )) {
								
								//$objResponse->alert(utf8_encode("NO SE PUDO ELIMINAR EL $titulo: "));
								$mi_mensaje .= "NO SE PUDO ELIMINAR EL OBJETIVO ESPECIFICO $num.\n";
								$num ++;
								$objResponse->alert ( $dbx->str_error );
							
							} else {
								//Se elimino obj especificos con exito
							

							}
						}
					
					}
				
				}
				
				/*****Ya borrado datos del nivel 3 relacionados con este nivel se procede a borrar datos delnivel2**/
				if ($mi_mensaje == "") {
					if (! $dbx->delete ( "nivel2_hito", "n2h_ni2_cod=" . $cod_hito_nivel )) {
						$objResponse->alert ( utf8_encode ( "NO SE PUDIERON ELIMINAR LOS HITOS DE ESTE $titulo: $mi_mensaje" ) );
						
						$objResponse->alert ( $dbx->str_error );
					} else {
						if (! $dbx->delete ( "nivel2", "ni2_cod=" . $cod_hito_nivel )) {
							
							$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL $titulo: $mi_mensaje" ) );
							
							$objResponse->alert ( $dbx->str_error );
						
						} else {
							$objResponse->alert ( "Se elimino $titulo con exito." );
							$objResponse->script( "location.reload(true);" );
						
						}
					}
				} else {
					
					$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL $titulo: " . $mi_mensaje ) );
					
				//$objResponse->alert($mi_mensaje.$dbx->str_error);
				}
			
			}
			
			if ($num_nivel == 3) {
				
				if (! $dbx->delete ( "nivel3_hito", "n3h_ni3_cod=" . $cod_hito_nivel )) {
					$objResponse->alert ( utf8_encode ( "NO SE PUDIERON ELIMINAR LOS HITOS DE ESTE $titulo:" . $_SESSION ["TITULO_ACTUAL"] ) );
				
				} else {
					
					if (! $dbx->delete ( "nivel3", "ni3_cod=" . $cod_hito_nivel )) {
						
						$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL $titulo:" . $_SESSION ["TITULO_ACTUAL"] ) );
					
					} else {
						
						$objResponse->script ( "location.reload(true);" );
					
					}
				}
			
			}
		} else
			$objResponse->alert ( utf8_encode ( "Ocurrio un error interno al eliminar un $titulo" ) );
	
	}
	
	return $objResponse;

}

/************************EDITAR HITO********************************************/
$xajax->registerFunction ( "edit_hito" );

function edit_hito($pro_cod, $nivel_nix_cod, $nivel_hit_cod,  $unidad, $fecha, $num, $num_nivel, $nivel_cumple = "") {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySQL ( );
	/**
	if($num_nivel==3)
	{

		$cumple="";
		$nocumple="";
		$parcial="";
		switch ($nivel_cumple)
		{
			case "1":$cumple="X";$nocumple="";$parcial="";break;
			case "2":$cumple="";$nocumple="X";$parcial="";break;
			case "3":$cumple="";$nocumple="";$parcial="X";break;
			default:$cumple="";$nocumple="";$parcial="";break;
		}
	 */
	$nivel_lba= $nivel_met= $nivel_res= $nivel_obs="";
	$queryHito = "SELECT n1.*,u.`uni_nom`,h.`hit_fec`
				FROM nivel" . $num_nivel . "_hito n1,unidad u, hito h
				WHERE n1.`n" . $num_nivel . "h_ni" . $num_nivel . "_cod`=$nivel_nix_cod AND u.`uni_cod`=n1.`n" . $num_nivel . "h_uni_cod` AND h.`hit_cod`=n1.`n" . $num_nivel . "h_hit_cod`
				AND n1.`n" . $num_nivel . "h_hit_cod`=$nivel_hit_cod";
	if($dbx->get($queryHito))
	{
		$nivel_lba = $dbx->field ( "n" . $num_nivel . "h_lba" );
		$nivel_met = $dbx->field ( "n" . $num_nivel . "h_met" );
		$nivel_res = $dbx->field ( "n" . $num_nivel . "h_res" );
		$nivel_obs = $dbx->field ( "n" . $num_nivel . "h_obs" );
		$nivel_rec = $dbx->field ( "n" . $num_nivel . "h_rec" );
	}
	
	$flag = false;
	
	if (check_access_opc ( 77 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR HITOS!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} else {
		
		$flag = true;
	
	}
	
	//puede editar 
	

	if ($flag) {
		
		$grupo_nom = getGrupoUsuario ();
		
		$uso_cod = $dbx->getval ( "uso_cod", "SELECT pr.uso_cod FROM proyecto_responsables pr 
									WHERE  pr.uso_pro_cod=$pro_cod" );
		$estado_oferente = $dbx->getval ( "pre_est", "SELECT prh.pre_est FROM proyecto_responsables_hitos prh
										WHERE prh.pre_hit_cod=$nivel_hit_cod AND prh.pre_uso_cod=$uso_cod" );
		
		//if(esHitoEditable($pro_cod))
		//{								
		$es_editable_coordinador = "disabled";
		if (($grupo_nom == 'Coordinador' && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
			$es_editable_coordinador = "";
		
		}
		
		$es_editable_oferente = "disabled";
		if ((($grupo_nom == 'Oferente' /*|| $grupo_nom == 'Coordinador'*/) && $estado_oferente == "0") || $grupo_nom == 'Configuración') {
			$es_editable_oferente = "";
		
		}
		//}
		

		$titulo = "EDITAR EL HITO Nro $num";
		
		$my_return .= "<form name=\"frm_edit_hito\" id=\"frm_edit_hito\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'/>";
		
		$my_return .= "<input name='num_nivel' type='hidden' value='" . $num_nivel . "'/>";
		
		$my_return .= "<input name='n" . $num_nivel . "h_ni" . $num_nivel . "_cod' type='hidden' value='" . $nivel_nix_cod . "'/>";
		
		$my_return .= "<input name='n" . $num_nivel . "h_hit_cod' type='hidden' value='" . $nivel_hit_cod . "'/>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>$titulo</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan=	'2' align='right' >";
		
		//if($es_editable_oferente!='disabled')
		

		$my_return .= "<a href='#' onClick=\"my_submit('save_hitos_editado','frm_edit_hito');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left' width='200px'><strong>Numero HITO:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;<strong>$num</strong>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Linea base:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<input name='n" . $num_nivel . "h_lba' type='text' value='" . round ( $nivel_lba, 2 ) . "' disabled='disabled' />";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Meta:</strong></td>";
		
		$my_return .= "<td align='left'>";
				
		$es_editable_coordinador_aux = $es_editable_coordinador;
		if (! esHitoEditable ( $pro_cod )) {
			
			$es_editable_coordinador = "disabled";
		}
		
		$my_return .= "<input name='n" . $num_nivel . "h_met' type='text' value='" . round ( $nivel_met, 2 ) . "'  $es_editable_coordinador/>";
		
		$es_editable_coordinador = $es_editable_coordinador_aux;
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Resultado:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<input name='n" . $num_nivel . "h_res' type='text' value='" . round ( $nivel_res, 2 ) . "' $es_editable_oferente />";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Observacion:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<textarea name='n" . $num_nivel . "h_obs' cols='40' rows='4' $es_editable_oferente >" . utf8_decode ( $nivel_obs ) . "</textarea>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		if ($num_nivel == 3) {
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong>Recomendaciones:</strong></td>";
			
			$my_return .= "<td align='left'>";
			
			$my_return .= "<textarea name='n" . $num_nivel . "h_rec' cols='40' rows='4' $es_editable_coordinador>" . utf8_decode ( $nivel_rec ) . "</textarea>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='left'><strong></strong></td>";
			
			$my_return .= "<td align='left'>";
			
			if (isset ( $nivel_cumple ) && $nivel_cumple != "") {
				$cumplechecked = "";
				$nocumplechecked = "";
				$parcialchecked = "";
				
				switch ($nivel_cumple) {
					case "1" :
						$cumplechecked = "checked";
						break;
					case "2" :
						$nocumplechecked = "checked";
						break;
					case "3" :
						$parcialchecked = "checked";
						break;
					default :
						break;
				}
			}
			$my_return .= "<input name='n3h_cum' type='radio' value='1' $cumplechecked $es_editable_coordinador />Cumple &nbsp;&nbsp;
			<input name='n3h_cum' type='radio' value='2' $nocumplechecked $es_editable_coordinador />No Cumple &nbsp;&nbsp;
			<input name='n3h_cum' type='radio' value='3' $parcialchecked $es_editable_coordinador />Parcial &nbsp;&nbsp;";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
		}
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Unidad:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<input type='text' value='$unidad' disabled='disabled' />";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='left'><strong>Fecha:</strong></td>";
		
		$my_return .= "<td align='left'>";
		
		$my_return .= "<input type='text' value='" . formatoFechaBoliviano ( $fecha ) . "' disabled='disabled' />";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$objResponse->assign ( "mbox", "innerHTML", $my_return );
		
		if ($num_nivel == 3)
			$objResponse->call ( "sm('mbox',400,400)" );
		else
			$objResponse->call ( "sm('mbox',380,320)" );
	
	}
	
	return $objResponse;

}
//save_hitos_editado


$xajax->registerFunction ( "save_hitos_editado" );

function save_hitos_editado($data) {
	
	$objResponse = new xajaxResponse ( );
	$pro_cod = $data ["pro_cod"];
	$num_nivel = $data ["num_nivel"];
	
	$dby = new MySql ( );
	
	$msg_error = "";

	
	$dby->update ( "nivel" . $num_nivel . "_hito", "n" . $num_nivel . "h_hit_cod=" . $data ["n" . $num_nivel . "h_hit_cod"] . " AND n" . $num_nivel . "h_ni" . $num_nivel . "_cod=" . $data ["n" . $num_nivel . "h_ni" . $num_nivel . "_cod"] );
	
	foreach ( $data as $index => $value ) 
	{
		$dby->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
	
	}
	if (! $dby->update ()) {
		
		$msg_error .= "Error al intentar modificar el HITO ";
		logError("save_hitos_editado","ERROR:PROYHITO004","Error al intentar modificar el HITO ",$data);
	
	} else {
		logOperacion("save_hitos_editado","",$data);
	}
	
	if ($msg_error == "") {
		
		$objResponse->call ( "hm('mbox')" );
		
		$objResponse->clear ( "mbox", "innerHTML" );
		
		$objResponse->call ( "xajax_cargar_objetivo_gral(" . $data ['pro_cod'] . ",'nivel$num_nivel'," . $data ["n" . $num_nivel . "h_ni" . $num_nivel . "_cod"] .",'".$_SESSION ["TITULO_ACTUAL"] ."'". ")" );
	
	} else {
		
		$objResponse->alert ( "Se encuentran los siguientes errores: " . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;

}
function esHitoEditable($pro_cod) {
	$dbx = new MySQL ( );
	$ver_hito = $dbx->getval ( "pro_edi", "SELECT pro_edi FROM proyecto WHERE pro_cod=$pro_cod" );
	if (isset ( $ver_hito ) && $ver_hito == "1")
		return TRUE;
	else
		return FALSE;

}
function getGerentePropietario($pro_cod) {
	if (getGrupoUsuario () == "Configuración") {
		return TRUE;
	} else {
		$uso_ger_cod = $_SESSION ["usuario"] ["usu_cod"];
		if (isset ( $uso_ger_cod ) && $uso_ger_cod != "") {
			$dbx = new MySQL ( );
			if ($dbx->get ( "SELECT uso_cod FROM proyecto_responsables WHERE uso_ger_cod=$uso_ger_cod" ))
				return TRUE;
			else
				return FALSE;
		
		}
		return FALSE;
	}

}
?>