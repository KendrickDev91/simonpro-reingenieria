<?php
$xajax->registerFunction ( "seleccionarClasifEvento" );
function seleccionarClasifEvento($clasif)
{
	$objResponse = new xajaxResponse ( );
	switch ($clasif)
	{
		case 0: $_SESSION ["evento_estado_clasif"] = " AND (e.eve_sta=0 OR e.eve_sta=1) ";
		$_SESSION ["evento_estado"] = "vigente_receso";
		break;
		case 1: $_SESSION ["evento_estado_clasif"] = " AND e.eve_sta=2 ";
		$_SESSION ["evento_estado"] = "cancelado";
		break;
		case 2: $_SESSION ["evento_estado_clasif"] = " AND e.eve_sta=3 ";
		$_SESSION ["evento_estado"] = "completado";
		break;
		case 3: $_SESSION ["evento_estado_clasif"] = " ";
		$_SESSION ["evento_estado"] = "todos";
		break;
		default: $_SESSION ["evento_estado_clasif"] = " AND (e.eve_sta=0 OR e.eve_sta=1) ";
		$_SESSION ["evento_estado"] = "vigente_receso";
		break;
	}
	$objResponse->call ( "setTimeout('xajax_load_lista_eventos()', 1)" );
	return $objResponse;
}
function getClasificacionEvento()
{
	$my_search = "";
		
		$my_search .= "<fieldset class=\"field_view\">";
		
		$my_search .= "<table width='95%' border=0 align='left'><tr>";

		if (!isset ( $_SESSION ["evento_estado"] ))
			$_SESSION ["evento_estado"] = "vigente_receso";
		
		$checked = "";
		if (isset ( $_SESSION ["evento_estado"] ) && $_SESSION ["evento_estado"] == "vigente_receso")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_seleccionarClasifEvento(0);\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"activos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Vigentes | Receso</td>";
		
		
		$checked = "";
		if (isset ( $_SESSION ["evento_estado"] ) && $_SESSION ["evento_estado"] == "cancelado")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_seleccionarClasifEvento(1);\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"activos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Cancelados</td>";
		
		
		$checked = "";
		if (isset ( $_SESSION ["evento_estado"] ) && $_SESSION ["evento_estado"] == "completado")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_seleccionarClasifEvento(2);\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"activos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Completados</td>";
		

		
		$checked = "";
		if (isset ( $_SESSION ["evento_estado"] ) && $_SESSION ["evento_estado"] == "todos")
			$checked = "checked='checked'";
		
		$my_search .= "<td width='15px' class=\"link_panel\"><input " . $checked . " onclick=\"xajax_seleccionarClasifEvento(3);\" style=\"border:0px;\" type=\"radio\" name=\"activos\" value=\"todos\" /></td>";
		
		$my_search .= "<td class=\"link_panel\">Todos</td>";
		
		$my_search .= "</tr></table>";
		
		$my_search .= "</fieldset><br/>";
		
		return $my_search;
}
/***********************************************************************************************/
$xajax->registerFunction ( "load_lista_eventos" );

function load_lista_eventos($page = -1, $orden = "e.eve_nom", $tipo = "ASC") 

