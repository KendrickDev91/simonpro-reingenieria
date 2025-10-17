<?php


/**********************CARGAR BENEFCIARIOS COMUNIDAD*****************************************/

$xajax->registerFunction ( "cargar_beneficiarios" );

function cargar_beneficiarios($pro_cod,$page = -1) 

{
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbu = new MySql ( );
	
	$dbo = new MySql ( );
	
	
	if ($page > 0) {
		$_SESSION ["proy_bene_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["proy_bene_page"] )) {
		$_SESSION ["proy_bene_page"] = 1;
	}
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	
	
	
	$my_return = "";
	
	if ($dbx->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>BENEFICIARIOS</th>";
		
		if (check_access_opc ( 95 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"xajax_agregar_beneficiario($pro_cod);\" align='right' class='my_button' type='button' value='Agregar Beneficiario(+)' /></td>";
		}
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>CI</th>";
		
		$my_return .= "<th>Nombre</th>";
		
		$my_return .= "<th>Fecha Nacimiento</th>";
		
		$my_return .= "<th>Tipo de Beneficiario</th>";
		
		$my_return .= "<th>Departamento</th>";
		
		$my_return .= "<th>Comunidad Beneficiada</th>";
		
		$my_return .= "<th>Demandante</th>";
		
		$my_return .= "<th>Observacion General</th>";
		
		$my_return .= "<th>Beneficios Recibidos</th>";
		
		$hitos_tit = "<table width='150' cellpadding='1' cellspacing='1'><tr>";
		$contador_hitos = 1;
		if ($dby->query ( "SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec" )) {
			while ( $dby->get () ) {
				$hitos_tit .= "<td style='border-top:none; border-bottom:none; border-right:none;'>H$contador_hitos</td>";
				$contador_hitos ++;
			}
		}
		$hitos_tit .= "</tr></table>";
		$my_return .= "<th>Cantidad Recibida$hitos_tit</th>";
		
		if (check_access_opc ( 96 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 97 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT pb.* FROM `proyecto_beneficiario` pb ,beneficiario b WHERE pb.`pbe_pro_cod`=$pro_cod AND pb.pbe_ben_cod=b.ben_cod ORDER BY b.ben_nom ASC ";
		
		$dbx->paginate = TRUE;
	
	$dbx->page_size = 10;
	
	
	$dbx->page = $_SESSION ["proy_bene_page"];
		if ($dbx->query ( $my_query )) 

		{
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			while ( $dbx->get () ) 

			{
				$pbe_cod = $dbx->field ( "pbe_cod" );
				
				$pbe_pro_cod = $dbx->field ( "pbe_pro_cod" );
				
				$pbe_ben_cod = $dbx->field ( "pbe_ben_cod" );
				
				$pbe_dem_cod = $dbx->field ( "pbe_dem_cod" );
				
				$pbe_pco_cod = $dbx->field ( "pbe_pco_cod" );
				
				$pbe_obs = $dbx->field ( "pbe_obs" );
				
				if ($dby->get ( "SELECT b.ben_cod,b.ben_doc,b.ben_nom,b.ben_app,b.ben_apm,b.ben_fen,d.`dep_nom`,bt.`bet_nom`,b.ben_lat,b.ben_lon
					FROM beneficiario b,departamento d,`beneficiario_tipo` bt
                    WHERE b.ben_cod=$pbe_ben_cod AND b.`ben_dep_cod`=d.`dep_cod` AND b.`ben_bet_cod`=bt.`bet_cod` ORDER BY b.ben_nom" )) {
					$ben_cod = $dby->field ( "ben_cod" );
					$ben_doc = $dby->field ( "ben_doc" );
					$ben_nom = $dby->field ( "ben_nom" );
					$ben_app = $dby->field ( "ben_app" );
					$ben_apm = $dby->field ( "ben_apm" );
					$ben_tip_bene = $dby->field ( "bet_nom" );
					$ben_fen = $dby->field ( "ben_fen" );
					$dep_nom = $dby->field ( "dep_nom" );
					$ben_lat = $dby->field ( "ben_lat" );
					$ben_lon = $dby->field ( "ben_lon" );
				
				} else {
					$ben_cod = $ben_doc = $ben_nom = $ben_app = $ben_apm = $ben_tip_bene = $ben_fen = $dep_nom = $ben_lat = $ben_lon = "";
				}
				
				if ($dbz->get ( "SELECT c.`con_nom` FROM contacto c WHERE c.`con_cod`=$pbe_dem_cod" )) {
					$dem_nom = $dbz->field ( "con_nom" );
				
				} else
					$dem_nom = "";
				
				if ($dbu->get ( "SELECT pc.`pco_cod`, d.`dep_nom`,p.`prv_nom`,m.`mun_nom`,c.`com_nom`
						FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
						WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
						AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` AND pc.`pco_cod`=$pbe_pco_cod
		                ORDER BY c.`com_nom`" )) {
					$comunidad_ben = $dbu->field ( 'com_nom' ) . "/" . $dbu->field ( 'mun_nom' ) . "/" . $dbu->field ( 'prv_nom' ) . "/" . $dbu->field ( 'dep_nom' );
				
				} else
					$comunidad_ben = "";
				
				$dbr = new MySQL ( );
				
				if ($dbu->query ( "SELECT bt.`bti_cod`,bt.`bti_nom`,u.`uni_abr` FROM proyecto_beneficio_tipo pbt, `beneficio_tipo` bt,unidad u
						WHERE pbt.`pbt_pro_cod`=$pro_cod AND bt.`bti_cod`=pbt.`pbt_bti_cod` AND u.`uni_cod`=bt.`bti_uni_cod` ORDER BY bt.`bti_nom`" )) {
					$tabla_beneficios = "<table width='150' cellpadding='1' cellspacing='1'>";
					while ( $dbu->get () ) {
						$bti_cod = $dbu->field ( 'bti_cod' );
						if ($dbz->query ( "SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec" )) {
							$contador_hitos = 1;
							
							$tabla_beneficios .= "<tr>";
							
							while ( $dbz->get () ) {
								
								$hit_cod = $dbz->field ( 'hit_cod' );
								if (! $dbr->get ( "SELECT pbb_cod,pbb_can FROM proyecto_beneficios_beneficiario WHERE pbb_pbe_cod=$pbe_cod 
										AND pbb_bti_cod=$bti_cod AND pbb_hit_cod=$hit_cod  ORDER BY pbb_cod DESC LIMIT 1" )) {
									$tabla_beneficios .= "<td style='border-top:none; border-bottom:none; border-right:none;'>X</td>";
								} else
									$tabla_beneficios .= "<td style='border-top:none; border-bottom:none; border-right:none;'>" . round ( $dbr->field ( 'pbb_can' ), 2 ) . "</td>";
								$contador_hitos ++;
							}
							$tabla_beneficios .= "</tr>";
						}
					}
					$tabla_beneficios .= "</table>";
				
				} else
					$tabla_beneficios_nombres = "Sin registros de beneficios para este proyecto.";
				
				if ($dbu->query ( "SELECT bt.`bti_cod`,bt.`bti_nom`,u.`uni_abr` FROM proyecto_beneficio_tipo pbt, `beneficio_tipo` bt,unidad u
						WHERE pbt.`pbt_pro_cod`=$pro_cod AND bt.`bti_cod`=pbt.`pbt_bti_cod` AND u.`uni_cod`=bt.`bti_uni_cod` ORDER BY bt.`bti_nom`" )) {
					$tabla_beneficios_nombres = "<table width='150' cellpadding='1' cellspacing='1'>";
					while ( $dbu->get () ) {
						$bti_cod = $dbu->field ( 'bti_cod' );
						$bti_nom_aux = $dbu->field ( 'bti_nom' );
						$tabla_beneficios_nombres .= "<tr><td style=' border-bottom:none; border-right:none;'>$bti_nom_aux</td></tr>";
					
					}
					$tabla_beneficios_nombres .= "</table>";
				
				} else
					$tabla_beneficios_nombres = "Sin registros de beneficios para este proyecto.";
					
				
				

				$my_return .= "<tr id='pco_cod'" . $pbe_cod . "  onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this);\" >"; /* onClick=\"mOverSelect(this);xajax_cargar_beneficios($pro_cod,$pbe_cod);\">";*/
				
				$my_return .= "<td align='center'>" . $n . "</td>";
				
				$my_return .= "<td align='left'>$ben_doc</td>";
				$my_return .= "<td align='left'>$ben_nom $ben_app $ben_apm</td>";
				$my_return .= "<td align='left'>$ben_fen</td>";
				$my_return .= "<td align='left'>$ben_tip_bene</td>";
				$my_return .= "<td align='left'>$dep_nom</td>";
				$my_return .= "<td align='left'>$comunidad_ben</td>";
				$my_return .= "<td align='left'>$dem_nom</td>";
				/*$my_return.="<td align='left'>$beneficio_proy</td>";
					$my_return.="<td align='left'>".round($beneficio_cant,2)."</td>";
					$my_return.="<td align='left'>$beneficio_obs</td>";*/
				$my_return .= "<td align='left'>$pbe_obs</td>";
				
				$my_return .= "<td align='left'>$tabla_beneficios_nombres</td>";
				$my_return .= "<td align='left'>$tabla_beneficios</td>";
				
				if (check_access_opc ( 96 ) == TRUE) 

				{
					
					$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar Beneficiario: $ben_nom $ben_app $ben_apm" ) . "\" onclick='xajax_agregar_beneficiario($pro_cod,$pbe_cod);'><img src='images/editar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_modificar</td>";
				
				}
				
				if (check_access_opc ( 97 ) == TRUE) 

				{
					
					$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar Beneficiario: $ben_nom $ben_app $ben_apm" ) . "\" onclick='xajax_conf_eliminar_beneficiario($pro_cod,$pbe_cod,$ben_cod,\"$ben_nom $ben_app $ben_apm\");'><img src='images/eliminar.gif' border='0' /></span>";
					
					$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
				
				}
				
				$my_return .= "</tr>";
				
				$n ++;
			
			}
			
			
			/**************************PAGINADOR************************************/
			
			$my_return .= "</table>";
			
			$_SESSION ["proy_bene_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			
			/*if (isset ( $_SESSION ["proyecto_str_search"] ))
				$my_paginate .= " encontrados";*/
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["proy_bene_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["proy_bene_page"] - 1) ) . "\" href='#' onclick=\"xajax_cargar_beneficiarios($pro_cod," . ($_SESSION ["proy_bene_page"] - 1) . ")\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["proy_bene_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["proy_bene_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["proy_bene_page"] + 1) ) . "\" href='#' onclick=\"xajax_cargar_beneficiarios($pro_cod," . ($_SESSION ["proy_bene_page"] + 1) . ")\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
			
			/*************************************************************************/
			
			
			
			
		} else {
			
			$my_return .= "<tr><td>No se encontraron los datos de los beneficiarios de este proyecto</td></tr></table>";
		
		}
		
		

		
			
		
		
		$my_return .= "</br>";
		
		
		
		
		
		
		$my_return .= "<div id='beneficios_beneficiario'></div>";
		$my_return .= "</br>";
	
	} else {
		
		$my_return .= "No se encontraron los datos de este proyecto";
	
	}
	
	$objResponse->clear ( "divBeneficiarios", "innerHTML" );
	
	$objResponse->assign ( "divBeneficiarios", "innerHTML", $my_return );
	
	$objResponse->assign ( "divBeneficiariosEsperados", "innerHTML", "" );
	
	return $objResponse;
}

/**********************************************************************************************************/
/***********************************BENEFICIO DEL BENEFICIARIO**************************************************/

$xajax->registerFunction ( "agregar_beneficio_beneficiario" );

function agregar_beneficio_beneficiario($pro_cod, $pbe_cod, $pbb_cod, $bti_cod) 

{
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_beneficio_persona\" id=\"frm_beneficio_persona\" onSubmit=\"return false;\">";
	
	if (isset ( $pro_cod ))
		$my_return .= "<input name='pro_cod' type='hidden' value='" . $pro_cod . "'>";
	
	if (isset ( $pbe_cod ))
		$my_return .= "<input name='pbb_pbe_cod' type='hidden' value='" . $pbe_cod . "'>";
	
	if (isset ( $pbb_cod ))
		$my_return .= "<input name='pbb_cod' type='hidden' value='" . $pbb_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>BENEFICIOS OBTENIDOS</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_beneficio_persona','frm_beneficio_persona');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Beneficio recibido del proyecto:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_query = "SELECT pbb.`pbb_can`,pbb.`pbb_obs` 
						FROM proyecto_beneficios_beneficiario pbb
						WHERE pbb.pbb_cod=$pbb_cod";
	
	if ($dbx->get ( $my_query )) {
		$beneficio_cant = $dbx->field ( "pbb_can" );
		$beneficio_obs = $dbx->field ( "pbb_obs" );
	}
	
	$my_query = "SELECT bt.`bti_cod`,bt.`bti_nom` FROM proyecto_beneficio_tipo pbt,`beneficio_tipo` bt
					WHERE pbt.`pbt_pro_cod`=$pro_cod AND bt.`bti_cod`=pbt.`pbt_bti_cod`";
	
	if ($dbx->query ( $my_query )) {
		$my_return .= "\n<select title='box' name='pbb_bti_cod' >\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $bti_cod ) && intval ( $bti_cod ) == $dbx->field ( 'bti_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'bti_cod' ) . "'>" . $dbx->field ( 'bti_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "Sin registros de beneficios para este proyecto.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Cantidad de beneficio recibido:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<input type='text' name='pbb_can' onKeyPress='return vDecimal(event);' style='width:250px;' value='" . round ( $beneficio_cant, 2 ) . "'/></td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'> <strong>Observacion del beneficio recibido:</strong> </td>";
	
	$my_return .= "<td>";
	
	$my_return .= "<textarea rows=\"3\"  cols=\"30\" style='width:250px;' name=\"pbb_obs\">$beneficio_obs</textarea>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',480,260)" );
	
	return $objResponse;
}

/**********************************************************************************************************/
/***********************************CICLO DE INGRESOS Y EGRESOS UN BENEFICIARIO**************************************************/

$xajax->registerFunction ( "validar_ciclo_beneficiario" );

function validar_ciclo_beneficiario($pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo = FALSE) 

{
	$objResponse = new xajaxResponse ( );
	
	validar_ciclo_beneficiario_njs ( $objResponse, $pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo );
	
	return $objResponse;
}
function habilitarInputFechas($objResponse, $se_activa) {
	if ($se_activa) {
		
		$objResponse->assign ( 'feg_day_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'feg_year_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'feg_month_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'beh_obs_egr', 'disabled', 'disabled' );
		
		$objResponse->assign ( 'fin_day_his', 'disabled', '' );
		$objResponse->assign ( 'fin_year_his', 'disabled', '' );
		$objResponse->assign ( 'fin_month_his', 'disabled', '' );
		$objResponse->assign ( 'beh_obs_ing', 'disabled', '' );
	
	} else {
		
		$objResponse->assign ( 'feg_day_his', 'disabled', '' );
		$objResponse->assign ( 'feg_year_his', 'disabled', '' );
		$objResponse->assign ( 'feg_month_his', 'disabled', '' );
		$objResponse->assign ( 'beh_obs_egr', 'disabled', '' );
		
		$objResponse->assign ( 'fin_day_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'fin_year_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'fin_month_his', 'disabled', 'disabled' );
		$objResponse->assign ( 'beh_obs_ing', 'disabled', 'disabled' );
	}
}
function validar_ciclo_beneficiario_njs($objResponse, $pro_cod, $pbe_cod, $fecha1, $beh_obs_ing, $fecha2, $beh_obs_egr, $es_nuevo = FALSE)
{
	$msg_error = "";
	$dbx = new MySql ( );
	if (! $dbx->get ( "SELECT * FROM beneficiario_historial WHERE beh_pbe_cod=$pbe_cod ORDER BY beh_cod DESC LIMIT 1" )) {
		if (validarFecha ( $fecha1 )) {
			if (esFechaMayorQProyecto ( $fecha1, $pro_cod )) {
				if (insertaHistorialBeneficiario ( $objResponse, $pbe_cod, $fecha1, $beh_obs_ing )) {
					habilitarInputFechas ( $objResponse, FALSE );
					$ocultar = TRUE;
				
				}
			
			} else
				$msg_error .= "- La fecha de INGRESO tiene que ser mayor que la fecha de inicio del proyecto.\n";
		} else
			$msg_error .= "- Fecha de INGRESO invalida.\n";
	} else {
		$beh_cod_base = $dbx->field ( 'beh_cod' );
		$beh_pbe_cod_base = $dbx->field ( 'beh_pbe_cod' );
		$beh_fin_base = $dbx->field ( 'beh_fin' );
		$beh_feg_base = $dbx->field ( 'beh_feg' );
		$beh_obs_ing_base = $dbx->field ( 'beh_obs_ing' );
		$beh_obs_egr_base = $dbx->field ( 'beh_obs_egr' );
		
		$ocultar = FALSE;
		
		if (isset ( $beh_feg_base ) && $beh_feg_base != "") {
			
			if (validarFecha ( $fecha1 )) {
				if (esFecha2MayorFecha1 ( $fecha1, $beh_feg_base )) {
					if (esFechaMayorQProyecto ( $fecha1, $pro_cod )) {
						if (insertaHistorialBeneficiario ( $objResponse, $pbe_cod, $fecha1, $beh_obs_ing )) {
							habilitarInputFechas ( $objResponse, FALSE );
							$ocultar = TRUE;
						}
					} else
						$msg_error .= "- La fecha de INGRESO tiene que ser mayor que la fecha de inicio del proyecto.\n";
				} else
					$msg_error .= "- La fecha de INGRESO no puede ser menor que la fecha en la que el beneficiario salio por ultima vez del proyecto.";
			} else
				$msg_error .= "- Fecha de INGRESO invalida.\n";
		
		} else {
			if (validarFecha ( $fecha2 )) {
				if (esFecha2MayorFecha1 ( $fecha2, $fecha1 )) {
					
					if (esFechaMayorQProyecto ( $fecha2, $pro_cod )) {
						if (actualizarHistorialBeneficiario ( $objResponse, $beh_cod_base, $fecha2, $beh_obs_egr )) {
							habilitarInputFechas ( $objResponse, TRUE );
							$ocultar = TRUE;
						}
					} else
						$msg_error .= "- La fecha de SALIDA tiene que ser mayor a la fecha de inicio del proyecto.\n";
				} else
					$msg_error .= "- La fecha de SALIDA es menor que la fecha de INGRESO.\n";
			} else
				$msg_error .= "- Fecha de SALIDA invalida.\n";
		}
	}
	if ($msg_error != "")
		$objResponse->alert ( $msg_error );
	$dbx->close ();
	return $ocultar;

}
/*
	 * @fehca fecha a desintegrar
	 * @devolver 1=dia;2=mes,3=año
	*/
function getDatoFecha($fecha, $devolver) {
	$valoresPrimera = explode ( "-", $fecha );
	
	$fei_year = $valoresPrimera [0];
	
	$fei_month = $valoresPrimera [1];
	
	$fei_day = $valoresPrimera [2];
	
	switch ($devolver) {
		case 1 :
			return $fei_day;
			break;
		case 2 :
			return $fei_month;
			break;
		case 3 :
			return $fei_year;
			break;
		default :
			return "";
			break;
	}
}
function esFecha2MayorFecha1($fecha_menor, $fecha_mayor) {
	$diferencia = gregoriantojd ( getDatoFecha ( $fecha_mayor, 2 ), getDatoFecha ( $fecha_mayor, 1 ), getDatoFecha ( $fecha_mayor, 3 ) ) - gregoriantojd ( getDatoFecha ( $fecha_menor, 2 ), getDatoFecha ( $fecha_menor, 1 ), getDatoFecha ( $fecha_menor, 3 ) );
	if ($diferencia <= 0)
		return TRUE;
	else
		return FALSE;
}
function esFechaMayorQProyecto($fecha, $pro_cod) {
	$dbx = new MySQL ( );
	
	if ($dbx->get ( "SELECT pro_fei,pro_fef FROM proyecto WHERE pro_cod=$pro_cod" )) {
		$fec_ini = $dbx->field ( 'pro_fei' );
		
		$fec_ini_dif = (gregoriantojd ( getDatoFecha ( $fecha, 2 ), getDatoFecha ( $fecha, 1 ), getDatoFecha ( $fecha, 3 ) ) - gregoriantojd ( getDatoFecha ( $fec_ini, 2 ), getDatoFecha ( $fec_ini, 1 ), getDatoFecha ( $fec_ini, 3 ) ));
		
		if ($fec_ini_dif <= 0)
			return FALSE;
	
	}
	
	return TRUE;
}

function insertaHistorialBeneficiario($objResponse, $pbe_cod, $fecha, $observacion) {
	$dbx = new MySQL ( );
	$dbx->insert ( "beneficiario_historial" );
	
	$dbx->add ( 'beh_pbe_cod', htmlentities ( utf8_decode ( $pbe_cod ) ) );
	$dbx->add ( 'beh_fin', htmlentities ( utf8_decode ( $fecha ) ) );
	if (isset ( $observacion ) && $observacion != "")
		$dbx->add ( 'beh_obs_ing', htmlentities ( utf8_decode ( $observacion ) ) );
	if (! $dbx->insert ()) {
		$objResponse->alert ( "- No se pudo guardar el nuevo INGRESO.\n" );
	} else {
		$objResponse->assign ( "mensaje_ciclo", "innerHTML", "<font color='#009933' >Se guardo con exito</font>" );
		return TRUE;
	}
	
	return FALSE;
}
function actualizarHistorialBeneficiario($objResponse, $beh_cod, $fecha, $observacion) {
	$dbx = new MySQL ( );
	$dbx->update ( "beneficiario_historial", "beh_cod=$beh_cod" );
	
	$dbx->edit ( 'beh_feg', htmlentities ( utf8_decode ( $fecha ) ) );
	if (isset ( $observacion ) && $observacion != "")
		$dbx->edit ( 'beh_obs_egr', htmlentities ( utf8_decode ( $observacion ) ) );
	if (! $dbx->update ()) {
		$objResponse->alert ( "- No se pudo guardar la SALIDA de este ciclo.\n" );
	} else {
		$objResponse->assign ( "mensaje_ciclo", "innerHTML", "<font color='#009933' >Se actualizo y cerro el ciclo con exito</font>" );
		return TRUE;
	}
	return FALSE;
}
function validarFecha($fecha) {
	$valoresPrimera = explode ( "-", $fecha );
	
	$fei_year = $valoresPrimera [0];
	
	$fei_month = $valoresPrimera [1];
	
	$fei_day = $valoresPrimera [2];
	
	return checkdate ( $fei_month, $fei_day, $fei_year );
}

/**********************************************************************************************************/
/***********************************BENEFICIO DEL PROYECTO**************************************************/

$xajax->registerFunction ( "agregar_tipobeneficio_proyecto" );

function agregar_tipobeneficio_proyecto($pro_cod, $pbt_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->get ( "SELECT pbt_bti_cod FROM proyecto_beneficio_tipo WHERE pbt_cod=$pbt_cod" ) && $pbt_cod != 0)
		
		$bti_cod = $dbx->field ( 'pbt_bti_cod' );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_beneficiotipo_proyecto\" id=\"frm_beneficiotipo_proyecto\" onSubmit=\"return false;\">";
	
	$my_return .= "<input name='pbt_pro_cod' type='hidden' value='" . $pro_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>TIPOS DE BENEFICIOS</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_beneficiotipo_proyecto','frm_beneficiotipo_proyecto');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Beneficios:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$existe_ = FALSE;
	
	if ($dbx->query ( "SELECT bt.`bti_cod`,bt.`bti_nom`,bt.`bti_des`,bt.`bti_obs`,u.`uni_nom`
								FROM beneficio_tipo bt, unidad u WHERE bt.`bti_uni_cod`=u.`uni_cod`" )) {
		$my_return .= "\n<select title='box' name='pbt_bti_cod' onChange=\"javascript:xajax_load_beneficios_proy(this.value);\">\n";
		
		$my_return .= "<option selected='selected' value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $bti_cod ) && $bti_cod == $dbx->field ( 'bti_cod' )) {
				$selected = "selected='selected'";
				$existe_ = TRUE;
			
			}
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'bti_cod' ) . "'>" . $dbx->field ( 'bti_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else
		$my_return .= "No existen registros de beneficios.";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<div id=\"divbeneficios_proy\"></div>";
	
	$my_return .= "</form>";
	if ($existe_ && isset ( $bti_cod ))
		
		$objResponse->call ( "xajax_load_beneficios_proy($bti_cod)" );
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',450,300)" );
	
	return $objResponse;

}

/********************************TIPOS DE BENEFICIOS******************************************************/
$xajax->registerFunction ( "load_beneficios_proy" );

function load_beneficios_proy($bti_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	if (isset ( $bti_cod )) {
		if ($bti_cod != "-1") {
			$my_query = "SELECT bt.`bti_nom`,bt.`bti_des`,bt.`bti_obs`,u.`uni_nom`
							FROM beneficio_tipo bt, unidad u WHERE bt.`bti_cod`=$bti_cod
							AND bt.`bti_uni_cod`=u.`uni_cod`";
			
			if ($dbx->get ( $my_query )) {
				
				$bti_nom = $dbx->field ( "bti_nom" );
				$bti_des = $dbx->field ( "bti_des" );
				$bti_obs = $dbx->field ( "bti_obs" );
				$uni_nom = $dbx->field ( "uni_nom" );
				
				$my_return .= "<table width='100%' border='1' class='table_box'>\n";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'><strong>Nombre del Beneficio:</strong></td>";
				
				$my_return .= "<td align='left'>";
				
				$my_return .= "$bti_nom";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'><strong>Descripcion del Beneficio:</strong></td>";
				
				$my_return .= "<td align='left'>";
				
				$my_return .= "$bti_des";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'><strong>Observacion del Beneficio:</strong></td>";
				
				$my_return .= "<td align='left'>";
				
				$my_return .= "$bti_obs";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "<tr>";
				
				$my_return .= "<td align='left'><strong>Unidad del Beneficio:</strong></td>";
				
				$my_return .= "<td align='left'>";
				
				$my_return .= "$uni_nom";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$my_return .= "</table>\n";
			
			} else
				$my_return .= "No se pudo recuperar los datos del benficio seleccacionado.";
		}
	
	} else
		$my_return .= "El codigo del beneficio seleccionado es invalido.";
	
	$my_return = char_normalize ( $my_return );
	
	$objResponse->assign ( "divbeneficios_proy", "innerHTML", $my_return );
	
	return $objResponse;

}
/********************************BENEFICIARO ESPERADO******************************************************/

$xajax->registerFunction ( "actualizarNumBeneficiario" );

function actualizarNumBeneficiario($pro_cod, $obj_cod, $obj_dep_cod, $obj_prv_cod, $obj_mun_cod, $obj_com_cod) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	$estado = $dbx->getval ( "estado", "SELECT obj_est AS estado FROM beneficiarios_esperados WHERE obj_cod=$obj_cod" );
	
	//$objResponse->alert("$pro_cod,$obj_cod\n$obj_dep_cod\n$obj_prv_cod\n$obj_mun_cod\n$obj_com_cod");
	$my_query_hombres = getCantidadBeneficiarios ( $pro_cod, 1, $obj_dep_cod, $obj_prv_cod, $obj_mun_cod, $obj_com_cod );
	$my_query_mujeres = getCantidadBeneficiarios ( $pro_cod, 0, $obj_dep_cod, $obj_prv_cod, $obj_mun_cod, $obj_com_cod );
	
	/*	
		$objResponse->alert($my_query_hombres);
		$objResponse->alert($my_query_mujeres);*/
	
	$hombres_reales = $dbx->getval ( "numero", $my_query_hombres );
	$mujeres_reales = $dbx->getval ( "numero", $my_query_mujeres );
	
	//$objResponse->alert("$hombres_reales,     $mujeres_reales    TOTAL:".($hombres_reales+$mujeres_reales));
	

	$dbx->update ( "beneficiarios_esperados", "obj_cod=$obj_cod" );
	
	if ($estado == "1") {
		$dbx->edit ( "obj_est", "0" );
	
	} else {
		$dbx->edit ( "obj_ej0", $mujeres_reales );
		$dbx->edit ( "obj_ej1", $hombres_reales );
		$dbx->edit ( "obj_est", "1" );
	
	}
	
	if (! $dbx->update ()) {
		$objResponse->alert ( "No se pudo actualizar el numero de beneficiarios y su estado" );
	} 

	else {
	
	}
	
	$objResponse->call ( "setTimeout('xajax_cargar_beneficiarios_esperados($pro_cod)', 1)" );
	
	return $objResponse;
}


/**********************************************************************************************************/

$xajax->registerFunction ( "agregar_comunidad" );

function agregar_comunidad($pro_cod, $pco_cod) 

{
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$my_return = "";
	
	$my_return .= "<form name=\"frm_proyecto_comunidad\" id=\"frm_proyecto_comunidad\" onSubmit=\"return false;\">";
	
	if (isset ( $pco_cod )) {
		$my_return .= "<input name='pco_cod' type='hidden' value='" . $pco_cod . "'>";
		
		if ($dbx->get ( "SELECT pc.`pco_cod`, d.`dep_cod`,p.`prv_cod`,m.`mun_cod`,c.`com_cod`
						FROM proyecto_comunidad pc,departamento d,provincia p, municipio m, comunidad c
						WHERE pco_pro_cod=$pro_cod  AND pc.`pco_dep_cod`=d.`dep_cod` AND pc.`pco_prv_cod`=p.`prv_cod`
						AND pc.`pco_mun_cod`=m.`mun_cod` AND pc.`pco_com_cod`=c.`com_cod` AND pc.`pco_cod`=$pco_cod ORDER BY c.`com_nom`" )) {
			$com_cod = $dbx->field ( 'com_cod' );
			$mun_cod = $dbx->field ( 'mun_cod' );
			$prv_cod = $dbx->field ( 'prv_cod' );
			$dep_cod = $dbx->field ( 'dep_cod' );
		}
	}
	
	$my_return .= "<input name='pco_pro_cod' type='hidden' value='" . $pro_cod . "'>";
	
	$my_return .= "<table width='100%' border='1' class='table_box'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan='2'>AGREGAR ZONA GEOGRAFICA</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th colspan=	'2' align='right'>";
	
	$my_return .= "<a href='#' onClick=\"my_submit('save_proyecto_comunidad','frm_proyecto_comunidad');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></a>";
	
	$my_return .= "&nbsp;&nbsp;";
	
	$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
	
	$my_return .= "</th>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Departamento:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
		$my_return .= "\n<select title='box' name='pco_dep_cod' onChange=\"javascript:xajax_load_provincia_proy(this.value,'pco_prv_cod','pco_mun_cod','pco_com_cod');\">\n";
		
		$my_return .= "<option value='-1'>Seleccione uno</option>";
		
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $dep_cod ) && $dep_cod == $dbx->field ( 'dep_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	}
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Provincia:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divprovincia_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Municipio:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divmunicipio_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	$my_return .= "<tr>";
	
	$my_return .= "<td align='left'><strong>Comunidad:</strong></td>";
	
	$my_return .= "<td align='left'>";
	
	$my_return .= "<div id=\"divcomunidad_proy\"></div>";
	
	$my_return .= "</td>";
	
	$my_return .= "</tr>";
	
	if (isset ( $pco_cod )) {
		if (isset ( $prv_cod ))
			$objResponse->call ( "xajax_load_provincia_proy_con_edit('$dep_cod','$prv_cod','$mun_cod','$com_cod','pco_prv_cod','pco_mun_cod','pco_com_cod')" );
		if (isset ( $mun_cod ))
			$objResponse->call ( "xajax_load_municipio_proy_con_edit('$dep_cod','$prv_cod','$mun_cod','$com_cod','pco_mun_cod','pco_com_cod')" );
		if (isset ( $com_cod ))
			$objResponse->call ( "xajax_load_comunidad_proy_con_edit('$dep_cod','$prv_cod','$mun_cod','$com_cod','pco_com_cod')" );
	
	}
	
	$my_return .= "</table></form>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',450,220)" );
	;
	
	return $objResponse;

}

function actualizarBeneficioPersona($data, $pbe_cod, $objResponse) {
	/**Se guarda los beneficios obtenidos**/
	
	$pro_cod = $data ['pbe_pro_cod'];
	$dbu = new MySQL ( );
	$bti_cods = array ();
	$hit_cods = array ();
	if ($dbu->query ( "SELECT bt.`bti_cod`,bt.`bti_nom`,u.`uni_abr` FROM proyecto_beneficio_tipo pbt, `beneficio_tipo` bt,unidad u
					WHERE pbt.`pbt_pro_cod`=$pro_cod AND bt.`bti_cod`=pbt.`pbt_bti_cod` AND u.`uni_cod`=bt.`bti_uni_cod` ORDER BY bt.`bti_nom`" )) {
		while ( $dbu->get () )
			$bti_cods [] = $dbu->field ( 'bti_cod' );
	}
	if ($dbu->query ( "SELECT hit_cod,hit_fec FROM hito WHERE hit_pro_cod=$pro_cod ORDER BY hit_fec" )) {
		while ( $dbu->get () )
			$hit_cods [] = $dbu->field ( 'hit_cod' );
	}
	//$objResponse->alert("ancho:".count($hit_cods) ."  alto:".count($bti_cods));
	for($i = 0; $i < count ( $bti_cods ); $i ++) {
		for($j = 0; $j < count ( $hit_cods ); $j ++) {
			unset ( $data_beneficios );
			unset ( $pbb_cod_tempo );
			unset ( $pbb_can_tempo );
			$data_beneficios = array ();
			
			$data_beneficios ['pbb_pbe_cod'] = $pbe_cod;
			$data_beneficios ['pbb_bti_cod'] = $bti_cods [$i];
			$data_beneficios ['pbb_hit_cod'] = $hit_cods [$j];
			
			$pbb_cod_tempo = $data ["pbb_cod_aux(" . ($i + 1) . ")(" . ($j + 1) . ")"];
			$data_beneficios ['pbb_cod'] = $pbb_cod_tempo;
			
			$pbb_can_tempo = $data ["pbb_can_aux(" . ($i + 1) . ")(" . ($j + 1) . ")"];
			$data_beneficios ['pbb_can'] = $pbb_can_tempo;
			
			if (! isset ( $pbb_cod_tempo ) || $pbb_cod_tempo == "-1") {
				unset ( $data_beneficios ['pbb_cod'] );
			}
			
			if (isset ( $pbb_can_tempo ) && $pbb_can_tempo != "X" && $pbb_can_tempo != "x" && $pbb_can_tempo != "") {
				
				save_beneficio_persona ( $data_beneficios );
			} else {
				
				if (isset ( $pbb_cod_tempo )) {
					$dbz = new MySQL ( );
					$dbz->delete ( "proyecto_beneficios_beneficiario", "pbb_cod=$pbb_cod_tempo" );
				
				}
			}
		
		}
	
	}
	
	$dbu->close ();
}


$xajax->registerFunction ( "save_beneficio_persona" );

function save_beneficio_persona($data) 

{
	
	$dbz = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if ($data ['pbb_bti_cod'] == '-1')
		$msg_error .= "No se selecciono el beneficio que otorga el proyecto.\n";
	if (! isset ( $data ['pbb_can'] ) || $data ['pbb_can'] == "")
		$msg_error .= "No ingreso la cantidad de beneficio recibido del proyecto.\n";
	
	if (! isset ( $data ['pbb_obs'] ) || $data ['pbb_obs'] == "")
		unset ( $data ['pbb_obs'] );
	
	if (isset ( $data ['pbb_cod'] )) {
		$pbb_cod = $data ['pbb_cod'];
		$pbe_cod = $data ['pbb_pbe_cod'];
		$bti_cod = $data ['pbb_bti_cod'];
		$hit_cod = $data ['pbb_hit_cod'];
		
		$type = "edit";
	
	} else {
		$type = "new";
		
		$consulta = "SELECT pbb.pbb_cod FROM proyecto_beneficios_beneficiario pbb WHERE pbb.pbb_pbe_cod=" . $data ['pbb_pbe_cod'] . " AND pbb.pbb_bti_cod=" . $data ['pbb_bti_cod'] . " AND pbb.pbb_hit_cod=" . $data ['pbb_hit_cod'];
		
		if ($dbz->get ( $consulta ))
			$msg_error .= "El beneficio que selecciono ya existe y no puede ser repetido.";
	}
	
	$objResponse->alert ( "Type:$type pbb_cod:$pbb_cod     pbe_cod:$pbe_cod    bti_cod:$bti_cod   hit_cod:$hit_cod" );
	
	if ($msg_error == "") {
		
		switch ($type) 

		{
			
			case "new":					
							
				if ($data ['pbb_obs'] == "")
					unset ( $data ['pbb_obs'] );
				
				$dbz->insert ( "proyecto_beneficios_beneficiario" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbz->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbz->insert ()) 

				{
					$msg_error .= "No se pudo guardar el nuevo beneficio.\n" . $dbz->sql . "\n" . $dbz->str_error;
					
				} else {
				
				}
				
				break;
			
			case "edit" :
				
				if ($data ['pbb_obs'] == "")
					unset ( $data ['pbb_obs'] );
				
				$dbz->update ( "proyecto_beneficios_beneficiario", "pbb_cod=$pbb_cod" );
				
				foreach ( $data as $index => $value ) 

				{
					
					$dbz->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
				
				}
				
				if (! $dbz->update ()) 

				{
					$msg_error .= "No se pudo actualziar el beneficio.\n" . $dbz->sql . "\n" . $dbz->str_error;
				} else {
				
				}
				
				break;
		
		}
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_cargar_beneficiarios(" . $data ['pro_cod'] . ")',1)" ); //",".$data['pbb_pbe_cod'].")', 1)");
	

	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}
/*************************************SAVE TIPO DE BENFICIO PARA EL PROYECTO*********************************************************/

$xajax->registerFunction ( "save_beneficiotipo_proyecto" );

function save_beneficiotipo_proyecto($data) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if (isset ( $data ['pbt_bti_cod'] )) {
		
		if ($data ['pbt_bti_cod'] == "-1") {
			unset ( $data ['pbt_bpi_cod'] );
			$msg_error .= "No se selecciono ningun beneficio.\n";
		} else {
			if ($dbx->get ( "SELECT pbt.pbt_cod FROM proyecto_beneficio_tipo pbt WHERE pbt.pbt_pro_cod=" . $data ['pbt_pro_cod'] . " AND pbt.pbt_bti_cod=" . $data ['pbt_bti_cod'] )) {
				$msg_error .= "El beneficio seleccionado ya existe, seleccione otro por favor.";
			
			}
		
		}
	}
	
	if ($msg_error != "") {
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	if (isset ( $data ['pbt_cod'] ))
		$type = "edit";
	else
		$type = "new";
	
	switch ($type) 

	{
		
		case "new" :
			
			$dbx->insert ( "proyecto_beneficio_tipo" );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				$msg_error .= "No se pudo guardar el beneficio seleccionado.";
			}
			
			break;
		
		case "edit" :
			
			$pbt_cod = $data ["pbt_cod"];
			
			unset ( $data ["pbt_cod"] );
			
			$dbx->update ( "proyecto_beneficio_tipo", "pbt_cod=" . $pbt_cod );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				$msg_error .= "No se pudo actualizar los beneficiarios esperados.\n";
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_cargar_tipobeneficio_proyecto(" . $data ['pbt_pro_cod'] . ")', 1)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}

$xajax->registerFunction ( "save_proyecto_comunidad" );

function save_proyecto_comunidad($data) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	if (isset ( $data ['pco_dep_cod'] ) && isset ( $data ['pco_prv_cod'] ) && isset ( $data ['pco_mun_cod'] ) && isset ( $data ['pco_com_cod'] )) {
		
		if ($data ['pco_dep_cod'] == "-1" || $data ['pco_prv_cod'] == "-1" || $data ['pco_mun_cod'] == "-1" || $data ['pco_com_cod'] == "-1") {
			$msg_error .= "Todos los campos son obligatorios\n";
		} else {
			$consulta = "SELECT pc.pco_cod FROM proyecto_comunidad pc WHERE pc.pco_pro_cod=" . $data ['pco_pro_cod'] . " AND 
					pc.pco_dep_cod=" . $data ['pco_dep_cod'] . " AND pc.pco_prv_cod='" . $data ['pco_prv_cod'] . "'  
					AND pc.pco_mun_cod='" . $data ['pco_mun_cod'] . "' AND pc.pco_com_cod='" . $data ['pco_com_cod'] . "'";
			
			if ($dbx->get ( $consulta ))
				$msg_error .= "Los datos que seleccionono ya fueron registrados\n anteriormente, por favor realice otra seleccioN.\n";
		
		}
	} else
		$msg_error .= "Todos los campos son obligatorios\n";
	
	if ($msg_error != "") {
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
		return $objResponse;
	}
	
	if (isset ( $data ['pco_cod'] ))
		$type = "type";
	else
		$type = "new";
	
	switch ($type) 

	{
		
		case "new" :
			
			$dbx->insert ( "proyecto_comunidad" );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				
				$msg_error = "No se pudo guardar la Posicion Geografica de BENEFICIO para este proyecto.";
				
				$objResponse->alert ( $dbx->sql );
			
			}
			
			break;
		
		case "edit" :
			
			$dbx->update ( "proyecto_comunidad", "pco_cod=" . $data ["pco_cod"] );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				
				$msg_error = "No se pudo actualizar la Posicion Geografica de BENEFICIO para este proyecto.";
			
			}
			
			break;
	
	}
	
	if ($msg_error == "") 

	{
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_cargar_proyecto_comunidad('','','',2," . $data ['pco_pro_cod'] . ")', 1)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( "\nError encontrado:\n" . utf8_encode ( $msg_error ) );
	
	}
	
	return $objResponse;
}

$xajax->registerFunction ( "cargar_tipobeneficio_proyecto" );

function cargar_tipobeneficio_proyecto($pro_cod) {
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$msg_error = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	/*verificamos que el proyecto exista*/
	
	if ($dbz->get ( "SELECT pro_nom FROM proyecto WHERE pro_cod=" . $pro_cod )) {
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>BENEFICIOS DEL PROYECTO</th>";
		
		if (check_access_opc ( 92 ) == TRUE) {
			$my_return .= "<td align='right'><input onClick=\"xajax_agregar_tipobeneficio_proyecto($pro_cod);\" align='right' class='my_button' type='button' value='Agregar Beneficio(+)' /></td>";
		
		}
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Nombre</th>";
		
		$my_return .= "<th>Descricpcion</th>";
		
		$my_return .= "<th>Observacion</th>";
		
		$my_return .= "<th>Unidad</th>";
		
		if (check_access_opc ( 93 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 94 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_return .= "</tr>";
		
		$my_query = "SELECT pbt.`pbt_cod`,pbt.`pbt_bti_cod` FROM proyecto_beneficio_tipo pbt WHERE pbt.`pbt_pro_cod`=$pro_cod";
		
		if ($dbx->query ( $my_query )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				$pbt_bti_cod = $dbx->field ( "pbt_bti_cod" );
				
				if ($dby->get ( "SELECT bt.`bti_nom`,bt.`bti_des`,bt.`bti_obs`,u.`uni_nom`
								FROM beneficio_tipo bt, unidad u WHERE bt.`bti_cod`=$pbt_bti_cod
								AND bt.`bti_uni_cod`=u.`uni_cod`" )) {
					$my_return .= "<tr id='pbt_bti_cod'" . $pbt_bti_cod . ">";
					
					$my_return .= "<td align='center'>" . $n . "</td>";
					
					$my_return .= "<td align='center'>" . $dby->field ( 'bti_nom' ) . "</td>";
					
					$my_return .= "<td align='center'>" . $dby->field ( 'bti_des' ) . "</td>";
					
					$my_return .= "<td align='center'>" . $dby->field ( 'bti_obs' ) . "</td>";
					
					$my_return .= "<td align='center'>" . $dby->field ( 'uni_nom' ) . "</td>";
					
					if (check_access_opc ( 93 ) == TRUE) 

					{
						$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar beneficio de este proyecto: " . $n ) . "\" onclick='xajax_agregar_tipobeneficio_proyecto($pro_cod," . $dbx->field ( 'pbt_cod' ) . ");'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 94 ) == TRUE) 

					{
						
						$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar beneficiario esperado: " . $n ) . "\" onclick='xajax_conf_eliminar_beneficiotipo_proyecto($pro_cod," . $dbx->field ( 'pbt_cod' ) . ",$n);'><img src='images/eliminar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
					
					}
					
					$my_return .= "</tr>";
					
					$n ++;
				}
			
			}
		} else {
			
			$my_return .= "<tr><td>No existen BENEFICIOS para este Proyecto</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
	
	} else {
		
		$my_return .= "No se encontraron los datos del proyecto necesarios para relacionar con comunidades";
	
	}
	
	$objResponse->assign ( "divBeneficioProyecto", "innerHTML", $my_return );
	
	return $objResponse;

}

/*********************Eliminar beneficiario****************************/

$xajax->registerFunction ( "conf_eliminar_beneficiario" );

function conf_eliminar_beneficiario($pro_cod, $pbe_cod, $ben_cod, $ben_nom) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea Eliminar al contacto $ben_nom?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_beneficiario($pro_cod,$pbe_cod,$ben_cod)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_beneficiario" );

function del_eliminar_beneficiario($pro_cod, $pbe_cod, $ben_cod) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	$val_del_0 = $dbx->delete ( "beneficiario_historial", "beh_pbe_cod=$pbe_cod" );
	$val_del_1 = $dbx->delete ( "proyecto_beneficios_beneficiario", "pbb_pbe_cod=$pbe_cod" );
	$val_del_2 = $dbx->delete ( "proyecto_beneficiario", "pbe_cod=$pbe_cod" );
	$val_del_3 = $dbx->delete ( "beneficiario", "ben_cod=$ben_cod" );
	
	if (! ($val_del_0 && $val_del_2 && $val_del_3)) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR AL BENEFICIARIO: \n$val_del_0 $val_del_2 $val_del_3" ) );
	
	} else {
		/*OK Y EN ORDEN*/
		
		$objResponse->call ( "setTimeout('xajax_cargar_beneficiarios($pro_cod)', 10)" );
	
	}
	
	return $objResponse;

}
/********************************************************/
/*********************Eliminar BENEFICIO DE  beneficiario****************************/

$xajax->registerFunction ( "conf_eliminar_beneficio_beneficiario" );

function conf_eliminar_beneficio_beneficiario($pro_cod, $pbe_cod, $pbb_cod, $num) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar el beneficio $num?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_beneficio_beneficiario($pro_cod,$pbe_cod,$pbb_cod,$num)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</tr><td/>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('box',315,70)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_beneficio_beneficiario" );

function del_eliminar_beneficio_beneficiario($pro_cod, $pbe_cod, $pbb_cod, $n) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "proyecto_beneficios_beneficiario", "pbb_cod=$pbb_cod" )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL BENEFICIO Num.$n" ) );
	
	} else {
		/*OK Y EN ORDEN*/
		
		$objResponse->call ( "setTimeout('xajax_cargar_beneficiarios($pro_cod)', 10)" );
	
	}
	
	return $objResponse;

}
/********************************************************/
/*********************Eliminar TIPO BENEFICIO****************************/

$xajax->registerFunction ( "conf_eliminar_beneficiotipo_proyecto" );

function conf_eliminar_beneficiotipo_proyecto($pro_cod, $pbt_cod, $num) {
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	$existe = FALSE;
	if ($dbx->query ( "SELECT pbt.pbt_bti_cod FROM proyecto_beneficio_tipo pbt WHERE pbt.pbt_cod=$pbt_cod AND pbt.pbt_pro_cod=$pro_cod" )) {
		while ( $dbx->get () ) {
			if ($dby->get ( "SELECT pbb.pbb_cod FROM proyecto_beneficios_beneficiario pbb WHERE pbb.pbb_bti_cod=" . $dbx->field ( 'pbt_bti_cod' ) )) {
				$existe = TRUE;
				break;
			}
		}
	}
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	if ($existe) {
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "El beneficio Nro. $num no se puede eliminar debido a que alguna<br/>persona de este proyecto se esta benficiando de ello.";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='CERRAR' onclick=\"hm('box')\" >";
		
		$my_return .= "</td></tr>";
	
	} else {
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;DESEA ELIMINAR EL BENEFICIO DEL PROYECTO Nro. $num?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_beneficiotipo_proyecto($pro_cod,$pbt_cod,$num)\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</td></tr>";
	}
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
	
	$objResponse->call ( "sm('box',315,80)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_beneficiotipo_proyecto" );

function del_eliminar_beneficiotipo_proyecto($pro_cod, $pbt_cod, $num) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "proyecto_beneficio_tipo", "pbt_cod=$pbt_cod" )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR EL BENEFICIO Num.$num" ) );
	
	} else {
		/*OK Y EN ORDEN*/
		
		$objResponse->call ( "setTimeout('xajax_cargar_tipobeneficio_proyecto($pro_cod)', 10)" );
	
	}
	
	return $objResponse;

}

/********************************************************/

/********************************************************/
/*********************Eliminar COMUNIDAD BENEFICIADA****************************/

$xajax->registerFunction ( "conf_eliminar_agregar_comunidad" );

function conf_eliminar_agregar_comunidad($pro_cod, $pco_cod, $nombre) {
	$objResponse = new xajaxResponse ( );
	
	$msg = "";
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	$my_return .= "<table border='0' width='100%'>";
	
	$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
	
	$my_return .= "<tr><td><span class='txt_normal'>";
	
	$my_return .= "&iquest;Desea eliminar LA COMUNIDAD ($nombre) \nseleccionada para este proyecto?";
	
	$my_return .= "</span></tr></td>";
	
	$my_return .= "<tr><td align='center'>";
	
	$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_eliminar_agregar_comunidad($pro_cod,$pco_cod,'$nombre')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
	
	$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
	
	$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
	
	$my_return .= "</td></tr>";
	
	$my_return .= "</table>";
	
	$objResponse->assign ( "box", "innerHTML", $my_return );
	
	$objResponse->call ( "sm('box',350,100)" );
	
	return $objResponse;

}

$xajax->registerFunction ( "del_eliminar_agregar_comunidad" );

function del_eliminar_agregar_comunidad($pro_cod, $pco_cod, $nombre) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 10)" );
	
	if (! $dbx->delete ( "proyecto_comunidad", "pco_cod=$pco_cod" )) {
		
		$objResponse->alert ( utf8_encode ( "NO SE PUDO ELIMINAR LA COMUNIDAD ($nombre)\n DE ESTE PROYECTO, PROBABLEMENTE ALGUN BENEFECIARIO ESTA ASIGNADO A ESTA COMUNIDAD." ) );
	
	} else {
		/*OK Y EN ORDEN*/
		
		$objResponse->call ( "setTimeout('xajax_cargar_proyecto_comunidad('','','',2,$pro_cod)', 10)" );
	
	}
	
	return $objResponse;

}
/********************************************************/


?>