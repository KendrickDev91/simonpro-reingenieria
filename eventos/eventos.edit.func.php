<?php

/*******************************EVENTO CONTENIDO***********************************/
$xajax->registerFunction ( "cargar_evento" );

function cargar_evento($eve_cod) {
	
	
	
	$objResponse = new xajaxResponse ( );
	
	
	
	$dbx = new MySql ( );
	
	
	
	if($dbx->get("SELECT e.*,d.dep_nom,p.prv_nom,m.mun_nom,c.com_nom FROM evento e,`departamento` d, `provincia` p,municipio m,comunidad c
			WHERE eve_cod=$eve_cod AND e.`eve_dep_cod`=d.`dep_cod` AND e.`eve_prv_cod`=p.prv_cod AND
			e.eve_mun_cod=m.`mun_cod` AND e.`eve_com_cod`=c.`com_cod`") && $eve_cod>0)
	{
		foreach($dbx->fields as $index=>$value)
		{
			if(!is_integer($index))
			{
				eval("\$".$index."=\"".$dbx->field($index)."\";");
			}
		}
		$title = "EVENTO - $eve_nom";
		
		
		
		
		
		
		
		$my_return = "";

		$my_return .= "<form name=\"frm_loadevento\" id=\"frm_loadevento\" onSubmit=\"return false;\">";
		
		/////$my_return.="<form action='eventos/gafetes.php' method='post' enctype='multipart/form-data' name='prueba' target='_blank'>";
		
	
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>$title</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		
		$my_return .= "<th>Evento</th>";
		$my_return .= "<th>Zona Geografica</th>";
		$my_return .= "<th>Lugar</th>";
		$my_return .= "<th>Descripción</th>";
		$my_return .= "<th>Objetivo</th>";
		$my_return .= "<th>Resultado</th>";
		$my_return .= "<th>Fechas</th>";
		$my_return .= "<th>Disertante</th>";
		$my_return .= "<th>Duración</th>";
		$my_return .= "<th>Hombres</th>";
		$my_return .= "<th>Mujeres</th>";
		
		$my_return .= "</tr>";
		
		
		$my_return .= "<tr>";
		
		
		$my_return .= "<td>$eve_nom</td>";
		$my_return .= "<td>$dep_nom/$prv_nom/$mun_nom/$com_nom</td>";
		$my_return .= "<td>$eve_lug</td>";
		$my_return .= "<td>$eve_des</td>";
		$my_return .= "<td>$eve_obj</td>";
		$my_return .= "<td>$eve_res</td>";
		$my_return .= "<td>$eve_fei -> $eve_fef</td>";
		$my_return .= "<td>$eve_dis</td>";
		$my_return .= "<td>$eve_dur</td>";
		$my_return .= "<td>$eve_hom</td>";
		$my_return .= "<td>$eve_muj</td>";
		
		$my_return .= "</tr>";
		
		
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
		
		

		
		
	}else{
		$my_return .= "</br>No se pudo obtener datos del evento<br>".$dbx->sql;
	}
	
	
	$objResponse->clear ( "div_eventos_gral_info", "innerHTML" );
		
	$objResponse->assign ( "div_eventos_gral_info", "innerHTML", $my_return );
	
	return $objResponse;

}
/*******************************EVENTO PERSONAL***********************************/
$xajax->registerFunction ( "cargar_evento_personal" );

function cargar_evento_personal($eve_cod) {
	
	
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$dby = new MySql ( );
	
	
	if($dbx->get("SELECT * FROM evento WHERE eve_cod=$eve_cod") && $eve_cod>0)
	{
		foreach($dbx->fields as $index=>$value)
		{
			if(!is_integer($index))
			{
				eval("\$".$index."=\"".$dbx->field($index)."\";");
			}
		}
		$title = "Personal del Evento";
		
		
		
		$my_return = "";

		$my_return .= "<form name=\"frm_loadevento_personal\" id=\"frm_loadevento_personal\" onSubmit=\"return false;\">";
		
		/////$my_return.="<form action='eventos/gafetes.php' method='post' enctype='multipart/form-data' name='prueba' target='_blank'>";
		if(isset($eve_cod))
		{
			$my_return .= "<input name='eve_cod' type='hidden' value='" . $eve_cod . "'>";
		}
	
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>LISTA DEL PERSONAL</th>";
		
		$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_gafetesFV_responsable','frm_loadevento_personal');\" align='right' class='my_button' type='button' value='Gafetes FV' /></td>";
		$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_gafetesX_responsable','frm_loadevento_personal');\" align='right' class='my_button' type='button' value='Gafetes X' /></td>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return.="<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th width='50%'>Nombre</th>";
		
		if (check_access_opc ( 155 ) == TRUE)
		$my_return .= "<th width='15%'>Responsable</th>";
		
		if (check_access_opc ( 156 ) == TRUE)
			$my_return .= "<th width='15%'>Eliminar</th>";
		

		
		$my_return .= "</tr>";
		
		$n = 1;
		
		if($dbx->query("SELECT e.*,cp.cpe_nom,cp.cpe_app,cp.cpe_apm FROM evento_personal e,contacto_persona cp WHERE e.epe_eve_cod=$eve_cod AND e.epe_cpe_cod=cp.cpe_cod ORDER BY cp.cpe_nom"))
		{
			while($dbx->get())
			{
				$my_return .= "<tr>";
			
				$my_return.="<td>$n</td>\n";
				
				$epe_res=$dbx->field('epe_res');
				
				$epe_cod=$dbx->field('epe_cod');
				
				$epe_cpe_cod=$dbx->field('epe_cpe_cod');
				
				/*if($dby->get("SELECT * FROM seg_usuarios WHERE usu_cod=".$dbx->field("epe_usu_cod")))
				{*/
					$nom_personal=$dbx->field("cpe_nom")." ".$dbx->field("cpe_app")." ".$dbx->field("cpe_apm");
					
				//	$epe_usu_cod=$dbx->field("epe_usu_cod");
					
					$my_return .= "<td>$nom_personal";
					$my_return .= "<input name='eas_cod_$n' type='hidden' value='$eas_cod'>";
					$my_return .= "</td>";
					
					$checked_="";
					if($epe_res)
						$checked_="checked";
					if (check_access_opc ( 155 ) == TRUE)
						$my_return .= "<td align='center'><input name='respo_eas_gaf_$n' type='checkbox' value='$epe_cpe_cod' $checked_  
						onClick=\"javascript:xajax_actualizar_estadocheck_personal(this.value,$eve_cod,$epe_cod);\" /></td>";
					
					if (check_access_opc ( 156 ) == TRUE)
					{
						
						$link_eliminars = "<span class='my_href'   onClick=\"xajax_conf_del_personal_asignado($eve_cod,$epe_cod,'$nom_personal')\"><img src='images/eliminar.gif' border='0' /></span>";	
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";					
					}
					
					$my_return .= "</tr>";
					$n++;
				//}
				//else $my_return.="Ocurrio un error al intentar obtener la informacion de este usuario.";
			}
		}
		else $my_return.="<tr><td>No se encontro personal registrado para este evento.</td></tr>";
		
		
		$my_return .= "</table>";
		
		$my_return .= "</form>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
		
		

		
		
	}else{
		$my_return .= "</br>No se pudo obtener datos del evento";
		
	}
	
	$objResponse->clear ( "div_eventos_gral_personal", "innerHTML" );
		
	$objResponse->assign ( "div_eventos_gral_personal", "innerHTML", $my_return );
	
	
	return $objResponse;

}

/*******************************EVENTO ASITENCIA***********************************/
$xajax->registerFunction ( "cargar_evento_participante" );

function cargar_evento_participante($eve_cod) {
	
	
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	$dby = new MySQL();
	
	
	if($dbx->get("SELECT * FROM evento WHERE eve_cod=$eve_cod") && $eve_cod>0)
	{
		foreach($dbx->fields as $index=>$value)
		{
			if(!is_integer($index))
			{
				eval("\$".$index."=\"".$dbx->field($index)."\";");
			}
		}
		$title = "Participantes del Evento";
		
		
		
		$my_return = "";

		$my_return .= "<form name=\"frm_impreciones_participantes\" id=\"frm_impreciones_participantes\" onSubmit=\"return false;\">";
		
		if(isset($eve_cod))
		{
			$my_return .= "<input name='eve_cod' type='hidden' value='" . $eve_cod . "'>";
		}
		
		/////$my_return.="<form action='eventos/gafetes.php' method='post' enctype='multipart/form-data' name='prueba' target='_blank'>";
		
	
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>LISTA DE PARTICIPANTES</th>";
		
		if (check_access_opc ( 157 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_lista_participantes','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='Lista de\nparticipantes' /></td>";
			
			
			/////$my_return.="<td align='right'><input  align='right' class='my_button' type='submit' value='Exportar Contactos' /></td>";
		}
		
		if (check_access_opc ( 158 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_gafetesFV','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='Gafetes FV' />
			<input onClick=\"my_submit('imprimir_gafetesFV_blanco','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='G.FV.Blanco' />
			</td>";
			$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_gafetesX','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='Gafetes X' />
			<input onClick=\"my_submit('imprimir_gafetesX_blanco','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='G.X.Blanco' />
			</td>";
			/////$my_return.="<td align='right'><input  align='right' class='my_button' type='submit' value='Exportar Contactos' /></td>";
		}
		
		
		if (check_access_opc ( 165 ) == TRUE) {
			
			$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_diplomasFV','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='Diplomas FV' /></td>";
			$my_return .= "<td align='right'><input onClick=\"my_submit('imprimir_diplomasX','frm_impreciones_participantes');\" align='right' class='my_button' type='button' value='Diplomas X' /></td>";
			/////$my_return.="<td align='right'><input  align='right' class='my_button' type='submit' value='Exportar Contactos' /></td>";
		}
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<div style=' height:300px;overflow:scroll;' >";
		
		$my_return .= "<table width='100%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return.="<th width='35px'>N&deg;</th>\n";
		$my_return .= "<th>Nombre</th>";
		$my_return .= "<th>Pertenece a...</th>";
		$my_return .= "<th>e-mail</th>";
		$my_return .= "<th>Invitación</th>";
		$my_return .= "<th>Participa</th>";
		$my_return .= "<th>Gafete</th>";
		if (check_access_opc ( 159 ) == TRUE) 
			$my_return .= "<th>Quitar</th>";

		
		$my_return .= "</tr>";
		
	
		$n = 1;
		
		$cont_mujeres=0;
		$cont_hombres=0;
		$consulta="SELECT ea.*,cpc.`cpe_nom`,cpc.`cpe_app`,cpc.`cpe_apm`,cpc.`cpe_sex`,cpc.cpe_mai FROM evento_asistencia ea, `contacto_persona` cpc
						WHERE eas_eve_cod=$eve_cod AND ea.`eas_cpe_cod`=cpc.`cpe_cod` ORDER BY cpc.`cpe_nom` ASC,cpc.`cpe_app` ASC,cpc.`cpe_apm` ASC";
						
		
		
		if($dbx->query($consulta))
		{
			while($dbx->get())
			{
					$eas_cpe_cod=$dbx->field('eas_cpe_cod');
				
					$nombre_persona=$dbx->field('cpe_nom')." ".$dbx->field('cpe_app')." ".$dbx->field('cpe_apm');
					$sexo=$dbx->field('cpe_sex');
					
					$eas_cod=$dbx->field('eas_cod');
					$eas_inv=$dbx->field('eas_inv');
					$eas_par=$dbx->field('eas_par');
					$eas_gaf=$dbx->field('eas_gaf');
					$mail=$dbx->field('cpe_mai');
					
					if($sexo)
						$cont_hombres++;
					else $cont_mujeres++;
					
					$my_return .= "<tr>";
				
					$my_return.="<td>$n</td>\n";
					$my_return .= "<td>$nombre_persona";
					$my_return .= "<input name='eas_cod_$n' type='hidden' value='$eas_cod'>";
					$my_return .= "</td>";
					
					$my_return .= "<td>".getNombreContacto($eas_cpe_cod)."</td>";
					$my_return .= "<td>".$mail."</td>";
					$chekear="";
					if($eas_inv)
						$chekear="checked";
					$my_return .= "<td align='center'><input name='eas_inv_$n' type='checkbox' value='$eas_cpe_cod' 
						$chekear onClick=\"javascript:xajax_actualizar_estadocheck_gafete(this.value,1,$eve_cod,$eas_cpe_cod);\"/></td>";
					$chekear="";
					if($eas_par)
						$chekear="checked";
					$my_return .= "<td align='center'><input name='eas_par_$n' type='checkbox' value='$eas_cpe_cod' 
						$chekear onClick=\"javascript:xajax_actualizar_estadocheck_gafete(this.value,2,$eve_cod,$eas_cpe_cod);\"/></td>";
					$chekear="";
					if($eas_gaf)
						$chekear="checked";
					$my_return .= "<td align='center'><input name='eas_gaf_$n' type='checkbox' value='$eas_cpe_cod' 
						$chekear onClick=\"javascript:xajax_actualizar_estadocheck_gafete(this.value,3,$eve_cod,$eas_cpe_cod);\"/></td>";
					
						
					if (check_access_opc ( 159 ) == TRUE) 
					{
						$nombre_persona=str_replace("'", "", $nombre_persona);
						$link_eliminars = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Quitar a la persona: " . $nombre_persona ) . "\" onclick='xajax_conf_del_persona_asignada($eve_cod,$eas_cod,\"$nombre_persona\");'><img src='images/eliminar.gif' border='0' /></span>";	
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";					
					}
			
					
					$my_return .= "</tr>";
					$n++;
				
			}
		}
		else $my_return.="<tr><td>No se asignaron asistentes a este evento.</td></tr>";
		
		
		$dbx->update("evento","eve_cod=$eve_cod");
		$dbx->edit("eve_hom",$cont_hombres);
		$dbx->edit("eve_muj",$cont_mujeres);
		if(!$dbx->update())
			$objResponse->alert("No se pudo actualizar la cantidad de hombres y mujeres para este evento.");
		
		
		
		$my_return .= "</table>";
		
		$my_return.="</div>";
		
		$my_return .= "</form>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
		
		

		
		
	}else{
		$my_return .= "</br>No se pudo obtener datos del evento";
	}
	$objResponse->clear ( "div_eventos_participantes", "innerHTML" );
		
	$objResponse->assign ( "div_eventos_participantes", "innerHTML", $my_return );
	
	
	return $objResponse;

}
/******************************Actualizar opciones tipo gafete para eventos persona***********************************/
$xajax->registerFunction ( "actualizar_estadocheck_gafete" );



function actualizar_estadocheck_gafete($valor,$tipo,$eve_cod,$cpe_cod) 
{
	$objResponse = new xajaxResponse ( );
	$eas_valor="";
	if($tipo=="1")
		$eas_valor="eas_inv";
	if($tipo=="2")
		$eas_valor="eas_par";
	if($tipo=="3")
		$eas_valor="eas_gaf";
	$dbx=new MySQL();
	$registro=$dbx->getval("$eas_valor","SELECT $eas_valor FROM evento_asistencia WHERE eas_eve_cod=$eve_cod AND eas_cpe_cod=$cpe_cod");
	
	
	
	$dbx->update("evento_asistencia","eas_eve_cod=$eve_cod AND eas_cpe_cod=$cpe_cod");
	
	if($registro)
		$dbx->edit("$eas_valor","0");
	else $dbx->edit("$eas_valor","1");
	if(!$dbx->update())
		$objResponse->alert("No se pudo guardar.");
	return $objResponse;
	
}
/******************************Actualizar opciones tipo gafete para Personal de eventos***********************************/
$xajax->registerFunction ( "actualizar_estadocheck_personal" );



function actualizar_estadocheck_personal($valor,$eve_cod,$epe_cod) 
{
	$objResponse = new xajaxResponse ( );
	
	$dbx=new MySQL();
	$epe_res=$dbx->getval("epe_res","SELECT epe_res FROM evento_personal WHERE epe_cod=$epe_cod");
	
	
	
	$dbx->update("evento_personal","epe_cod=$epe_cod");
	
	if($epe_res)
		$dbx->edit("epe_res","0");
	else $dbx->edit("epe_res","1");
	if(!$dbx->update())
	{
		$msg="No se pudo actualizar el estado de responsabilidad que realizo.";
		logError("actualizar_estadocheck_personal","ERROR:EVENTO002","$msg",NULL,$objResponse,$dbx->str_error,$dbx->sql);
	}
	return $objResponse;
	
}
/*******************************EVENTO CONTENIDO***********************************/
$xajax->registerFunction ( "info_evento" );

function info_evento($eve_cod) {
	
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	if($dbx->get("SELECT e.*,d.dep_nom,p.prv_nom,m.mun_nom,c.com_nom FROM evento e,`departamento` d, `provincia` p,municipio m,comunidad c
			WHERE eve_cod=$eve_cod AND e.`eve_dep_cod`=d.`dep_cod` AND e.`eve_prv_cod`=p.prv_cod AND
			e.eve_mun_cod=m.`mun_cod` AND e.`eve_com_cod`=c.`com_cod`") && $eve_cod>0)
	{
		foreach($dbx->fields as $index=>$value)
		{
			if(!is_integer($index))
			{
				eval("\$".$index."=\"".$dbx->field($index)."\";");
			}
		}
		
		$my_return = "";

		$my_return .= "<table width='95%' border='0' class='table'>\n";
		
		$my_return .= "<tr>";
		
		$my_return .= "<th align='left' width='100%'>INFORMACIÓN DEL EVENTO</th>";
		
		$my_return .= "</tr>";
		
		$my_return .= "</table>";
		
		$my_return .= "<table width='95%' border='0' class='table'>\n";
		
		$my_return .= "<tr><td align='left'><strong>Evento:</strong></td>";
		$my_return .= "<td>$eve_nom</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Zona Geografica:</strong></td>";
		$my_return .= "<td>$dep_nom/$prv_nom/$mun_nom/$com_nom</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Lugar:</strong></td>";
		$my_return .= "<td>$eve_lug</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Descripción:</strong></td>";
		$my_return .= "<td>$eve_des</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Objetivo:</strong></td>";
		$my_return .= "<td>$eve_obj</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Resultado:</strong></td>";
		$my_return .= "<td>$eve_res</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Fechas:</strong></td>";
		$my_return .= "<td>$eve_fei -> $eve_fef</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Disertante:</strong></td>";
		$my_return .= "<td>$eve_dis</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Duración:</strong></td>";
		$my_return .= "<td>$eve_dur</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Hombres:</strong></td>";
		$my_return .= "<td>$eve_hom</td></tr>";
		$my_return .= "<tr><td align='left'><strong>Mujeres:</strong></td>";
		$my_return .= "<td>$eve_muj</td></tr>";
		
		
		$my_return .= "</table>";
		
		$my_return .= "</br>";
		
		$my_return .= "</br>";
		
		

		
		
	}else{
		$my_return .= "</br>No se pudo obtener datos del evento<br>".$dbx->sql;
	}
	
	
	$objResponse->clear ( "div_info_eventos", "innerHTML" );
		
	$objResponse->assign ( "div_info_eventos", "innerHTML", $my_return );
	
	return $objResponse;

}

/*******************************ASIGNAR PERSONAL***********************************/
$xajax->registerFunction ( "load_asignar_personal" );

function load_asignar_personal($eve_cod,$tipo_asignacion,$add_consulta="", $page=-1,$persona_contacto="",$con_categoria="") 
{
	if($add_consulta!="")
		$add_consulta=decode64Level($add_consulta,4);
	$objResponse = new xajaxResponse ( );
	
	if(!isset($eve_cod))
	{
		if(isset($_GET['eve_cod']))
			$eve_cod=$_GET['eve_cod'];
		else $objResponse->script('location.reload(true)');
	}
	
	$add_consulta = cambiarComillasContacto ( FALSE, $add_consulta );
	
	if($page<1)
		$page=1;
		
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page=$page;
	$dbx->page_size = 5;
	
	$my_return = "";
	
	/********************BUSQUEDA CONTACTO	*************************************************/
	
	$my_return .= "<div id='divBusquedaContactos'></div>";
	
	/*********************************************************************/

	$my_return .= "<form name=\"frm_exportacion\" id=\"frm_exportacion\" onSubmit=\"return false;\">";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	$my_return .= "<tr>";
	$my_return .= "<th align='left' width='100%'>CONTACTOS INSTITUCIONALES</th>";
	$my_return .= "<td align='right'><input onClick=\"xajax_ocultarBusquedaContactos($eve_cod,$tipo_asignacion);\" align='right' class='my_button' type='button' value='Búsqueda Avanzada' /></td>";
	$my_return .= "</tr>";
	$my_return .= "</table>";
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	$my_return .= "<tr>";
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Nombre</th>";
	$my_return .= "<th>Sigla</th>";
	$my_return .= "<th>NIT</th>";
	$my_return .= "<th>Dirección</th>";
	$my_return .= "<th>Teléfono 1</th>";
	$my_return .= "<th>Celular</th>";
	$my_return .= "<th>Fax</th>";
	$my_return .= "<th>Mail 1</th>";
	$my_return .= "<th>Pagina WEB</th>";
	$my_return .= "<th>Observación</th>";
	
	$my_return .= "<th width='50px' style='font-size:9px'>Info</th>";
	$my_return .= "</tr>";
	
	if($page==1)
		$n = 1;
	else $n= ((($dbx->page - 1) * $dbx->page_size) + 1); 
	
	$consulta = "SELECT contacto.* FROM contacto WHERE contacto.con_cod=contacto.con_cod $add_consulta ORDER BY contacto.con_nom ";	
	if($persona_contacto!="")
		$consulta = "SELECT DISTINCT(c.con_cod), c.* FROM ContactosPersonaContactos c
			WHERE c.cpersona like '%$persona_contacto%' ORDER BY c.cpersona";
	else{
		if($con_categoria!="")
			$consulta = "SELECT contacto.*, contacto_categoria.`cca_nom` FROM contact_categorie,contacto_categoria,contacto
				WHERE contact_categorie.`cc1_con_cod`=contacto.`con_cod`  AND contact_categorie.`cc1_cca_cod`=contacto_categoria.`cca_cod` $add_consulta ";
	}
	
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			$con_cod = $dbx->field ( 'con_cod' );
			$con_nom = $dbx->field ( 'con_nom' );
			$con_sig = $dbx->field ( 'con_sig' );
			$con_nit = $dbx->field ( 'con_nit' );
			$con_dir = $dbx->field ( 'con_dir' );
			$con_te1 = $dbx->field ( 'con_te1' );
			$con_cel = $dbx->field ( 'con_cel' );
			$con_fax = $dbx->field ( 'con_fax' );
			$con_ma1 = $dbx->field ( 'con_ma1' );
			$con_www = $dbx->field ( 'con_www' );
			$con_obs = $dbx->field ( 'con_obs' );
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this);xajax_mostrar_personacontacto_asistencia($con_cod,$tipo_asignacion);\">";
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_nom ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_sig ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_nit ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_dir ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_te1 ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_cel ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_fax ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_ma1 ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_www ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_obs ) . "</td>";
			
			$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Información de " . $con_nom ) . "\" onclick='mostrarContactosPDF($con_cod,". $_SESSION ["usuario"] ["usu_cod"].");'><img src='images/seg_opciones.gif' border='0' height='20'  /></span>";
			$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			$my_return .= "</tr>";
			
			$n ++;
		}
	
	} else {
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	}
	$my_return .= "</table>";
	$my_return .= "</form>";
	
	/****************PAGINADOR*******************/
			
			$add_consulta=encode64Level($add_consulta,4);

			if($add_consulta!="")
				$add_consulta = cambiarComillasContacto ( TRUE, $add_consulta );
			
		
			$_SESSION ["contacto_page_pesonal"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["contacto_page_pesonal"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page_pesonal"] - 1) ) . "\" href='#' onclick=\"xajax_load_asignar_personal($eve_cod,$tipo_asignacion,'$add_consulta'," . ($_SESSION ["contacto_page_pesonal"] - 1) . ",'$persona_contacto','$con_categoria')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["contacto_page_pesonal"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["contacto_page_pesonal"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page_pesonal"] + 1) ) . "\" href='#' onclick=\"xajax_load_asignar_personal($eve_cod,$tipo_asignacion,'$add_consulta'," . ($_SESSION ["contacto_page_pesonal"] + 1) . ",'$persona_contacto','$con_categoria')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			$my_return.=$my_paginate;	
	/************************************************/	
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->clear ( "divPersonasContactoEvento", "innerHTML" );
	
	$objResponse->clear ( "div_eventos_personal", "innerHTML" );
	
	$objResponse->assign ( "div_eventos_personal", "innerHTML", $my_return );
	
	if ($_SESSION ['ocultarBusquedaContact'] == 'viendo')
		$objResponse->call ( "xajax_contacto_busqueda_inputs($eve_cod,$tipo_asignacion)" );
	
	
	return $objResponse;

}
/********************************************/
/*******************************ASIGNAR PARTICIPANTE***********************************/
$xajax->registerFunction ( "load_asignar_participantes" );


/**
 * $tipo_asignacion
		1=participantes
		0=personal
* **/

function load_asignar_participantes($eve_cod,$tipo_asignacion,$add_consulta="", $page=-1 ,$persona_contacto="",$con_categoria="") 
{
	if($add_consulta!="")
		$add_consulta=decode64Level($add_consulta,4);
	$objResponse = new xajaxResponse ( );
	
	if(!isset($eve_cod))
	{
		if(isset($_GET['eve_cod']))
			$eve_cod=$_GET['eve_cod'];
		else $objResponse->script('location.reload(true)');
	}
	
	$add_consulta = cambiarComillasContacto ( FALSE, $add_consulta );
	
	if($page<1)
		$page=1;
		
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	$dbx->page=$page;
	$dbx->page_size = 5;
	
	$my_return = "";
	
	/********************BUSQUEDA CONTACTO	*************************************************/
	
	$my_return .= "<div id='divBusquedaContactos'></div>";
	
	/*********************************************************************/

	$my_return .= "<form name=\"frm_exportacion\" id=\"frm_exportacion\" onSubmit=\"return false;\">";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	$my_return .= "<tr>";
	$my_return .= "<th align='left' width='100%'>CONTACTOS INSTITUCIONALES</th>";
	$my_return .= "<td align='right'><input onClick=\"xajax_ocultarBusquedaContactos($eve_cod,$tipo_asignacion);\" align='right' class='my_button' type='button' value='Búsqueda Avanzada' /></td>";
	$my_return .= "</tr>";
	$my_return .= "</table>";
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	$my_return .= "<tr>";
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Nombre</th>";
	$my_return .= "<th>Sigla</th>";
	$my_return .= "<th>NIT</th>";
	$my_return .= "<th>Dirección</th>";
	$my_return .= "<th>Teléfono 1</th>";
	$my_return .= "<th>Celular</th>";
	$my_return .= "<th>Fax</th>";
	$my_return .= "<th>Mail 1</th>";
	$my_return .= "<th>Pagina WEB</th>";
	$my_return .= "<th>Observación</th>";
	
	$my_return .= "<th width='50px' style='font-size:9px'>Info</th>";
	$my_return .= "</tr>";
	
	if($page==1)
		$n = 1;
	else $n= ((($dbx->page - 1) * $dbx->page_size) + 1); 
	
	$consulta = "SELECT contacto.* FROM contacto WHERE contacto.con_cod=contacto.con_cod $add_consulta ORDER BY contacto.con_nom ";
	if($persona_contacto!="")
			$consulta = "SELECT DISTINCT(c.con_cod), c.* FROM ContactosPersonaContactos c
			WHERE c.cpersona like '%$persona_contacto%' ORDER BY c.cpersona";

			
	$consulta = "SELECT contacto.* FROM contacto WHERE contacto.con_cod=contacto.con_cod $add_consulta ORDER BY contacto.con_nom ";	
	if($persona_contacto!="")
		$consulta = "SELECT DISTINCT(c.con_cod), c.* FROM ContactosPersonaContactos c
			WHERE c.cpersona like '%$persona_contacto%' ORDER BY c.cpersona";
	else{
		if($con_categoria!="")
			$consulta = "SELECT contacto.*, contacto_categoria.`cca_nom` FROM contact_categorie,contacto_categoria,contacto
				WHERE contact_categorie.`cc1_con_cod`=contacto.`con_cod`  AND contact_categorie.`cc1_cca_cod`=contacto_categoria.`cca_cod` $add_consulta ";
	}
	
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			$con_cod = $dbx->field ( 'con_cod' );
			$con_nom = $dbx->field ( 'con_nom' );
			$con_sig = $dbx->field ( 'con_sig' );
			$con_nit = $dbx->field ( 'con_nit' );
			$con_dir = $dbx->field ( 'con_dir' );
			$con_te1 = $dbx->field ( 'con_te1' );
			$con_cel = $dbx->field ( 'con_cel' );
			$con_fax = $dbx->field ( 'con_fax' );
			$con_ma1 = $dbx->field ( 'con_ma1' );
			$con_www = $dbx->field ( 'con_www' );
			$con_obs = $dbx->field ( 'con_obs' );
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" onClick=\"mOverSelect(this);xajax_mostrar_personacontacto_asistencia($con_cod,$tipo_asignacion);\">";
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_nom ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_sig ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_nit ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_dir ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_te1 ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_cel ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_fax ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_ma1 ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_www ) . "</td>";
			$my_return .= "<td>" . getNBSP ( $con_obs ) . "</td>";
			
			$link_modificar = "<span class='my_href' onMouseOver=\"" . get_my_tiptext ( "Información de " . $con_nom ) . "\" onclick='mostrarContactosPDF($con_cod,". $_SESSION ["usuario"] ["usu_cod"].");'><img src='images/seg_opciones.gif' border='0' height='20'  /></span>";
			$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			$my_return .= "</tr>";
			
			$n ++;
		}
	
	} else {
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	}
	$my_return .= "</table>";
	$my_return .= "</form>";
	
	/****************PAGINADOR*******************/
			
			$add_consulta=encode64Level($add_consulta,4);

			if($add_consulta!="")
				$add_consulta = cambiarComillasContacto ( TRUE, $add_consulta );
			
		
			$_SESSION ["contacto_page_participantes"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["contacto_page_participantes"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page_participantes"] - 1) ) . "\" href='#' onclick=\"xajax_load_asignar_participantes($eve_cod,$tipo_asignacion,'$add_consulta'," . ($_SESSION ["contacto_page_participantes"] - 1) . ",'$persona_contacto','$con_categoria')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["contacto_page_participantes"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["contacto_page_participantes"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["contacto_page_participantes"] + 1) ) . "\" href='#' onclick=\"xajax_load_asignar_participantes($eve_cod,$tipo_asignacion,'$add_consulta'," . ($_SESSION ["contacto_page_participantes"] + 1) . ",'$persona_contacto','$con_categoria')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			$my_return.=$my_paginate;	
	/************************************************/	
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->clear ( "divPersonasContactoEvento", "innerHTML" );
	
	$objResponse->clear ( "div_eventos_asistencia", "innerHTML" );
	
	$objResponse->assign ( "div_eventos_asistencia", "innerHTML", $my_return );
	
	if ($_SESSION ['ocultarBusquedaContact'] == 'viendo')
		$objResponse->call ( "xajax_contacto_busqueda_inputs($eve_cod,$tipo_asignacion)" );
	
	
	return $objResponse;

}



$xajax->registerFunction ( "mostrar_personacontacto_asistencia" );

function mostrar_personacontacto_asistencia($con_cod,$tipo_asignacion) {
	
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$dby = new MySql ( );
	
	$my_return = "";
	
	$nombre_contacto = $dbx->getval ( "con_nom", "SELECT con_nom FROM contacto WHERE  con_cod=$con_cod" );
	
	
	
	$my_return .= "<form name=\"frm_seleccion\" id=\"frm_seleccion\" onSubmit=\"return false;\">";
	if(isset($_GET['eve_cod']))
	
		$my_return .= "<input name='eas_eve_cod' type='hidden' value='" . $_GET['eve_cod'] . "'>";
		
	$my_return .= "<input name='tipo_asignacion' type='hidden' value='" .$tipo_asignacion . "'>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th align='left' width='100%'>PERSONAS CONTACTO - $nombre_contacto</th>";
	
	/*if (check_access_opc ( 161 ) == TRUE) {
		$my_return .= "<td align='right'><input onClick=\"xajax_editar_contactopersona($con_cod);\" align='right' class='my_button' type='button' value='Agregar Persona de Contacto(+)' /></td>";
	}*/
	
	if (check_access_opc ( 164 ) == TRUE) {
		if($tipo_asignacion==1)
			$tituloBoton="Asignar Participantes";
		else $tituloBoton="Asignar Personal";
		$my_return .= "<td align='right'><input onClick=\"my_submit('conf_seleccionar_contactos','frm_seleccion');\" align='right' class='my_button' type='button' value='$tituloBoton' /></td>";
		/////$my_return.="<td align='right'><input  align='right' class='my_button' type='submit' value='Exportar Contactos' /></td>";
	}
	
	
	$my_return .= "</tr>";
	
	$my_return .= "</table>";
	
	$my_return .= "<table width='100%' border='0' class='table'>\n";
	
	$my_return .= "<tr>";
	
	$my_return .= "<th width='35px'>N&deg;</th>\n";
	$my_return .= "<th>Nombre</th>";
	$my_return .= "<th>Ap.Paterno</th>";
	$my_return .= "<th>Ap.Materno</th>";
	$my_return .= "<th>Direccion</th>";
	$my_return .= "<th>Teléfono 1</th>";
	$my_return .= "<th>Celular</th>";
	$my_return .= "<th>Mail</th>";
	$my_return .= "<th>Cargo</th>";
	$my_return .= "<th>Fecha Actulización</th>";
	$my_return .= "<th>Observaciones</th>";
	
	
	if (check_access_opc ( 164 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Seleccionar</th>";
	}
	/*if (check_access_opc ( 162 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Editar</th>";
	}
	if (check_access_opc ( 163 ) == TRUE) {
		$my_return .= "<th width='50px' style='font-size:9px'>Eliminar</th>";
	}*/
	$my_return .= "</tr>";
	
	$n = 1;
	
	$consulta = "SELECT cp.`cpe_cod`,cp.`cpe_nom`,cp.`cpe_app`,cp.`cpe_apm`,cp.`cpe_dir`,
				cp.`cpe_te1`,cp.`cpe_cel`,cp.`cpe_mai`,cp.`cpe_car`,cp.`cpe_act`,cp.`cpe_obs`
				FROM contacto_persona cp, contactopersona_contacto cpc
				WHERE cp.`cpe_cod`=cpc.`cpc_cpe_cod` AND cpc.`cpc_con_cod`=$con_cod";
	
	if ($dbx->query ( $consulta )) {
		while ( $dbx->get () ) {
			
			$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\">";
			
			$my_return .= "<td>" . getNBSP ( $n ) . "</td>";
			
			foreach ( $dbx->fields as $index => $value ) {
				
				if (! is_integer ( $index ) && $index != 'cpe_cod') 
				{
					eval ( "\$" . $index . "=\"" . $dbx->field ( $index ) . "\";" );
					$my_return .= "<td>" . getNBSP ( $dbx->field ( $index ) ) . "</td>";
				}
				if ($index == 'cpe_cod')
					$cpe_cod = $value;
			}
			
			if (check_access_opc ( 164 ) == TRUE) 
			{
				$chekear="";
				if(isset($_GET['eve_cod']))
				{
					
					if($tipo_asignacion==0)
					{	if($dby->get("SELECT epe_cod FROM evento_personal WHERE epe_cpe_cod=$cpe_cod AND epe_eve_cod=".$_GET['eve_cod']))
						$chekear="checked";
					}
					else{	
						if($dby->get("SELECT eas_cod FROM evento_asistencia WHERE eas_cpe_cod=$cpe_cod AND eas_eve_cod=".$_GET['eve_cod']))
						$chekear="checked";
					}
				}
				
				$link_modificar = "<input name='eas_cpe_cod_$n' type='checkbox' value='$cpe_cod' $chekear />";
				
				$my_return .= "<td class='tdCenter'>$link_modificar</td>";
			
			}
			
			
			$my_return .= "</tr>";
			$n ++;
		}
	
	} else {
		
		$my_return .= "<tr><td>No se encontraron registros de contactos</td></tr>";
	
	}
	
	$my_return .= "</table>";
	
	$my_return .= "</form>";
	
	$my_return .= "</br>";
	
	$my_return .= "</br>";
	
	$objResponse->assign ( "divPersonasContactoEvento", "innerHTML", $my_return );
	
	return $objResponse;

}





/********************************************/

$xajax->registerFunction ( "conf_del_persona_asignada" );

function conf_del_persona_asignada($eve_cod,$eas_cod,$nombre) 

{

	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	

		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea quitar a la persona $nombre de este evento?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_persona_asignada($eve_cod,$eas_cod ,'$nombre')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", utf8_decode( $my_return ) );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	
	
	return $objResponse;

}

$xajax->registerFunction ( "del_persona_asignada" );

function del_persona_asignada($eve_cod,$eas_cod,$nombre) 

{
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("evento_asistencia","eas_cod=$eas_cod"))
	{
		$objResponse->alert("No se pudo quitar a la persona $nombre.");
	}
	else
	{
		$objResponse->call ( "setTimeout('xajax_cargar_evento_participante($eve_cod)', 1)" );
		$objResponse->call ( "setTimeout('xajax_cargar_evento($eve_cod)', 10)" );
		
		
		
	}
	return $objResponse;
}
/***********************************************************/

$xajax->registerFunction ( "conf_del_personal_asignado" );

function conf_del_personal_asignado($eve_cod,$epe_cod,$nombre) 

{

	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	

		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea quitar a la persona $nombre del personal de este evento?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('box');xajax_del_personal_asignado($eve_cod,$epe_cod ,'$nombre')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('box')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "box", "innerHTML", utf8_decode( $my_return ) );
		
		$objResponse->call ( "sm('box',315,70)" );
	
	
	
	return $objResponse;

}