{
	global $str_path_inc;
	
	if ($page > 0) {
		$_SESSION ["evento_page"] = $page;
	}
	
	if (! isset ( $_SESSION ["evento_page"] )) {
		$_SESSION ["evencto_page"] = 1;
	}
	
	
	$dbx = new MySql ( );
	
	$dbx->paginate = TRUE;
	
	
	
	$dbx->page_size = 10;
	
	$dbx->page = $_SESSION ["evento_page"];
	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	
	$my_return = "";
	
	/*
		if (check_access_opc ( 57 ) == TRUE)
		$msg = "No tiene los permisos suficientes para visualizar el listado de Eventos";
		
		$objResponse->call ( "setTimeout('xajax_msg_prohibited(\'$msg\')', 1)" );
	
	 

	else 

	{*/
		
		$clasif_evento=" AND (e.eve_sta=0 OR e.eve_sta=1) ";
		if(isset($_SESSION ["evento_estado_clasif"]))
		{
			$clasif_evento=$_SESSION ["evento_estado_clasif"];
		}
		
		$my_sql = "";
		
		$my_sql .= "SELECT e.*,et.evt_nom ";
		
		$my_sql .= "FROM evento e,evento_tipo et ";
		
		$my_sql .= "WHERE  e.eve_evt_cod=et.evt_cod $clasif_evento";
		
		$my_sql .= "GROUP BY e.eve_cod ";
		
		$my_sql .= "ORDER BY $orden  $tipo";
		
		//$objResponse->alert($my_sql);
		
		$my_return.= getClasificacionEvento();
		
		if ($dbx->query ( $my_sql )) 

		{
			
			switch ($tipo) 

			{
				
				case "ASC" :
					
					$new_tipo = "DESC";
					
					$img_arrow = "<img border=0 src='images/arrow_up.gif' />";
					
					break;
				
				case "DESC" :
					
					$new_tipo = "ASC";
					
					$img_arrow = "<img border=0 src='images/arrow_down.gif' />";
					
					break;
			
			}
			
			
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<table width='100%' border='0' class='table'>\n";
			
			$my_return .= "<th width='35px'>N&deg;</th>\n";
			
			/*NOMBRE EVENTO*/
			
			$my_return .= "<th>";
			
			if ($orden == "e.eve_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>EVENTO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>EVENTO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			
			/*TIPO EVENTO*/
			
			$my_return .= "<th>";
			
			if ($orden == "et.evt_nom") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'et.evt_nom','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>EVENTO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'et.evt_nom','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>TIPO DE EVENTO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*FECHA INICIO*/
			
			$my_return .= "<th>";
			
			if ($orden == "e.eve_fei") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_fei','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>FEC. INICIO</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_fei','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>FEC. INICIO</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			/*FECHA FIN*/
			
			$my_return .= "<th>";
			
			if ($orden == "e.eve_fef") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_fef','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>FEC. FIN</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_fef','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>FEC. FIN</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			
			/*ESTADO*/
			
			$my_return .= "<th>";
			
			if ($orden == "e.eve_fef") 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_sta','$new_tipo');\">";
				
				$my_return .= "<table class='table_box'><tr><td align='center' width='100%'><strong>Estado</strong></td><td>$img_arrow</td></tr></table>";
				
				$my_return .= "</span>";
			
			} 

			else 

			{
				
				$my_return .= "<span class='my_href' onClick=\"xajax_load_lista_eventos(" . $_SESSION ["evento_page"] . ",'e.eve_sta','ASC');\">";
				
				$my_return .= "<table class='table_box' width='100%'><tr><td align='center' width='100%'><strong>Estado</strong></td></tr></table>";
				
				$my_return .= "</span>";
			
			}
			
			$my_return .= "</th>";
			
			
			
			$my_return .= "<th width='35px'>Total Dias</th>\n";
			
			/*$my_return .= "<th width='35px'>Dias Restantes</th>\n";*/
			
			if (check_access_opc ( 154 ) == TRUE)
			
				$my_return .= "<th width='35px'>Editar</th>\n";
				
			if (check_access_opc ( 153 ) == TRUE)
				$my_return .= "<th width='35px'>Eliminar</th>\n";
			
			
			
			$n = (($dbx->page - 1) * $dbx->page_size) + 1;
			
			$calculador = new clsWorkDays ( );
			
			while ( $dbx->get () ) 

			{
				$diasdif = $calculador->days_diff ( $dbx->field('eve_fei'), $dbx->field('eve_fef'),FALSE,FALSE);
				
				$eve_sta=$dbx->field ( 'eve_sta' );
				$estado_evento="";
				
				
					$m_tie=array();
					$m_tie [0] = "Vigente";
					
					$m_tie [1] = "Receso";
					
					$m_tie [2] = "Cancelado";
					
					$m_tie [3] = "Completado";
					
					for($index = 0; $index < count ( ($m_tie) ); $index ++) {
						
						$selected = "";
						
						if (isset ( $eve_sta ) && $eve_sta == $index)
						{
							$estado_evento = $m_tie [$index];
							break;
						}
						
					
					}
					
					
				
				
				$my_return .= "<tr onMouseOver=\"mOver(this);\" onMouseOut=\"mOut(this);\" >";
				
				$my_return .= "<td align='center'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $n ++ . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $dbx->field ( 'eve_nom' ) . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $dbx->field ( 'evt_nom' ) . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $dbx->field ( 'eve_fei' ) . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $dbx->field ( 'eve_fef' ) . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">" . $estado_evento . "</td>";
				
				$my_return .= "<td align='left'  onClick=\"javascript:window.location.href='eventos.php?eve_cod=" . $dbx->field ( "eve_cod" ) . "'\">$diasdif</td>";
				
				/*$my_return .= "<td align='left'>__diasrstantes__</td>";*/
				
				if (check_access_opc ( 154 ) == TRUE) 

					{
						$link_modificar = "<span class='my_href' onclick='xajax_edit_evento(" . $dbx->field ( 'eve_cod' ) . ");'><img src='images/editar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_modificar</td>";
					
					}
					
					if (check_access_opc ( 153 ) == TRUE) 

					{
						
						$link_eliminars = "<span class='my_href'  onclick='xajax_conf_del_evento(" . $dbx->field ( 'eve_cod' ) . ",\"" . $dbx->field ( 'eve_nom' ) . "\");'><img src='images/eliminar.gif' border='0' /></span>";
						
						$my_return .= "<td class='tdCenter'>$link_eliminars</td>";
					
					}
				
				$my_return .= "</tr>";
			
			}
			
			$my_return .= "</table>";
			
			$my_return .= "</fieldset>";
			
			$_SESSION ["evento_page"] = $dbx->page;
			
			$my_paginate = "<span class=\"txt_link\">";
			
			$my_paginate .= "Mostrando " . ((($dbx->page - 1) * $dbx->page_size) + 1) . " a " . ($n - 1) . " de " . $dbx->num_rows . " registros";
			
			$my_paginate .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			
			if ($_SESSION ["evento_page"] > 1)
				$my_paginate .= "<a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["evento_page"] - 1) ) . "\" href='#' onclick=\"xajax_load_lista_eventos(" . ($_SESSION ["evento_page"] - 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&laquo;</span></a> ";
			
			$my_paginate .= "P&aacute;gina " . $_SESSION ["evento_page"] . " de " . $dbx->num_pages;
			
			if ($_SESSION ["evento_page"] < $dbx->num_pages)
				$my_paginate .= " <a onMouseOver=\"" . get_my_tiptext ( "Ir a p&aacute;gina: " . ($_SESSION ["evento_page"] + 1) ) . "\" href='#' onclick=\"xajax_load_lista_eventos(" . ($_SESSION ["evento_page"] + 1) . ",'$orden','$tipo')\"><span style='font-size:16px'>&raquo;</span></a>";
			
			$my_paginate .= "</span>";
			
			$my_return .= "<br /><br />";
			
			$my_return .= "<fieldset class=\"field_view\">";
			
			$my_return .= "<div id=\"div_pag\">" . $my_paginate . "</div>";
			
			$my_return .= "</fieldset>";
		
		} 

		else 

		{
			
			$my_return .= "No se encontraron eventos registrados.";
		
		}
		
		$objResponse->assign ( "div_lista_eventos", "innerHTML", utf8_encode ( $my_return ) );
	
	
	
	return $objResponse;

}


/*****************SAVE EVENTO*******************/
$xajax->registerFunction("save_evento_edit");

function save_evento_edit($data) 
{
	$objResponse = new xajaxResponse ( );
	
	$dbx = new MySql ( );
	
	$mensaje = "";
	
	$msg_error = "";
	
		
		if (! isset ( $data ['eve_nom'] ) || $data ['eve_nom'] == "")
			$mensaje .= "- Ingrese un nombre por favor.\n";
		else {
			$eve_nom_temp=$dbx->getval("eve_nom","SELECT eve_nom FROM evento WHERE eve_nom='".utf8_decode(htmlentities($data ['eve_nom']))."' LIMIT 1");
			if($eve_nom_temp!="")
				$mensaje .= "- EL nombre del evento que desea ingresar ya existe.\n";
		}
		
		if (! isset ( $data ['eve_evt_cod'] ) || $data ['eve_evt_cod'] == "")
			$mensaje .= "- Seleccion el tipo de evento.\n";
			
		if (! isset ( $data ['eve_dep_cod'] ) || $data ['eve_dep_cod'] == "")
			$mensaje .= "- Seleccione un departamento.\n";
		if (! isset ( $data ['eve_prv_cod'] ) || $data ['eve_prv_cod'] == "")
			$mensaje .= "- Seleccione una provincia.\n";
		if (! isset ( $data ['eve_mun_cod'] ) || $data ['eve_mun_cod'] == "")
			$mensaje .= "- Seleccione un municipio.\n";
		if (! isset ( $data ['eve_com_cod'] ) || $data ['eve_com_cod'] == "")
			$mensaje .= "- Seleccione una comunidad.\n";
	
			
		if (! isset ( $data ['eve_dur'] ) || $data ['eve_dur'] == "")
			unset($data ['eve_dur']);
		
		/*if (! isset ( $data ['cpe_dep_cod'] ) || $data ['cpe_dep_cod'] == '-1')
			$mensaje .= "Seleccione un departamento.\n";*/
		
		if (isset ( $data ["fei_year"] ) && isset ( $data ["fei_month"] ) && isset ( $data ["fei_day"] ) && $data ["fef_year"] != "" && $data ["fef_month"] != "" && $data ["fef_day"] != "") {
			$data ["eve_fei"] = $data ["fei_year"] . "-" . $data ["fei_month"] . "-" . $data ["fei_day"];
			$data ["eve_fef"] = $data ["fef_year"] . "-" . $data ["fef_month"] . "-" . $data ["fef_day"];
		}
		
		unset ( $data ["fei_year"] );
		
		unset ( $data ["fei_month"] );
		
		unset ( $data ["fei_day"] );
		
		unset ( $data ["fef_year"] );
		
		unset ( $data ["fef_month"] );
		
		unset ( $data ["fef_day"] );
		
		/*gggggg*/
		if (isset($_SESSION["pro_cod_evento"])){
			$data ["eve_pro_cod"]=$_SESSION["pro_cod_evento"];
		}
		
		/*gggggg*/
		
		if ($mensaje != "") {
			
			$objResponse->alert ( "Se encontraron los siguientes problemas: \n $mensaje" );
		
		} else {
			
			if (isset($data ['eve_cod']) && $data ['eve_cod'] > 0 ) {
				$type = "edit";
			} else {
				$type = "new";
			}
			
			
			switch ($type) {
				case "edit" :
					
					$dbx->update ( "evento", "eve_cod=" . $data ['eve_cod'] );
					
					foreach ( $data as $index => $value ) 

					{
						$dbx->edit ( $index, htmlentities ( utf8_decode ( $value ) ) );
					
					}
					if (! $dbx->update ()) {
						$msg_error .= "- Error al intentar actualizar el evento.\n".$dbx->str_error;
					
					} else {
						
					//Se guardo bien
					

					}
					break;
				case "new" :
					
					
					$dbx->insert ( "evento" );
					foreach ( $data as $index => $value ) 
					{
						$dbx->add ( $index, htmlentities ( utf8_decode ( $value ) ) );
					}
					
					if (! $dbx->insert ()) 

					{
						$msg_error .= "- No se pudo insertar el nuevo evento\n." . $dbx->str_error."\n".$dbx->sql;
					
					} 
					
					break;
				default :
					$msg_error = "- No se pudo guardar o actualizar los datos.\n";
					break;
			
			}
			
			if ($msg_error == "") {
				
				$objResponse->call ( "hm('mbox')" );
				
				$objResponse->clear ( "mbox", "innerHTML" );
				
				$objResponse->call ( "setTimeout('xajax_load_lista_eventos(" . $data ['eve_cod'] . ")', 10)" );
			
			} else {
				
				$objResponse->alert ( "Se encuentran los siguientes errores:\n " . utf8_encode ( $msg_error ) );
			
			}
		
		}
		
	
	return $objResponse;
}
/*********************************************/
$xajax->registerFunction("edit_evento");
function edit_evento($eve_cod) 
{

		$objResponse = new xajaxResponse();
		
	 	$dbx = new MySQL();
	 	$dbu = new MySQL(); 

		
		$se_permite=TRUE;	

		if(isset($eve_cod) && $eve_cod>0)
		{
			
			if(check_access_opc(154)==FALSE)
	
			{
	
				$se_permite=FALSE;
				
				$msg="No tiene los permisos suficientes para EDITAR Eventos!";
	
				$objResponse->call("setTimeout('xajax_msg_prohibited(\'$msg\')', 1)");
	
			}
		}
		else
		{
			
			if(check_access_opc(152)==FALSE)
	
			{
				$se_permite=FALSE;
				
				$msg="No tiene los permisos suficientes para INSERTAR Eventos!";
	
				$objResponse->call("setTimeout('xajax_msg_prohibited(\'$msg\')', 1)");
	
			}
		}
			
			
			if($se_permite)
			{
	
				if($dbu->get("SELECT * FROM evento WHERE eve_cod=$eve_cod") && $eve_cod>0)
				{	
	
					foreach($dbu->fields as $index=>$value)
	
					{
		
						if(!is_integer($index))
		
						{	
							eval("\$".$index."=\"".$dbu->field($index)."\";");
							
		
						}
		
					}
	
					$title = "EDITAR EVENTO";
	
				}else{
	
					
	
					$title = "NUEVO EVENTO";
				}
	
					
	
					
	
	
	
					$my_return="";
					
					$my_return.="<form name=\"frm_evento_edit\" id=\"frm_evento_edit\" onSubmit=\"return false;\">";
	
					if(isset($eve_cod)&& $eve_cod>0){
	
					$my_return.="<input name='eve_cod' type='hidden' value='".$eve_cod."'>";
	
					}
	
					$my_return.="<table width='100%' border='1' class='table_box'>\n";
	
					$my_return.="<tr>";
	
					$my_return.="<th colspan='2'>$title</th>";
	
					$my_return.="</tr>";
	
					
	
					
	
					$my_return.="<tr>";
	
					$my_return.="<th colspan='2' align='right'>";
	
					$my_return.="<a href='#' onClick=\"my_submit('save_evento_edit','frm_evento_edit');\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para GUARDAR")."\"><img border=0 width='25px' src='".$str_path_inc."images/btnGuardar.gif' /></a>";
	
					$my_return.="&nbsp;&nbsp;";
	
					$my_return.="<span class='my_href' onclick=\"hm('mbox')\" onMouseOver=\"".get_my_tiptext("Click aqu&iacute; para SALIR sin guardar")."\"><img border=0 width='25px' src='".$str_path_inc."images/btnCerrar.gif' /></span>";
	
					$my_return.="</th>";
	
					$my_return.="</tr>";
					
					
					
					
					$my_return.="<tr>";

					$my_return.="<td align='left'><strong>Nombre :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<input name='eve_nom' value='$eve_nom'  value=0 style='width:230px;' type='text' /></td>";
	
					$my_return.="</tr>";
					
					
					$my_return.="<tr>";

					$my_return.="<td align='left'><strong>Lugar :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<input name='eve_lug' value='$eve_lug'  value=0 style='width:230;' type='text' /></td>";
	
					$my_return.="</tr>";
					
					
					
					
					$my_return .= "<tr>";
	
					$my_return .= "<td align='left'><strong>Tipode Evento :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					
					if ($dbx->query ( "SELECT evt_cod,evt_nom FROM evento_tipo ORDER BY evt_nom" )) {
						$my_return .= "\n<select title='mbox' name='eve_evt_cod' >\n";
						
						$my_return .= "<option selected='selected' value=''>Seleccione</option>";
						
						while ( $dbx->get () ) {
							$selected = "";
							
							if (isset ( $eve_evt_cod ) && $eve_evt_cod == $dbx->field ( 'evt_cod' ))
								$selected = "selected='selected'";
							
							$my_return .= "<option $selected value='" . $dbx->field ( 'evt_cod' ) . "'>" . $dbx->field ( 'evt_nom' ) . "</option>";
						}
						
						$my_return .= "</select>\n";
					
					}
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					
					
					
					
					$my_return .= "<tr>";
	
					$my_return .= "<td align='left'><strong>Departamento :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					
					if ($dbx->query ( "SELECT dep_cod,dep_nom FROM departamento" )) {
						$my_return .= "\n<select title='mbox' name='eve_dep_cod' onChange=\"javascript:xajax_load_provincia_evento(this.value,-1,-1,-1,'eve_prv_cod','eve_mun_cod','eve_com_cod');\">\n";
						
						$my_return .= "<option selected='selected' value=''>Seleccione uno</option>";
						
						while ( $dbx->get () ) {
							$selected = "";
							
							if (isset ( $eve_dep_cod ) && $eve_dep_cod == $dbx->field ( 'dep_cod' ))
								$selected = "selected='selected'";
							
							$my_return .= "<option $selected value='" . $dbx->field ( 'dep_cod' ) . "'>" . $dbx->field ( 'dep_nom' ) . "</option>";
						}
						
						$my_return .= "</select>\n";
					
					}
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					$my_return .= "<tr>";
					
					$my_return .= "<td align='left'><strong>Provincia :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					$my_return .= "<div id=\"divprovincia_evento\"></div>";
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					$my_return .= "<tr>";
					
					$my_return .= "<td align='left'><strong>Municipio :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					$my_return .= "<div id=\"divmunicipio_evento\"></div>";
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					$my_return .= "<tr>";
					
					$my_return .= "<td align='left'><strong>Comunidad :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					$my_return .= "<div id=\"divcomunidad_evento\"></div>";
					
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
	
					
					
					
					
					
					if ( isset($eve_cod) && $eve_cod > -1) {
					
					
					
					$valoresPrimera = explode ( "-", $eve_fei );
					
					$valoresSegunda = explode ( "-", $eve_fef );
					
					$fei_year = $valoresPrimera [0];
					
					$fei_month = $valoresPrimera [1];
					
					$fei_day = $valoresPrimera [2];
					
					$fef_year = $valoresSegunda [0];
					
					$fef_month = $valoresSegunda [1];
					
					$fef_day = $valoresSegunda [2];
				
				} else {
					
					$fei_year = date ( "Y" );
					
					$fei_month = date ( "m" );
					
					$fei_day = date ( "d" );
					
					$fef_year = date ( "Y" );
					
					$fef_month = date ( "m" ) ;
					
					$fef_day = date ( "d" ) + 1;
				
				}
					
					
					
					$my_return .= "<tr>";
					
					$my_return .= "<td align='left'><strong>Fecha Inicio :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					$my_return .= "<select name=\"fei_day\" title='mbox'>";
		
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
					
					$my_return .= "<select name=\"fei_month\" title='mbox'>";
					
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
					
					$my_return .= "<select name=\"fei_year\" title='mbox'>";
					
					for($i = date ( "Y" ) - 1; $i <= date ( "Y" )+5; $i ++) 
			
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
					
					$my_return .= "<td align='left'><strong>Fecha Fin :</strong></td>";
					
					$my_return .= "<td align='left'>";
					
					$my_return .= "<select name=\"fef_day\" title='mbox'>";
		
					for($i = 1; $i <= 31; $i ++) 
			
					{
						
						$selected = "";
						
						if (isset ( $fef_day ) && intval ( $fef_day ) == $i) {
							$selected = "selected=\"selected\"";
						}
						
						$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . format_number ( $i, 2 ) . "</option>";
					
					}
					
					$my_return .= "</select>";
					
					$my_return .= " - ";
					
					$my_return .= "<select name=\"fef_month\" title='mbox'>";
					
					for($i = 1; $i <= 12; $i ++) 
			
					{
						
						$selected = "";
						
						if (isset ( $fef_month ) && intval ( $fef_month ) == $i) {
							$selected = "selected=\"selected\"";
						}
						
						$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . get_month ( format_number ( $i, 2 ) ) . "</option>";
					
					}
					
					$my_return .= "</select>";
					
					$my_return .= " - ";
					
					$my_return .= "<select name=\"fef_year\" title='mbox'>";
					
					for($i = date ( "Y" ) - 1; $i <= date ( "Y" ) + 5; $i ++) 
			
					{
						
						$selected = "";
						
						if (isset ( $fef_year ) && intval ( $fef_year ) == $i) {
							$selected = "selected=\"selected\"";
						}
						
						$my_return .= "<option " . $selected . " value=\"" . $i . "\">" . $i . "</option>";
					
					}
					
					$my_return .= "</select>";
								
					$my_return .= "</td>";
					
					$my_return .= "</tr>";
					
					
					
					
					$my_return.="<tr>";
	
					$my_return.="<td align='left' width='100px'><strong>Objetivo :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<textarea rows=\"3\" name='eve_obj' style='width:250px;' type='text' />$eve_obj</textarea></td>";
	
					$my_return.="</tr>";
					
					
					
					
					$my_return.="<tr>";
	
					$my_return.="<td align='left' width='100px'><strong>Resultado :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<textarea rows=\"3\" name='eve_res' style='width:250px;' type='text' />$eve_res</textarea></td>";
	
					$my_return.="</tr>";
					
					
					$my_return.="<tr>";

					$my_return.="<td align='left'><strong>Disertantes :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<textarea rows=\"3\" name='eve_dis' style='width:250px;' type='text' >$eve_dis</textarea></td>";
	
					$my_return.="</tr>";
					
					
					$my_return.="<tr>";

					$my_return.="<td align='left'><strong>Duración en horas :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<input name='eve_dur' value='$eve_dur' onKeyPress='return vDecimal(event);'  value=0 style='width:230px;' type='text' /></td>";
	
					$my_return.="</tr>";
					
					
	
					$my_return.="<tr>";
	
					$my_return.="<td align='left' width='100px'><strong>Descripción :</strong></td>";
	
					$my_return.="<td align='left'>";
	
					$my_return.="<textarea rows=\"3\" name='eve_des' style='width:250px;' type='text' >$eve_des</textarea></td>";
	
					$my_return.="</tr>";
					
					$my_return.="<tr>";
	
					$my_return.="<td align='left' width='100px'><strong>Comentarios :</strong></td>";
	
					$my_return.="<td align='left'><strong></strong>";
	
					$my_return.="<textarea rows=\"3\" name='eve_com' style='width:250px;' type='text' >$eve_com</textarea></td>";
	
					$my_return.="</tr>";
					
					
					
					$my_return.="<tr>";
	
					$my_return.="<td align='left' width='100px'><strong>Estado :</strong></td>";
	
					$my_return.="<td align='left'>";
					$my_return .= "\n<select name='eve_sta' title='mbox'>\n";
		
					
					
					$m_tie=array();
					$m_tie [0] = "Vigente";
					
					$m_tie [1] = "Receso";
					
					$m_tie [2] = "Cancelado";
					
					$m_tie [3] = "Completado";
					
					for($index = 0; $index < count ( ($m_tie) ); $index ++) {
						
						$selected = "";
						
						if (isset ( $eve_sta ) && $eve_sta == $index)
							$selected = "selected='selected'";
						
						$my_return .= "<option " . $selected . " value='" . $index . "'>" . $m_tie [$index] . "</option>";
					
					}
					
					$my_return .= "</select>\n";
					$my_return.="</tr>";
					
	
					$my_return.="</table>";
					$my_return.="</form>";
					
					
					
					if (isset ( $eve_cod ) && $eve_cod>0) {
						if (isset ( $eve_prv_cod ))
							$objResponse->call ( "xajax_load_provincia_evento('$eve_dep_cod','$eve_prv_cod','$eve_mun_cod','$eve_com_cod','eve_prv_cod','eve_mun_cod','eve_com_cod')" );
						if (isset ( $eve_mun_cod ))
							$objResponse->call ( "xajax_load_municipio_evento('$eve_prv_cod','$eve_mun_cod','$eve_com_cod','eve_mun_cod','eve_com_cod')" );
						if (isset ( $eve_com_cod ))
							$objResponse->call ( "xajax_load_comunidad_evento('$eve_mun_cod','$eve_com_cod','eve_com_cod')" );
					
					}
							
	
					$objResponse->assign("mbox","innerHTML", $my_return);
	
					$objResponse->call("sm('mbox',480,700)");
	
			}

		

		return $objResponse;

	}
	
	/**********************LOAD PROVINCIA MUNICIPIO COMUNIDAD ---EDIT**************************/
