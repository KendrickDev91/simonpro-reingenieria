<?php

####################################################################

# Funciones para el módulo INFORMES

####################################################################

if (basename ( $_SERVER ['PHP_SELF'] ) == basename ( __FILE__ ))
	header ( "Location: ../index.php" );
	
//------------------------------------------------------------

//Carga los datos

//------------------------------------------------------------

$xajax->registerFunction ( "load_informe_ori" );

function load_informe_ori($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	if (check_access_opc ( 65 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para visualizar el listado de Informes";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<th width='35px'>N&deg;</th>\n";
		
		$my_return .= "<th>Fecha</th>";
		
		$my_return .= "<th>Supervisor</th>";
		
		$my_return .= "<th>% Avance</th>";
		
		$my_return .= "<th>Observaciones</th>";
		
		if (check_access_opc ( 130 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Imprimir</th>";
		
		}
		
		if (check_access_opc ( 37 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Docs.</th>";
		
		}
		
		if (check_access_opc ( 63 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
		
		}
		
		if (check_access_opc ( 64 ) == TRUE) 

		{
			
			$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
		
		}
		
		$my_sql = "SELECT SUM((ico_por/(100/ico_cro_por))) AS avance, informes.*, tecnicos.* FROM icomponentes,informes, tecnicos  WHERE inf_tec_cod=tec_cod AND inf_pro_cod=$pro_cod AND ico_inf_cod=inf_cod GROUP BY inf_cod ORDER BY inf_fei ASC, inf_cod ASC";
		
		if ($dbx->query ( $my_sql )) 

		{
			
			$n = 1;
			
			while ( $dbx->get () ) 

			{
				
				$my_return .= "<tr id='inf_cod_'" . $dbx->field ( "inf_cod" ) . ">";
				
				$my_return .= "<td align='center'>" . $n ++ . "</td>";
				
				$my_return .= "<td align='center'>" . $dbx->field ( "inf_fei" ) . "&nbsp;</td>";
				
				$my_return .= "<td>" . get_name ( $dbx->field ( "tec_app" ), $dbx->field ( "tec_apm" ), $dbx->field ( "tec_nom" ) ) . "</td>";
				
				$my_return .= "<td align='center'>" . my_round ( $dbx->field ( "avance" ) ) . "</td>";
				
				$my_return .= "<td>" . $dbx->field ( "inf_obs" ) . "&nbsp;</td>";
				
				if (check_access_opc ( 130 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Imprimir gráfico de avance: " . ($n - 1) ) . "\" onclick=\"open_window('reportes/cronograma.ejecutado.informe.php?id=$pro_cod&i=" . $dbx->field ( "inf_cod" ) . "');\"><img src=\"images/impresora.gif\" border='0' /></span></td>";
				
				}
				
				if (check_access_opc ( 37 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Ver los Documentos del Informe: " . ($n - 1) ) . "\" onclick=\"xajax_load_documentos_informes(" . $dbx->field ( "inf_cod" ) . "," . ($n - 1) . ");\"><img src='images/documentos.gif' border='0' /></span></td>";
				
				}
				
				if (check_access_opc ( 63 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Editar el Informe: " . $dbx->field ( "inf_cod" ) ) . "\" onclick=\"xajax_edit_informe(" . $dbx->field ( "inf_cod" ) . ")\"><img src='images/editar.gif' border='0' /></span></td>";
				
				}
				
				if (check_access_opc ( 64 ) == TRUE) 

				{
					
					$my_return .= "<td class='tdCenter'><span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Eliminar el Informe: " . $dbx->field ( "inf_cod" ) ) . "\" onclick='xajax_conf_del_informe(" . $dbx->field ( "inf_cod" ) . ")'><img src='images/eliminar.gif' border='0' /></span></td>";
				
				}
				
				$my_return .= "</tr>";
			
			}
		
		} 

		else 

		{
			
			$my_return = "<table width='100%' border='0' class='table'><tr><td>No se han creado informes.</td></tr>";
		
		}
		
		$my_return .= "</table>";
		
		//$objResponse->alert(utf8_encode($my_return));		

		$objResponse->clear ( "divDocumentos", "innerHTML" );
		
		$objResponse->assign ( "divInformes", "innerHTML", utf8_encode ( $my_return ) );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Guarda o actualiza un registro

//------------------------------------------------------------

$xajax->registerFunction ( "save_informe" );

function save_informe($data) 

{
	
	global $module_name;
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	$dbz->paginate = FALSE;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (isset ( $data ["inf_cod"] )) {
		$type = "edit";
	} else {
		$type = "new";
	}
	
	$data ["inf_fei"] = $data ["fei_year"] . "/" . $data ["fei_month"] . "/" . $data ["fei_day"];
	
	$data ["inf_usu_cod"] = $_SESSION ["usuario"] ["usu_cod"];
	
	$module_name = basename ( __FILE__ );
	
	switch ($type) 

	{
		
		case "new" :
			
			$dbx->insert ( "informes" );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->insert ()) 

			{
				
				$msg_error = "No se pudo guardar el INFORME";
				
				$objResponse->alert ( $dbx->sql );
			
			} 

			else 

			{
				
				$ico_inf_cod = mysql_insert_id ();
				
				foreach ( $data as $index => $value ) 

				{
					
					//Actualiza avance de componentes					

					if (substr ( $index, 0, 8 ) == "com_por_" && doubleval ( $value ) > 0) 

					{
						
						$com_cod = str_replace ( "com_por_", "", $index );
						
						$com_cod = str_replace ( "_hide", "", $com_cod );
						
						$com_cod = intval ( $com_cod );
						
						$dbx->update ( "componentes", "com_cod=$com_cod" );
						
						$dbx->edit ( "com_por", $value );
						
						if (! $dbx->update ()) 

						{
							
							$msg_error = "No se actualizar el COMPONENTE";
						
						} 

						else 

						{
							
							//Actualiza avance de actividades							

							foreach ( $data as $index2 => $value2 ) 

							{
								
								if (stristr ( $index2, "-com_cod_$com_cod" ) !== FALSE && doubleval ( $value2 ) > 0) 

								{
									
									$act_cod = str_replace ( "-com_cod_$com_cod", "", $index2 );
									
									$act_cod = str_replace ( "act_por_", "", $act_cod );
									
									$act_cod = intval ( $act_cod );
									
									$dbx->update ( "actividades", "act_cod=$act_cod" );
									
									$dbx->edit ( "act_por", $value2 );
									
									if (! $dbx->update ()) 

									{
										
										$msg_error = "No se actualizar la ACTIVIDAD";
									
									}
								
								}
							
							}
						
						}
					
					}
				
				}
				
				//Si se inserto el informe																		

				if (isset ( $ico_inf_cod )) 

				{
					
					//Guarda el estado de los componentes					

					if ($dby->query ( "SELECT * FROM componentes WHERE com_pro_cod=" . $data ["inf_pro_cod"] )) 

					{
						
						while ( $dby->get () ) 

						{
							
							$ico_com_cod = $dby->field ( "com_cod" );
							
							$ico_cre_cod = $dby->field ( "com_cre_cod" );
							
							$ico_cro_por = $dby->field ( "com_cro_por" );
							
							$ico_por = $dby->field ( "com_por" );
							
							$dbx->insert ( "icomponentes" );
							
							$dbx->add ( "ico_inf_cod", $ico_inf_cod );
							
							$dbx->add ( "ico_com_cod", $ico_com_cod );
							
							$dbx->add ( "ico_cre_cod", $ico_cre_cod );
							
							$dbx->add ( "ico_por", $ico_por );
							
							$dbx->add ( "ico_cro_por", $ico_cro_por );
							
							if (! $dbx->insert ()) 

							{
								
								$msg_error = "No se pudo guardar el estado del Componente!";
							
							} 

							else 

							{
								
								$iac_ico_cod = mysql_insert_id ();
								
								if ($dbz->query ( "SELECT * FROM actividades WHERE act_com_cod=$ico_com_cod" )) 

								{
									
									while ( $dbz->get () ) 

									{
										
										$iac_act_cod = $dbz->field ( "act_cod" );
										
										$iac_cre_cod = $dbz->field ( "act_cre_cod" );
										
										$iac_por = $dbz->field ( "act_por" );
										
										$iac_ico_por = $dbz->field ( "act_com_por" );
										
										$dbx->insert ( "iactividades" );
										
										$dbx->add ( "iac_ico_cod", $iac_ico_cod );
										
										$dbx->add ( "iac_act_cod", $iac_act_cod );
										
										$dbx->add ( "iac_cre_cod", $iac_cre_cod );
										
										$dbx->add ( "iac_por", $iac_por );
										
										$dbx->add ( "iac_ico_por", $iac_ico_por );
										
										if (! $dbx->insert ()) 

										{
											
											$msg_error = "No se pudo guardar el estado de la Actividad!";
										
										}
									
									}
								
								}
							
							}
						
						}
					
					}
				
				}
				
				//Guarda el avance del proyecto										

				$dbx->update ( "proyecto", "pro_cod=" . $data ["inf_pro_cod"] );
				
				$dbx->edit ( "pro_por", $data ["pro_por_hide"] );
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se actualizar el % de Avance del Proyecto!";
				
				}
			
			}
			
			break;
		
		case "edit" :
			
			$dbx->update ( "informes", "inf_cod=" . $data ["inf_cod"] );
			
			foreach ( $data as $index => $value ) 

			{
				
				$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
			
			}
			
			if (! $dbx->update ()) 

			{
				
				$msg_error = "No se pudo actualizar el INFORME";
			
			} 

			else 

			{
				
				$is_last_inf = false;
				
				$ico_inf_cod = $data ["inf_cod"];
				
				$last_inf = $dbx->getval ( "inf_cod", "SELECT inf_cod FROM informes WHERE inf_pro_cod=" . $data ["inf_pro_cod"] . " ORDER BY inf_fei DESC, inf_cod DESC" );
				
				if ($ico_inf_cod == $last_inf)
					$is_last_inf = true;
				
				foreach ( $data as $index => $value ) 

				{
					
					//Actualiza avance de componentes					

					if (substr ( $index, 0, 8 ) == "com_por_" && doubleval ( $value ) >= 0) 

					{
						
						$com_cod = str_replace ( "com_por_", "", $index );
						
						$com_cod = str_replace ( "_hide", "", $com_cod );
						
						$com_cod = intval ( $com_cod );
						
						if ($is_last_inf == true) 

						{
							
							$dbx->update ( "componentes", "com_cod=$com_cod" );
							
							$dbx->edit ( "com_por", doubleval ( $value ) );
							
							if (! $dbx->update ()) 

							{
								
								$msg_error = "No se pudo actualizar el COMPONENTE";
							
							}
						
						}
						
						$dbx->update ( "icomponentes", "ico_com_cod=$com_cod AND ico_inf_cod=$ico_inf_cod" );
						
						$dbx->edit ( "ico_por", doubleval ( $value ) );
						
						if (! $dbx->update ()) 

						{
							
							$msg_error = "No se pudo actualizar el iCOMPONENTE";
						
						} 

						else 

						{
							
							$iac_ico_cod = $dbx->getval ( "ico_cod", "SELECT ico_cod FROM icomponentes WHERE ico_com_cod=$com_cod AND ico_inf_cod=$ico_inf_cod" );
							
							//Actualiza avance de actividades							

							foreach ( $data as $index2 => $value2 ) 

							{
								
								if (stristr ( $index2, "-com_cod_$com_cod" ) !== FALSE && doubleval ( $value2 ) >= 0) 

								{
									
									$act_cod = str_replace ( "-com_cod_$com_cod", "", $index2 );
									
									$act_cod = str_replace ( "act_por_", "", $act_cod );
									
									$act_cod = intval ( $act_cod );
									
									if ($is_last_inf == true) 

									{
										
										$dbx->update ( "actividades", "act_cod=$act_cod" );
										
										$dbx->edit ( "act_por", doubleval ( $value2 ) );
										
										if (! $dbx->update ()) 

										{
											
											$msg_error = "No se pudo actualizar la ACTIVIDAD";
										
										}
									
									}
									
									$dbx->update ( "iactividades", "iac_act_cod=$act_cod AND iac_ico_cod=$iac_ico_cod" );
									
									$dbx->edit ( "iac_por", doubleval ( $value2 ) );
									
									if (! $dbx->update ()) 

									{
										
										$msg_error = "No se pudo actualizar la iACTIVIDAD";
									
									}
								
								}
								
							//$objResponse->alert($dbx->sql);							

							}
						
						}
					
					}
				
				}
			
			}
			
			if ($is_last_inf == true) 

			{
				
				//Guarda el avance del proyecto										

				$dbx->update ( "proyecto", "pro_cod=" . $data ["inf_pro_cod"] );
				
				$dbx->edit ( "pro_por", $data ["pro_por_hide"] );
				
				if (! $dbx->update ()) 

				{
					
					$msg_error = "No se actualizar el % de Avance del Proyecto!";
				
				}
			
			}
			
			break;
	
	}
	
	if (! isset ( $msg_error )) 

	{
		
		$pro_cod = $data ["inf_pro_cod"];
		
		$objResponse->call ( "hm('box')" );
		
		$objResponse->clear ( "box", "innerHTML" );
		
		$objResponse->call ( "setTimeout('xajax_load_informe($pro_cod)', 10)" );
	
	} 

	else 

	{
		
		$objResponse->alert ( $msg_error . "\nError encontrado:\n" . $dbx->str_error );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para crear un nuevo registro

//------------------------------------------------------------

$xajax->registerFunction ( "new_informe" );

function new_informe($pro_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 62 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para INSERTAR un nuevo Informe!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if (! $dbx->get ( "SELECT * FROM componentes, actividades WHERE act_com_cod=com_cod AND com_pro_cod=$pro_cod" )) 

		{
			
			$msg = utf8_encode ( "No se ha creado completamente el cronograma de Ejecución!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_information(\'$msg\')', 1)" );
			
			return $objResponse;
		
		}
		
		$my_return = "";
		
		$my_return .= "<form name=\"frm_informe\" id=\"frm_informe\" onSubmit=\"return false;\">";
		
		$my_return .= "<input name='inf_pro_cod' type='hidden' value='" . $pro_cod . "'>";
		
		$my_return .= "<table width='100%' border='1' class='table_box'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2'>NUEVO INFORME</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th colspan='2' align='right'>";
		
		$my_return .= "<span class='my_href' onClick=\"my_submit('save_informe','frm_informe');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
		
		$my_return .= "&nbsp;&nbsp;";
		
		$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
		
		$my_return .= "</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Supervisor</strong></td>";
		
		$my_return .= "<td>";
		
		if ($dbx->query ( "SELECT * FROM tecnicos ORDER BY tec_app ASC" )) 

		{
			
			$my_return .= "\n<select name='inf_tec_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el SUPERVISOR" ) . "\">\n";
			
			while ( $dbx->get () ) 

			{
				
				$selected = "";
				
				if (isset ( $_SESSION ["informe"] ["inf_tec_cod"] )) 

				{
					
					if ($dbx->field ( "tec_cod" ) == $_SESSION ["informe"] ["inf_tec_cod"]) 

					{
						
						$selected = "selected='selected'";
						
						if (! isset ( $inf_tec_cod ))
							$inf_tec_cod = $dbx->field ( "tec_cod" );
					
					}
				
				} 

				else 

				{
					
					if (! isset ( $inf_tec_cod ))
						$inf_tec_cod = $dbx->field ( "tec_cod" );
				
				}
				
				$my_return .= "<option " . $selected . " value='" . $dbx->field ( "tec_cod" ) . "'>" . get_name ( $dbx->field ( "tec_app" ), $dbx->field ( "tec_apm" ), $dbx->field ( "tec_nom" ) ) . "</option>\n";
			
			}
			
			$my_return .= "</select>\n";
		
		} 

		else 

		{
			
			$objResponse->alert ( utf8_encode ( "No se encontraron SUPERVISORS!\nAgrege al menos un registro para poder continuar" ) );
			
			$objResponse->call ( "hm('box'))" );
			
			return $objResponse;
		
		}
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$fei_year = date ( "Y" );
		
		$fei_month = date ( "m" );
		
		$fei_day = date ( "d" );
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right'><strong>Fecha</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'>";
		
		$my_return .= "<select name=\"fei_day\" title='box'>";
		
		for($i = 1; $i <= 31; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_day ) && intval ( $fei_day ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fei_month\" title='box'>";
		
		for($i = 1; $i <= 12; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_month ) && intval ( $fei_month ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= " - ";
		
		$my_return .= "<select name=\"fei_year\" title='box'>";
		
		for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

		{
			
			$selected = "";
			
			if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
				$selected = "selected=\"selected\"";
			}
			
			$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
		
		}
		
		$my_return .= "</select>";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "</tr><td align='right' valign='top'></td><td>";
		
		$my_return .= "<table class=\"table\" width=\"100%\">";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th width='35px' align=\"center\" class=\"txt_normal\"><strong>N&deg;</strong></th>";
		
		$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>Item</strong></th>";
		
		$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Equiv.</strong></th>";
		
		$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Avance</strong></th>";
		
		$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Informe</strong></th>";
		
		$my_return .= "</tr>";
		
		$c = 1;
		
		$alto = 0;
		
		$total_porcien = 0;
		
		if ($dbx->query ( "SELECT * FROM componentes WHERE com_pro_cod=$pro_cod ORDER BY com_ord" )) 

		{
			
			while ( $dbx->get () ) 

			{
				
				$total_porcien += $dbx->field ( "com_por" ) / (100 / $dbx->field ( "com_cro_por" ));
				
				$my_return .= "<tr>";
				
				$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'><strong>" . $c ++ . "</strong>&nbsp;&nbsp;</td>";
				
				$my_return .= "<td style='border:1px solid #CCCCCC;' align='left'><strong>" . $dbx->field ( "com_nom" ) . "</strong></td>";
				
				$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'><strong>" . my_round ( $dbx->field ( "com_cro_por" ) ) . " %</strong></td>";
				
				$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'><strong>" . my_round ( $dbx->field ( "com_por" ) ) . " %</strong></td>";
				
				$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'>";
				
				$my_return .= "<input value='" . $dbx->field ( "com_por" ) . "' id='com_cod_" . $dbx->field ( "com_cod" ) . "' name='com_cro_por_" . $dbx->field ( "com_cod" ) . "'  type='text' disabled='disabled' style='width:55px; background-color:#eeeeee; text-align:right;' /> %";
				
				$my_return .= "<input type='hidden' value='" . $dbx->field ( "com_cro_por" ) . "' id='com_cro_por_" . $dbx->field ( "com_cod" ) . "_hide' />";
				
				$my_return .= "<input type='hidden' value='' id='com_por_" . $dbx->field ( "com_cod" ) . "_hide' name='com_por_" . $dbx->field ( "com_cod" ) . "_hide' />";
				
				$my_return .= "</td>";
				
				$my_return .= "</tr>";
				
				$a = 1;
				
				if ($dby->query ( "SELECT * FROM actividades WHERE act_com_cod=" . $dbx->field ( "com_cod" ) . " ORDER BY act_ord ASC" )) 

				{
					
					while ( $dby->get () ) 

					{
						
						$my_return .= "<tr>";
						
						$my_return .= "<td style='border:1px solid #CCCCCC;'>&nbsp;</td>";
						
						$my_return .= "<td style='border:1px solid #CCCCCC;' align='left'>" . ($c - 1) . "." . $a ++ . " " . $dby->field ( "act_nom" ) . "</td>";
						
						$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dby->field ( "act_com_por" ) ) . " %</td>";
						
						$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dby->field ( "act_por" ) ) . " %</td>";
						
						$my_return .= "<input type='hidden' value='" . $dby->field ( "act_por" ) . "' id='act_por_" . $dby->field ( "act_cod" ) . "_avance' />";
						
						$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'>";
						
						$my_return .= "<input type='hidden' value='" . $dby->field ( "act_com_por" ) . "' id='act_por_" . $dby->field ( "act_cod" ) . "_com_por' />";
						
						$values = "onKeyPress=\"return vDecimal(event)\"";
						
						if ($dby->field ( "act_por" ) == 100) 

						{
							
							$values .= "value='" . $dby->field ( "act_por" ) . "'";
							
						//$values.=" disabled='disabled'";							

						} 

						elseif ($dby->field ( "act_por" ) > 0) 

						{
							
							$values .= "value='" . $dby->field ( "act_por" ) . "'";
						
						}
						
						$my_return .= "<input type='hidden' value='' id='act_por_" . $dby->field ( "act_cod" ) . "-com_cod_" . $dbx->field ( "com_cod" ) . "' name='act_por_" . $dby->field ( "act_cod" ) . "-com_cod_" . $dbx->field ( "com_cod" ) . "' />";
						
						$my_return .= "<input $values onkeyup=\"javascript:suma_actividades(this," . $dbx->field ( "com_cod" ) . ");\" maxlength='5' id='act_com_" . $dbx->field ( "com_cod" ) . "' name='act_por_" . $dby->field ( "act_cod" ) . "' style='width:55px; text-align:right;' type='text' /> %";
						
						$my_return .= "</td>";
						
						$my_return .= "</tr>";
						
						$alto += 24;
					
					}
				
				}
				
				$alto += 24;
			
			}
		
		} 

		else 

		{
			
			$msg = utf8_encode ( "Aún no se ha creado el cronograma de Ejecución!" );
			
			$objResponse->call ( "setTimeout('xajax_msg_information(\'$msg\')', 1)" );
			
			return $objResponse;
		
		}
		
		$my_return .= "<tr>";
		
		$my_return .= "<td style=\"border:0px;\" colspan='3' align='right'><strong>Total Proyecto</strong></td>";
		
		$my_return .= "<td align='right'><strong>" . my_round ( $total_porcien ) . " %</strong></td>";
		
		$my_return .= "<td align='center'>";
		
		$my_return .= "<input value='$total_porcien' id='pro_por' name='pro_por' type='text' disabled='disabled' style='width:55px; text-align:right;' /> %";
		
		$my_return .= "<input value='$total_porcien' id='pro_por_hide' name='pro_por_hide' value='$total_porcien' type='hidden' text-align:right;' />";
		
		$my_return .= "</td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "</td></tr>";
		
		$my_return .= "<tr>";
		
		$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
		
		$my_return .= "<td colspan='3' align='left'><textarea rows=\"5\" name='inf_obs' style='width:98%' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las OBSERVACIONES del Informe" ) . "\"></textarea></td>";
		
		$my_return .= "</tr>";
		
		$alto += 270;
		
		$my_return .= "</table></form>";
		
		$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
		
		$objResponse->call ( "sm('box',600," . ($alto) . ")" );
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Carga el formulario para editar los datos

//------------------------------------------------------------

$xajax->registerFunction ( "edit_informe" );

function edit_informe($inf_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbx->paginate = FALSE;
	
	$dby->paginate = FALSE;
	
	global $str_path_inc;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	if (check_access_opc ( 63 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para EDITAR Informes!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		if ($dbx->get ( "SELECT * FROM informes WHERE inf_cod=" . $inf_cod )) 

		{
			
			foreach ( $dbx->fields as $index => $value ) 

			{
				
				if (! is_integer ( $index )) 

				{
					
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
				
				}
			
			}
			
			$_SESSION ["informe"] ["inf_pro_cod"] = $inf_pro_cod;
			
			$_SESSION ["informe"] ["inf_tec_cod"] = $inf_tec_cod;
			
			//$objResponse->alert($inf_tec_cod);			

			$fei_year = substr ( $inf_fei, 0, 4 );
			
			$fei_month = substr ( $inf_fei, 5, 2 );
			
			$fei_day = substr ( $inf_fei, 8, 2 );
			
			$my_return = "";
			
			$my_return .= "<form name=\"frm_informe\" id=\"frm_informe\" onSubmit=\"return false;\">";
			
			$my_return .= "<input name='inf_cod' type='hidden' value='" . $inf_cod . "'>";
			
			$my_return .= "<input name='inf_pro_cod' type='hidden' value='" . $inf_pro_cod . "'>";
			
			$my_return .= "<table width='100%' border='1' class='table_box'>\n";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2'>INFORME: " . $inf_cod . "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th colspan='2' align='right'>";
			
			$my_return .= "<span class='my_href' onClick=\"my_submit('save_informe','frm_informe');\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para GUARDAR" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnGuardar.gif' /></span>";
			
			$my_return .= "&nbsp;&nbsp;";
			
			$my_return .= "<span class='my_href' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin guardar" ) . "\"><img border=0 width='25px' src='" . $str_path_inc . "images/btnCerrar.gif' /></span>";
			
			$my_return .= "</th>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Supervisor</strong></td>";
			
			$my_return .= "<td>";
			
			if ($dbx->query ( "SELECT * FROM tecnicos ORDER BY tec_app ASC" )) 

			{
				
				$my_return .= "\n<select name='inf_tec_cod' title='box' onMouseOver=\"" . get_my_tiptext ( "Seleccione el SUPERVISOR" ) . "\">\n";
				
				while ( $dbx->get () ) 

				{
					
					$selected = "";
					
					if (isset ( $_SESSION ["informe"] ["inf_tec_cod"] )) 

					{
						
						if ($dbx->field ( "tec_cod" ) == $_SESSION ["informe"] ["inf_tec_cod"]) 

						{
							
							$selected = "selected='selected'";
							
							if (! isset ( $inf_tec_cod ))
								$inf_tec_cod = $dbx->field ( "tec_cod" );
						
						}
					
					} 

					else 

					{
						
						if (! isset ( $inf_tec_cod ))
							$inf_tec_cod = $dbx->field ( "tec_cod" );
					
					}
					
					$my_return .= "<option " . $selected . " value='" . $dbx->field ( "tec_cod" ) . "'>" . get_name ( $dbx->field ( "tec_app" ), $dbx->field ( "tec_apm" ), $dbx->field ( "tec_nom" ) ) . "</option>\n";
				
				}
				
				$my_return .= "</select>\n";
			
			} 

			else 

			{
				
				$objResponse->alert ( utf8_encode ( "No se encontraron SUPERVISORS!\nAgrege al menos un registro para poder continuar" ) );
				
				$objResponse->call ( "hm('box'))" );
				
				return $objResponse;
			
			}
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right'><strong>Fecha</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'>";
			
			$my_return .= "<select name=\"fei_day\" title='box'>";
			
			for($i = 1; $i <= 31; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_day ) && intval ( $fei_day ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fei_month\" title='box'>";
			
			for($i = 1; $i <= 12; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_month ) && intval ( $fei_month ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= " - ";
			
			$my_return .= "<select name=\"fei_year\" title='box'>";
			
			for($i = date ( "Y" ) - 10; $i <= date ( "Y" ) + 10; $i ++) 

			{
				
				$selected = "";
				
				if (isset ( $fei_year ) && intval ( $fei_year ) == $i) {
					$selected = "selected=\"selected\"";
				}
				
				$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
			
			}
			
			$my_return .= "</select>";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$pro_cod = $inf_pro_cod;
			
			$my_return .= "<tr>";
			
			$my_return .= "</tr><td align='right' valign='top'></td><td>";
			
			$my_return .= "<table class=\"table\" width=\"100%\">";
			
			$my_return .= "<tr>";
			
			$my_return .= "<th width='35px' align=\"center\" class=\"txt_normal\"><strong>N&deg;</strong></th>";
			
			$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>Item</strong></th>";
			
			$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Equiv.</strong></th>";
			
			$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Avance</strong></th>";
			
			$my_return .= "<th align=\"center\" class=\"txt_normal\"><strong>% Informe</strong></th>";
			
			$my_return .= "</tr>";
			
			$c = 1;
			
			$alto = 0;
			
			$total_porcien = 0;
			
			$total_porcien_inf = 0;
			
			if ($dbx->query ( "SELECT * FROM componentes, icomponentes WHERE ico_com_cod=com_cod AND ico_inf_cod=$inf_cod AND com_pro_cod=$pro_cod ORDER BY com_ord" )) 

			{
				
				while ( $dbx->get () ) 

				{
					
					$total_porcien += $dbx->field ( "com_por" ) / (100 / $dbx->field ( "com_cro_por" ));
					
					$total_porcien_inf += $dbx->field ( "ico_por" ) / (100 / $dbx->field ( "ico_cro_por" ));
					
					$my_return .= "<tr>";
					
					$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'><strong>" . $c ++ . "</strong>&nbsp;&nbsp;</td>";
					
					$my_return .= "<td style='border:1px solid #CCCCCC;' align='left'><strong>" . $dbx->field ( "com_nom" ) . "</strong></td>";
					
					$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dbx->field ( "com_cro_por" ) ) . " %</td>";
					
					$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dbx->field ( "com_por" ) ) . " %</td>";
					
					$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'>";
					
					$my_return .= "<input value='" . $dbx->field ( "ico_por" ) . "' id='com_cod_" . $dbx->field ( "com_cod" ) . "' name='com_cro_por_" . $dbx->field ( "com_cod" ) . "'  type='text' disabled='disabled' style='width:55px; background-color:#eeeeee; text-align:right;' /> %";
					
					$my_return .= "<input type='hidden' value='" . $dbx->field ( "com_cro_por" ) . "' id='com_cro_por_" . $dbx->field ( "com_cod" ) . "_hide' />";
					
					$my_return .= "<input type='hidden' value='" . $dbx->field ( "ico_por" ) . "' id='com_por_" . $dbx->field ( "com_cod" ) . "_hide' name='com_por_" . $dbx->field ( "com_cod" ) . "_hide' />";
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					$a = 1;
					
					if ($dby->query ( "SELECT * FROM actividades, iactividades WHERE iac_act_cod=act_cod AND iac_ico_cod=" . $dbx->field ( "ico_cod" ) . " AND act_com_cod=" . $dbx->field ( "com_cod" ) . " ORDER BY act_ord ASC" )) 

					{
						
						while ( $dby->get () ) 

						{
							
							$my_return .= "<tr>";
							
							$my_return .= "<td style='border:1px solid #CCCCCC;'>&nbsp;</td>";
							
							$my_return .= "<td style='border:1px solid #CCCCCC;' align='left'>" . ($c - 1) . "." . $a ++ . " " . $dby->field ( "act_nom" ) . "</td>";
							
							$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dby->field ( "act_com_por" ) ) . " %</td>";
							
							$my_return .= "<td style='border:1px solid #CCCCCC;' align='right'>" . my_round ( $dby->field ( "act_por" ) ) . " %</td>";
							
							$my_return .= "<input type='hidden' value='" . $dby->field ( "act_por" ) . "' id='act_por_" . $dby->field ( "act_cod" ) . "_avance' />";
							
							$my_return .= "<td style='border:1px solid #CCCCCC;' align='center'>";
							
							$my_return .= "<input type='hidden' value='" . $dby->field ( "act_com_por" ) . "' id='act_por_" . $dby->field ( "act_cod" ) . "_com_por' />";
							
							$values = "onKeyPress=\"return vDecimal(event)\"";
							
							if ($dby->field ( "act_por" ) == 100) 

							{
								
								$values .= "value='" . $dby->field ( "iac_por" ) . "'";
								
							//$values.=" disabled='disabled'";								

							} 

							elseif ($dby->field ( "act_por" ) > 0) 

							{
								
								$values .= "value='" . $dby->field ( "iac_por" ) . "'";
							
							}
							
							$my_return .= "<input type='hidden' value='" . $dby->field ( "iac_por" ) . "' id='act_por_" . $dby->field ( "act_cod" ) . "-com_cod_" . $dbx->field ( "com_cod" ) . "' name='act_por_" . $dby->field ( "act_cod" ) . "-com_cod_" . $dbx->field ( "com_cod" ) . "' />";
							
							$my_return .= "<input $values onkeyup=\"javascript:suma_actividades(this," . $dbx->field ( "com_cod" ) . ");\" maxlength='5' id='act_com_" . $dbx->field ( "com_cod" ) . "' name='act_por_" . $dby->field ( "act_cod" ) . "' style='width:55px; text-align:right;' type='text' /> %";
							
							$my_return .= "</td>";
							
							$my_return .= "</tr>";
							
							$alto += 24;
						
						}
					
					}
					
					$alto += 24;
				
				}
			
			}
			
			$my_return .= "<tr>";
			
			$my_return .= "<td style=\"border:0px;\" colspan='3' align='right'><strong>Total Proyecto</strong></td>";
			
			$my_return .= "<td align='right'><strong>" . my_round ( $total_porcien ) . " %</strong></td>";
			
			$my_return .= "<td align='center'>";
			
			$my_return .= "<input value='$total_porcien_inf' id='pro_por' name='pro_por' type='text' disabled='disabled' style='width:55px; text-align:right;' /> %";
			
			$my_return .= "<input value='$total_porcien_inf' id='pro_por_hide' name='pro_por_hide' value='$total_porcien' type='hidden' text-align:right;' />";
			
			$my_return .= "</td>";
			
			$my_return .= "</tr>";
			
			$my_return .= "</table>";
			
			$my_return .= "</td></tr>";
			
			$my_return .= "<tr>";
			
			$my_return .= "<td align='right' width='100px'><strong>Observaciones</strong></td>";
			
			$my_return .= "<td colspan='3' align='left'><textarea rows=\"5\" name='inf_obs' style='width:98%' type='text' onMouseOver=\"" . get_my_tiptext ( "Ingrese las OBSERVACIONES del Informe" ) . "\">$inf_obs</textarea></td>";
			
			$my_return .= "</tr>";
			
			$alto += 270;
			
			$my_return .= "</table></form>";
			
			$objResponse->assign ( "box", "innerHTML", utf8_encode ( $my_return ) );
			
			$objResponse->call ( "sm('box',600," . ($alto) . ")" );
		
		} 

		else 

		{
			
			$objResponse->alert ( "NO SE PUDO CARGAR LOS DATOS DEL INFORME: " . $inf_cod );
		
		}
	
	}
	
	return $objResponse;

}

//------------------------------------------------------------

//Elimina un registro

//------------------------------------------------------------

$xajax->registerFunction ( "del_informe" );

function del_informe($inf_cod) 

{
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$dbz = new MySql ( );
	
	$dbz->paginate = false;
	
	$dbx->paginate = false;
	
	$dby->paginate = false;
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$pro_cod = "";
	
	if ($dbx->get ( "SELECT * FROM informes WHERE inf_cod=$inf_cod" )) 

	{
		
		$pro_cod = $dbx->field ( "inf_pro_cod" );
	
	}
	
	$is_last_inf = false;
	
	$last_inf = $dbx->getval ( "inf_cod", "SELECT inf_cod FROM informes WHERE inf_pro_cod=" . $pro_cod . " ORDER BY inf_fei DESC, inf_cod DESC" );
	
	if ($inf_cod == $last_inf) 

	{
		
		$is_last_inf = true;
	
	}
	
	if (! $dbx->delete ( "informes", "inf_cod=" . $inf_cod )) 

	{
		
		$objResponse->alert ( "NO SE PUDO ELIMINAR EL INFORME: " . $inf_cod );
	
	} 

	else 

	{
		
		if ($is_last_inf == true) 

		{
			
			$inf_cod = $dbx->getval ( "inf_cod", "SELECT inf_cod FROM informes WHERE inf_pro_cod=" . $pro_cod . " ORDER BY inf_fei DESC, inf_cod DESC" );
			
			if ($dbx->query ( "SELECT * FROM icomponentes WHERE ico_inf_cod=$inf_cod" )) 

			{
				
				while ( $dbx->get () ) 

				{
					
					$dbz->update ( "componentes", "com_cod=" . $dbx->field ( "ico_com_cod" ) );
					
					$dbz->edit ( "com_por", $dbx->field ( "ico_por" ) );
					
					if (! $dbz->update ()) 

					{
						
						$objResponse->alert ( "No se pudo actualizar el Componente: " . $dbx->field ( "ico_com_cod" ) );
					
					}
					
					if ($dby->query ( "SELECT * FROM iactividades WHERE iac_ico_cod=" . $dbx->field ( "ico_cod" ) )) 

					{
						
						while ( $dby->get () ) 

						{
							
							$dbz->update ( "actividades", "act_cod=" . $dby->field ( "iac_act_cod" ) );
							
							$dbz->edit ( "act_por", $dby->field ( "iac_por" ) );
							
							if (! $dbz->update ()) 

							{
								
								$objResponse->alert ( "No se pudo actualizar la Actividad: " . $dby->field ( "iac_act_cod" ) );
							
							}
						
						}
					
					}
				
				}
				
				$pro_por = $dbx->getval ( "avance", "SELECT SUM((ico_por/(100/ico_cro_por))) AS avance FROM icomponentes WHERE ico_inf_cod=$inf_cod" );
				$dbx->update ( "proyecto", "pro_cod=$pro_cod" );
				
				$dbx->edit ( "pro_por", $pro_por );
				
				if (! $dbx->update ()) 

				{
					
					$objResponse->alert ( "No se pudo actualizar el Avance del Proyecto" );
				
				}
			
			}
		
		}
		
		$objResponse->call ( "setTimeout('xajax_load_informe($pro_cod)', 1)" );
	
	}
	
	//$objResponse->alert($dbx->sql);	

	return $objResponse;

}

//------------------------------------------------------------

//Confirmación para eliminar un registro

//------------------------------------------------------------

$xajax->registerFunction ( "conf_del_informe" );

function conf_del_informe($inf_cod) 

{
	
	global $str_path_inc;
	
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	//$objResponse->alert($inf_cod);	

	if (check_access_opc ( 64 ) == FALSE) 

	{
		
		$msg = "No tiene los permisos suficientes para ELIMINAR Informes!";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	} 

	else 

	{
		
		//$inf_cod="";		

		if ($dbx->get ( "SELECT * FROM informes WHERE inf_cod=" . $inf_cod )) 

		{
			
			$inf_fei = $dbx->field ( "inf_fei" );
		
		}
		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el Informe:<br>&raquo; Fecha: " . $inf_fei . "?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_informe(" . $inf_cod . ")\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", $my_return );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	}
	
	return $objResponse;

}

?>