$xajax->registerFunction ( "del_personal_asignado" );

function del_personal_asignado($eve_cod,$epe_cod,$nombre) 

{
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	if(!$dbx->delete("evento_personal","epe_cod=$epe_cod"))
	{
		$objResponse->alert("No se pudo quitar a la persona $nombre.");
	}
	else
	{
		$objResponse->call ( "setTimeout('xajax_cargar_evento_personal($eve_cod)', 1)" );
		$objResponse->call ( "setTimeout('xajax_cargar_evento($eve_cod)', 10)" );
		
		
		
	}
	return $objResponse;
}


/******************IMPRIMIR LISTA PARTICIPANTES**************************************************/
$xajax->registerFunction ( "imprimir_lista_participantes" );

function imprimir_lista_participantes($data) 

{
	$objResponse = new xajaxResponse ( );
	
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	$eve_cod=$data['eve_cod'];
	$participantes=array();
	
	if(isset($eve_cod))
	{
		$usu_cod=$_SESSION['usuario']['usu_cod'];
		/*foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_cod)/i", $index )) 
					$participantes[]=$value;
		}

		
		$participantes_serializados = urlencode ( serialize ( $participantes ) );
		
		
		$objResponse->call("redireccionarParticipantes($eve_cod,'$participantes_serializados')");*/
		$objResponse->call("redireccionarParticipantes($eve_cod,$usu_cod)");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}

/**************************************************************************************/
/******************IMPRIMIR GAFETES*******************************************************/

$xajax->registerFunction ( "imprimir_gafetesFV" );

function imprimir_gafetesFV($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_gaf)/i", $index )) 
					$gafetes[]=$value;
		}
		
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',1)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}
$xajax->registerFunction ( "imprimir_gafetesX" );