$xajax->registerFunction ( "load_provincia_evento" );

function load_provincia_evento($dep_cod, $prv_cod, $mun_cod, $com_cod, $prv_cod_txt, $prv_mun_txt, $prv_com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT prv_cod,prv_nom FROM provincia WHERE prv_dep_cod='$dep_cod' ORDER BY prv_nom" )) {
		$my_return .= "\n<select title='mbox' name='$prv_cod_txt' onChange=\"javascript:xajax_load_municipio_evento(this.value,'$mun_cod','$com_cod','$prv_mun_txt','$prv_com_txt');\" >\n";
		$my_return .= "<option value=''>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $prv_cod ) && $prv_cod == $dbx->field ( 'prv_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'prv_cod' ) . "'>" . $dbx->field ( 'prv_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Provincias";
	
	}
	
	$objResponse->assign ( "divprovincia_evento", "innerHTML", $my_return );
	
	return $objResponse;

}

$xajax->registerFunction ( "load_municipio_evento" );

function load_municipio_evento($prv_cod, $mun_cod, $com_cod, $mun_cod_txt, $com_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT mun_cod,mun_nom FROM municipio WHERE mun_prv_cod='$prv_cod' ORDER BY mun_nom" )) {
		$my_return .= "\n<select title='mbox' name='$mun_cod_txt' onChange=\"javascript:xajax_load_comunidad_evento(this.value,'$com_cod'	,'$com_txt');\">\n";
		$my_return .= "<option value=''>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $mun_cod ) && $mun_cod == $dbx->field ( 'mun_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'mun_cod' ) . "'>" . $dbx->field ( 'mun_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Municipios";
	
	}
	
	$objResponse->assign ( "divmunicipio_evento", "innerHTML", $my_return );
	
	return $objResponse;

}
$xajax->registerFunction ( "load_comunidad_evento" );

function load_comunidad_evento( $mun_cod, $com_cod, $com_cod_txt) 

{
	$dbx = new MySql ( );
	
	$objResponse = new xajaxResponse ( );
	
	if ($dbx->query ( "SELECT com_cod,com_nom FROM comunidad WHERE com_mun_cod='$mun_cod' ORDER BY com_nom" )) {
		$my_return .= "\n<select title='mbox' name='$com_cod_txt' >\n";
		$my_return .= "<option value=''>Seleccione uno</option>";
		while ( $dbx->get () ) {
			$selected = "";
			
			if (isset ( $com_cod ) && $com_cod == $dbx->field ( 'com_cod' ))
				$selected = "selected='selected'";
			
			$my_return .= "<option $selected value='" . $dbx->field ( 'com_cod' ) . "'>" . $dbx->field ( 'com_nom' ) . "</option>";
		}
		
		$my_return .= "</select>\n";
	
	} else {
		
		$my_return .= "No se encontraron Comunidades";
	
	}
	
	$objResponse->assign ( "divcomunidad_evento", "innerHTML", $my_return );
	
	return $objResponse;

}





/**************Eliminar evento******************************/

$xajax->registerFunction ( "conf_del_evento" );

function conf_del_evento($eve_cod,$nombre) 

{

	
	$objResponse = new xajaxResponse ( );
	
	$objResponse->call ( "setTimeout('xajax_is_logged()', 1)" );
	

		
		$my_return = "";
		
		$my_return .= "<table border='0' width='100%'>";
		
		$my_return .= "<tr><td rowspan='3'><img width='64px' src='" . $str_path_inc . "images/help.gif'></td><td>";
		
		$my_return .= "<tr><td><span class='txt_normal'>";
		
		$my_return .= "&iquest;Desea eliminar el evento $nombre?";
		
		$my_return .= "</span></tr></td>";
		
		$my_return .= "<tr><td align='center'>";
		
		$my_return .= "<input class='btn_normal' type='button' value='Eliminar' onclick=\"hm('mbox');xajax_del_evento($eve_cod,'$nombre')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para ELIMINAR" ) . "\">";
		
		$my_return .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
		
		$my_return .= "<input class='btn_normal' type='button' value='Cancelar' onclick=\"hm('mbox')\" onMouseOver=\"" . get_my_tiptext ( "Click aqu&iacute; para SALIR sin eliminar" ) . "\">";
		
		$my_return .= "</tr><td/>";
		
		$my_return .= "</table>";
		
		$objResponse->assign ( "mbox", "innerHTML", utf8_decode( $my_return ) );
		
		$objResponse->call ( "sm('mbox',315,70)" );
	
	
	
	return $objResponse;

}

$xajax->registerFunction ( "del_evento" );

function del_evento($eve_cod,$nombre) 

{
	$objResponse = new xajaxResponse ( );
	$dbx=new MySQL();
	$dby=new MySQL();
	$dbz=new MySQL();
	$mensaje="";
	if($dbx->delete("evento_asistencia","eas_eve_cod=$eve_cod"))
	{
		
		if($dby->delete("evento_personal","epe_eve_cod=$eve_cod"))
		{
			if($dbz->delete("evento","eve_cod=$eve_cod"))
				$objResponse->call ( "setTimeout('xajax_load_lista_eventos()', 5)" );
			else $mensaje.="- No se pudo borrar el  evento $nombre.\n";
		}
		else $mensaje.="- Hubo un problema al intentar borrar el personal del evento $nombre.\n";
	}
	else $mensaje.="- Hubo un problema al intentar borrar a los asistentes del evento $nombre.\n";
	if($mensaje!="")
		$objResponse->alert("Ocurrieron los siguientes problemas:\n".$mensaje);
	return $objResponse;
}
/***********************************************************/

?>