function imprimir_gafetesX($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_gaf)/i", $index )) 
					$gafetes[]=$value;
		}
		
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',2)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}

$xajax->registerFunction ( "imprimir_gafetesFV_responsable" );

function imprimir_gafetesFV_responsable($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(respo_eas_gaf)/i", $index )) 
			{
				
				$gafetes[]=$value;
			}
		}
		
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',3)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}
$xajax->registerFunction ( "imprimir_gafetesX_responsable" );

function imprimir_gafetesX_responsable($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(respo_eas_gaf)/i", $index )) 
					$gafetes[]=$value;
		}
		
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',4)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}

$xajax->registerFunction ( "imprimir_gafetesFV_blanco" );

function imprimir_gafetesFV_blanco($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		/*foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_gaf)/i", $index )) 
			{
				
				$gafetes[]=$value;
			}
		}*/
		$gafetes[]=" ";
		
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',5)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}
$xajax->registerFunction ( "imprimir_gafetesX_blanco" );

function imprimir_gafetesX_blanco($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		/*foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_gaf)/i", $index )) 
					$gafetes[]=$value;
		}*/
		$gafetes[]=" ";
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
		
			$objResponse->call("redireccionarGafetes($eve_cod,'$gafetes_serializados',6)");
		}else $objResponse->alert("No asigno gafetes a ningun participante.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}


$xajax->registerFunction ( "imprimir_diplomasFV" );

function imprimir_diplomasFV($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_par)/i", $index )) 
					$gafetes[]=$value;
		}
		/*$msg="";
		foreach ($gafetes as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
			$objResponse->call("redireccionarDiplomas($eve_cod,'$gafetes_serializados',1)");
		}else $objResponse->alert("No existen participantes selecionados.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}
$xajax->registerFunction ( "imprimir_diplomasX" );

function imprimir_diplomasX($data) 

{
	$objResponse = new xajaxResponse ( );
	/*$msg="";
		foreach ($data as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		
	
	$gafetes=array();
	$eve_cod=$data['eve_cod'];
	if(isset($eve_cod))
	{
		foreach ($data as $index=>$value)
		{
			if (preg_match ( "/(eas_par)/i", $index )) 
					$gafetes[]=$value;
		}
		/*$msg="";
		foreach ($gafetes as $index=>$value)
			$msg.="$index=>$value\n";
		$objResponse->alert($msg);*/
		if(count($gafetes)>0)
		{
			$gafetes_serializados = urlencode ( serialize ( $gafetes ) );
			$objResponse->call("redireccionarDiplomas($eve_cod,'$gafetes_serializados',2)");
		}else $objResponse->alert("No existen participantes selecionados.");
	}
	else $objResponse->alert("No se pudo obtener el codigo del evento, recargue la pagina por favor.");
	return $objResponse;
}

/**************************************************************************************/
/***********************Nombre de contacto segun cpe**********************************************************/

function getNombreContacto($cpe_cod)
{
	$dbz=new MySQL();
	$con_cod=$dbz->getval("cpc_con_cod","SELECT cpc_con_cod FROM contactopersona_contacto WHERE cpc_cpe_cod=$cpe_cod LIMIT 1");
	if(isset($con_cod))
	{
		$nombre_contacto="";
		$nombre_contacto=$dbz->getval("con_nom","SELECT con_nom FROM contacto WHERE con_cod=$con_cod LIMIT 1");
		return $nombre_contacto;
	}
	else return "XXXXX";
}

/**************************************************************************************/
















/********************************************************/

function getNBSP($texto) {
	if (isset ( $texto )) {
		if ($texto == "")
			return "&nbsp;";
		else
			return $texto;
	} else
		return "&nbsp;";
}

?>